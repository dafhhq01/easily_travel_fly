<?php

use App\Models\Airline;
use App\Models\Airport;
use App\Models\Booking;
use App\Models\Flight;
use App\Models\OrderStatusLog;
use App\Models\Passenger;
use App\Models\SeatHold;
use App\Models\User;
use App\Services\OrderStatusTransitionService;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Str;
use Illuminate\Http\UploadedFile;

uses(Tests\TestCase::class)->in('Feature');

/**
 * Helper: buat flight yang aktif dengan kursi tersedia.
 */
function makeFlight(array $overrides = []): Flight
{
    $airline = Airline::factory()->create(['status' => 'active', 'is_active' => true]);
    $departure = Airport::firstOrCreate(
        ['iata_code' => 'CGK'],
        ['city_name' => 'Jakarta', 'airport_name' => 'Soekarno-Hatta', 'country' => 'Indonesia', 'status' => 'active']
    );
    $arrival = Airport::firstOrCreate(
        ['iata_code' => 'DPS'],
        ['city_name' => 'Denpasar', 'airport_name' => 'Ngurah Rai', 'country' => 'Indonesia', 'status' => 'active']
    );

    return Flight::factory()->create(array_merge([
        'airline_id' => $airline->id,
        'departure_airport_id' => $departure->id,
        'arrival_airport_id' => $arrival->id,
        'departure_time' => now()->addDays(2),
        'arrival_time' => now()->addDays(2)->addHours(2),
        'class' => 'Ekonomi',
        'price' => 1000000,
        'available_seats' => 10,
        'is_available' => true,
        'status' => 'active',
    ], $overrides));
}

/**
 * Helper: payload booking minimal yang valid.
 */
function validBookingPayload(array $overrides = []): array
{
    return array_merge([
        'trip_type' => 'one_way',
        'insurance' => 0,
        'baggage' => 0,
        'contact_name' => 'Pembeli Uji',
        'contact_email' => 'pembeli@uji.test',
        'contact_phone' => '08123456789',
        'terms_agreement' => true,
        'total_passengers' => 1,
        'passengers' => [
            [
                'type' => 'adult',
                'full_name' => 'Penumpang Uji',
                'ktp_number' => '1234567890123456',
                'passport_number' => 'A1234567',
                'dob' => '1990-01-01',
                'nationality' => 'Indonesia',
                'ktp_file' => UploadedFile::fake()->image('ktp.jpg'),
                'passport_file' => UploadedFile::fake()->image('passport.jpg'),
            ],
        ],
    ], $overrides);
}

/* -------------------------------------------------------------------------- */
/* P0-1: Endpoint /clear-cache tidak boleh tersedia                           */
/* -------------------------------------------------------------------------- */

test('P0-1: endpoint GET /clear-cache menghapus akses publik (404)', function () {
    $response = $this->get('/clear-cache');

    $response->assertStatus(404);
});

/* -------------------------------------------------------------------------- */
/* P0-2: Dokumen identitas & e-tiket di private storage dengan otorisasi     */
/* -------------------------------------------------------------------------- */

test('P0-2: pemilik booking dapat mengunduh dokumen identitasnya (200)', function () {
    Storage::fake('private');

    $user = User::factory()->create(['role' => 'buyer']);
    $flight = makeFlight();
    $booking = Booking::factory()->create([
        'user_id' => $user->id,
        'flight_id' => $flight->id,
    ]);

    $passenger = Passenger::factory()->create([
        'booking_id' => $booking->id,
        'ktp_path' => 'documents/ktp/ktp_abc123.jpg',
    ]);

    Storage::disk('private')->put('documents/ktp/ktp_abc123.jpg', 'dummy-ktp-content');

    $response = $this->actingAs($user)
        ->get(route('documents.download', ['type' => 'ktp', 'id' => $passenger->id]));

    $response->assertStatus(200);
});

test('P0-2: user lain tidak dapat mengunduh dokumen identitas milik orang lain (403)', function () {
    Storage::fake('private');

    $owner = User::factory()->create(['role' => 'buyer']);
    $attacker = User::factory()->create(['role' => 'buyer']);
    $flight = makeFlight();
    $booking = Booking::factory()->create(['user_id' => $owner->id, 'flight_id' => $flight->id]);

    $passenger = Passenger::factory()->create([
        'booking_id' => $booking->id,
        'ktp_path' => 'documents/ktp/ktp_def456.jpg',
    ]);

    Storage::disk('private')->put('documents/ktp/ktp_def456.jpg', 'dummy-ktp-content');

    $response = $this->actingAs($attacker)
        ->get(route('documents.download', ['type' => 'ktp', 'id' => $passenger->id]));

    $response->assertStatus(403);
});

