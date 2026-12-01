<?php

namespace Database\Factories;

use App\Models\Passenger;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends \Illuminate\Database\Eloquent\Factories\Factory<\App\Models\Passenger>
 */
class PassengerFactory extends Factory
{
    protected $model = Passenger::class;

    public function definition(): array
    {
        return [
            'booking_id' => \App\Models\Booking::factory(),
            'type' => 'adult',
            'full_name' => fake()->name(),
            'ktp_number' => fake()->numerify('###############'),
            'passport_number' => strtoupper(fake()->bothify('A######')),
            'ktp_path' => null,
            'passport_path' => null,
            'dob' => fake()->dateTimeBetween('-60 years', '-18 years')->format('Y-m-d'),
            'nationality' => 'Indonesia',
            'phone_emergency' => fake()->phoneNumber(),
        ];
    }
}
