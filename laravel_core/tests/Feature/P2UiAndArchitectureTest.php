<?php

use App\Models\Airline;
use App\Models\Airport;
use App\Models\Booking;
use App\Models\Flight;
use App\Models\Passenger;
use App\Models\User;
use App\Services\OrderStatusTransitionService;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Gate;
use Illuminate\Support\Facades\Storage;

uses(Tests\TestCase::class)->in('Feature');

/* Helper: sertakan parameter query sebagai query string (array kedua
 * $this->get() adalah header, bukan query). */
function p2GetWithQuery($uri, array $params = [])
{
    $query = http_build_query($params);
    return $query === '' ? $uri : ($uri.'?'.$query);
}

/* -------------------------------------------------------------------------- */
/* Helper: membuat flight aktif dengan kursi tersedia (mandiri untuk uji P2) */
/* -------------------------------------------------------------------------- */
function p2MakeFlight(array $overrides = []): Flight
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

/* -------------------------------------------------------------------------- */
/* P2-2: Rendering layout publik dan admin tanpa duplikasi shell html/head   */
/* -------------------------------------------------------------------------- */

describe('P2-2: layout publik & admin', function () {
    test('P2-2: halaman beranda publik render 200 dengan satu shell HTML saja', function () {
        $response = $this->get('/');
        $response->assertStatus(200);
        $content = $response->getContent();
        expect(substr_count($content, '<!DOCTYPE html>'))->toBe(1);
        expect(substr_count($content, '<html'))->toBe(1);
    });

    test('P2-2: halaman hasil pencarian publik render 200 dengan satu shell HTML', function () {
        $flight = p2MakeFlight();

        $response = $this->get(p2GetWithQuery('/search', [
            'departure_airport_id' => $flight->departure_airport_id,
            'arrival_airport_id' => $flight->arrival_airport_id,
            'departure_date' => now()->addDays(2)->format('Y-m-d'),
            'trip_type' => 'one_way',
            'adults' => 1,
            'children' => 0,
            'infants' => 0,
            'flight_class' => 'Ekonomi',
        ]));

        $response->assertStatus(200);
        $content = $response->getContent();
        expect(substr_count($content, '<!DOCTYPE html>'))->toBe(1);
        expect(substr_count($content, '<html'))->toBe(1);
    });

    test('P2-2: halaman detail penerbangan publik render 200 dengan satu shell HTML', function () {
        $flight = p2MakeFlight();

        $response = $this->get('/flight/'.$flight->id);
        $response->assertStatus(200);
        $content = $response->getContent();
        expect(substr_count($content, '<!DOCTYPE html>'))->toBe(1);
        expect(substr_count($content, '<html'))->toBe(1);
    });

    test('P2-2: dashboard admin render 200 dengan satu shell HTML (layout admin)', function () {
        $admin = User::factory()->create(['role' => 'admin']);

        $response = $this->actingAs($admin)->get('/admin/dashboard');
        $response->assertStatus(200);
        $content = $response->getContent();
        expect(substr_count($content, '<!DOCTYPE html>'))->toBe(1);
        expect(substr_count($content, '<html'))->toBe(1);
    });

    test('P2-2: halaman master data admin (maskapai/bandara/penerbangan) render 200', function () {
        $admin = User::factory()->create(['role' => 'admin']);

        $this->actingAs($admin)->get('/admin/airlines')->assertStatus(200);
        $this->actingAs($admin)->get('/admin/airports')->assertStatus(200);
        $this->actingAs($admin)->get('/admin/flights')->assertStatus(200);
    });

    test('P2-2: order detail admin render 200 dengan satu shell HTML', function () {
        $admin = User::factory()->create(['role' => 'admin']);
        $flight = p2MakeFlight();
        $booking = Booking::factory()->create(['user_id' => $admin->id, 'flight_id' => $flight->id]);

        $response = $this->actingAs($admin)->get('/admin/order/'.$booking->id);
        $response->assertStatus(200);
        $content = $response->getContent();
        expect(substr_count($content, '<!DOCTYPE html>'))->toBe(1);
        expect(substr_count($content, '<html'))->toBe(1);
    });
});

