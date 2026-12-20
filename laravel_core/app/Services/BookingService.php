<?php

namespace App\Services;

use App\Models\Booking;
use App\Models\Flight;
use App\Models\Passenger;
use App\Models\SeatHold;
use App\Services\OrderStatusTransitionService;
use Carbon\Carbon;
use Illuminate\Support\Str;
use Illuminate\Support\Facades\DB;
use Illuminate\Validation\ValidationException;

/**
 * Orquestrasi satu use case: pembuatan booking tiket penerbangan.
 *
 * Tanggung jawab:
 * - Validasi domain (ketersediaan flight, waktu keberangkatan, kapasitas,
 *   pasangan rute/tanggal untuk round_trip dan multi_city 2 rute).
 * - Pembuatan booking + penumpang dalam satu transaksi DB.
 * - Simpan snapshot immutable harga, rute, maskapai, dan jadwal.
 */
class BookingService
{
    /**
     * Buat booking baru secara atomic.
     *
     * @param  array  $validated  Data yang telah divalidasi StoreBookingRequest
     * @param  mixed  $user  User yang terautentikasi
     * @return \App\Models\Booking
     * @throws \Illuminate\Validation\ValidationException
     */
    public function create(array $validated, $user): Booking
    {
        return DB::transaction(function () use ($validated, $user) {
            $tripType = $validated['trip_type'];
            $totalPassengers = (int) $validated['total_passengers'];
            $passengers = $validated['passengers'] ?? [];

            // total_passengers harus sama persis dengan jumlah record penumpang.
            if (count($passengers) !== $totalPassengers) {
                throw ValidationException::withMessages([
                    'total_passengers' => 'Jumlah total penumpang harus sama dengan jumlah data penumpang yang diisi.',
                ]);
            }

            // Jenis penumpang harus bernilai adult, child, atau infant.
            foreach ($passengers as $index => $p) {
                if (!in_array($p['type'] ?? 'adult', ['adult', 'child', 'infant'], true)) {
                    throw ValidationException::withMessages([
                        "passengers.{$index}.type" => 'Jenis penumpang harus berupa adult, child, atau infant.',
                    ]);
                }
            }

            // multi_city diperlakukan sebagai perjalanan 2 rute: Rute 1 wajib
            // memiliki Rute 2 (return_flight_id) dan tidak boleh menunjuk
            // penerbangan yang sama.
            $isTwoLeg = in_array($tripType, ['round_trip', 'multi_city'], true);
            $returnFlightId = $validated['return_flight_id'] ?? null;

            if ($tripType === 'multi_city') {
                if (empty($returnFlightId)) {
                    throw ValidationException::withMessages([
                        'return_flight_id' => 'Penerbangan Rute 2 wajib dipilih untuk perjalanan multi_city.',
                    ]);
                }

                if ((int) $returnFlightId === (int) $validated['flight_id']) {
                    throw ValidationException::withMessages([
                        'return_flight_id' => 'Penerbangan Rute 2 tidak boleh sama dengan penerbangan Rute 1.',
                    ]);
                }
            }

            // --- Kumpulkan semua flight yang akan dikunci (Rute 1 + Rute 2) ---
            $flightIds = [$validated['flight_id']];
            if ($isTwoLeg && !empty($returnFlightId)) {
                $flightIds[] = (int) $returnFlightId;
            }

            // Urutkan ID flight secara ascending sebelum lockForUpdate
            // untuk mencegah deadlock saat dua transaksi mengunci rute
            // bolak-balik secara bersamaan (mis. A→B dan B→A).
            $flightIds = array_unique($flightIds);
            sort($flightIds);

            $lockedFlights = [];
            foreach ($flightIds as $flightId) {
                $lockedFlights[$flightId] = Flight::where('id', $flightId)->lockForUpdate()->firstOrFail();
            }

            $outbound = $lockedFlights[$validated['flight_id']];
            $this->ensureFlightBookable($outbound);

            // Pengurangan kursi bersyarat (conditional decrement) pada penerbangan pergi.
            $decremented = Flight::where('id', $outbound->id)
                ->where('available_seats', '>=', $totalPassengers)
                ->decrement('available_seats', $totalPassengers);

            if (!$decremented) {
                throw ValidationException::withMessages([
                    'flight_id' => 'Kursi tidak cukup atau telah ditahan pembeli lain.',
                ]);
            }

            // --- Rute 2 (round_trip / multi_city) ---
            $returnFlight = null;
            if ($isTwoLeg) {
                $returnFlight = $lockedFlights[(int) $returnFlightId] ?? null;
                if (!$returnFlight) {
                    throw ValidationException::withMessages([
                        'return_flight_id' => 'Penerbangan Rute 2 tidak ditemukan.',
                    ]);
                }
                $this->ensureFlightBookable($returnFlight);

                if ($tripType === 'round_trip') {
                    $this->ensureReturnPairing($outbound, $returnFlight);
                } else {
                    $this->ensureMultiCityPairing($outbound, $returnFlight);
                }

                $decrementedReturn = Flight::where('id', $returnFlight->id)
                    ->where('available_seats', '>=', $totalPassengers)
                    ->decrement('available_seats', $totalPassengers);

                if (!$decrementedReturn) {
                    throw ValidationException::withMessages([
                        'return_flight_id' => 'Kursi tidak cukup atau telah ditahan pembeli lain.',
                    ]);
                }
            }

            // --- Perhitungan harga berdasarkan konfigurasi add-on (P1-3/P1-4) ---
            $outboundTotal = $outbound->price * $totalPassengers;
            $returnTotal = $returnFlight ? ($returnFlight->price * $totalPassengers) : 0;
            $multiplier = $isTwoLeg ? (int) config('booking.round_trip_multiplier', 2) : 1;

            $insuranceUnit = (int) config('booking.addons.insurance.price', 75000);
            $baggageUnit = (int) config('booking.addons.baggage.price', 150000);
            $insurancePrice = $validated['insurance'] ? ($insuranceUnit * $totalPassengers * $multiplier) : 0;
            $baggagePrice = $validated['baggage'] ? ($baggageUnit * $totalPassengers * $multiplier) : 0;

            $adminFee = (int) config('booking.fees.admin_fee', 0);
            $tax = (int) config('booking.fees.tax', 0);

            $grandTotal = $outboundTotal + $returnTotal + $insurancePrice + $baggagePrice + $adminFee + $tax;

            $bookingCode = 'EAS-' . Carbon::now()->format('Ymd') . '-' . strtoupper(Str::random(4));

            $booking = Booking::create([
                'user_id'          => $user->id,
                'booking_code'     => $bookingCode,
                'contact_name'     => $validated['contact_name'],
                'contact_email'    => $validated['contact_email'],
                'contact_phone'    => $validated['contact_phone'],
                'trip_type'        => $tripType,
                'total_passengers' => $totalPassengers,
                'flight_id'        => $outbound->id,
                'return_flight_id' => $returnFlight?->id,
                'insurance_price'  => $insurancePrice,
                'baggage_price'    => $baggagePrice,
                'total_price'      => $grandTotal,
                'payment_status'   => OrderStatusTransitionService::PAYMENT_PENDING,
                'order_status'     => OrderStatusTransitionService::FULFILLMENT_AWAITING_TICKET,
                'snapshot'         => $this->buildSnapshot($outbound, $returnFlight, $tripType, $totalPassengers, $multiplier, $insuranceUnit, $baggageUnit, $insurancePrice, $baggagePrice, $adminFee, $tax, $grandTotal),
                'snapshot_at'      => now(),
            ]);

            // Tahan kursi dengan batas waktu kedaluwarsa (hold) pada SETIAP kaki
            // penerbangan (pergi dan pulang). Dikonfirmasi saat pembayaran lunas,
            // atau dilepas saat gagal/dibatalkan/kedaluwarsa.
            $this->createSeatHold($booking, $outbound->id, $totalPassengers);

            if ($returnFlight) {
                $this->createSeatHold($booking, $returnFlight->id, $totalPassengers);
            }

            foreach ($validated['passengers'] as $index => $passengerData) {
                Passenger::create([
                    'booking_id'      => $booking->id,
                    'type'            => $passengerData['type'] ?? 'adult',
                    'full_name'       => $passengerData['full_name'],
                    'ktp_number'      => $passengerData['ktp_number'],
                    'passport_number' => $passengerData['passport_number'],
                    'ktp_path'        => $passengerData['ktp_path'] ?? null,
                    'passport_path'   => $passengerData['passport_path'] ?? null,
                    'dob'             => $passengerData['dob'],
                    'nationality'     => $passengerData['nationality'],
                    'phone_emergency' => $passengerData['phone_emergency'] ?? null,
                ]);
            }

            return $booking->load(['flight.airline', 'flight.departureAirport', 'flight.arrivalAirport', 'passengers']);
        });
    }