test('P0-2: admin dapat mengunduh dokumen identitas siapa pun (200)', function () {
    Storage::fake('private');

    $admin = User::factory()->create(['role' => 'admin']);
    $user = User::factory()->create(['role' => 'buyer']);
    $flight = makeFlight();
    $booking = Booking::factory()->create(['user_id' => $user->id, 'flight_id' => $flight->id]);

    $passenger = Passenger::factory()->create([
        'booking_id' => $booking->id,
        'ktp_path' => 'documents/ktp/ktp_admin.jpg',
    ]);

    Storage::disk('private')->put('documents/ktp/ktp_admin.jpg', 'dummy');

    $response = $this->actingAs($admin)
        ->get(route('documents.download', ['type' => 'ktp', 'id' => $passenger->id]));

    $response->assertStatus(200);
});

test('P0-2: e-tiket dapat diunduh oleh pemilik booking (200)', function () {
    Storage::fake('private');

    $user = User::factory()->create(['role' => 'buyer']);
    $flight = makeFlight();
    $booking = Booking::factory()->create([
        'user_id' => $user->id,
        'flight_id' => $flight->id,
        'ticket_file_path' => 'etickets/ticket_xyz.pdf',
    ]);

    Storage::disk('private')->put('etickets/ticket_xyz.pdf', 'dummy-pdf');

    $response = $this->actingAs($user)
        ->get(route('documents.download', ['type' => 'eticket', 'id' => $booking->id]));

    $response->assertStatus(200);
});

/* -------------------------------------------------------------------------- */
/* P0-3 & P0-4: Pemisahan status pembayaran vs fulfillment + webhook         */
/* -------------------------------------------------------------------------- */

test('P0-3: upload e-tiket oleh admin hanya mengubah fulfillment, BUKAN pembayaran', function () {
    $admin = User::factory()->create(['role' => 'admin']);
    $flight = makeFlight();
    $booking = Booking::factory()->create([
        'flight_id' => $flight->id,
        'payment_status' => OrderStatusTransitionService::PAYMENT_PENDING,
        'order_status' => OrderStatusTransitionService::FULFILLMENT_AWAITING_TICKET,
        'ticket_file_path' => null,
    ]);

    Storage::fake('private');

    $response = $this->actingAs($admin)
        ->post(route('admin.order.upload-ticket', $booking->id), [
            'ticket_file' => UploadedFile::fake()->create('ticket.pdf', 10),
        ]);

    $response->assertRedirect();
    $booking->refresh();

    // Fulfillment berubah, pembayaran TIDAK berubah
    expect($booking->order_status)->toBe(OrderStatusTransitionService::FULFILLMENT_TICKET_UPLOADED);
    expect($booking->payment_status)->toBe(OrderStatusTransitionService::PAYMENT_PENDING);
    expect($booking->ticket_file_path)->not()->toBeNull();

    // Audit log mencatat sumber admin dan provider_event_id null
    expect(OrderStatusLog::where('booking_id', $booking->id)
        ->where('to_status', OrderStatusTransitionService::FULFILLMENT_TICKET_UPLOADED)
        ->where('source', 'admin')
        ->exists())->toBeTrue();
});

test('P0-3: admin hanya bisa mengubah order_status ke transisi fulfillment yang sah', function () {
    $admin = User::factory()->create(['role' => 'admin']);
    $flight = makeFlight();
    $booking = Booking::factory()->create([
        'flight_id' => $flight->id,
        'payment_status' => OrderStatusTransitionService::PAYMENT_PENDING,
        'order_status' => OrderStatusTransitionService::FULFILLMENT_AWAITING_TICKET,
    ]);

    // Transisi ke 'paid' (status pembayaran) melalui form admin harus ditolak
    $response = $this->actingAs($admin)
        ->post(route('admin.order.update', $booking->id), [
            'order_status' => 'paid',
            'admin_notes' => 'coba paksa pembayaran',
        ]);

    $response->assertSessionHasErrors('order_status');
    $booking->refresh();
    expect($booking->order_status)->toBe(OrderStatusTransitionService::FULFILLMENT_AWAITING_TICKET);
});