/* -------------------------------------------------------------------------- */
/* P2-3: validation summary checkout tidak ganda + flash message konsisten   */
/* -------------------------------------------------------------------------- */

describe('P2-3: error feedback & flash', function () {
    test('P2-3: checkout form render 200 dan tidak menampilkan duplikasi error shell', function () {
        $user = User::factory()->create(['role' => 'buyer']);
        $flight = p2MakeFlight();

        $response = $this->actingAs($user)->get(p2GetWithQuery('/checkout', [
            'flight_id' => $flight->id,
            'total_passengers' => 1,
            'trip_type' => 'one_way',
        ]));

        $response->assertStatus(200);
        $content = $response->getContent();
        expect(substr_count($content, '<!DOCTYPE html>'))->toBe(1);
        expect($content)->not()->toContain('checkoutErrors');
        expect($content)->not()->toContain('id="checkoutErrors"');
    });

    test('P2-3: checkout GET multi_city 2 rute valid menampilkan Rute 1 & Rute 2 (200)', function () {
        $user = User::factory()->create(['role' => 'buyer']);
        $leg1 = p2MakeFlight();
        $dps = Airport::where('iata_code', 'DPS')->first();
        $cgk = Airport::where('iata_code', 'CGK')->first();
        $leg2 = p2MakeFlight([
            'departure_airport_id' => $dps->id,
            'arrival_airport_id' => $cgk->id,
            'departure_time' => now()->addDays(3),
            'arrival_time' => now()->addDays(3)->addHours(2),
        ]);

        $response = $this->actingAs($user)->get(p2GetWithQuery('/checkout', [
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

    test('P2-3: admin update status flash pesan sukses konsisten (redirect + flash)', function () {
        $admin = User::factory()->create(['role' => 'admin']);
        $flight = p2MakeFlight();
        $buyer = User::factory()->create(['role' => 'buyer']);
        $booking = Booking::factory()->create([
            'user_id' => $buyer->id,
            'flight_id' => $flight->id,
            'order_status' => OrderStatusTransitionService::FULFILLMENT_AWAITING_TICKET,
        ]);

        $response = $this->actingAs($admin)
            ->post('/admin/order/'.$booking->id.'/update', [
                'order_status' => OrderStatusTransitionService::FULFILLMENT_TICKET_UPLOADED,
                'admin_notes' => 'Uji flash pesan P2-3',
            ]);

        $response->assertRedirect();
        $response->assertSessionHas('success');
        $booking->refresh();
        expect($booking->order_status)->toBe(OrderStatusTransitionService::FULFILLMENT_TICKET_UPLOADED);
    });

    test('P2-3: admin upload tiket flash pesan sukses dan tidak mengubah pembayaran', function () {
        Storage::fake('private');

        $admin = User::factory()->create(['role' => 'admin']);
        $flight = p2MakeFlight();
        $buyer = User::factory()->create(['role' => 'buyer']);
        $booking = Booking::factory()->create([
            'user_id' => $buyer->id,
            'flight_id' => $flight->id,
            'payment_status' => OrderStatusTransitionService::PAYMENT_PENDING,
            'order_status' => OrderStatusTransitionService::FULFILLMENT_AWAITING_TICKET,
            'ticket_file_path' => null,
        ]);

        $response = $this->actingAs($admin)
            ->post('/admin/order/'.$booking->id.'/upload-ticket', [
                'ticket_file' => UploadedFile::fake()->create('ticket.pdf', 10),
            ]);

        $response->assertRedirect();
        $response->assertSessionHas('success');

        $booking->refresh();
        expect($booking->order_status)->toBe(OrderStatusTransitionService::FULFILLMENT_TICKET_UPLOADED);
        expect($booking->payment_status)->toBe(OrderStatusTransitionService::PAYMENT_PENDING);
    });
});

/* -------------------------------------------------------------------------- */
/* P2-2 / P2-3: tabel, filter, dan pagination admin mempertahankan state      */
/* -------------------------------------------------------------------------- */

describe('P2-2/P2-3: tabel, filter, pagination admin', function () {
    test('P2-2: tabel admin mempertahankan state filter saat pagination', function () {
        $admin = User::factory()->create(['role' => 'admin']);
        $flight = p2MakeFlight();
        $user = User::factory()->create(['role' => 'buyer']);

        Booking::factory()->count(30)->create([
            'user_id' => $user->id,
            'flight_id' => $flight->id,
        ]);

        $response = $this->actingAs($admin)
            ->get(p2GetWithQuery('/admin/dashboard', ['search' => $user->name]));

        $response->assertStatus(200);
        $content = $response->getContent();

        // Nilai filter tetap terisi di input pencarian.
        expect($content)->toContain('value="'.e($user->name).'"');
        // Pagination membawa parameter filter (appends query).
        expect(str_contains($content, 'search='))->toBeTrue();
        // Total hasil akurat.
        expect($content)->toContain('Hasil: <strong>30</strong> data');
    });
});

/* -------------------------------------------------------------------------- */
/* P2-2: modal destructive memiliki atribut aksesibilitas                     */
/* -------------------------------------------------------------------------- */

describe('P2-2: aksesibilitas modal destructive', function () {
    test('P2-2: komponen confirm-modal punya atribut aksesibilitas (role dialog, aria-modal, label)', function () {
        $path = resource_path('views/components/confirm-modal.blade.php');
        $content = file_get_contents($path);

        expect($content)->toContain('role="dialog"');
        expect($content)->toContain('aria-modal="true"');
        expect($content)->toContain('aria-labelledby');
        expect($content)->toContain('aria-describedby');
        // Escape untuk tutup ditangani lewat keydown Escape di dalam komponen.
        expect($content)->toContain("'Escape'");
    });

    test('P2-2: halaman admin flight (tombol hapus) render 200 dengan modal konfirmasi', function () {
        $admin = User::factory()->create(['role' => 'admin']);
        $flight = p2MakeFlight();

        $response = $this->actingAs($admin)->get('/admin/flights');
        $response->assertStatus(200);
        expect($response->getContent())->toContain('Hapus Jadwal');
    });
});

/* -------------------------------------------------------------------------- */
/* P2-1: boundary Form Request                                                */
/* -------------------------------------------------------------------------- */

describe('P2-1: Form Request boundary', function () {
    test('P2-1: StoreBookingRequest tolak total_passengers berbeda dengan jumlah penumpang', function () {
        $flight = p2MakeFlight();
        $user = User::factory()->create(['role' => 'buyer']);

        $response = $this->actingAs($user)
            ->post('/checkout/store', [
                'flight_id' => $flight->id,
                'trip_type' => 'one_way',
                'total_passengers' => 3,
                'insurance' => 0,
                'baggage' => 0,
                'contact_name' => 'X',
                'contact_email' => 'x@x.test',
                'contact_phone' => '08123456789',
                'terms_agreement' => true,
                'passengers' => [
                    ['type' => 'adult', 'full_name' => 'A', 'ktp_number' => '123', 'passport_number' => 'B', 'dob' => '1990-01-01', 'nationality' => 'ID', 'ktp_file' => UploadedFile::fake()->image('a.jpg'), 'passport_file' => UploadedFile::fake()->image('b.jpg')],
                ],
            ]);

        $response->assertSessionHasErrors('total_passengers');
    });

    test('P2-1: StoreBookingRequest menolak multi_city tanpa return_flight_id', function () {
        $flight = p2MakeFlight();
        $user = User::factory()->create(['role' => 'buyer']);

        $response = $this->actingAs($user)
            ->post('/checkout/store', [
                'flight_id' => $flight->id,
                'trip_type' => 'multi_city',
                'total_passengers' => 1,
                'insurance' => 0,
                'baggage' => 0,
                'contact_name' => 'X',
                'contact_email' => 'x@x.test',
                'contact_phone' => '08123456789',
                'terms_agreement' => true,
                'passengers' => [
                    ['type' => 'adult', 'full_name' => 'A', 'ktp_number' => '123', 'passport_number' => 'B', 'dob' => '1990-01-01', 'nationality' => 'ID', 'ktp_file' => UploadedFile::fake()->image('a.jpg'), 'passport_file' => UploadedFile::fake()->image('b.jpg')],
                ],
            ]);

        $response->assertSessionHasErrors('return_flight_id');
    });

    test('P2-1: SearchFlightRequest terima query pencarian yang valid', function () {
        $flight = p2MakeFlight();

        $response = $this->get(p2GetWithQuery('/search', [
            'departure_airport_id' => $flight->departure_airport_id,
            'arrival_airport_id' => $flight->arrival_airport_id,
            'departure_date' => now()->addDays(2)->format('Y-m-d'),
            'trip_type' => 'one_way',
            'adults' => 1,
            'children' => 0,
            'infants' => 0,
            'flight_class' => 'Ekonomi',
        ]));

        $response->assertStatus(200);
    });

    test('P2-1: StoreFlightRequest tolak bandara asal sama dengan tujuan', function () {
        $admin = User::factory()->create(['role' => 'admin']);
        $airport = Airport::factory()->create(['iata_code' => 'XYZ', 'status' => 'active']);

        $response = $this->actingAs($admin)
            ->post('/admin/flights/store', [
                'airline_id' => Airline::factory()->create()->id,
                'departure_airport_id' => $airport->id,
                'arrival_airport_id' => $airport->id,
                'flight_number' => 'QZ123',
                'airplane_name' => 'Boeing 737',
                'available_seats' => 100,
                'departure_time' => now()->addDays(2)->format('Y-m-d H:i:s'),
                'arrival_time' => now()->addDays(2)->addHours(2)->format('Y-m-d H:i:s'),
                'class' => 'Ekonomi',
                'price' => 500000,
            ]);

        $response->assertSessionHasErrors();
    });
});

/* -------------------------------------------------------------------------- */
/* P2-1/P2-2: Policy boundary                                                 */
/* -------------------------------------------------------------------------- */

describe('P2-1/P2-2: Policy authorization', function () {
    test('P2-1: pemilik booking dapat melihat bookingnya sendiri', function () {
        $user = User::factory()->create(['role' => 'buyer']);
        $flight = p2MakeFlight();
        $booking = Booking::factory()->create(['user_id' => $user->id, 'flight_id' => $flight->id]);

        expect(Gate::forUser($user)->allows('view', $booking))->toBeTrue();
    });

    test('P2-1: user lain tidak dapat melihat booking milik orang lain', function () {
        $owner = User::factory()->create(['role' => 'buyer']);
        $attacker = User::factory()->create(['role' => 'buyer']);
        $flight = p2MakeFlight();
        $booking = Booking::factory()->create(['user_id' => $owner->id, 'flight_id' => $flight->id]);

        expect(Gate::forUser($attacker)->allows('view', $booking))->toBeFalse();
    });

    test('P2-1: admin dapat melihat semua booking', function () {
        $admin = User::factory()->create(['role' => 'admin']);
        $user = User::factory()->create(['role' => 'buyer']);
        $flight = p2MakeFlight();
        $booking = Booking::factory()->create(['user_id' => $user->id, 'flight_id' => $flight->id]);

        expect(Gate::forUser($admin)->allows('view', $booking))->toBeTrue();
    });

    test('P2-1: buyer tidak dapat memanggil operasi admin (viewAny booking)', function () {
        $buyer = User::factory()->create(['role' => 'buyer']);
        expect(Gate::forUser($buyer)->allows('viewAny'))->toBeFalse();
    });

    test('P2-1: pemilik booking dapat mengunduh dokumen identitasnya; user lain gagal', function () {
        Storage::fake('private');

        $owner = User::factory()->create(['role' => 'buyer']);
        $attacker = User::factory()->create(['role' => 'buyer']);
        $flight = p2MakeFlight();
        $booking = Booking::factory()->create(['user_id' => $owner->id, 'flight_id' => $flight->id]);

        $passenger = Passenger::factory()->create([
            'booking_id' => $booking->id,
            'ktp_path' => 'documents/ktp/ktp_owner.jpg',
        ]);
        Storage::disk('private')->put('documents/ktp/ktp_owner.jpg', 'dummy');

        expect(Gate::forUser($owner)->allows('download', $passenger))->toBeTrue();
        expect(Gate::forUser($attacker)->allows('download', $passenger))->toBeFalse();

        // Admin dapat mengunduh.
        $admin = User::factory()->create(['role' => 'admin']);
        expect(Gate::forUser($admin)->allows('download', $passenger))->toBeTrue();
    });
});
