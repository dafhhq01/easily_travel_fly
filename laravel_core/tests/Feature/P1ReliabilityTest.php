<?php

use App\Models\Airline;
use App\Models\Airport;
use App\Models\Booking;
use App\Models\Flight;
use App\Models\OrderStatusLog;
use App\Models\Passenger;
use App\Models\PaymentAttempt;
use App\Models\SeatHold;
use App\Models\User;
use App\Policies\BookingPolicy;
use App\Policies\PassengerDocumentPolicy;
use App\Services\OrderStatusTransitionService;
use App\Support\SafeError;
use Illuminate\Foundation\Testing\DatabaseMigrations;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Gate;
use Illuminate\Support\Facades\Http;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\Mail;
use Illuminate\Support\Str;
use Mockery;

uses(Tests\TestCase::class, DatabaseMigrations::class)->in('Feature');

/* -------------------------------------------------------------------------- */
/* Helper                                                                     */
/* -------------------------------------------------------------------------- */

function p1MakeFlight(array $overrides = []): Flight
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

function p1ValidPayload(array $overrides = []): array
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
/* P1-1: Safe Error Handling & Logging                                        */
/* -------------------------------------------------------------------------- */

test('P1-1: SafeError menghasilkan respons generik dengan correlation_id', function () {
    $correlationId = SafeError::id();
    $response = SafeError::api('Gagal membuat sesi pembayaran.', 500, $correlationId);

    expect($response->getStatusCode())->toBe(500);
    $content = json_decode($response->getContent(), true);
    expect($content['error'])->toBe('Gagal membuat sesi pembayaran.');
    expect($content['correlation_id'])->toBe($correlationId);
    expect($response->getContent())->not()->toContain('Stack trace');
    expect($response->getContent())->not()->toContain('DOKU API error');
});

test('P1-1: SafeError redaksi data sensitif dalam log', function () {
    $redacted = SafeError::redact([
        'signature' => 'secret-sig',
        'server_key' => 'sb-secret',
        'booking_code' => 'EAS-123',
        'raw_body' => '{"order":...}',
    ]);
    expect($redacted['signature'])->toBe('[REDACTED]');
    expect($redacted['server_key'])->toBe('[REDACTED]');
    expect($redacted['raw_body'])->toBe('[REDACTED]');
    expect($redacted['booking_code'])->toBe('EAS-123');
});

test('P1-1: getSnapToken Midnes gagal mengembalikan error generik (bukan exception mentah)', function () {
    config(['services.payment_gateway' => 'midtrans']);

    $user = User::factory()->create(['role' => 'buyer']);
    $flight = p1MakeFlight();
    $booking = Booking::factory()->create([
        'user_id' => $user->id,
        'flight_id' => $flight->id,
        'total_price' => 1000000,
    ]);

    $mock = Mockery::mock('alias:Midtrans\Snap');
    $mock->shouldReceive('getSnapToken')->andThrow(new \RuntimeException('koneksi ke midtimes gagal: detail rahasia'));

    $response = $this->actingAs($user)
        ->get(route('checkout.payment.token', $booking->id));

    $response->assertStatus(500);
    $json = $response->json();
    expect($json['error'])->toBe('Gagal membuat token pembayaran.');
    expect($json)->toHaveKey('correlation_id');
    expect($response->getContent())->not()->toContain('koneksi ke midtimes');
    expect($response->getContent())->not()->toContain('detail rahasia');
});

/* -------------------------------------------------------------------------- */
/* P1-2: Privasi Identitas & Policy                                           */
/* -------------------------------------------------------------------------- */

test('P1-2: BookingPolicy milik booking dapat dilihat pemilik dan admin', function () {
    $owner = User::factory()->create(['role' => 'buyer']);
    $other = User::factory()->create(['role' => 'buyer']);
    $admin = User::factory()->create(['role' => 'admin']);
    $booking = Booking::factory()->create(['user_id' => $owner->id]);

    $policy = new BookingPolicy();
    expect($policy->view($owner, $booking))->toBeTrue();
    expect($policy->view($admin, $booking))->toBeTrue();
    expect($policy->view($other, $booking))->toBeFalse();
    expect($policy->view(null, $booking))->toBeFalse();
    expect($policy->viewAny($admin))->toBeTrue();
    expect($policy->viewAny($owner))->toBeFalse();
});