test('P0-4: webhook DOKU duplikat (replay) hanya diproses sekali', function () {
    config(['services.doku.client_id' => 'test-client', 'services.doku.secret_key' => 'secret']);

    $flight = makeFlight();
    $booking = Booking::factory()->create([
        'flight_id' => $flight->id,
        'payment_status' => OrderStatusTransitionService::PAYMENT_PENDING,
        'order_status' => OrderStatusTransitionService::FULFILLMENT_AWAITING_TICKET,
        'midtrans_snap_token' => 'https://example.com/payment',
    ]);
    $booking->update(['midtrans_order_id' => $booking->booking_code]);

    $rawBody = json_encode([
        'order' => ['invoice_number' => $booking->booking_code],
        'transaction' => ['status' => 'SUCCESS'],
    ]);
    $requestId = 'req-' . Str::uuid();
    $requestTimestamp = now()->toISOString();
    $requestTarget = '/doku/webhook';
    $digest = base64_encode(hash('sha256', $rawBody, true));
    $signature = 'HMACSHA256=' . base64_encode(hash_hmac('sha256', implode("\n", [
        'Client-Id:test-client',
        'Request-Id:' . $requestId,
        'Request-Timestamp:' . $requestTimestamp,
        'Request-Target:' . $requestTarget,
        'Digest:' . $digest,
    ]), 'secret', true));

    $server = [
        'CONTENT_TYPE' => 'application/json',
        'HTTP_CLIENT_ID' => 'test-client',
        'HTTP_REQUEST_ID' => $requestId,
        'HTTP_REQUEST_TIMESTAMP' => $requestTimestamp,
        'HTTP_SIGNATURE' => $signature,
    ];

    // Kirim dua kali dengan Request-Id yang sama
    $this->call('POST', '/doku/webhook', [], [], [], $server, $rawBody)->assertStatus(200);
    $this->call('POST', '/doku/webhook', [], [], [], $server, $rawBody)->assertStatus(200);

    $booking->refresh();
    expect($booking->payment_status)->toBe(OrderStatusTransitionService::PAYMENT_PAID);

    // Event hanya tercatat sekali di provider_events (deduplikasi replay)
    expect(\App\Models\ProviderEvent::where('provider', 'doku')
        ->where('event_id', $requestId)->count())->toBe(1);
});

test('P0-4: webhook DOKU dengan timestamp tua ditolak (401)', function () {
    config(['services.doku.client_id' => 'test-client', 'services.doku.secret_key' => 'secret']);

    $flight = makeFlight();
    $booking = Booking::factory()->create([
        'flight_id' => $flight->id,
        'midtrans_snap_token' => 'https://example.com/payment',
    ]);

    $rawBody = json_encode([
        'order' => ['invoice_number' => $booking->booking_code],
        'transaction' => ['status' => 'SUCCESS'],
    ]);
    $requestTimestamp = now()->subMinutes(10)->toISOString(); // 10 menit yang lalu, melebihi toleransi 5 menit
    $requestTarget = '/doku/webhook';
    $digest = base64_encode(hash('sha256', $rawBody, true));
    $signature = 'HMACSHA256=' . base64_encode(hash_hmac('sha256', implode("\n", [
        'Client-Id:test-client',
        'Request-Id:req-old',
        'Request-Timestamp:' . $requestTimestamp,
        'Request-Target:' . $requestTarget,
        'Digest:' . $digest,
    ]), 'secret', true));

    $server = [
        'CONTENT_TYPE' => 'application/json',
        'HTTP_CLIENT_ID' => 'test-client',
        'HTTP_REQUEST_ID' => 'req-old',
        'HTTP_REQUEST_TIMESTAMP' => $requestTimestamp,
        'HTTP_SIGNATURE' => $signature,
    ];

    $this->call('POST', '/doku/webhook', [], [], [], $server, $rawBody)->assertStatus(401);
});

test('P0-4: status paid tidak diturunkan oleh event non-refund yang datang terlambat (monotonik)', function () {
    $transitionService = app(OrderStatusTransitionService::class);

    $flight = makeFlight();
    $booking = Booking::factory()->create([
        'flight_id' => $flight->id,
        'payment_status' => OrderStatusTransitionService::PAYMENT_PAID,
        'order_status' => OrderStatusTransitionService::FULFILLMENT_TICKET_UPLOADED,
        'paid_at' => now(),
    ]);

    // Event FAILED datang setelah sudah paid → tidak boleh menurunkan status
    $transitionService->transitionPayment(
        $booking,
        OrderStatusTransitionService::PAYMENT_FAILED,
        'webhook',
        'Event gagal datang terlambat',
        null,
        'webhook'
    );

    $booking->refresh();
    expect($booking->payment_status)->toBe(OrderStatusTransitionService::PAYMENT_PAID);
});

/* -------------------------------------------------------------------------- */
/* P0-5: Seat hold atomik dan kedaluwarsa                                    */
/* -------------------------------------------------------------------------- */