    /**
     * Buat record SeatHold untuk satu kaki penerbangan.
     */
    protected function createSeatHold(Booking $booking, int $flightId, int $seatsHeld): void
    {
        SeatHold::create([
            'flight_id'     => $flightId,
            'booking_id'    => $booking->id,
            'seats_held'    => $seatsHeld,
            'status'        => SeatHold::STATUS_HELD,
            'expires_at'    => now()->addMinutes(config('booking.seat_hold_minutes', 30)),
        ]);
    }

    /**
     * Pastikan flight tersedia, belum berangkat, dan aktif untuk dipesan.
     */
    protected function ensureFlightBookable(Flight $flight): void
    {
        if (!$flight->is_available) {
            throw ValidationException::withMessages([
                'flight_id' => 'Penerbangan tidak lagi tersedia untuk dipesan.',
            ]);
        }

        if ($flight->departure_time <= now()) {
            throw ValidationException::withMessages([
                'flight_id' => 'Penerbangan sudah berangkat dan tidak dapat dipesan lagi.',
            ]);
        }
    }

    /**
     * Pastikan penerbangan kepulangan membentuk pasangan rute yang masuk akal
     * dengan penerbangan keberangkatan dan tanggalnya valid.
     */
    protected function ensureReturnPairing(Flight $outbound, Flight $return): void
    {
        $routeSensible = $return->departure_airport_id === $outbound->arrival_airport_id
            && $return->arrival_airport_id === $outbound->departure_airport_id;

        if (!$routeSensible) {
            throw ValidationException::withMessages([
                'return_flight_id' => 'Penerbangan pulang harus berupa rute sebaliknya dari penerbangan keberangkatan.',
            ]);
        }

        if ($return->departure_time < $outbound->departure_time) {
            throw ValidationException::withMessages([
                'return_flight_id' => 'Jadwal kepulangan tidak boleh lebih awal dari jadwal keberangkatan.',
            ]);
        }
    }