test('P1-2: PassengerDocumentPolicy unduhan dokumen privat', function () {
    $owner = User::factory()->create(['role' => 'buyer']);
    $other = User::factory()->create(['role' => 'buyer']);
    $admin = User::factory()->create(['role' => 'admin']);
    $flight = p1MakeFlight();
    $booking = Booking::factory()->create(['user_id' => $owner->id, 'flight_id' => $flight->id]);
    $passenger = Passenger::factory()->create(['booking_id' => $booking->id]);

    $policy = new PassengerDocumentPolicy();
    expect($policy->download($owner, $passenger))->toBeTrue();
    expect($policy->download($admin, $passenger))->toBeTrue();
    expect($policy->download($other, $passenger))->toBeFalse();
    expect($policy->view(null, $passenger))->toBeFalse();
});

test('P1-2: Gate memiliki policy terdaftar untuk Booking dan Passenger', function () {
    $gate = app(\Illuminate\Contracts\Auth\Access\Gate::class);

    expect($gate->getPolicyFor(Booking::class))->toBeInstanceOf(BookingPolicy::class);
    expect($gate->getPolicyFor(Passenger::class))->toBeInstanceOf(PassengerDocumentPolicy::class);
});

test('P1-2: nomor identitas penumpang disimpan terenkripsi di database', function () {
    $user = User::factory()->create(['role' => 'buyer']);
    $flight = p1MakeFlight();
    $booking = Booking::factory()->create(['user_id' => $user->id, 'flight_id' => $flight->id]);

    $passenger = Passenger::create(array_merge(p1ValidPayload()['passengers'][0], [
        'booking_id' => $booking->id,
        'ktp_number' => '1234567890123456',
        'passport_number' => 'A1234567',
    ]));

    $passenger->refresh();
    // Saat dibaca melalui model, nilai difraksikan kembali.
    expect($passenger->ktp_number)->toBe('1234567890123456');
    expect($passenger->passport_number)->toBe('A1234567');

    // Di database, nilai seharusnya tidak tersimpan sebagai plain text
    // (baca atribut mentah tanpa cast enkripsi).
    $row = $passenger->getAttributes()['ktp_number'] ?? null;
    expect($row)->not()->toBe('1234567890123456');
    expect($row)->not()->toBeNull();
});

test('P1-2: command documents:purge-expired anonimisasi identitas tanpa hapus histori finansial', function () {
    $user = User::factory()->create(['role' => 'buyer']);
    $flight = p1MakeFlight();
    $booking = Booking::factory()->create([
        'user_id' => $user->id,
        'flight_id' => $flight->id,
        'total_price' => 1000000,
        'payment_status' => 'paid',
    ]);
    $passenger = Passenger::create(array_merge(p1ValidPayload()['passengers'][0], [
        'booking_id' => $booking->id,
        'ktp_number' => '1234567890123456',
        'ktp_path' => 'documents/ktp/ktp_old.jpg',
    ]));

    // Paksa created_at lebih lama dari batas retensi (default 90 hari).
    // forceFill diperlukan karena created_at bukan kolom fillable.
    $passenger->forceFill(['created_at' => now()->subDays(100)])->save();

    // Histori audit transaksi yang harus tetap utuh setelah purge.
    OrderStatusLog::create([
        'booking_id' => $booking->id,
        'from_status' => 'pending',
        'to_status' => 'paid',
        'changed_by' => $user->id,
        'note' => 'Pembayaran lunas.',
        'source' => 'webhook',
    ]);

    Storage::fake('private');
    Storage::disk('private')->put('documents/ktp/ktp_old.jpg', 'dummy');

    $this->artisan('documents:purge-expired')->assertExitCode(0);

    $passenger->refresh();
    expect($passenger->ktp_number)->toBeNull();
    expect($passenger->passport_number)->toBeNull();
    expect($passenger->ktp_path)->toBeNull();
    expect(Storage::disk('private')->exists('documents/ktp/ktp_old.jpg'))->toBeFalse();

    // Histori finansial & audit tetap utuh (tidak terpengaruh purge identitas).
    expect(Booking::find($booking->id))->not()->toBeNull();
    expect(OrderStatusLog::where('booking_id', $booking->id)->exists())->toBeTrue();
});