test('P0-5: hanya satu booking yang dapat menahan kursi terakhir (race condition)', function () {
    $flight = makeFlight(['available_seats' => 1]);
    $user1 = User::factory()->create(['role' => 'buyer']);
    $user2 = User::factory()->create(['role' => 'buyer']);

    $payload1 = validBookingPayload(['flight_id' => $flight->id]);
    $payload2 = validBookingPayload(['flight_id' => $flight->id]);

    // Booking pertama sukses, kursi terakhir ditahan
    $result1 = app(\App\Services\BookingService::class)->create($payload1, $user1);
    expect($result1)->toBeInstanceOf(Booking::class);
    expect($flight->refresh()->available_seats)->toBe(0);
    expect(SeatHold::where('flight_id', $flight->id)->active()->count())->toBe(1);

    // Booking kedua untuk kursi terakhir gagal (conditional decrement)
    try {
        app(\App\Services\BookingService::class)->create($payload2, $user2);
        $failed = false;
    } catch (\Illuminate\Validation\ValidationException $e) {
        $failed = true;
    }

    expect($failed)->toBeTrue();
    expect($flight->refresh()->available_seats)->toBe(0);
});

test('P0-5: hold dikonfirmasi saat pembayaran lunas', function () {
    $flight = makeFlight(['available_seats' => 5]);
    $user = User::factory()->create(['role' => 'buyer']);
    $payload = validBookingPayload([
        'flight_id' => $flight->id,
        'total_passengers' => 2,
        'passengers' => [
            validBookingPayload()['passengers'][0],
            array_merge(validBookingPayload()['passengers'][0], ['full_name' => 'Penumpang Kedua']),
        ],
    ]);

    $booking = app(\App\Services\BookingService::class)->create($payload, $user);

    $hold = SeatHold::where('booking_id', $booking->id)->first();
    expect($hold->status)->toBe(SeatHold::STATUS_HELD);

    // Konfirmasi hold (simulasi pembayaran lunas)
    $hold->confirm();
    expect($hold->refresh()->status)->toBe(SeatHold::STATUS_CONFIRMED);
});

test('P0-5: hold dilepas secara idempoten saat pembayaran gagal / dibatalkan', function () {
    $flight = makeFlight(['available_seats' => 5]);
    $user = User::factory()->create(['role' => 'buyer']);
    $payload = validBookingPayload([
        'flight_id' => $flight->id,
        'total_passengers' => 2,
        'passengers' => [
            validBookingPayload()['passengers'][0],
            array_merge(validBookingPayload()['passengers'][0], ['full_name' => 'Penumpang Kedua']),
        ],
    ]);

    $booking = app(\App\Services\BookingService::class)->create($payload, $user);
    $hold = SeatHold::where('booking_id', $booking->id)->first();

    expect($flight->refresh()->available_seats)->toBe(3); // 5 - 2

    // Lepasan pertama mengembalikan kursi
    $hold->release();
    expect($flight->refresh()->available_seats)->toBe(5);

    // Lepasan kedua (idempoten) tidak menambahkan kursi lagi
    $hold->release();
    expect($flight->refresh()->available_seats)->toBe(5);
    expect($hold->refresh()->status)->toBe(SeatHold::STATUS_RELEASED);
});

test('P0-5: hold yang kedaluwarsa dilepas dan mengembalikan kursi', function () {
    $flight = makeFlight(['available_seats' => 3]);
    $user = User::factory()->create(['role' => 'buyer']);
    $payload = validBookingPayload([
        'flight_id' => $flight->id,
        'total_passengers' => 3,
        'passengers' => [
            validBookingPayload()['passengers'][0],
            array_merge(validBookingPayload()['passengers'][0], ['full_name' => 'Penumpang Kedua']),
            array_merge(validBookingPayload()['passengers'][0], ['full_name' => 'Penumpang Ketiga']),
        ],
    ]);

    app(\App\Services\BookingService::class)->create($payload, $user);

    $hold = SeatHold::first();
    $hold->update(['expires_at' => now()->subMinute()]); // paksa kedaluwarsa

    $hold->expire();

    expect($flight->refresh()->available_seats)->toBe(3);
    expect($hold->refresh()->status)->toBe(SeatHold::STATUS_EXPIRED);
});

/* -------------------------------------------------------------------------- */
/* P0-6: Validasi domain booking & snapshot transaksi                         */
/* -------------------------------------------------------------------------- */

test('P0-6: total_passengers harus sama dengan jumlah record penumpang', function () {
    $flight = makeFlight();
    $user = User::factory()->create(['role' => 'buyer']);

    $payload = validBookingPayload([
        'flight_id' => $flight->id,
        'total_passengers' => 3, // tapi hanya 1 record penumpang
    ]);

    try {
        app(\App\Services\BookingService::class)->create($payload, $user);
        $failed = false;
    } catch (\Illuminate\Validation\ValidationException $e) {
        $failed = true;
    }

    expect($failed)->toBeTrue();
});

test('P0-6: type penumpang harus berupa enum adult/child/infant', function () {
    $flight = makeFlight();
    $user = User::factory()->create(['role' => 'buyer']);

    $payload = validBookingPayload([
        'flight_id' => $flight->id,
        'passengers' => [
            array_merge(validBookingPayload()['passengers'][0], ['type' => 'vip']),
        ],
    ]);

    try {
        app(\App\Services\BookingService::class)->create($payload, $user);
        $failed = false;
    } catch (\Illuminate\Validation\ValidationException $e) {
        $failed = true;
    }

    expect($failed)->toBeTrue();
});