    /**
     * Pastikan Rute 2 (multi_city) berangkat setelah Rute 1 tiba.
     * Berbeda dengan round_trip, multi_city tidak mewajibkan pembalikan
     * bandara asal/tujuan sehingga rute lanjutan maupun open-jaw valid.
     */
    protected function ensureMultiCityPairing(Flight $leg1, Flight $leg2): void
    {
        $leg1Arrival = $leg1->arrival_time ?? $leg1->departure_time;

        if ($leg2->departure_time < $leg1Arrival) {
            throw ValidationException::withMessages([
                'return_flight_id' => 'Jadwal Rute 2 tidak boleh berangkat sebelum Rute 1 tiba.',
            ]);
        }
    }

    /**
     * Bangun snapshot immutable yang melacak harga, rute, maskapai, jadwal,
     * dan breakdown biaya (asuransi, bagasi, admin, pajak, kelipatan
     * round-trip) agar konsisten antara review, gateway, email, dan admin.
     */
    protected function buildSnapshot(
        Flight $outbound,
        ?Flight $return,
        string $tripType,
        int $totalPassengers,
        int $roundTripMultiplier,
        int $insuranceUnit,
        int $baggageUnit,
        int $insurancePrice,
        int $baggagePrice,
        int $adminFee,
        int $tax,
        int $grandTotal
    ): array {
        $subtotal = ($outbound->price * $totalPassengers) + ($return ? ($return->price * $totalPassengers) : 0);

        $snapshot = [
            'currency' => config('booking.currency', 'IDR'),
            'trip_type' => $tripType,
            'round_trip_multiplier' => $roundTripMultiplier,
            'total_passengers' => $totalPassengers,
            // Biaya dasar per kaki penerbangan (base fare) diambil pada saat
            // booking dibuat dan tidak berubah meski data flight nanti berubah.
            'outbound' => array_merge($this->flightSnapshot($outbound), [
                'base_fare' => $outbound->price,
                'subtotal' => $outbound->price * $totalPassengers,
            ]),
            'insurance_price' => $insurancePrice,
            'baggage_price' => $baggagePrice,
            'admin_fee' => $adminFee,
            'tax' => $tax,
            'total_price' => $grandTotal,
            'captured_at' => now()->toISOString(),
            // Breakdown terstruktur untuk konsistensi review/gateway/email/admin.
            'breakdown' => [
                'legs' => [
                    'outbound' => [
                        'base_fare' => $outbound->price,
                        'subtotal' => $outbound->price * $totalPassengers,
                    ],
                    'return' => $return ? [
                        'base_fare' => $return->price,
                        'subtotal' => $return->price * $totalPassengers,
                    ] : null,
                ],
                'addons' => [
                    'insurance' => [
                        'unit_price' => $insuranceUnit,
                        'total' => $insurancePrice,
                        'enabled' => $insurancePrice > 0,
                    ],
                    'baggage' => [
                        'unit_price' => $baggageUnit,
                        'total' => $baggagePrice,
                        'enabled' => $baggagePrice > 0,
                    ],
                ],
                'fees' => [
                    'admin_fee' => $adminFee,
                    'tax' => $tax,
                ],
                'totals' => [
                    'subtotal' => $subtotal,
                    'insurance_price' => $insurancePrice,
                    'baggage_price' => $baggagePrice,
                    'admin_fee' => $adminFee,
                    'tax' => $tax,
                    'grand_total' => $grandTotal,
                ],
            ],
        ];

        if ($return) {
            $snapshot['return'] = $this->flightSnapshot($return);
        }

        return $snapshot;
    }

    protected function flightSnapshot(Flight $flight): array
    {
        return [
            'flight_id' => $flight->id,
            'flight_number' => $flight->flight_number,
            'airplane_name' => $flight->airplane_name,
            'class' => $flight->class,
            'price' => $flight->price,
            'airline_id' => $flight->airline_id,
            'airline_name' => optional($flight->airline)->name,
            'airline_iata_code' => optional($flight->airline)->iata_code,
            'departure_airport_id' => $flight->departure_airport_id,
            'departure_airport' => optional($flight->departureAirport)->only(['iata_code', 'city_name', 'airport_name', 'country']),
            'arrival_airport_id' => $flight->arrival_airport_id,
            'arrival_airport' => optional($flight->arrivalAirport)->only(['iata_code', 'city_name', 'airport_name', 'country']),
            'departure_time' => $flight->departure_time ? \Carbon\Carbon::parse($flight->departure_time)->toISOString() : null,
            'arrival_time' => $flight->arrival_time ? \Carbon\Carbon::parse($flight->arrival_time)->toISOString() : null,
        ];
    }
}
