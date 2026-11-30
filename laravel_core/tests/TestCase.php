<?php

namespace Tests;

use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Foundation\Testing\TestCase as BaseTestCase;
use Database\Seeders\DatabaseSeeder;

abstract class TestCase extends BaseTestCase
{
    use RefreshDatabase;

    protected function setUp(): void
    {
        parent::setUp();

        // Pastikan data master default (termasuk bandara CGK/DPS untuk halaman depan)
        // selalu tersedia pada setiap uji, sehingga alur pengguna tidak error
        // karena data master kosong.
        $this->seed(DatabaseSeeder::class);
    }
}