test('P0-6: multi_city 2 rute valid membuat snapshot dan menahan kursi di kedua jadwal', function () {
    $cgk = Airport::where('iata_code', 'CGK')->first();
    $dps = Airport::where('iata_code', 'DPS')->first();
    $leg1 = makeFlight([
        'departure_airport_id' => $cgk->id,
        'arrival_airport_id' => $dps->id,
        'departure_time' => now()->addDays(2),
        'arrival_time' => now()->addDays(2)->addHours(2),
        'available_seats' => 10,
    ]);
    $leg2 = makeFlight([
        'departure_airport_id' => $dps->id,
        'arrival_airport_id' => $cgk->id,
        'departure_time' => now()->addDays(3),
        'arrival_time' => now()->addDays(3)->addHours(2),
        'available_seats' => 10,
    ]);
    $user = User::factory()->create(['role' => 'buyer']);

    $payload = validBookingPayload([
        'trip_type' => 'multi_city',
        'flight_id' => $leg1->id,
        'return_flight_id' => $leg2->id,
        'total_passengers' => 1,
    ]);

    $booking = app(\App\Services\BookingService::class)->create($payload, $user);

    expect($booking->trip_type)->toBe('multi_city');
    expect($booking->return_flight_id)->toBe($leg2->id);
    expect($booking->snapshot['trip_type'])->toBe('multi_city');
    expect($booking->snapshot['return']['flight_id'])->toBe($leg2->id);
    expect($booking->snapshot['breakdown']['legs']['return']['base_fare'])->toBe($leg2->price);
    expect($leg1->refresh()->available_seats)->toBe(9);
    expect($leg2->refresh()->available_seats)->toBe(9);
    expect(SeatHold::where('booking_id', $booking->id)->active()->count())->toBe(2);
});

test('P0-6: penerbangan yang sudah berangkat tidak dapat dipesan', function () {
    $flight = makeFlight(['departure_time' => now()->subHour()]);
    $user = User::factory()->create(['role' => 'buyer']);
    $payload = validBookingPayload(['flight_id' => $flight->id]);

    try {
        app(\App\Services\BookingService::class)->create($payload, $user);
        $failed = false;
    } catch (\Illuminate\Validation\ValidationException $e) {
        $failed = true;
    }

    expect($failed)->toBeTrue();
});

test('P0-6: pasangan rute pulang harus sebaliknya dan tanggal tidak lebih awal', function () {
    $outbound = makeFlight([
        'departure_airport_id' => Airport::where('iata_code', 'CGK')->first()->id,
        'arrival_airport_id' => Airport::where('iata_code', 'DPS')->first()->id,
    ]);
    $returnWrong = makeFlight([
        // RUTE SAMA (bukan sebaliknya)
        'departure_airport_id' => $outbound->departure_airport_id,
        'arrival_airport_id' => $outbound->arrival_airport_id,
    ]);

    $user = User::factory()->create(['role' => 'buyer']);
    $payload = validBookingPayload([
        'trip_type' => 'round_trip',
        'flight_id' => $outbound->id,
        'return_flight_id' => $returnWrong->id,
        'total_passengers' => 1,
    ]);

    try {
        app(\App\Services\BookingService::class)->create($payload, $user);
        $failed = false;
    } catch (\Illuminate\Validation\ValidationException $e) {
        $failed = true;
    }

    expect($failed)->toBeTrue();
});

test('P0-6: snapshot harga, rute, maskapai, jadwal tersimpan saat booking dibuat', function () {
    $flight = makeFlight(['price' => 1200000]);
    $user = User::factory()->create(['role' => 'buyer']);
    $payload = validBookingPayload([
        'flight_id' => $flight->id,
        'total_passengers' => 2,
        'passengers' => [
            validBookingPayload()['passengers'][0],
            array_merge(validBookingPayload()['passengers'][0], ['full_name' => 'Penumpang Uji Dua']),
        ],
    ]);

    $booking = app(\App\Services\BookingService::class)->create($payload, $user);

    expect($booking->snapshot)->not()->toBeNull();
    expect($booking->snapshot['outbound']['flight_number'])->toBe($flight->flight_number);
    expect($booking->snapshot['outbound']['price'])->toBe(1200000);
    expect($booking->snapshot['outbound']['airline_name'])->toBe($flight->airline->name);
    expect($booking->snapshot['total_price'])->toBe(2400000);
    expect($booking->snapshot_at)->not()->toBeNull();
});

