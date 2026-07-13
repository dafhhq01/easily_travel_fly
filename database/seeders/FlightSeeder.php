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
        // Tanggal: Besok jam 10 pagi, Pulang: 4 Hari lagi jam 2 siang
        $outboundDate = Carbon::now('Asia/Jakarta')->addDay()->setHour(10)->setMinute(0);
        $returnDate = Carbon::now('Asia/Jakarta')->addDays(4)->setHour(14)->setMinute(0);

        // DATABASE HARGA (Sesuai List, harga dalam hitungan Juta (cth: 2.1 = 2,100,000))
        $flightData = [
            [
                'airline' => 'PR',
                'origins' => ['CGK'],
                'routes' => [
                    ['dest' => 'MNL', 'eco' => 2.1, 'biz' => 8.9],
                    ['dest' => 'XMN', 'eco' => 2.4, 'biz' => 9.2],
                    ['dest' => 'PER', 'eco' => 3.7, 'biz' => 12.2],
                    ['dest' => 'LAX', 'eco' => 6.7, 'biz' => 25.6],
                    ['dest' => 'SFO', 'eco' => 6.7, 'biz' => 25.8],
                    ['dest' => 'SEA', 'eco' => 6.7, 'biz' => 26.2],
                    ['dest' => 'YVR', 'eco' => 8.2, 'biz' => 21.8],
                ]
            ],
            [
                'airline' => 'EY',
                'origins' => ['CGK'],
                'routes' => [
                    ['dest' => 'IST', 'eco' => 7.7, 'biz' => 27.9],
                    ['dest' => 'ZRH', 'eco' => 7.9, 'biz' => 28.7],
                    ['dest' => 'MXP', 'eco' => 7.7, 'biz' => 28.7],
                    ['dest' => 'CDG', 'eco' => 7.9, 'biz' => 29.9],
                    ['dest' => 'VIE', 'eco' => 8.1, 'biz' => 27.7],
                    ['dest' => 'BCN', 'eco' => 8.7, 'biz' => 27.7],
                    ['dest' => 'AMS', 'eco' => 8.4, 'biz' => 28.9],
                    ['dest' => 'LHR', 'eco' => 9.5, 'biz' => 32.8],
                ]
            ],
            [
                'airline' => 'EK',
                'origins' => ['CGK'],
                'routes' => [
                    ['dest' => 'IST', 'eco' => 7.1],
                    ['dest' => 'MXP', 'eco' => 8.7],
                    ['dest' => 'FCO', 'eco' => 8.7],
                    ['dest' => 'ZRH', 'eco' => 9.4],
                    ['dest' => 'CDG', 'eco' => 9.7],
                    ['dest' => 'FRA', 'eco' => 10.9],
                    ['dest' => 'AMS', 'eco' => 9.9],
                    ['dest' => 'LHR', 'eco' => 13.7],
                ]
            ],
            [
                'airline' => 'QF',
                'origins' => ['CGK'],
                'routes' => [
                    ['dest' => 'MEL', 'eco' => 5.4, 'biz' => 24.7],
                    ['dest' => 'SYD', 'eco' => 5.9, 'biz' => 27.0],
                    ['dest' => 'PER', 'eco' => 6.9, 'biz' => 22.7],
                    ['dest' => 'BNE', 'eco' => 7.3, 'biz' => 29.7],
                    ['dest' => 'ADL', 'eco' => 7.3, 'biz' => 29.7],
                    ['dest' => 'CHC', 'eco' => 7.7, 'biz' => 31.7],
                    ['dest' => 'AKL', 'eco' => 7.9, 'biz' => 32.7],
                    ['dest' => 'WLG', 'eco' => 8.1, 'biz' => 33.7],
                ]
            ],
            [
                'airline' => 'QR',
                'origins' => ['CGK'],
                'routes' => [
                    ['dest' => 'IST', 'eco' => 6.9, 'biz' => 24.7],
                    ['dest' => 'FCO', 'eco' => 8.0, 'biz' => 24.9],
                    ['dest' => 'ATH', 'eco' => 8.4, 'biz' => 22.9],
                    ['dest' => 'MXP', 'eco' => 7.9, 'biz' => 24.1],
                    ['dest' => 'ZRH', 'eco' => 8.7, 'biz' => 25.7],
                    ['dest' => 'CDG', 'eco' => 9.9, 'biz' => 27.9],
                    ['dest' => 'MUC', 'eco' => 8.9, 'biz' => 28.3],
                    ['dest' => 'AMS', 'eco' => 10.7, 'biz' => 23.9],
                    ['dest' => 'LHR', 'eco' => 10.7, 'biz' => 37.9],
                ]
            ],
            [
                'airline' => 'SQ',
                'origins' => ['SUB'],
                'routes' => [
                    ['dest' => 'SIN', 'eco' => 3.0],
                    ['dest' => 'BKK', 'eco' => 3.8],
                    ['dest' => 'HKG', 'eco' => 4.6],
                    ['dest' => 'PEK', 'eco' => 5.6],
                    ['dest' => 'FRA', 'eco' => 12.6],
                    ['dest' => 'JFK', 'eco' => 23.4],
                ]
            ],
            [
                'airline' => 'SQ',
                'origins' => ['CGK'],
                'routes' => [
                    ['dest' => 'SIN', 'eco' => 2.9],
                    ['dest' => 'BKK', 'eco' => 3.9],
                    ['dest' => 'HKG', 'eco' => 3.9],
                    ['dest' => 'MEL', 'eco' => 8.1],
                    ['dest' => 'CDG', 'eco' => 11.4],
                    ['dest' => 'LAX', 'eco' => 11.7],
                ]
            ],
            [
                'airline' => 'NH',
                'origins' => ['CGK'], // ANA
                'routes' => [
                    ['dest' => 'HND', 'eco' => 4.7], // Di list ga ada harga business Tokyo
                    ['dest' => 'KIX', 'eco' => 4.9, 'biz' => 21.4],
                    ['dest' => 'CTS', 'eco' => 4.9, 'biz' => 21.4],
                    ['dest' => 'HIJ', 'eco' => 4.9, 'biz' => 21.4],
                    ['dest' => 'NGO', 'eco' => 4.9, 'biz' => 21.4],
                    ['dest' => 'OKA', 'eco' => 4.9, 'biz' => 21.4],
                    ['dest' => 'FUK', 'eco' => 4.9, 'biz' => 21.4],
                    ['dest' => 'YVR', 'eco' => 8.8, 'biz' => 37.1],
                    ['dest' => 'JFK', 'eco' => 9.9, 'biz' => 43.2],
                ]
            ],
            [
                'airline' => 'GA',
                'origins' => ['CGK', 'DPS'], // Garuda Indonesia
                'routes' => [
                    ['dest' => 'DPS', 'eco' => 1.5],
                    ['dest' => 'LBJ', 'eco' => 1.6],
                    ['dest' => 'LOP', 'eco' => 1.2],
                    ['dest' => 'KNO', 'eco' => 1.4],
                    ['dest' => 'UPG', 'eco' => 1.3],
                    ['dest' => 'PDG', 'eco' => 1.5],
                    ['dest' => 'SUB', 'eco' => 1.1],
                    ['dest' => 'BTH', 'eco' => 1.1],
                    ['dest' => 'PKU', 'eco' => 1.2],
                    ['dest' => 'BPN', 'eco' => 1.4],
                    ['dest' => 'HND', 'eco' => 5.3],
                    ['dest' => 'ICN', 'eco' => 5.4],
                    ['dest' => 'CDG', 'eco' => 9.6],
                    ['dest' => 'KIX', 'eco' => 5.5],
                    ['dest' => 'BKK', 'eco' => 2.9],
                    ['dest' => 'SIN', 'eco' => 2.4],
                    ['dest' => 'SYD', 'eco' => 7.7],
                    ['dest' => 'HKG', 'eco' => 3.9],
                    ['dest' => 'AMS', 'eco' => 7.6],
                    ['dest' => 'MEL', 'eco' => 7.1],
                ]
            ],
            [
                'airline' => 'CX',
                'origins' => ['CGK'], // Cathay (CGK)
                'routes' => [
                    ['dest' => 'HKG', 'eco' => 3.3],
                    ['dest' => 'TPE', 'eco' => 4.0],
                    ['dest' => 'PVG', 'eco' => 4.7],
                    ['dest' => 'HND', 'eco' => 4.9],
                    ['dest' => 'ICN', 'eco' => 4.9],
                    ['dest' => 'MXP', 'eco' => 8.7],
                    ['dest' => 'LAX', 'eco' => 9.4],
                    ['dest' => 'JFK', 'eco' => 14.5],
                ]
            ],
            [
                'airline' => 'CX',
                'origins' => ['DPS'], // Cathay (DPS)
                'routes' => [
                    ['dest' => 'HKG', 'eco' => 4.8],
                    ['dest' => 'TPE', 'eco' => 4.4],
                    ['dest' => 'PVG', 'eco' => 5.1],
                    ['dest' => 'HND', 'eco' => 5.5],
                    ['dest' => 'ICN', 'eco' => 5.3],
                    ['dest' => 'MXP', 'eco' => 10.3],
                    ['dest' => 'LAX', 'eco' => 10.0],
                    ['dest' => 'JFK', 'eco' => 15.1],
                ]
            ],
            [
                'airline' => 'JL',
                'origins' => ['CGK'], // Japan Airlines
                'routes' => [
                    ['dest' => 'HND', 'eco' => 5.5],
                    ['dest' => 'KIX', 'eco' => 5.7],
                    ['dest' => 'NGO', 'eco' => 5.7],
                    ['dest' => 'CTS', 'eco' => 5.8],
                    ['dest' => 'FUK', 'eco' => 5.8],
                    ['dest' => 'SFO', 'eco' => 11.9],
                    ['dest' => 'LAX', 'eco' => 12.5],
                    ['dest' => 'JFK', 'eco' => 14.3],
                    ['dest' => 'YVR', 'eco' => 13.8],
                ]
            ],
        ];

        // ENGINE SEEDER (Membuat ratusan data secara otomatis)
        foreach ($flightData as $data) {
            $airline = Airline::where('iata_code', $data['airline'])->first();
            if (!$airline) continue;

            foreach ($data['origins'] as $originIata) {
                $origin = Airport::where('iata_code', $originIata)->first();
                if (!$origin) continue;

                foreach ($data['routes'] as $route) {
                    $dest = Airport::where('iata_code', $route['dest'])->first();
                    if (!$dest) continue; // Jika tujuan sama dgn asal, lewati
                    if ($origin->id === $dest->id) continue;

                    $flightNumOut = $airline->iata_code . '-' . rand(100, 999);
                    $flightNumIn = $airline->iata_code . '-' . rand(100, 999);

                    // --- KELAS EKONOMI ---
                    // Tiket Berangkat
                    $this->createFlight($airline->id, $origin->id, $dest->id, $flightNumOut, $outboundDate, 'Ekonomi', $route['eco'] * 1000000);
                    // Tiket Pulang
                    $this->createFlight($airline->id, $dest->id, $origin->id, $flightNumIn, $returnDate, 'Ekonomi', $route['eco'] * 1000000);

                    // --- KELAS BISNIS (Jika ada di daftar) ---
                    if (isset($route['biz'])) {
                        // Tiket Berangkat
                        $this->createFlight($airline->id, $origin->id, $dest->id, $flightNumOut, $outboundDate, 'Business', $route['biz'] * 1000000);
                        // Tiket Pulang
                        $this->createFlight($airline->id, $dest->id, $origin->id, $flightNumIn, $returnDate, 'Business', $route['biz'] * 1000000);
                    }
                }
            }
        }
    }

    /**
     * Fungsi Helper untuk menyederhanakan penulisan ke database
     */
    private function createFlight($airlineId, $depId, $arrId, $flightNum, $time, $class, $price)
    {
        Flight::create([
            'airline_id' => $airlineId,
            'departure_airport_id' => $depId,
            'arrival_airport_id' => $arrId,
            'flight_number' => $flightNum,
            'airplane_name' => 'Boeing 777-300ER', // Dummy name
            'departure_time' => $time,
            'arrival_time' => $time->copy()->addHours(rand(2, 10)), // Durasi random 2-10 jam
            'class' => $class,
            'price' => $price,
            'is_available' => true,
            'available_seats' => $class === 'Business' ? 20 : 150,
        ]);
    }
}
