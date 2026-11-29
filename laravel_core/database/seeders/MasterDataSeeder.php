<?php

namespace Database\Seeders;

use App\Models\User;
use App\Models\Airline;
use App\Models\Airport;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Str; // Wajib ditambahkan untuk memanipulasi string (Str::slug)

class MasterDataSeeder extends Seeder
{
    public function run(): void
    {
        // 1. Buat Akun Dummy
        User::updateOrCreate(['email' => 'easilytravelfly@gmail.com'], [
            'name' => 'easilytravelfly',
            'password' => Hash::make('Soksok12345@'),
            'role' => 'admin',
        ]);
        User::updateOrCreate(['email' => 'buyer@gmail.com'], [
            'name' => 'Budi Pembeli',
            'password' => Hash::make('password123'),
            'role' => 'buyer',
        ]);

        // 2. Seeding Maskapai (Airlines)
        $airlines = [
            ['name' => 'Garuda Indonesia', 'iata_code' => 'GA'],
            ['name' => 'Citilink', 'iata_code' => 'QG'],
            ['name' => 'Lion Air', 'iata_code' => 'JT'],
            ['name' => 'Batik Air', 'iata_code' => 'ID'],
            ['name' => 'AirAsia Indonesia', 'iata_code' => 'QZ'],
            ['name' => 'Philippine Airlines', 'iata_code' => 'PR'],
            ['name' => 'Etihad Airways', 'iata_code' => 'EY'],
            ['name' => 'Emirates Travel', 'iata_code' => 'EK'],
            ['name' => 'Qantas', 'iata_code' => 'QF'],
            ['name' => 'Qatar Airways', 'iata_code' => 'QR'],
            ['name' => 'Singapore Airlines', 'iata_code' => 'SQ'],
            ['name' => 'ANA (All Nippon Airways)', 'iata_code' => 'NH'],
            ['name' => 'Cathay Pacific', 'iata_code' => 'CX'],
            ['name' => 'Japan Airlines', 'iata_code' => 'JL'],
            ['name' => 'Malaysia Airlines', 'iata_code' => 'MH'],
            ['name' => 'Korean Air', 'iata_code' => 'KE'],
            ['name' => 'KLM Royal Dutch Airlines', 'iata_code' => 'KL'],
            ['name' => 'Thai Airways', 'iata_code' => 'TG'],
        ];

        foreach ($airlines as $airline) {
            Airline::updateOrCreate(
                ['iata_code' => $airline['iata_code']],
                ['name' => $airline['name'], 'logo_path' => 'logos/' . strtolower($airline['iata_code']) . '.png', 'is_active' => true]
            );
        }

        // 3. Seeding Bandara (Airports)
        $airports = [
            // Indonesia
            ['city' => 'Jakarta', 'name' => 'Soekarno-Hatta', 'iata' => 'CGK', 'country' => 'Indonesia'],
            ['city' => 'Surabaya', 'name' => 'Juanda', 'iata' => 'SUB', 'country' => 'Indonesia'],
            ['city' => 'Denpasar', 'name' => 'Ngurah Rai', 'iata' => 'DPS', 'country' => 'Indonesia'],
            ['city' => 'Medan', 'name' => 'Kualanamu', 'iata' => 'KNO', 'country' => 'Indonesia'],
            ['city' => 'Batam', 'name' => 'Hang Nadim', 'iata' => 'BTH', 'country' => 'Indonesia'],
            ['city' => 'Labuan Bajo', 'name' => 'Komodo', 'iata' => 'LBJ', 'country' => 'Indonesia'],
            ['city' => 'Lombok', 'name' => 'Zainuddin Abdul Madjid', 'iata' => 'LOP', 'country' => 'Indonesia'],
            ['city' => 'Makassar', 'name' => 'Sultan Hasanuddin', 'iata' => 'UPG', 'country' => 'Indonesia'],
            ['city' => 'Padang', 'name' => 'Minangkabau', 'iata' => 'PDG', 'country' => 'Indonesia'],
            ['city' => 'Pekanbaru', 'name' => 'Sultan Syarif Kasim II', 'iata' => 'PKU', 'country' => 'Indonesia'],
            ['city' => 'Balikpapan', 'name' => 'SAMS Sepinggan', 'iata' => 'BPN', 'country' => 'Indonesia'],
            // Asia
            ['city' => 'Manila', 'name' => 'Ninoy Aquino', 'iata' => 'MNL', 'country' => 'Philippines'],
            ['city' => 'Xiamen', 'name' => 'Xiamen Gaoqi', 'iata' => 'XMN', 'country' => 'China'],
            ['city' => 'Singapore', 'name' => 'Changi', 'iata' => 'SIN', 'country' => 'Singapore'],
            ['city' => 'Bangkok', 'name' => 'Suvarnabhumi', 'iata' => 'BKK', 'country' => 'Thailand'],
            ['city' => 'Hong Kong', 'name' => 'Hong Kong Int', 'iata' => 'HKG', 'country' => 'Hong Kong'],
            ['city' => 'Beijing', 'name' => 'Beijing Capital', 'iata' => 'PEK', 'country' => 'China'],
            ['city' => 'Tokyo', 'name' => 'Haneda', 'iata' => 'HND', 'country' => 'Japan'],
            ['city' => 'Osaka', 'name' => 'Kansai', 'iata' => 'KIX', 'country' => 'Japan'],
            ['city' => 'Sapporo', 'name' => 'New Chitose', 'iata' => 'CTS', 'country' => 'Japan'],
            ['city' => 'Hiroshima', 'name' => 'Hiroshima', 'iata' => 'HIJ', 'country' => 'Japan'],
            ['city' => 'Nagoya', 'name' => 'Chubu Centrair', 'iata' => 'NGO', 'country' => 'Japan'],
            ['city' => 'Okinawa', 'name' => 'Naha', 'iata' => 'OKA', 'country' => 'Japan'],
            ['city' => 'Fukuoka', 'name' => 'Fukuoka', 'iata' => 'FUK', 'country' => 'Japan'],
            ['city' => 'Taipei', 'name' => 'Taoyuan', 'iata' => 'TPE', 'country' => 'Taiwan'],
            ['city' => 'Shanghai', 'name' => 'Pudong', 'iata' => 'PVG', 'country' => 'China'],
            ['city' => 'Seoul', 'name' => 'Incheon', 'iata' => 'ICN', 'country' => 'South Korea'],
            // Australia & NZ
            ['city' => 'Perth', 'name' => 'Perth', 'iata' => 'PER', 'country' => 'Australia'],
            ['city' => 'Melbourne', 'name' => 'Melbourne', 'iata' => 'MEL', 'country' => 'Australia'],
            ['city' => 'Sydney', 'name' => 'Sydney', 'iata' => 'SYD', 'country' => 'Australia'],
            ['city' => 'Brisbane', 'name' => 'Brisbane', 'iata' => 'BNE', 'country' => 'Australia'],
            ['city' => 'Adelaide', 'name' => 'Adelaide', 'iata' => 'ADL', 'country' => 'Australia'],
            ['city' => 'Christchurch', 'name' => 'Christchurch', 'iata' => 'CHC', 'country' => 'New Zealand'],
            ['city' => 'Auckland', 'name' => 'Auckland', 'iata' => 'AKL', 'country' => 'New Zealand'],
            ['city' => 'Wellington', 'name' => 'Wellington', 'iata' => 'WLG', 'country' => 'New Zealand'],
            // America
            ['city' => 'Los Angeles', 'name' => 'LAX', 'iata' => 'LAX', 'country' => 'USA'],
            ['city' => 'San Francisco', 'name' => 'SFO', 'iata' => 'SFO', 'country' => 'USA'],
            ['city' => 'Seattle', 'name' => 'Sea-Tac', 'iata' => 'SEA', 'country' => 'USA'],
            ['city' => 'New York', 'name' => 'JFK', 'iata' => 'JFK', 'country' => 'USA'],
            ['city' => 'Vancouver', 'name' => 'Vancouver Int', 'iata' => 'YVR', 'country' => 'Canada'],
            // Europe
            ['city' => 'Istanbul', 'name' => 'Istanbul Int', 'iata' => 'IST', 'country' => 'Turkey'],
            ['city' => 'Zurich', 'name' => 'Zurich Int', 'iata' => 'ZRH', 'country' => 'Switzerland'],
            ['city' => 'Milan', 'name' => 'Malpensa', 'iata' => 'MXP', 'country' => 'Italy'],
            ['city' => 'Paris', 'name' => 'Charles de Gaulle', 'iata' => 'CDG', 'country' => 'France'],
            ['city' => 'Vienna', 'name' => 'Vienna Int', 'iata' => 'VIE', 'country' => 'Austria'],
            ['city' => 'Barcelona', 'name' => 'El Prat', 'iata' => 'BCN', 'country' => 'Spain'],
            ['city' => 'Amsterdam', 'name' => 'Schiphol', 'iata' => 'AMS', 'country' => 'Netherlands'],
            ['city' => 'London', 'name' => 'Heathrow', 'iata' => 'LHR', 'country' => 'UK'],
            ['city' => 'Rome', 'name' => 'Fiumicino', 'iata' => 'FCO', 'country' => 'Italy'],
            ['city' => 'Frankfurt', 'name' => 'Frankfurt Int', 'iata' => 'FRA', 'country' => 'Germany'],
            ['city' => 'Athens', 'name' => 'Athens Int', 'iata' => 'ATH', 'country' => 'Greece'],
            ['city' => 'Munich', 'name' => 'Munich Int', 'iata' => 'MUC', 'country' => 'Germany'],

            ['city' => 'Yogyakarta', 'name' => 'Yogyakarta Int', 'iata' => 'YIA', 'country' => 'Indonesia'],
            ['city' => 'Samarinda', 'name' => 'APT Pranoto', 'iata' => 'AAP', 'country' => 'Indonesia'],
            ['city' => 'Manado', 'name' => 'Sam Ratulangi', 'iata' => 'MDC', 'country' => 'Indonesia'],
            ['city' => 'Banjarmasin', 'name' => 'Syamsudin Noor', 'iata' => 'BDJ', 'country' => 'Indonesia'],
            ['city' => 'Kuala Lumpur', 'name' => 'Kuala Lumpur Int', 'iata' => 'KUL', 'country' => 'Malaysia'],
            ['city' => 'Jeju', 'name' => 'Jeju Int', 'iata' => 'CJU', 'country' => 'South Korea'],
            ['city' => 'Chicago', 'name' => 'O\'Hare', 'iata' => 'ORD', 'country' => 'USA'],
            ['city' => 'Atlanta', 'name' => 'Hartsfield-Jackson', 'iata' => 'ATL', 'country' => 'USA'],
        ];

        foreach ($airports as $apt) {
            // Membuat image_path otomatis dari nama kota
            // Contoh: 'Los Angeles' -> 'los-angeles.jpg'
            $imageName = Str::slug($apt['city']) . '.jpg';

            Airport::updateOrCreate(
                ['iata_code' => $apt['iata']],
                [
                    'city_name' => $apt['city'],
                    'airport_name' => $apt['name'],
                    'country' => $apt['country'],
                    'is_popular' => true, // Dipastikan true untuk semua airport
                    'image_path' => 'destinations/' . $imageName
                ]
            );
        }
    }
}
