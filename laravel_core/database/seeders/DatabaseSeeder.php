<?php

namespace Database\Seeders;

use App\Models\User;
use App\Models\Airport;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

class DatabaseSeeder extends Seeder
{
    use WithoutModelEvents;

    /**
     * Seed the application's database.
     */
    public function run(): void
    {
        // User dummy untuk pengujian alur pembeli dan admin.
        User::factory()->create([
            'name' => 'Seeder Test User',
            'email' => 'seeder@easily-travel.test',
        ]);

        // Data master bandara default (CGK, DPS) wajib tersedia agar halaman depan
        // tidak error ketika data master belum di-seed (lihat AUDIT master airport default).
        Airport::updateOrCreate(
            ['iata_code' => 'CGK'],
            ['city_name' => 'Jakarta', 'airport_name' => 'Soekarno-Hatta', 'country' => 'Indonesia', 'is_popular' => true]
        );
        Airport::updateOrCreate(
            ['iata_code' => 'DPS'],
            ['city_name' => 'Denpasar', 'airport_name' => 'Ngurah Rai', 'country' => 'Indonesia', 'is_popular' => true]
        );
    }
}