test('P0-6: checkout GET memastikan total_passengers minimal 1', function () {
    $flight = makeFlight();
    $user = User::factory()->create(['role' => 'buyer']);

    $response = $this->actingAs($user)
        ->get(route('checkout.form', [
            'flight_id' => $flight->id,
            'total_passengers' => 0,
            'trip_type' => 'one_way',
        ]));

    $response->assertStatus(200);
    expect((int) ($response->viewData('totalPassengers') ?? 1))->toBeGreaterThanOrEqual(1);
});

/* -------------------------------------------------------------------------- */
/* P0-7: Penghapusan master data terbatas (restrict / archive)               */
/* -------------------------------------------------------------------------- */

test('P0-7: tidak dapat menghapus maskapai yang masih memiliki penerbangan', function () {
    $admin = User::factory()->create(['role' => 'admin']);
    $airline = Airline::factory()->create(['status' => 'active']);
    makeFlight(['airline_id' => $airline->id]);

    $response = $this->actingAs($admin)
        ->delete(route('admin.airlines.destroy', $airline->id));

    $response->assertSessionHasErrors();
    expect(Airline::find($airline->id))->not()->toBeNull();
});

test('P0-7: tidak dapat menghapus bandara yang masih digunakan penerbangan', function () {
    $admin = User::factory()->create(['role' => 'admin']);
    $airport = Airport::factory()->create(['iata_code' => 'XYZ', 'status' => 'active']);
    makeFlight(['departure_airport_id' => $airport->id]);

    $response = $this->actingAs($admin)
        ->delete(route('admin.airports.destroy', $airport->id));

    $response->assertSessionHasErrors();
    expect(Airport::find($airport->id))->not()->toBeNull();
});

test('P0-7: tidak dapat menghapus flight yang sudah memiliki booking', function () {
    $admin = User::factory()->create(['role' => 'admin']);
    $flight = makeFlight();
    $user = User::factory()->create(['role' => 'buyer']);
    Booking::factory()->create(['user_id' => $user->id, 'flight_id' => $flight->id]);

    $response = $this->actingAs($admin)
        ->delete(route('admin.flights.destroy', $flight->id));

    $response->assertSessionHasErrors();
    expect(Flight::find($flight->id))->not()->toBeNull();
});

test('P0-7: data nonaktif/arsip dikecualikan dari pencarian penerbangan pelanggan', function () {
    $activeFlight = makeFlight(['status' => 'active']);
    $inactiveFlight = makeFlight(['status' => 'inactive']);
    $archivedFlight = makeFlight(['status' => 'archived']);

    $results = Flight::active()->get();

    expect($results->contains('id', $activeFlight->id))->toBeTrue();
    expect($results->contains('id', $inactiveFlight->id))->toBeFalse();
    expect($results->contains('id', $archivedFlight->id))->toBeFalse();
});

/* -------------------------------------------------------------------------- */
/* P0-8: Perlindungan flight yang sudah memiliki booking dari mutasi         */
/* -------------------------------------------------------------------------- */

test('P0-8: tidak dapat mengubah atribut perjalanan flight yang sudah memiliki booking', function () {
    $admin = User::factory()->create(['role' => 'admin']);
    $flight = makeFlight(['class' => 'Ekonomi', 'departure_time' => now()->addDays(2)]);
    $user = User::factory()->create(['role' => 'buyer']);
    Booking::factory()->create(['user_id' => $user->id, 'flight_id' => $flight->id]);

    $response = $this->actingAs($admin)
        ->put(route('admin.flights.update', $flight->id), array_merge($flight->toArray(), [
            'class' => 'Bisnis', // mencoba mengubah kelas
            'departure_time' => now()->addDays(5)->format('Y-m-d H:i:s'),
        ]));

    $response->assertSessionHasErrors();
    $flight->refresh();
    expect($flight->class)->toBe('Ekonomi');
});

test('P0-8: tidak dapat menurunkan kapasitas flight di bawah jumlah terpesan', function () {
    $admin = User::factory()->create(['role' => 'admin']);
    $flight = makeFlight(['available_seats' => 10]);
    $user = User::factory()->create(['role' => 'buyer']);
    Booking::factory()->create(['user_id' => $user->id, 'flight_id' => $flight->id, 'total_passengers' => 6]);

    $response = $this->actingAs($admin)
        ->put(route('admin.flights.update', $flight->id), array_merge($flight->toArray(), [
            'available_seats' => 3, // di bawah 6 yang terpesan
        ]));

    $response->assertSessionHasErrors('available_seats');
    $flight->refresh();
    expect($flight->available_seats)->toBe(10);
});

test('P0-8: flight tanpa booking masih dapat diubah atribut perjalanannya', function () {
    $admin = User::factory()->create(['role' => 'admin']);
    $flight = makeFlight(['class' => 'Ekonomi']);

    $response = $this->actingAs($admin)
        ->put(route('admin.flights.update', $flight->id), array_merge($flight->toArray(), [
            'class' => 'Bisnis',
        ]));

    $response->assertRedirect();
    $flight->refresh();
    expect($flight->class)->toBe('Bisnis');
});

