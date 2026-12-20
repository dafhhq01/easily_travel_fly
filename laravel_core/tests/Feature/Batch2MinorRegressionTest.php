<?php

use App\Models\Airline;
use App\Models\Airport;
use App\Models\Booking;
use App\Models\Flight;
use App\Models\SeatHold;
use App\Models\User;
use App\Services\OrderStatusTransitionService;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Storage;

uses(Tests\TestCase::class)->in('Feature');

function b2GetWithQuery(string $uri, array $params = []): string
{
    $query = http_build_query($params);
    return $query === '' ? $uri : ($uri . '?' . $query);
}

function b2MakeFlight(array $overrides = []): Flight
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

function b2BookingPayload(array $overrides = []): array
{
    return array_merge([
        'trip_type' => 'one_way',
        'insurance' => 0,
        'baggage' => 0,
        'contact_name' => 'Pembeli Multi Kota',
        'contact_email' => 'multikota@uji.test',
        'contact_phone' => '08123456789',
        'terms_agreement' => true,
        'total_passengers' => 1,
        'passengers' => [
            [
                'type' => 'adult',
                'full_name' => 'Penumpang Multi Kota',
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
/* 1. SearchFlightRequest: return_date lebih awal -> 422, tanpa clamp diam-diam */
/* -------------------------------------------------------------------------- */

test('Batch 2: /search menolak return_date lebih awal dari departure_date dengan 422', function () {
    $flight = b2MakeFlight();

    $departureDate = now()->addDays(3)->format('Y-m-d');
    $earlierReturnDate = now()->addDays(2)->format('Y-m-d');

    $response = $this->getJson(b2GetWithQuery('/search', [
        'departure_airport_id' => $flight->departure_airport_id,
        'arrival_airport_id' => $flight->arrival_airport_id,
        'departure_date' => $departureDate,
        'return_date' => $earlierReturnDate,
        'trip_type' => 'round_trip',
        'adults' => 1,
        'children' => 0,
        'infants' => 0,
        'flight_class' => 'Ekonomi',
    ]));

    $response->assertStatus(422);
    $response->assertJsonValidationErrors('return_date');
});

test('Batch 2: /search menerima multi_city 2 rute yang valid (200)', function () {
    $flight = b2MakeFlight();

    $response = $this->get(b2GetWithQuery('/search', [
        'departure_airport_id' => $flight->departure_airport_id,
        'arrival_airport_id' => $flight->arrival_airport_id,
        'departure_date' => now()->addDays(2)->format('Y-m-d'),
        'trip_type' => 'multi_city',
        'leg2_departure_id' => $flight->arrival_airport_id,
        'leg2_arrival_id' => $flight->departure_airport_id,
        'leg2_date' => now()->addDays(3)->format('Y-m-d'),
        'adults' => 1,
        'children' => 0,
        'infants' => 0,
        'flight_class' => 'Ekonomi',
    ]));

    $response->assertStatus(200);
    expect($response->getContent())->toContain('Multi-City');
});

test('Batch 2: /search menolak multi_city tanpa leg2_* dengan 422', function () {
    $flight = b2MakeFlight();

    $response = $this->getJson(b2GetWithQuery('/search', [
        'departure_airport_id' => $flight->departure_airport_id,
        'arrival_airport_id' => $flight->arrival_airport_id,
        'departure_date' => now()->addDays(2)->format('Y-m-d'),
        'trip_type' => 'multi_city',
        'adults' => 1,
        'children' => 0,
        'infants' => 0,
        'flight_class' => 'Ekonomi',
    ]));

    $response->assertStatus(422);
    $response->assertJsonValidationErrors(['leg2_departure_id', 'leg2_arrival_id', 'leg2_date']);
});

/* -------------------------------------------------------------------------- */
/* 2. review.blade.php: badge status dinamis + bebas typo manifest manifest    */
/* -------------------------------------------------------------------------- */

test('Batch 2: review menampilkan status pembayaran aktual (paid/failed) dan bebas typo manifest', function () {
    $flight = b2MakeFlight();
    $user = User::factory()->create(['role' => 'buyer']);

    $paid = Booking::factory()->create([
        'user_id' => $user->id,
        'flight_id' => $flight->id,
        'payment_status' => OrderStatusTransitionService::PAYMENT_PAID,
        'order_status' => OrderStatusTransitionService::FULFILLMENT_AWAITING_TICKET,
        'total_price' => 1000000,
    ]);

    $failed = Booking::factory()->create([
        'user_id' => $user->id,
        'flight_id' => $flight->id,
        'payment_status' => OrderStatusTransitionService::PAYMENT_FAILED,
        'order_status' => OrderStatusTransitionService::FULFILLMENT_AWAITING_TICKET,
        'total_price' => 1000000,
    ]);

    $paidResponse = $this->actingAs($user)->get(route('checkout.review', $paid->id));
    $paidResponse->assertStatus(200);
    $paidContent = $paidResponse->getContent();
    expect($paidContent)->toContain('Lunas');
    expect($paidContent)->not->toContain('Menunggu Pembayaran');
    expect($paidContent)->not->toContain('manifest manifest');

    $failedResponse = $this->actingAs($user)->get(route('checkout.review', $failed->id));
    $failedResponse->assertStatus(200);
    $failedContent = $failedResponse->getContent();
    expect($failedContent)->toContain('Gagal');
    expect($failedContent)->not->toContain('Menunggu Pembayaran');
    expect($failedContent)->not->toContain('manifest manifest');
});

/* -------------------------------------------------------------------------- */
/* 3. checkout.blade.php: old() kontak/penumpang dipertahankan, file aman     */
/* -------------------------------------------------------------------------- */

test('Batch 2: checkout mempertahankan old() kontak/penumpang setelah validasi gagal tanpa membocorkan file', function () {
    $flight = b2MakeFlight();
    $user = User::factory()->create(['role' => 'buyer']);

    $checkoutUrl = b2GetWithQuery(route('checkout.form'), [
        'flight_id' => $flight->id,
        'total_passengers' => 1,
        'trip_type' => 'one_way',
        'insurance' => 0,
        'baggage' => 0,
    ]);

    // Sengaja gagal validasi: terms_agreement tidak disetujui.
    // File KTP/Paspor tetap dikirim sebagai sentinel untuk memastikan tidak bocor.
    $response = $this->actingAs($user)
        ->from($checkoutUrl)
        ->followingRedirects()
        ->post(route('checkout.store'), [
            'flight_id' => $flight->id,
            'trip_type' => 'one_way',
            'total_passengers' => 1,
            'insurance' => 0,
            'baggage' => 0,
            'contact_name' => 'Nama Kontak Lama',
            'contact_email' => 'kontak.lama@example.test',
            'contact_phone' => '081299998888',
            'passengers' => [
                [
                    'type' => 'adult',
                    'full_name' => 'Penumpang Lama',
                    'ktp_number' => '3201010101010001',
                    'passport_number' => 'A1234567',
                    'dob' => '1990-01-01',
                    'nationality' => 'Indonesia',
                    'phone_emergency' => '081277776666',
                    'ktp_file' => UploadedFile::fake()->image('rahasia-ktp.jpg'),
                    'passport_file' => UploadedFile::fake()->image('rahasia-paspor.jpg'),
                ],
            ],
        ]);

    $response->assertStatus(200);
    $content = $response->getContent();

    // Input teks kontak & penumpang direpopulasi dari old()
    expect($content)->toContain('value="Nama Kontak Lama"');
    expect($content)->toContain('value="kontak.lama@example.test"');
    expect($content)->toContain('value="081299998888"');
    expect($content)->toContain('value="Penumpang Lama"');
    expect($content)->toContain('value="3201010101010001"');
    expect($content)->toContain('value="A1234567"');
    expect($content)->toContain('value="081277776666"');

    // File KTP/Paspor tidak pernah direpopulate / dibocorkan
    expect($content)->not->toContain('rahasia-ktp.jpg');
    expect($content)->not->toContain('rahasia-paspor.jpg');
});

/* -------------------------------------------------------------------------- */
/* 4. multi_city 2 rute: checkout/store valid & penolakan domain ketat        */
/* -------------------------------------------------------------------------- */

test('Batch 2: checkout/store multi_city 2 rute valid membuat snapshot & seat hold di kedua jadwal', function () {
    Storage::fake('private');

    $leg1 = b2MakeFlight([
        'departure_time' => now()->addDays(2),
        'arrival_time' => now()->addDays(2)->addHours(2),
        'available_seats' => 10,
    ]);
    $dps = Airport::where('iata_code', 'DPS')->first();
    $sub = Airport::firstOrCreate(
        ['iata_code' => 'SUB'],
        ['city_name' => 'Surabaya', 'airport_name' => 'Juanda', 'country' => 'Indonesia', 'status' => 'active']
    );
    // Open-jaw / rute lanjutan: CGK->DPS lalu DPS->SUB (bukan rute sebaliknya).
    $leg2 = b2MakeFlight([
        'departure_airport_id' => $dps->id,
        'arrival_airport_id' => $sub->id,
        'departure_time' => now()->addDays(3),
        'arrival_time' => now()->addDays(3)->addHours(2),
        'available_seats' => 10,
    ]);
    $user = User::factory()->create(['role' => 'buyer']);

    $passenger = b2BookingPayload()['passengers'][0];
    $response = $this->actingAs($user)->post(route('checkout.store'), b2BookingPayload([
        'flight_id' => $leg1->id,
        'return_flight_id' => $leg2->id,
        'trip_type' => 'multi_city',
        'total_passengers' => 2,
        'passengers' => [
            $passenger,
            array_merge($passenger, ['full_name' => 'Penumpang Multi Kota Dua']),
        ],
    ]));

    $booking = Booking::where('user_id', $user->id)->latest('id')->firstOrFail();
    $response->assertRedirect(route('checkout.review', $booking->id));

    expect($booking->trip_type)->toBe('multi_city');
    expect($booking->return_flight_id)->toBe($leg2->id);
    expect($booking->snapshot['trip_type'])->toBe('multi_city');
    expect($booking->snapshot['return']['flight_id'])->toBe($leg2->id);
    expect($leg1->refresh()->available_seats)->toBe(8);
    expect($leg2->refresh()->available_seats)->toBe(8);

    $holds = SeatHold::where('booking_id', $booking->id)->active()->get();
    expect($holds)->toHaveCount(2);
    expect($holds->pluck('flight_id')->sort()->values()->all())
        ->toBe(collect([$leg1->id, $leg2->id])->sort()->values()->all());
});

test('Batch 2: multi_city tanpa return_flight_id ditolak dengan error validasi', function () {
    Storage::fake('private');

    $leg1 = b2MakeFlight();
    $user = User::factory()->create(['role' => 'buyer']);

    $response = $this->actingAs($user)
        ->from(route('checkout.form'))
        ->post(route('checkout.store'), b2BookingPayload([
            'flight_id' => $leg1->id,
            'trip_type' => 'multi_city',
        ]));

    $response->assertSessionHasErrors('return_flight_id');
    expect(Booking::where('user_id', $user->id)->count())->toBe(0);
});

test('Batch 2: multi_city dengan return_flight_id sama dengan flight_id ditolak', function () {
    Storage::fake('private');

    $leg1 = b2MakeFlight();
    $user = User::factory()->create(['role' => 'buyer']);

    $response = $this->actingAs($user)
        ->from(route('checkout.form'))
        ->post(route('checkout.store'), b2BookingPayload([
            'flight_id' => $leg1->id,
            'return_flight_id' => $leg1->id,
            'trip_type' => 'multi_city',
        ]));

    $response->assertSessionHasErrors('return_flight_id');
    expect(Booking::where('user_id', $user->id)->count())->toBe(0);
});

test('Batch 2: multi_city dengan Rute 2 berangkat sebelum Rute 1 tiba ditolak', function () {
    Storage::fake('private');

    $leg1 = b2MakeFlight([
        'departure_time' => now()->addDays(2),
        'arrival_time' => now()->addDays(2)->addHours(2),
    ]);
    $dps = Airport::where('iata_code', 'DPS')->first();
    $cgk = Airport::where('iata_code', 'CGK')->first();
    $leg2 = b2MakeFlight([
        'departure_airport_id' => $dps->id,
        'arrival_airport_id' => $cgk->id,
        // Lebih awal dari arrival leg 1 (+2 jam), meski masih setelah departure leg 1.
        'departure_time' => now()->addDays(2)->addMinutes(90),
        'arrival_time' => now()->addDays(2)->addHours(4),
    ]);
    $user = User::factory()->create(['role' => 'buyer']);

    $response = $this->actingAs($user)
        ->from(route('checkout.form'))
        ->post(route('checkout.store'), b2BookingPayload([
            'flight_id' => $leg1->id,
            'return_flight_id' => $leg2->id,
            'trip_type' => 'multi_city',
        ]));

    $response->assertSessionHasErrors('return_flight_id');
    expect(Booking::where('user_id', $user->id)->count())->toBe(0);
    expect($leg1->refresh()->available_seats)->toBe(10);
    expect($leg2->refresh()->available_seats)->toBe(10);
});

test('Batch 2: review & order-detail menampilkan label Multi-City, Rute 1, dan Rute 2', function () {
    $leg1 = b2MakeFlight();
    $dps = Airport::where('iata_code', 'DPS')->first();
    $cgk = Airport::where('iata_code', 'CGK')->first();
    $leg2 = b2MakeFlight([
        'departure_airport_id' => $dps->id,
        'arrival_airport_id' => $cgk->id,
        'departure_time' => now()->addDays(3),
        'arrival_time' => now()->addDays(3)->addHours(2),
    ]);
    $user = User::factory()->create(['role' => 'buyer']);
    $booking = Booking::factory()->create([
        'user_id' => $user->id,
        'flight_id' => $leg1->id,
        'return_flight_id' => $leg2->id,
        'trip_type' => 'multi_city',
        'total_price' => 2000000,
    ]);

    $review = $this->actingAs($user)->get(route('checkout.review', $booking->id));
    $review->assertStatus(200);
    $review->assertSee('Multi-City');
    $review->assertSee('Rute 1');
    $review->assertSee('Rute 2');

    $detail = $this->actingAs($user)->get(route('booking.show', $booking->id));
    $detail->assertStatus(200);
    $detail->assertSee('Rute 1');
    $detail->assertSee('Rute 2');
    $detail->assertDontSee('Jadwal Kepulangan');
});
