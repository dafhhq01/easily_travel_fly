<?php

namespace Database\Factories;

use App\Models\Airport;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends \Illuminate\Database\Eloquent\Factories\Factory<\App\Models\Airport>
 */
class AirportFactory extends Factory
{
    protected $model = Airport::class;

    public function definition(): array
    {
        $city = fake()->city();

        return [
            'airport_name' => $city . ' International',
            'iata_code' => fake()->unique()->bothify('???'),
            'city_name' => $city,
            'country' => fake()->country(),
            'image_path' => 'destinations/' . fake()->slug() . '.jpg',
            'is_popular' => true,
            'status' => 'active',
        ];
    }
}