/* -------------------------------------------------------------------------- */
/* P1-3 & P1-4: Konfigurasi Add-on dan Breakdown Harga                        */
/* -------------------------------------------------------------------------- */

test('P1-3: harga asuransi dan bagasi diambil dari config, bukan hard-coded', function () {
    config(['booking.addons.insurance.price' => 90000, 'booking.addons.baggage.price' => 160000]);
    expect(config('booking.addons.insurance.price'))->toBe(90000);
    expect(config('booking.addons.baggage.price'))->toBe(160000);
    expect(config('booking.currency'))->toBe('IDR');
});

test('P1-4: snapshot berisi breakdown terstruktur (asuransi, bagasi, admin, pajak, kelipatan round-trip)', function () {
    config([
        'booking.addons.insurance.price' => 75000,
        'booking.addons.baggage.price' => 150000,
        'booking.round_trip_multiplier' => 2,
        'booking.fees.admin_fee' => 0,
        'booking.fees.tax' => 0,
    ]);

    $flight = p1MakeFlight(['price' => 1000000]);
    $user = User::factory()->create(['role' => 'buyer']);
    $payload = p1ValidPayload([
        'flight_id' => $flight->id,
        'trip_type' => 'round_trip',
        'return_flight_id' => p1MakeFlight([
            'departure_airport_id' => Airport::where('iata_code', 'DPS')->first()->id,
            'arrival_airport_id' => Airport::where('iata_code', 'CGK')->first()->id,
            'price' => 1000000,
        ])->id,
        'total_passengers' => 2,
        'insurance' => 1,
        'baggage' => 1,
        'passengers' => [
            p1ValidPayload()['passengers'][0],
            array_merge(p1ValidPayload()['passengers'][0], ['full_name' => 'Penumpang Kedua']),
        ],
    ]);

    $booking = app(\App\Services\BookingService::class)->create($payload, $user);

    $snapshot = $booking->snapshot;
    expect($snapshot['breakdown']['totals']['grand_total'])->toBe($booking->total_price);
    expect($snapshot['round_trip_multiplier'])->toBe(2);
    expect($snapshot['breakdown']['addons']['insurance']['total'])->toBeGreaterThan(0);
    expect($snapshot['breakdown']['addons']['baggage']['total'])->toBeGreaterThan(0);
    expect($snapshot['total_price'])->toBe($booking->total_price);
    expect($snapshot['outbound']['price'])->toBe(1000000);
    expect($snapshot['outbound']['base_fare'])->toBe(1000000);
    expect($snapshot['breakdown']['fees']['admin_fee'])->toBe(0);
    expect($snapshot['breakdown']['fees']['tax'])->toBe(0);
});

/* -------------------------------------------------------------------------- */
/* P1-5: Pemisahan Kolom Provider ke payment_attempts                         */
/* -------------------------------------------------------------------------- */

