<?php

use App\Mail\PaymentSuccessMail;
use App\Models\Airline;
use App\Models\Airport;
use App\Models\Booking;
use App\Models\Flight;
use App\Models\OrderStatusLog;
use App\Models\PaymentAttempt;
use App\Models\ProviderEvent;
use App\Models\User;
use App\Services\DokuService;
use App\Services\OrderStatusTransitionService;
use Illuminate\Support\Facades\Http;
use Illuminate\Support\Facades\Mail;
use Illuminate\Support\Str;
use Midtrans\Notification;

uses(Tests\TestCase::class)->in('Feature');

function b1MakeFlight(array $overrides = []): Flight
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

function b1BindNotification(array $attributes): void
{
    $notification = \Mockery::mock(Notification::class);
    foreach ($attributes as $key => $value) {
        $notification->{$key} = $value;
    }

    app()->instance(Notification::class, $notification);
}

function b1MidtransSignature(string $orderId, string $statusCode, string $grossAmount, string $serverKey = 'server-key-test'): string
{
    return hash('sha512', $orderId . $statusCode . $grossAmount . $serverKey);
}

function b1DokuWebhookServer(string $requestId, string $rawBody, string $secret = 'secret'): array
{
    $clientId = 'test-client';
    $requestTimestamp = now()->toISOString();
    $requestTarget = '/doku/webhook';
    $digest = base64_encode(hash('sha256', $rawBody, true));
    $signature = 'HMACSHA256=' . base64_encode(hash_hmac('sha256', implode("\n", [
        'Client-Id:' . $clientId,
        'Request-Id:' . $requestId,
        'Request-Timestamp:' . $requestTimestamp,
        'Request-Target:' . $requestTarget,
        'Digest:' . $digest,
    ]), $secret, true));

    return [
        'CONTENT_TYPE' => 'application/json',
        'HTTP_CLIENT_ID' => $clientId,
        'HTTP_REQUEST_ID' => $requestId,
        'HTTP_REQUEST_TIMESTAMP' => $requestTimestamp,
        'HTTP_SIGNATURE' => $signature,
    ];
}

/* -------------------------------------------------------------------------- */
/* 1. Transition service hanya mengunci & mengubah booking target             */
/* -------------------------------------------------------------------------- */

test('Batch 1: transitionPayment & transitionFulfillment hanya mengubah booking dan log target', function () {
    $flight = b1MakeFlight();
    $user = User::factory()->create(['role' => 'buyer']);
    $service = app(OrderStatusTransitionService::class);

    $booking1 = Booking::factory()->create([
        'user_id' => $user->id,
        'flight_id' => $flight->id,
        'payment_status' => OrderStatusTransitionService::PAYMENT_PENDING,
        'order_status' => OrderStatusTransitionService::FULFILLMENT_AWAITING_TICKET,
    ]);
    $booking2 = Booking::factory()->create([
        'user_id' => $user->id,
        'flight_id' => $flight->id,
        'payment_status' => OrderStatusTransitionService::PAYMENT_PENDING,
        'order_status' => OrderStatusTransitionService::FULFILLMENT_AWAITING_TICKET,
    ]);

    $service->transitionPayment(
        $booking2,
        OrderStatusTransitionService::PAYMENT_PAID,
        'webhook',
        'Pembayaran booking kedua.',
        'evt-b1-payment'
    );

    expect($booking1->refresh()->payment_status)->toBe(OrderStatusTransitionService::PAYMENT_PENDING);
    expect($booking2->refresh()->payment_status)->toBe(OrderStatusTransitionService::PAYMENT_PAID);
    expect(OrderStatusLog::where('booking_id', $booking1->id)->count())->toBe(0);
    expect(OrderStatusLog::where('booking_id', $booking2->id)
        ->where('from_status', OrderStatusTransitionService::PAYMENT_PENDING)
        ->where('to_status', OrderStatusTransitionService::PAYMENT_PAID)
        ->exists())->toBeTrue();

    $service->transitionFulfillment(
        $booking2,
        OrderStatusTransitionService::FULFILLMENT_TICKET_UPLOADED,
        (string) $user->id,
        'Upload tiket booking kedua.',
        'admin'
    );

    expect($booking1->refresh()->order_status)->toBe(OrderStatusTransitionService::FULFILLMENT_AWAITING_TICKET);
    expect($booking2->refresh()->order_status)->toBe(OrderStatusTransitionService::FULFILLMENT_TICKET_UPLOADED);
    expect(OrderStatusLog::where('booking_id', $booking1->id)->count())->toBe(0);
    expect(OrderStatusLog::where('booking_id', $booking2->id)
        ->where('from_status', OrderStatusTransitionService::FULFILLMENT_AWAITING_TICKET)
        ->where('to_status', OrderStatusTransitionService::FULFILLMENT_TICKET_UPLOADED)
        ->exists())->toBeTrue();
});

