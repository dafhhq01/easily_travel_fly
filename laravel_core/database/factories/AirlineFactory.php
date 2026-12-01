<?php

namespace Database\Factories;

use App\Models\Airline;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends \Illuminate\Database\Eloquent\Factories\Factory<\App\Models\Airline>
 */
class AirlineFactory extends Factory
{
    protected $model = Airline::class;

    public function definition(): array
    {
        return [
            'name' => fake()->company() . ' Airlines',
            'iata_code' => fake()->unique()->bothify('??'),
            'logo_path' => 'logos/' . fake()->bothify('??') . '.png',
            'is_active' => true,
            'status' => 'active',
        ];
    }
}