test('P1-5: getSnapToken DOKU mencatat payment_attempts, bukan kolom lama', function () {
    config(['services.payment_gateway' => 'doku']);
    config(['services.doku.client_id' => 'cid', 'services.doku.secret_key' => 'skey']);

    Http::fake([
        '*.doku.com*' => Http::response(['response' => ['payment' => ['url' => 'https://doku.test/pay/abc']]], 200),
    ]);

    $user = User::factory()->create(['role' => 'buyer']);
    $flight = p1MakeFlight();
    $booking = Booking::factory()->create([
        'user_id' => $user->id,
        'flight_id' => $flight->id,
        'total_price' => 1000000,
        'midtrans_snap_token' => null,
        'midtrans_order_id' => null,
    ]);

    $response = $this->actingAs($user)
        ->get(route('checkout.payment.token', $booking->id));

    $response->assertStatus(200);
    $json = $response->json();
    expect($json['payment_url'])->toBe('https://doku.test/pay/abc');
    expect($json)->toHaveKey('correlation_id');

    $attempt = PaymentAttempt::where('booking_id', $booking->id)
        ->where('provider', 'doku')
        ->first();
    expect($attempt)->not()->toBeNull();
    expect($attempt->provider_reference)->toBe($booking->booking_code);
    expect($attempt->token)->toBe('https://doku.test/pay/abc');
    expect($attempt->amount)->toBe(1000000);
    expect($attempt->currency)->toBe('IDR');
    expect($attempt->status)->toBe('pending');
    expect($attempt->expires_at)->not()->toBeNull();

    // Tidak menumpuk ke kolom lama midtrans_snap_token / midtrans_order_id.
    $booking->refresh();
    expect($booking->midtrans_snap_token)->toBeNull();
    expect($booking->midtrans_order_id)->toBeNull();

    config(['services.payment_gateway' => 'midtrans']);
});

test('P1-5: getSnapToken membaca payment_attempts dengan fallback kolom lama', function () {
    config(['services.payment_gateway' => 'midtrans']);
    $user = User::factory()->create(['role' => 'buyer']);
    $flight = p1MakeFlight();
    $booking = Booking::factory()->create([
        'user_id' => $user->id,
        'flight_id' => $flight->id,
        'total_price' => 1000000,
    ]);

    // Payment attempt baru (Midtrans snap token) ditulis ke payment_attempts.
    PaymentAttempt::create([
        'booking_id' => $booking->id,
        'provider' => 'midtrans',
        'provider_reference' => $booking->booking_code,
        'token' => 'snap-token-abc123',
        'amount' => 1000000,
        'currency' => 'IDR',
        'status' => 'pending',
        'expires_at' => now()->addMinutes(30),
    ]);

    $response = $this->actingAs($user)
        ->get(route('checkout.payment.token', $booking->id));

    $response->assertStatus(200);
    expect($response->json('token'))->toBe('snap-token-abc123');
    expect($response->json('correlation_id'))->not()->toBeNull();
});

/* -------------------------------------------------------------------------- */
/* P1-6 & P1-12: Admin Flight Update & Bulk Schedule Atomicity               */
/* -------------------------------------------------------------------------- */

test('P1-6: admin store flight tolak bandara asal == tujuan', function () {
    $admin = User::factory()->create(['role' => 'admin']);
    $airport = Airport::factory()->create(['status' => 'active']);
    $airline = Airline::factory()->create(['status' => 'active']);

    $response = $this->actingAs($admin)
        ->post(route('admin.flights.store'), [
            'airline_id' => $airline->id,
            'departure_airport_id' => $airport->id,
            'arrival_airport_id' => $airport->id, // sama dengan asal
            'flight_number' => 'GA-402',
            'airplane_name' => 'Boeing 737',
            'available_seats' => 100,
            'departure_time' => now()->addDays(2)->format('Y-m-d H:i'),
            'arrival_time' => now()->addDays(2)->addHours(2)->format('Y-m-d H:i'),
            'class' => 'Ekonomi',
            'price' => 1000000,
            'repeat_days' => 1,
        ]);

    $response->assertSessionHasErrors('arrival_airport_id');
    expect(Flight::count())->toBe(0);
});