/* -------------------------------------------------------------------------- */
/* P0-5 (lanjutan): Round-trip seat hold & scheduled expiry release          */
/* -------------------------------------------------------------------------- */

test('P0-5: booking round_trip mengurangi available_seats di kedua penerbangan', function () {
    $cgk = Airport::where('iata_code', 'CGK')->first();
    $dps = Airport::where('iata_code', 'DPS')->first();
    $outbound = makeFlight([
        'departure_airport_id' => $cgk->id,
        'arrival_airport_id' => $dps->id,
        'available_seats' => 10,
    ]);
    $return = makeFlight([
        'departure_airport_id' => $dps->id,
        'arrival_airport_id' => $cgk->id,
        'available_seats' => 10,
    ]);
    $user = User::factory()->create(['role' => 'buyer']);

    $payload = validBookingPayload([
        'trip_type' => 'round_trip',
        'flight_id' => $outbound->id,
        'return_flight_id' => $return->id,
        'total_passengers' => 3,
        'passengers' => [
            validBookingPayload()['passengers'][0],
            array_merge(validBookingPayload()['passengers'][0], ['full_name' => 'Penumpang Kedua']),
            array_merge(validBookingPayload()['passengers'][0], ['full_name' => 'Penumpang Ketiga']),
        ],
    ]);

    $booking = app(\App\Services\BookingService::class)->create($payload, $user);

    // Kedua kaki penerbangan harus berkurang kursinya
    expect($outbound->refresh()->available_seats)->toBe(7); // 10 - 3
    expect($return->refresh()->available_seats)->toBe(7);   // 10 - 3

    // Harus ada 2 record SeatHold (outbound + return)
    expect(SeatHold::where('booking_id', $booking->id)->active()->count())->toBe(2);

    // Release semua hold → kursi kembali ke keduanya
    SeatHold::releaseAll($booking);
    expect($outbound->refresh()->available_seats)->toBe(10);
    expect($return->refresh()->available_seats)->toBe(10);

    // Release lagi tetap idempoten (tidak menjadi 13)
    SeatHold::releaseAll($booking);
    expect($outbound->refresh()->available_seats)->toBe(10);
    expect($return->refresh()->available_seats)->toBe(10);
});

test('P0-5: expired round-trip seat holds are released by expire()', function () {
    $cgk = Airport::where('iata_code', 'CGK')->first();
    $dps = Airport::where('iata_code', 'DPS')->first();
    $outbound = makeFlight([
        'departure_airport_id' => $cgk->id,
        'arrival_airport_id' => $dps->id,
        'available_seats' => 5,
    ]);
    $return = makeFlight([
        'departure_airport_id' => $dps->id,
        'arrival_airport_id' => $cgk->id,
        'available_seats' => 5,
    ]);
    $user = User::factory()->create(['role' => 'buyer']);

    $payload = validBookingPayload([
        'trip_type' => 'round_trip',
        'flight_id' => $outbound->id,
        'return_flight_id' => $return->id,
        'total_passengers' => 2,
        'passengers' => [
            validBookingPayload()['passengers'][0],
            array_merge(validBookingPayload()['passengers'][0], ['full_name' => 'Penumpang Kedua']),
        ],
    ]);

    $booking = app(\App\Services\BookingService::class)->create($payload, $user);

    // Paksa kedua hold kedaluwarsa
    SeatHold::where('booking_id', $booking->id)
        ->update(['expires_at' => now()->subMinute()]);

    SeatHold::where('booking_id', $booking->id)->active()->each(fn ($h) => $h->expire());

    expect($outbound->refresh()->available_seats)->toBe(5);
    expect($return->refresh()->available_seats)->toBe(5);

    // Semua hold harus expired, tidak ada yang held
    expect(SeatHold::where('booking_id', $booking->id)->where('status', SeatHold::STATUS_HELD)->count())->toBe(0);
    expect(SeatHold::where('booking_id', $booking->id)->where('status', SeatHold::STATUS_EXPIRED)->count())->toBe(2);
});

