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
        // 1. DATABASE HARGA UTAMA (Dari datamu sebelumnya)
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
                'origins' => ['SUB', 'CGK'],
                'routes' => [
                    ['dest' => 'SIN', 'eco' => 2.9, 'biz' => 8.5],
                    ['dest' => 'BKK', 'eco' => 3.8, 'biz' => 10.2],
                    ['dest' => 'HKG', 'eco' => 4.6, 'biz' => 12.5],
                    ['dest' => 'PEK', 'eco' => 5.6, 'biz' => 15.0],
                    ['dest' => 'MEL', 'eco' => 8.1, 'biz' => 22.0],
                    ['dest' => 'FRA', 'eco' => 12.6, 'biz' => 35.0],
                    ['dest' => 'LAX', 'eco' => 11.7, 'biz' => 38.0],
                    ['dest' => 'JFK', 'eco' => 23.4, 'biz' => 55.0],
                ]
            ],
            [
                'airline' => 'NH',
                'origins' => ['CGK'],
                'routes' => [
                    ['dest' => 'HND', 'eco' => 4.7, 'biz' => 19.5],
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
                'origins' => ['CGK', 'DPS', 'SUB'],
                'routes' => [
                    ['dest' => 'DPS', 'eco' => 1.5, 'biz' => 4.5],
                    ['dest' => 'SUB', 'eco' => 1.1, 'biz' => 3.2],
                    ['dest' => 'LBJ', 'eco' => 1.6, 'biz' => 4.8],
                    ['dest' => 'LOP', 'eco' => 1.2, 'biz' => 3.5],
                    ['dest' => 'KNO', 'eco' => 1.4, 'biz' => 4.0],
                    ['dest' => 'UPG', 'eco' => 1.3, 'biz' => 3.8],
                    ['dest' => 'PDG', 'eco' => 1.5, 'biz' => 4.2],
                    ['dest' => 'BTH', 'eco' => 1.1, 'biz' => 3.0],
                    ['dest' => 'PKU', 'eco' => 1.2, 'biz' => 3.5],
                    ['dest' => 'BPN', 'eco' => 1.4, 'biz' => 4.1],
                    ['dest' => 'HND', 'eco' => 5.3, 'biz' => 18.5],
                    ['dest' => 'ICN', 'eco' => 5.4, 'biz' => 17.5],
                    ['dest' => 'CDG', 'eco' => 9.6, 'biz' => 28.0],
                    ['dest' => 'KIX', 'eco' => 5.5, 'biz' => 18.0],
                    ['dest' => 'BKK', 'eco' => 2.9, 'biz' => 7.5],
                    ['dest' => 'SIN', 'eco' => 2.4, 'biz' => 6.5],
                    ['dest' => 'SYD', 'eco' => 7.7, 'biz' => 21.0],
                    ['dest' => 'HKG', 'eco' => 3.9, 'biz' => 11.0],
                    ['dest' => 'AMS', 'eco' => 7.6, 'biz' => 26.0],
                    ['dest' => 'MEL', 'eco' => 7.1, 'biz' => 20.5],
                ]
            ],
            [
                'airline' => 'CX',
                'origins' => ['CGK', 'DPS'],
                'routes' => [
                    ['dest' => 'HKG', 'eco' => 3.5, 'biz' => 10.5],
                    ['dest' => 'TPE', 'eco' => 4.2, 'biz' => 12.0],
                    ['dest' => 'PVG', 'eco' => 4.8, 'biz' => 14.0],
                    ['dest' => 'HND', 'eco' => 5.2, 'biz' => 16.5],
                    ['dest' => 'ICN', 'eco' => 5.1, 'biz' => 15.5],
                    ['dest' => 'MXP', 'eco' => 9.5, 'biz' => 28.0],
                    ['dest' => 'LAX', 'eco' => 9.7, 'biz' => 32.0],
                    ['dest' => 'JFK', 'eco' => 14.8, 'biz' => 45.0],
                ]
            ],
            [
                'airline' => 'JL',
                'origins' => ['CGK'],
                'routes' => [
                    ['dest' => 'HND', 'eco' => 5.5, 'biz' => 19.0],
                    ['dest' => 'KIX', 'eco' => 5.7, 'biz' => 19.5],
                    ['dest' => 'NGO', 'eco' => 5.7, 'biz' => 19.5],
                    ['dest' => 'CTS', 'eco' => 5.8, 'biz' => 20.0],
                    ['dest' => 'FUK', 'eco' => 5.8, 'biz' => 20.0],
                    ['dest' => 'SFO', 'eco' => 11.9, 'biz' => 35.0],
                    ['dest' => 'LAX', 'eco' => 12.5, 'biz' => 36.0],
                    ['dest' => 'JFK', 'eco' => 14.3, 'biz' => 42.0],
                    ['dest' => 'YVR', 'eco' => 13.8, 'biz' => 39.0],
                ]
            ],

            // 2. TAMBAHAN KHUSUS MULTI-CITY HUBS (Agar rute lanjutan tidak kosong)
            [
                'airline' => 'SQ',
                'origins' => ['SIN'],
                'routes' => [
                    ['dest' => 'HND', 'eco' => 4.5, 'biz' => 16.0],
                    ['dest' => 'ICN', 'eco' => 4.2, 'biz' => 15.0],
                    ['dest' => 'HKG', 'eco' => 3.2, 'biz' => 11.0],
                    ['dest' => 'BKK', 'eco' => 1.8, 'biz' => 6.0],
                    ['dest' => 'DPS', 'eco' => 2.5, 'biz' => 7.5],
                ]
            ],
            [
                'airline' => 'GA',
                'origins' => ['DPS'],
                'routes' => [
                    ['dest' => 'SUB', 'eco' => 0.9, 'biz' => 2.5],
                    ['dest' => 'LBJ', 'eco' => 1.1, 'biz' => 3.0],
                    ['dest' => 'SIN', 'eco' => 2.2, 'biz' => 6.0],
                ]
            ],
            [
                'airline' => 'CX',
                'origins' => ['HKG'],
                'routes' => [
                    ['dest' => 'HND', 'eco' => 3.8, 'biz' => 12.0],
                    ['dest' => 'ICN', 'eco' => 3.5, 'biz' => 11.5],
                    ['dest' => 'TPE', 'eco' => 2.1, 'biz' => 7.0],
                ]
            ]
        ];

        // ENGINE SEEDER DENGAN LOOPING 7 HARI KE DEPAN
        foreach ($flightData as $data) {
            $airline = Airline::where('iata_code', $data['airline'])->first();
            if (!$airline) continue;

            foreach ($data['origins'] as $originIata) {
                $origin = Airport::where('iata_code', $originIata)->first();
                if (!$origin) continue;

                foreach ($data['routes'] as $route) {
                    $dest = Airport::where('iata_code', $route['dest'])->first();
                    if (!$dest || $origin->id === $dest->id) continue;

                    // LOOPING HARI: Generate jadwal dari Besok (H+1) sampai H+7
                    for ($day = 1; $day <= 7; $day++) {
                        // Jam berangkat dibuat bervariasi (Pagi, Siang, Sore)
                        $hours = [8, 11, 14, 17, 20];
                        $selectedHour = $hours[array_rand($hours)];

                        $flightDate = Carbon::now('Asia/Jakarta')->addDays($day)->setHour($selectedHour)->setMinute(0);

                        $flightNumOut = $airline->iata_code . '-' . rand(100, 999);
                        $flightNumIn  = $airline->iata_code . '-' . rand(100, 999);

                        // --- KELAS EKONOMI ---
                        $this->createFlight($airline->id, $origin->id, $dest->id, $flightNumOut, $flightDate, 'Ekonomi', $route['eco'] * 1000000);
                        $this->createFlight($airline->id, $dest->id, $origin->id, $flightNumIn, $flightDate->copy()->addHours(2), 'Ekonomi', $route['eco'] * 1000000);

                        // --- KELAS BISNIS (Jika ada) ---
                        if (isset($route['biz'])) {
                            $this->createFlight($airline->id, $origin->id, $dest->id, $flightNumOut, $flightDate, 'Business', $route['biz'] * 1000000);
                            $this->createFlight($airline->id, $dest->id, $origin->id, $flightNumIn, $flightDate->copy()->addHours(2), 'Business', $route['biz'] * 1000000);
                        }
                    }
                }
            }
        }
    }

    private function createFlight($airlineId, $depId, $arrId, $flightNum, $time, $class, $price)
    {
        // Durasi penerbangan disimulasikan 2 sampai 12 jam
        $durationHours = rand(2, 12);

        Flight::create([
            'airline_id'           => $airlineId,
            'departure_airport_id' => $depId,
            'arrival_airport_id'   => $arrId,
            'flight_number'        => $flightNum,
            'airplane_name'        => 'Boeing 777-300ER',
            'departure_time'       => $time,
            'arrival_time'         => $time->copy()->addHours($durationHours),
            'class'                => $class,
            'price'                => $price,
            'is_available'         => true,
            'available_seats'      => $class === 'Business' ? 20 : 150,
        ]);
    }
}