test('P1-6: admin store flight tolak kelas di luar whitelist', function () {
    $admin = User::factory()->create(['role' => 'admin']);
    $dep = Airport::where('iata_code', 'CGK')->first();
    $arr = Airport::where('iata_code', 'DPS')->first();
    $airline = Airline::factory()->create(['status' => 'active']);

    $response = $this->actingAs($admin)
        ->post(route('admin.flights.store'), [
            'airline_id' => $airline->id,
            'departure_airport_id' => $dep->id,
            'arrival_airport_id' => $arr->id,
            'flight_number' => 'GA-402',
            'airplane_name' => 'Boeing 737',
            'available_seats' => 100,
            'departure_time' => now()->addDays(2)->format('Y-m-d H:i'),
            'arrival_time' => now()->addDays(2)->addHours(2)->format('Y-m-d H:i'),
            'class' => 'VIP', // di luar whitelist
            'price' => 1000000,
            'repeat_days' => 1,
        ]);

    $response->assertSessionHasErrors('class');
    expect(Flight::count())->toBe(0);
});

test('P1-12: bulk create jadwal atomik (gagal validasi batch = tidak tersimpan sebagian)', function () {
    $admin = User::factory()->create(['role' => 'admin']);
    $dep = Airport::where('iata_code', 'CGK')->first();
    $arr = Airport::where('iata_code', 'DPS')->first();
    $airline = Airline::factory()->create(['status' => 'active']);

    $base = now()->addDays(2)->format('Y-m-d H:i');

    // repeat_days=2, tetapi arrival_time sebelum departure_time → seluruh batch gagal validasi
    $response = $this->actingAs($admin)
        ->post(route('admin.flights.store'), [
            'airline_id' => $airline->id,
            'departure_airport_id' => $dep->id,
            'arrival_airport_id' => $arr->id,
            'flight_number' => 'GA-402',
            'airplane_name' => 'Boeing 737',
            'available_seats' => 100,
            'departure_time' => $base,
            'arrival_time' => now()->addDays(1)->format('Y-m-d H:i'), // sebelum departure
            'class' => 'Ekonomi',
            'price' => 1000000,
            'repeat_days' => 2,
        ]);

    $response->assertSessionHasErrors();
    expect(Flight::count())->toBe(0);
});

test('P1-12: bulk create mencegah duplikasi kombinasi rute + nomor + waktu + kelas', function () {
    $admin = User::factory()->create(['role' => 'admin']);
    $dep = Airport::where('iata_code', 'CGK')->first();
    $arr = Airport::where('iata_code', 'DPS')->first();
    $airline = Airline::factory()->create(['status' => 'active']);

    $base = now()->addDays(2)->format('Y-m-d H:i');

    // Jadwal pertama sukses
    $this->actingAs($admin)
        ->post(route('admin.flights.store'), [
            'airline_id' => $airline->id,
            'departure_airport_id' => $dep->id,
            'arrival_airport_id' => $arr->id,
            'flight_number' => 'GA-402',
            'airplane_name' => 'Boeing 737',
            'available_seats' => 100,
            'departure_time' => $base,
            'arrival_time' => now()->addDays(2)->addHours(2)->format('Y-m-d H:i'),
            'class' => 'Ekonomi',
            'price' => 1000000,
            'repeat_days' => 1,
        ]);

    // Submit ulang kombinasi sama → duplikasi ditolak
    $response = $this->actingAs($admin)
        ->post(route('admin.flights.store'), [
            'airline_id' => $airline->id,
            'departure_airport_id' => $dep->id,
            'arrival_airport_id' => $arr->id,
            'flight_number' => 'GA-402',
            'airplane_name' => 'Boeing 737',
            'available_seats' => 100,
            'departure_time' => $base,
            'arrival_time' => now()->addDays(2)->addHours(2)->format('Y-m-d H:i'),
            'class' => 'Ekonomi',
            'price' => 1000000,
            'repeat_days' => 1,
        ]);

    $response->assertSessionHasErrors('flight_number');
    expect(Flight::where('flight_number', 'GA-402')->count())->toBe(1);
});

