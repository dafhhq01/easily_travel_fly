<?php

namespace Database\Factories;

use App\Models\Flight;
use Illuminate\Database\Eloquent\Factories\Factory;
use Illuminate\Support\Carbon;

/**
 * @extends \Illuminate\Database\Eloquent\Factories\Factory<\App\Models\Flight>
 */
class FlightFactory extends Factory
{
    protected $model = Flight::class;

    public function definition(): array
    {
        $departure = Carbon::now('Asia/Jakarta')->addDays(2)->setHour(8)->setMinute(0);

        return [
            'airline_id' => \App\Models\Airline::factory(),
            'departure_airport_id' => \App\Models\Airport::factory(),
            'arrival_airport_id' => \App\Models\Airport::factory(),
            'flight_number' => strtoupper(fake()->bothify('??')) . rand(100, 999),
            'airplane_name' => 'Boeing 737-800',
            'departure_time' => $departure,
            'arrival_time' => Carbon::parse($departure)->addHours(2),
            'class' => 'Ekonomi',
            'price' => 1000000,
            'is_available' => true,
            'available_seats' => 100,
            'luggage_capacity' => 15,
            'status' => 'active',
        ];
    }
}
