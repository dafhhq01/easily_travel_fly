<?php

namespace Database\Seeders;

use App\Models\User;
use App\Models\Airline;
use App\Models\Airport;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;

class MasterDataSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        // 1. Buat Akun Dummy untuk Testing Auth
        // Akun Admin
        User::updateOrCreate(
            ['email' => 'admin@easilytravel.com'],
            [
                'name' => 'Super Admin Easily',
                'password' => Hash::make('password123'),
                'role' => 'admin',
            ]
        );

        // Akun Buyer/Pembeli
        User::updateOrCreate(
            ['email' => 'buyer@gmail.com'],
            [
                'name' => 'Budi Pembeli',
                'password' => Hash::make('password123'),
                'role' => 'buyer',
            ]
        );

        // 2. Seeding Master Data Maskapai (Airlines) - Sesuai Blueprint [cite: 52, 78]
        $airlines = [
            ['name' => 'Garuda Indonesia', 'iata_code' => 'GA', 'logo_path' => 'logos/garuda.png', 'is_active' => true],
            ['name' => 'Citilink', 'iata_code' => 'QG', 'logo_path' => 'logos/citilink.png', 'is_active' => true],
            ['name' => 'Lion Air', 'iata_code' => 'JT', 'logo_path' => 'logos/lionair.png', 'is_active' => true],
            ['name' => 'Batik Air', 'iata_code' => 'ID', 'logo_path' => 'logos/batikair.png', 'is_active' => true],
            ['name' => 'AirAsia Indonesia', 'iata_code' => 'QZ', 'logo_path' => 'logos/airasia.png', 'is_active' => true],
        ];

        foreach ($airlines as $airline) {
            Airline::updateOrCreate(['iata_code' => $airline['iata_code']], $airline);
        }

        // 3. Seeding Master Data Bandara (Airports) - Sesuai Blueprint [cite: 53, 78]
        $airports = [
            [
                'city_name' => 'Jakarta',
                'airport_name' => 'Soekarno-Hatta International Airport',
                'iata_code' => 'CGK',
                'country' => 'Indonesia',
                'image_path' => 'destinations/jakarta.jpg',
                'is_popular' => true
            ],
            [
                'city_name' => 'Surabaya',
                'airport_name' => 'Juanda International Airport',
                'iata_code' => 'SUB',
                'country' => 'Indonesia',
                'image_path' => 'destinations/surabaya.jpg',
                'is_popular' => true
            ],
            [
                'city_name' => 'Denpasar',
                'airport_name' => 'Ngurah Rai International Airport',
                'iata_code' => 'DPS',
                'country' => 'Indonesia',
                'image_path' => 'destinations/denpasar.jpg',
                'is_popular' => true
            ],
            [
                'city_name' => 'Medan',
                'airport_name' => 'Kualanamu International Airport',
                'iata_code' => 'KNO',
                'country' => 'Indonesia',
                'image_path' => 'destinations/medan.jpg',
                'is_popular' => true
            ],
            [
                'city_name' => 'Batam',
                'airport_name' => 'Hang Nadim International Airport',
                'iata_code' => 'BTH',
                'country' => 'Indonesia',
                'image_path' => 'destinations/batam.jpg',
                'is_popular' => true
            ],
            [
                'city_name' => 'Tanjung Pinang',
                'airport_name' => 'Raja Haji Fisabilillah Airport',
                'iata_code' => 'TNJ',
                'country' => 'Indonesia',
                'image_path' => 'destinations/tanjung-pinang.jpg',
                'is_popular' => true
            ],
        ];

        foreach ($airports as $airport) {
            Airport::updateOrCreate(['iata_code' => $airport['iata_code']], $airport);
        }
    }
}