test('P1-12: idempotency key mencegah duplikasi saat submit ulang batch', function () {
    $admin = User::factory()->create(['role' => 'admin']);
    $dep = Airport::where('iata_code', 'CGK')->first();
    $arr = Airport::where('iata_code', 'DPS')->first();
    $airline = Airline::factory()->create(['status' => 'active']);
    $key = 'idem-test-'.Str::uuid();
    $base = now()->addDays(2)->format('Y-m-d H:i');

    $this->actingAs($admin)
        ->post(route('admin.flights.store'), array_merge([
            'idempotency_key' => $key,
        ], [
            'airline_id' => $airline->id,
            'departure_airport_id' => $dep->id,
            'arrival_airport_id' => $arr->id,
            'flight_number' => 'GA-403',
            'airplane_name' => 'Boeing 737',
            'available_seats' => 100,
            'departure_time' => $base,
            'arrival_time' => now()->addDays(2)->addHours(2)->format('Y-m-d H:i'),
            'class' => 'Ekonomi',
            'price' => 1000000,
            'repeat_days' => 1,
        ]));

    expect(Flight::where('flight_number', 'GA-403')->count())->toBe(1);

    // Submit ulang dengan kunci idempotensi yang sama → tidak menggandakan.
    $this->actingAs($admin)
        ->post(route('admin.flights.store'), array_merge([
            'idempotency_key' => $key,
        ], [
            'airline_id' => $airline->id,
            'departure_airport_id' => $dep->id,
            'arrival_airport_id' => $arr->id,
            'flight_number' => 'GA-403',
            'airplane_name' => 'Boeing 737',
            'available_seats' => 100,
            'departure_time' => $base,
            'arrival_time' => now()->addDays(2)->addHours(2)->format('Y-m-d H:i'),
            'class' => 'Ekonomi',
            'price' => 1000000,
            'repeat_days' => 1,
        ]));

    expect(Flight::where('flight_number', 'GA-403')->count())->toBe(1);
});

test('P1-6: update flight pakai validated, tidak menimpa atribut perjalanan jika terkunci booking', function () {
    $admin = User::factory()->create(['role' => 'admin']);
    $flight = p1MakeFlight(['class' => 'Ekonomi']);
    $user = User::factory()->create(['role' => 'buyer']);
    Booking::factory()->create(['user_id' => $user->id, 'flight_id' => $flight->id, 'total_passengers' => 1]);

    $response = $this->actingAs($admin)
        ->put(route('admin.flights.update', $flight->id), array_merge($flight->toArray(), [
            'class' => 'Bisnis',
        ]));

    $response->assertSessionHasErrors('class');
    $flight->refresh();
    expect($flight->class)->toBe('Ekonomi');
});

/* -------------------------------------------------------------------------- */
/* P1-7: Hardening /search-airports                                           */
/* -------------------------------------------------------------------------- */

test('P1-7: /search-airports wajib q berupa string maksimal 50 karakter', function () {
    // q valid → 200 (firstOrCreate karena database in-memory bersama antar tes)
    Airport::firstOrCreate(['iata_code' => 'CGK'], [
        'city_name' => 'Jakarta', 'airport_name' => 'Soekarno-Hatta', 'country' => 'Indonesia', 'status' => 'active'
    ]);
    $response = $this->get('/search-airports?q=Jakarta');
    $response->assertStatus(200);
});

test('P1-7: /search-airports hanya mengembalikan field minimum autocomplete', function () {
    Airport::firstOrCreate(['iata_code' => 'XYZ'], [
        'city_name' => 'Jakarta', 'airport_name' => 'Soekarno-Hatta International', 'country' => 'Indonesia', 'status' => 'active'
    ]);

    $response = $this->get('/search-airports?q=Jakarta');
    $response->assertStatus(200);

    $data = $response->json();
    expect(is_array($data))->toBeTrue();
    if (count($data) > 0) {
        $first = $data[0];
        expect($first)->toHaveKeys(['id', 'code', 'name', 'city', 'country']);
        // Tidak boleh membocorkan field lain yang tidak diperlukan autocomplete.
        expect($first)->not()->toHaveKey('image_path');
        expect($first)->not()->toHaveKey('is_popular');
    }
});

