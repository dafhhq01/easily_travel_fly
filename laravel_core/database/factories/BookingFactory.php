<?php

namespace Database\Factories;

use App\Models\Booking;
use Illuminate\Database\Eloquent\Factories\Factory;
use Illuminate\Support\Str;

/**
 * @extends \Illuminate\Database\Eloquent\Factories\Factory<\App\Models\Booking>
 */
class BookingFactory extends Factory
{
    protected $model = Booking::class;

    public function definition(): array
    {
        return [
            'user_id' => \App\Models\User::factory(),
            'booking_code' => 'EAS-' . \Illuminate\Support\Carbon::now()->format('Ymd') . '-' . strtoupper(Str::random(4)),
            'contact_name' => fake()->name(),
            'contact_email' => fake()->safeEmail(),
            'contact_phone' => fake()->phoneNumber(),
            'trip_type' => 'one_way',
            'flight_id' => \App\Models\Flight::factory(),
            'return_flight_id' => null,
            'insurance_price' => 0,
            'baggage_price' => 0,
            'total_price' => 1000000,
            'payment_status' => 'pending',
            'order_status' => 'awaiting_ticket',
            'midtrans_snap_token' => null,
            'midtrans_order_id' => null,
            'ticket_file_path' => null,
            'admin_notes' => null,
            'paid_at' => null,
        ];
    }
}