/* -------------------------------------------------------------------------- */
/* 2. Dashboard admin: filter rute & statistik akurat                         */
/* -------------------------------------------------------------------------- */

test('Batch 1: dashboard admin filter rute tidak 500 dan statistik agregat akurat', function () {
    $admin = User::factory()->create(['role' => 'admin']);
    $flight = b1MakeFlight();
    $buyer = User::factory()->create(['role' => 'buyer']);

    Booking::factory()->create([
        'user_id' => $buyer->id,
        'flight_id' => $flight->id,
        'payment_status' => OrderStatusTransitionService::PAYMENT_PAID,
        'total_price' => 1000000,
    ]);
    Booking::factory()->create([
        'user_id' => $buyer->id,
        'flight_id' => $flight->id,
        'payment_status' => OrderStatusTransitionService::PAYMENT_PAID,
        'total_price' => 1500000,
    ]);
    Booking::factory()->create([
        'user_id' => $buyer->id,
        'flight_id' => $flight->id,
        'payment_status' => OrderStatusTransitionService::PAYMENT_PENDING,
        'total_price' => 800000,
    ]);
    Booking::factory()->create([
        'user_id' => $buyer->id,
        'flight_id' => $flight->id,
        'payment_status' => OrderStatusTransitionService::PAYMENT_FAILED,
        'total_price' => 400000,
    ]);

    $dep = Airport::where('iata_code', 'CGK')->firstOrFail();
    $arr = Airport::where('iata_code', 'DPS')->firstOrFail();

    $response = $this->actingAs($admin)->get(route('admin.dashboard', [
        'route' => $dep->iata_code . '-' . $arr->iata_code,
    ]));

    $response->assertStatus(200);
    $stats = $response->viewData('stats');
    expect($stats['total_orders'])->toBe(4);
    expect($stats['total_revenue'])->toBe(2500000);
    expect($stats['pending_orders'])->toBe(1);
    expect($stats['paid_orders'])->toBe(2);

    // Filter rute tunggal juga tidak 500 dan mencocokkan keberangkatan/kedatangan.
    $this->actingAs($admin)
        ->get(route('admin.dashboard', ['route' => 'CGK']))
        ->assertStatus(200);
});

/* -------------------------------------------------------------------------- */
/* 3. Edit airline/airport & pencarian tidak bocor lintas tab status          */
/* -------------------------------------------------------------------------- */

test('Batch 1: GET edit airline dan edit airport mengembalikan 200 OK', function () {
    $admin = User::factory()->create(['role' => 'admin']);
    $airline = Airline::factory()->create(['status' => 'active']);
    $airport = Airport::factory()->create(['status' => 'active']);

    $this->actingAs($admin)
        ->get(route('admin.airlines.edit', $airline->id))
        ->assertStatus(200);

    $this->actingAs($admin)
        ->get(route('admin.airports.edit', $airport->id))
        ->assertStatus(200);
});

test('Batch 1: pencarian admin airline dan airport tidak bocor lintas tab status', function () {
    $admin = User::factory()->create(['role' => 'admin']);

    $activeAirline = Airline::factory()->create(['name' => 'CariMaskapai Active', 'status' => 'active']);
    Airline::factory()->create(['name' => 'CariMaskapai Inactive', 'status' => 'inactive']);

    $response = $this->actingAs($admin)->get(route('admin.airlines.index', [
        'tab' => 'active',
        'search' => 'CariMaskapai',
    ]));
    $response->assertStatus(200);
    expect($response->viewData('airlines')->total())->toBe(1);
    expect($response->viewData('airlines')->pluck('id')->all())->toBe([$activeAirline->id]);

    $activeAirport = Airport::factory()->create(['airport_name' => 'CariBandara Active', 'status' => 'active']);
    Airport::factory()->create(['airport_name' => 'CariBandara Inactive', 'status' => 'inactive']);

    $response = $this->actingAs($admin)->get(route('admin.airports.index', [
        'tab' => 'active',
        'search' => 'CariBandara',
    ]));
    $response->assertStatus(200);
    expect($response->viewData('airports')->total())->toBe(1);
    expect($response->viewData('airports')->pluck('id')->all())->toBe([$activeAirport->id]);
});

/* -------------------------------------------------------------------------- */
/* 4. Midtrans webhook: signature/amount mismatch, replay, monotonic guard    */
/* -------------------------------------------------------------------------- */