test('P0-5: command inventory:release-expired releases expired holds and returns seats', function () {
    $flight = makeFlight(['available_seats' => 4]);
    $user = User::factory()->create(['role' => 'buyer']);

    $payload = validBookingPayload([
        'flight_id' => $flight->id,
        'total_passengers' => 2,
        'passengers' => [
            validBookingPayload()['passengers'][0],
            array_merge(validBookingPayload()['passengers'][0], ['full_name' => 'Penumpang Kedua']),
        ],
    ]);

    $booking = app(\App\Services\BookingService::class)->create($payload, $user);

    // Paksa hold kedaluwarsa
    SeatHold::where('booking_id', $booking->id)
        ->update(['expires_at' => now()->subMinute()]);

    expect($flight->refresh()->available_seats)->toBe(2); // 4 - 2

    // Jalankan command pertama kali
    $this->artisan('inventory:release-expired')
        ->expectsOutput('Released 1 expired seat hold(s).')
        ->assertExitCode(0);

    expect($flight->refresh()->available_seats)->toBe(4); // kembali ke 4

    // Jalankan command kedua kali → idempoten, tidak ada hold yang expired lagi
    $this->artisan('inventory:release-expired')
        ->expectsOutput('Released 0 expired seat hold(s).')
        ->assertExitCode(0);

    expect($flight->refresh()->available_seats)->toBe(4); // tetap 4
});

test('P0-6: GET /checkout dengan multi_city 2 rute valid menampilkan Rute 1 & Rute 2 (200)', function () {
    $leg1 = makeFlight();
    $dps = Airport::where('iata_code', 'DPS')->first();
    $cgk = Airport::where('iata_code', 'CGK')->first();
    $leg2 = makeFlight([
        'departure_airport_id' => $dps->id,
        'arrival_airport_id' => $cgk->id,
        'departure_time' => now()->addDays(3),
        'arrival_time' => now()->addDays(3)->addHours(2),
    ]);
    $user = User::factory()->create(['role' => 'buyer']);

    $response = $this->actingAs($user)
        ->get(route('checkout.form', [
            'flight_id' => $leg1->id,
            'return_flight_id' => $leg2->id,
            'total_passengers' => 1,
            'trip_type' => 'multi_city',
        ]));

    $response->assertStatus(200);
    $content = $response->getContent();
    expect($content)->toContain('Rute 1 (Keberangkatan)');
    expect($content)->toContain('Rute 2 (Lanjutan)');
});

test('P0-5: race condition on last seat (one-way) - available_seats never negative', function () {
    $flight = makeFlight(['available_seats' => 1]);
    $user1 = User::factory()->create(['role' => 'buyer']);
    $user2 = User::factory()->create(['role' => 'buyer']);

    $payload1 = validBookingPayload(['flight_id' => $flight->id]);
    $payload2 = validBookingPayload(['flight_id' => $flight->id]);

    $result1 = app(\App\Services\BookingService::class)->create($payload1, $user1);
    expect($result1)->toBeInstanceOf(Booking::class);

    try {
        app(\App\Services\BookingService::class)->create($payload2, $user2);
        $failed = false;
    } catch (\Illuminate\Validation\ValidationException $e) {
        $failed = true;
    }

    expect($failed)->toBeTrue();
    expect($flight->refresh()->available_seats)->toBe(0);
    expect($flight->refresh()->available_seats)->not()->toBeLessThan(0);
});

test('P0-5: race condition on last seat (round-trip) - available_seats never negative on either leg', function () {
    $cgk = Airport::where('iata_code', 'CGK')->first();
    $dps = Airport::where('iata_code', 'DPS')->first();
    $outbound = makeFlight([
        'departure_airport_id' => $cgk->id,
        'arrival_airport_id' => $dps->id,
        'available_seats' => 1,
    ]);
    $return = makeFlight([
        'departure_airport_id' => $dps->id,
        'arrival_airport_id' => $cgk->id,
        'available_seats' => 1,
    ]);
    $user1 = User::factory()->create(['role' => 'buyer']);
    $user2 = User::factory()->create(['role' => 'buyer']);

    $payload1 = validBookingPayload([
        'trip_type' => 'round_trip',
        'flight_id' => $outbound->id,
        'return_flight_id' => $return->id,
        'total_passengers' => 1,
        'passengers' => [validBookingPayload()['passengers'][0]],
    ]);
    $payload2 = validBookingPayload([
        'trip_type' => 'round_trip',
        'flight_id' => $outbound->id,
        'return_flight_id' => $return->id,
        'total_passengers' => 1,
        'passengers' => [validBookingPayload()['passengers'][0]],
    ]);

    $result1 = app(\App\Services\BookingService::class)->create($payload1, $user1);
    expect($result1)->toBeInstanceOf(Booking::class);

    try {
        app(\App\Services\BookingService::class)->create($payload2, $user2);
        $failed = false;
    } catch (\Illuminate\Validation\ValidationException $e) {
        $failed = true;
    }

    expect($failed)->toBeTrue();
    expect($outbound->refresh()->available_seats)->toBe(0);
    expect($return->refresh()->available_seats)->toBe(0);
    expect($outbound->refresh()->available_seats)->not()->toBeLessThan(0);
    expect($return->refresh()->available_seats)->not()->toBeLessThan(0);
});