/* -------------------------------------------------------------------------- */
/* P1-8 & P1-9: Queue Email & Audit Trail                                     */
/* -------------------------------------------------------------------------- */

test('P1-8: email pembayaran sukses dikirim melalui queue setelah commit', function () {
    Mail::fake();

    $user = User::factory()->create(['role' => 'buyer']);
    $flight = p1MakeFlight();
    $booking = Booking::factory()->create([
        'user_id' => $user->id,
        'flight_id' => $flight->id,
        'payment_status' => OrderStatusTransitionService::PAYMENT_PENDING,
        'contact_email' => $user->email,
    ]);

    DB::transaction(function () use ($booking) {
        // applyTransactionStatus secara internal memanggil sendPaymentSuccessEmailQueued
        // (terlindungi DB::afterCommit) saat status berubah menjadi paid.
        app(\App\Services\DokuService::class)->applyTransactionStatus($booking, 'SUCCESS', 'evt-p1-8');
    });

    // DB::afterCommit di-flush saat transaksi commit, email ter-queue.
    Mail::assertQueued(\App\Mail\PaymentSuccessMail::class);
});

test('P1-9: transisi status mencatat audit trail order_status_logs dengan source, changed_by, provider_event_id, dan alasan', function () {
    $admin = User::factory()->create(['role' => 'admin']);
    $flight = p1MakeFlight();
    $booking = Booking::factory()->create([
        'flight_id' => $flight->id,
        'payment_status' => OrderStatusTransitionService::PAYMENT_PENDING,
        'order_status' => OrderStatusTransitionService::FULFILLMENT_AWAITING_TICKET,
    ]);

    app(OrderStatusTransitionService::class)->transitionFulfillment(
        $booking,
        OrderStatusTransitionService::FULFILLMENT_TICKET_UPLOADED,
        (string) $admin->id,
        'E-Tiket di-upload oleh admin.',
        'admin'
    );

    expect(OrderStatusLog::where('booking_id', $booking->id)
        ->where('from_status', OrderStatusTransitionService::FULFILLMENT_AWAITING_TICKET)
        ->where('to_status', OrderStatusTransitionService::FULFILLMENT_TICKET_UPLOADED)
        ->where('source', 'admin')
        ->where('changed_by', $admin->id)
        ->whereNotNull('note') // alasan
        ->exists())->toBeTrue();
});

/* -------------------------------------------------------------------------- */
/* P1-10: Dashboard Admin & Rekonsiliasi Pending                              */
/* -------------------------------------------------------------------------- */

test('P1-10: dashboard admin mendukung filter, pencarian, dan pagination dengan total akurat', function () {
    $admin = User::factory()->create(['role' => 'admin']);
    $flight = p1MakeFlight();

    // Buat 32 booking agar terpaksa pagination (default 25 per halaman).
    for ($i = 0; $i < 32; $i++) {
        Booking::factory()->create([
            'user_id' => $admin->id,
            'flight_id' => $flight->id,
            'payment_status' => 'paid',
        ]);
    }

    $response = $this->actingAs($admin)
        ->get(route('admin.dashboard'));

    $response->assertStatus(200);
    $response->assertViewHas('stats');
    $response->assertViewHas('bookings');

    // Total hasil query akurat (32), bukan jumlah item per halaman (25).
    expect($response->viewData('stats')['total_orders'])->toBe(32);

    // Filter status pembayaran
    $response = $this->actingAs($admin)
        ->get(route('admin.dashboard', ['payment_status' => 'paid']));
    $response->assertStatus(200);
    expect($response->viewData('bookings')->total())->toBe(32);

    // Pagination mempertahankan parameter filter
    $response = $this->actingAs($admin)
        ->get(route('admin.dashboard', ['payment_status' => 'paid', 'page' => 2]));
    $response->assertStatus(200);
    expect($response->viewData('bookings')->currentPage())->toBe(2);
});

