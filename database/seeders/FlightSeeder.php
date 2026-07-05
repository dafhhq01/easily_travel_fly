<?php

namespace Database\Seeders;

use App\Models\Flight;
use App\Models\Airline;
use App\Models\Airport;
use Illuminate\Database\Seeder;
use Carbon\Carbon;

class FlightSeeder extends Seeder
{
    public function run(): void
    {
        // Ambil ID bandara & maskapai
        $cgk = Airport::where('iata_code', 'CGK')->first()->id;
        $sub = Airport::where('iata_code', 'SUB')->first()->id;
        $dps = Airport::where('iata_code', 'DPS')->first()->id;

        $garuda = Airline::where('iata_code', 'GA')->first()->id;
        $airasia = Airline::where('iata_code', 'QZ')->first()->id;

        // Tanggal besok
        $tomorrow = Carbon::tomorrow();

        // Garuda Indonesia
        Flight::create([
            'airline_id' => $garuda,
            'departure_airport_id' => $cgk,
            'arrival_airport_id' => $dps,
            'flight_number' => 'GA-402',
            'airplane_name' => 'Boeing 737-800 NG',
            'departure_time' => $tomorrow->copy()->setHour(21)->setMinute(30),
            'arrival_time' => $tomorrow->copy()->setHour(23)->setMinute(00),
            'class' => 'Ekonomi',
            'price' => 1450000,
            'is_available' => true,
        ]);

        // AirAsia (tiba lewat tengah malam)
        Flight::create([
            'airline_id' => $airasia,
            'departure_airport_id' => $cgk,
            'arrival_airport_id' => $dps,
            'flight_number' => 'QZ-7510',
            'airplane_name' => 'Airbus A330-300',
            'departure_time' => $tomorrow->copy()->setHour(23)->setMinute(15),
            'arrival_time' => $tomorrow->copy()->addDay()->setHour(01)->setMinute(45),
            'class' => 'Ekonomi',
            'price' => 890000,
            'is_available' => true,
        ]);
    }
}