test('Batch 1: Midtrans webhook menolak signature mismatch tanpa menandai processed', function () {
    config(['services.midtrans.server_key' => 'server-key-test']);

    $flight = b1MakeFlight();
    $booking = Booking::factory()->create([
        'flight_id' => $flight->id,
        'payment_status' => OrderStatusTransitionService::PAYMENT_PENDING,
        'total_price' => 1000000,
    ]);

    b1BindNotification([
        'order_id' => $booking->booking_code,
        'transaction_status' => 'settlement',
        'payment_type' => 'bank_transfer',
        'status_code' => '200',
        'gross_amount' => '1000000.00',
        'signature_key' => 'signature-salah',
    ]);

    $response = $this->postJson('/midtrans/webhook', []);
    $response->assertStatus(400);
    expect($booking->refresh()->payment_status)->toBe(OrderStatusTransitionService::PAYMENT_PENDING);
    expect(ProviderEvent::where('provider', 'midtrans')->count())->toBe(0);
});

test('Batch 1: Midtrans webhook menolak payload tanpa signature_key (fail-closed)', function () {
    config(['services.midtrans.server_key' => 'server-key-test']);

    $flight = b1MakeFlight();
    $booking = Booking::factory()->create([
        'flight_id' => $flight->id,
        'payment_status' => OrderStatusTransitionService::PAYMENT_PENDING,
        'total_price' => 1000000,
    ]);

    b1BindNotification([
        'order_id' => $booking->booking_code,
        'transaction_status' => 'settlement',
        'payment_type' => 'bank_transfer',
        'status_code' => '200',
        'gross_amount' => '1000000.00',
    ]);

    $response = $this->postJson('/midtrans/webhook', []);
    $response->assertStatus(400);
    expect($booking->refresh()->payment_status)->toBe(OrderStatusTransitionService::PAYMENT_PENDING);
    expect(ProviderEvent::where('provider', 'midtrans')->count())->toBe(0);
});

test('Batch 1: Midtrans webhook menolak payload dengan signature_key kosong (fail-closed)', function () {
    config(['services.midtrans.server_key' => 'server-key-test']);

    $flight = b1MakeFlight();
    $booking = Booking::factory()->create([
        'flight_id' => $flight->id,
        'payment_status' => OrderStatusTransitionService::PAYMENT_PENDING,
        'total_price' => 1000000,
    ]);

    b1BindNotification([
        'order_id' => $booking->booking_code,
        'transaction_status' => 'settlement',
        'payment_type' => 'bank_transfer',
        'status_code' => '200',
        'gross_amount' => '1000000.00',
        'signature_key' => '',
    ]);

    $response = $this->postJson('/midtrans/webhook', []);
    $response->assertStatus(400);
    expect($booking->refresh()->payment_status)->toBe(OrderStatusTransitionService::PAYMENT_PENDING);
    expect(ProviderEvent::where('provider', 'midtrans')->count())->toBe(0);
});

test('Batch 1: Midtrans webhook menolak gross_amount mismatch tanpa menandai processed', function () {
    config(['services.midtrans.server_key' => 'server-key-test']);

    $flight = b1MakeFlight();
    $booking = Booking::factory()->create([
        'flight_id' => $flight->id,
        'payment_status' => OrderStatusTransitionService::PAYMENT_PENDING,
        'total_price' => 1000000,
    ]);

    b1BindNotification([
        'order_id' => $booking->booking_code,
        'transaction_status' => 'settlement',
        'payment_type' => 'bank_transfer',
        'status_code' => '200',
        'gross_amount' => '999999.00',
        'signature_key' => b1MidtransSignature($booking->booking_code, '200', '999999.00'),
    ]);

    $response = $this->post('/midtrans/webhook');
    $response->assertStatus(400);
    expect($booking->refresh()->payment_status)->toBe(OrderStatusTransitionService::PAYMENT_PENDING);
    expect(ProviderEvent::where('provider', 'midtrans')->count())->toBe(0);
});

test('Batch 1: Midtrans webhook replay event yang sama hanya diproses sekali dan email sekali', function () {
    Mail::fake();
    config(['services.midtrans.server_key' => 'server-key-test']);

    $flight = b1MakeFlight();
    $user = User::factory()->create(['role' => 'buyer']);
    $booking = Booking::factory()->create([
        'user_id' => $user->id,
        'flight_id' => $flight->id,
        'payment_status' => OrderStatusTransitionService::PAYMENT_PENDING,
        'total_price' => 1000000,
        'contact_email' => $user->email,
    ]);

    b1BindNotification([
        'order_id' => $booking->booking_code,
        'transaction_status' => 'settlement',
        'payment_type' => 'bank_transfer',
        'status_code' => '200',
        'gross_amount' => '1000000.00',
        'signature_key' => b1MidtransSignature($booking->booking_code, '200', '1000000.00'),
    ]);

    $this->post('/midtrans/webhook')->assertStatus(200);
    $this->post('/midtrans/webhook')->assertStatus(200);

    expect($booking->refresh()->payment_status)->toBe(OrderStatusTransitionService::PAYMENT_PAID);
    expect(ProviderEvent::where('provider', 'midtrans')->count())->toBe(1);
    Mail::assertQueued(PaymentSuccessMail::class, 1);
});