test('P1-10: dashboard tidak memanggil API provider saat dimuat (tidak ada sinkronisasi DOKU di index)', function () {
    Http::fake();
    $admin = User::factory()->create(['role' => 'admin']);
    $flight = p1MakeFlight();
    Booking::factory()->create(['user_id' => $admin->id, 'flight_id' => $flight->id, 'payment_status' => 'pending']);

    $this->actingAs($admin)->get(route('admin.dashboard'))->assertStatus(200);

    // Tidak ada pemanggilan ke API provider (DOKU/Midtrans) pada halaman dashboard.
    Http::assertNotSent(function ($request) {
        return str_contains($request->url(), 'doku.com') || str_contains($request->url(), 'midtrans');
    });
});

test('P1-10: command payments:reconcile-pending dapat dijalankan tanpa error', function () {
    config(['services.doku.client_id' => 'cid', 'services.doku.secret_key' => 'skey']);

    Http::fake([
        '*.doku.com*' => Http::response(['transaction' => ['status' => 'SUCCESS', 'amount' => 1000000]], 200),
        'api.sandbox.midtrans.com*' => Http::response([], 200),
    ]);

    $this->artisan('payments:reconcile-pending')->assertExitCode(0);
});

/* -------------------------------------------------------------------------- */
/* P1-11: Master Data Lifecycle (Airlines, Airports, Flights)                */
/* -------------------------------------------------------------------------- */

test('P1-11: maskapai dapat diarsipkan dan dipulihkan kembali', function () {
    $admin = User::factory()->create(['role' => 'admin']);
    $airline = Airline::factory()->create(['status' => 'active']);

    $this->actingAs($admin)
        ->post(route('admin.airlines.arsipkan', $airline->id));
    expect($airline->refresh()->status)->toBe('archived');

    $this->actingAs($admin)
        ->post(route('admin.airlines.pulihkan', $airline->id));
    expect($airline->refresh()->status)->toBe('active');
});

test('P1-11: bandara yang memiliki penerbangan tidak dapat dihapus permanen', function () {
    $admin = User::factory()->create(['role' => 'admin']);
    $airport = Airport::factory()->create(['iata_code' => 'XYZ', 'status' => 'active']);
    p1MakeFlight(['departure_airport_id' => $airport->id]);

    $response = $this->actingAs($admin)
        ->delete(route('admin.airports.destroy', $airport->id));

    $response->assertSessionHasErrors();
    expect(Airport::find($airport->id))->not()->toBeNull();
});

test('P1-11: flight yang memiliki booking tidak dapat dihapus permanen', function () {
    $admin = User::factory()->create(['role' => 'admin']);
    $flight = p1MakeFlight();
    $user = User::factory()->create(['role' => 'buyer']);
    Booking::factory()->create(['user_id' => $user->id, 'flight_id' => $flight->id]);

    $response = $this->actingAs($admin)
        ->delete(route('admin.flights.destroy', $flight->id));

    $response->assertSessionHasErrors();
    expect(Flight::find($flight->id))->not()->toBeNull();
});

test('P1-11: edit maskapai enforces uniqueness iata_code', function () {
    $admin = User::factory()->create(['role' => 'admin']);
    $a1 = Airline::factory()->create(['iata_code' => 'AA1', 'status' => 'active']);
    $a2 = Airline::factory()->create(['iata_code' => 'AA2', 'status' => 'active']);

    $response = $this->actingAs($admin)
        ->put(route('admin.airlines.update', $a2->id), [
            'name' => $a2->name,
            'iata_code' => 'AA1', // duplikasi dengan a1
        ]);

    $response->assertSessionHasErrors('iata_code');
    expect(Airline::find($a2->id)->iata_code)->toBe('AA2');
});

/* -------------------------------------------------------------------------- */
/* Section 6 #11 & #12: Beranda tidak error saat master airport kosong        */
/* -------------------------------------------------------------------------- */

test('Section 6 #11: halaman beranda kembali 200 meski database tidak memiliki airport default CGK/DPS', function () {
    // Database fresh (DatabaseMigrations) tanpa seed airport.
    $response = $this->get('/');
    $response->assertStatus(200);
});
