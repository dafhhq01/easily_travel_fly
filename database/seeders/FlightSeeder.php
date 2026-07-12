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
        $cgk = Airport::where('iata_code', 'CGK')->first()->id ?? 1;
        $sub = Airport::where('iata_code', 'SUB')->first()->id ?? 2;
        $dps = Airport::where('iata_code', 'DPS')->first()->id ?? 3;

        $garuda = Airline::where('iata_code', 'GA')->first()->id ?? 1;
        $airasia = Airline::where('iata_code', 'QZ')->first()->id ?? 2;

        // TANGGAL KEBERANGKATAN (Besok)
        $outboundDate = Carbon::now('Asia/Jakarta')->addDay()->startOfDay();

        // TANGGAL KEPULANGAN (4 Hari setelah hari ini)
        $returnDate = Carbon::now('Asia/Jakarta')->addDays(4)->startOfDay();

        // ==========================================
        // 1. TIKET PERGI (CGK -> DPS) - BESOK
        // ==========================================
        Flight::create([
            'airline_id' => $garuda,
            'departure_airport_id' => $cgk,
            'arrival_airport_id' => $dps,
            'flight_number' => 'GA-402',
            'airplane_name' => 'Boeing 737-800 NG',
            'departure_time' => $outboundDate->copy()->setHour(9)->setMinute(30),
            'arrival_time' => $outboundDate->copy()->setHour(12)->setMinute(20),
            'class' => 'Ekonomi',
            'price' => 1450000,
            'is_available' => true,
            'available_seats' => 50,
        ]);

        Flight::create([
            'airline_id' => $airasia,
            'departure_airport_id' => $cgk,
            'arrival_airport_id' => $dps,
            'flight_number' => 'QZ-7510',
            'airplane_name' => 'Airbus A320',
            'departure_time' => $outboundDate->copy()->setHour(14)->setMinute(15),
            'arrival_time' => $outboundDate->copy()->setHour(17)->setMinute(00),
            'class' => 'Ekonomi',
            'price' => 890000,
            'is_available' => true,
            'available_seats' => 50,
        ]);

        // ==========================================
        // 2. TIKET PULANG (DPS -> CGK) - 4 HARI LAGI
        // ==========================================
        Flight::create([
            'airline_id' => $garuda,
            'departure_airport_id' => $dps,
            'arrival_airport_id' => $cgk,
            'flight_number' => 'GA-405',
            'airplane_name' => 'Boeing 737-800 NG',
            'departure_time' => $returnDate->copy()->setHour(13)->setMinute(00),
            'arrival_time' => $returnDate->copy()->setHour(13)->setMinute(50), // Waktu lokal JKT lebih lambat 1 jam dari WITA
            'class' => 'Ekonomi',
            'price' => 1550000, // Harga tiket pulang sengaja dibedakan dikit buat testing
            'is_available' => true,
            'available_seats' => 50,
        ]);

        Flight::create([
            'airline_id' => $airasia,
            'departure_airport_id' => $dps,
            'arrival_airport_id' => $cgk,
            'flight_number' => 'QZ-7511',
            'airplane_name' => 'Airbus A320',
            'departure_time' => $returnDate->copy()->setHour(19)->setMinute(30),
            'arrival_time' => $returnDate->copy()->setHour(20)->setMinute(15),
            'class' => 'Ekonomi',
            'price' => 920000,
            'is_available' => true,
            'available_seats' => 50,
        ]);

        // ==========================================
        // 3. TIKET RANDOM (SUB -> DPS) UNTUK KATALOG
        // ==========================================
        Flight::create([
            'airline_id' => $garuda,
            'departure_airport_id' => $sub,
            'arrival_airport_id' => $dps,
            'flight_number' => 'GA-303',
            'airplane_name' => 'Boeing 737-800 NG',
            'departure_time' => $outboundDate->copy()->setHour(10)->setMinute(00),
            'arrival_time' => $outboundDate->copy()->setHour(12)->setMinute(00),
            'class' => 'Ekonomi',
            'price' => 1100000,
            'is_available' => true,
            'available_seats' => 50,
        ]);
    }
}