test('Batch 1: Midtrans webhook tidak menurunkan status paid oleh event expire', function () {
    config(['services.midtrans.server_key' => 'server-key-test']);

    $flight = b1MakeFlight();
    $booking = Booking::factory()->create([
        'flight_id' => $flight->id,
        'payment_status' => OrderStatusTransitionService::PAYMENT_PAID,
        'total_price' => 1000000,
        'paid_at' => now(),
    ]);

    b1BindNotification([
        'order_id' => $booking->booking_code,
        'transaction_status' => 'expire',
        'payment_type' => 'bank_transfer',
        'status_code' => '200',
        'gross_amount' => '1000000.00',
        'signature_key' => b1MidtransSignature($booking->booking_code, '200', '1000000.00'),
    ]);

    $this->post('/midtrans/webhook')->assertStatus(200);

    expect($booking->refresh()->payment_status)->toBe(OrderStatusTransitionService::PAYMENT_PAID);
    expect($booking->paid_at)->not()->toBeNull();
});

/* -------------------------------------------------------------------------- */
/* 5. DOKU webhook & syncIfPending                                            */
/* -------------------------------------------------------------------------- */

test('Batch 1: dua webhook DOKU SUCCESS dengan Request-Id berbeda hanya mengantrekan satu email', function () {
    Mail::fake();
    config([
        'services.doku.client_id' => 'test-client',
        'services.doku.secret_key' => 'secret',
    ]);

    $flight = b1MakeFlight();
    $user = User::factory()->create(['role' => 'buyer']);
    $booking = Booking::factory()->create([
        'user_id' => $user->id,
        'flight_id' => $flight->id,
        'payment_status' => OrderStatusTransitionService::PAYMENT_PENDING,
        'total_price' => 1000000,
        'contact_email' => $user->email,
    ]);

    $rawBody = json_encode([
        'order' => ['invoice_number' => $booking->booking_code],
        'transaction' => ['status' => 'SUCCESS'],
    ]);

    $firstId = 'req-' . Str::uuid();
    $secondId = 'req-' . Str::uuid();

    $this->call('POST', '/doku/webhook', [], [], [], b1DokuWebhookServer($firstId, $rawBody), $rawBody)
        ->assertStatus(200);
    $this->call('POST', '/doku/webhook', [], [], [], b1DokuWebhookServer($secondId, $rawBody), $rawBody)
        ->assertStatus(200);

    expect($booking->refresh()->payment_status)->toBe(OrderStatusTransitionService::PAYMENT_PAID);
    expect(ProviderEvent::where('provider', 'doku')->count())->toBe(2);
    Mail::assertQueued(PaymentSuccessMail::class, 1);
});

test('Batch 1: syncIfPending bekerja untuk payment attempt DOKU baru tanpa kolom legacy', function () {
    Mail::fake();
    config([
        'services.payment_gateway' => 'doku',
        'services.doku.client_id' => 'test-client',
        'services.doku.secret_key' => 'secret',
    ]);

    Http::fake([
        '*.doku.com/orders/v1/status/*' => Http::response([
            'transaction' => ['status' => 'SUCCESS', 'amount' => 1000000],
        ], 200),
    ]);

    $flight = b1MakeFlight();
    $booking = Booking::factory()->create([
        'flight_id' => $flight->id,
        'payment_status' => OrderStatusTransitionService::PAYMENT_PENDING,
        'order_status' => OrderStatusTransitionService::FULFILLMENT_AWAITING_TICKET,
        'total_price' => 1000000,
        'midtrans_snap_token' => null,
    ]);

    PaymentAttempt::create([
        'booking_id' => $booking->id,
        'provider' => 'doku',
        'provider_reference' => $booking->booking_code,
        'token' => 'https://doku.test/pay/attempt-baru',
        'amount' => 1000000,
        'currency' => 'IDR',
        'status' => 'pending',
        'expires_at' => now()->addMinutes(30),
    ]);

    $synced = app(DokuService::class)->syncIfPending($booking);

    expect($synced)->toBeTrue();
    expect($booking->refresh()->payment_status)->toBe(OrderStatusTransitionService::PAYMENT_PAID);
    Http::assertSent(function ($request) {
        return str_contains($request->url(), '/orders/v1/status/');
    });
});
