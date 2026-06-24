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
        // Ambil ID bandara & maskapai yang sudah kita buat di MasterDataSeeder kemarin
        $cgk = Airport::where('iata_code', 'CGK')->first()->id;
        $sub = Airport::where('iata_code', 'SUB')->first()->id;
        $dps = Airport::where('iata_code', 'DPS')->first()->id;

        $garuda = Airline::where('iata_code', 'GA')->first()->id;
        $airasia = Airline::where('iata_code', 'QZ')->first()->id;

        // Jadwal untuk HARI INI dan BESOK agar lolos guard tanggal
        Flight::create([
            'airline_id' => $garuda,
            'departure_airport_id' => $cgk, // Jakarta
            'arrival_airport_id' => $dps,   // Bali
            'flight_number' => 'GA-402',
            'departure_time' => Carbon::today()->setHour(07)->setMinute(30),
            'arrival_time' => Carbon::today()->setHour(10)->setMinute(20),
            'class' => 'Ekonomi',
            'price' => 1450000,
            'is_available' => true,
        ]);

        Flight::create([
            'airline_id' => $airasia,
            'departure_airport_id' => $cgk, // Jakarta
            'arrival_airport_id' => $dps,   // Bali
            'flight_number' => 'QZ-7510',
            'departure_time' => Carbon::today()->setHour(13)->setMinute(15),
            'arrival_time' => Carbon::today()->setHour(16)->setMinute(05),
            'class' => 'Ekonomi',
            'price' => 890000,
            'is_available' => true,
        ]);
    }
}