<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     *
     * Mengganti perilaku onDelete('cascade') pada relasi histori transaksi
     * menjadi restrict / non-cascade, sehingga menghapus master data
     * (airline, airport, flight) atau user tidak akan menghapus booking,
     * penumpang, dan order_status_log secara berantai (P0-7).
     *
     * MySQL: drop constraint lama lalu tambahkan kembali dengan ON DELETE RESTRICT.
     * SQLite: tidak mendukung ALTER TABLE DROP CONSTRAINT; batasan ditekan di
     *         lapisan aplikasi (controller destroy) dan dicatat di log.
     */
    public function up(): void
    {
        $driver = DB::getDriverName();

        $changes = [
            'flights' => [
                ['column' => 'airline_id', 'references' => 'airlines(id)'],
                ['column' => 'departure_airport_id', 'references' => 'airports(id)'],
                ['column' => 'arrival_airport_id', 'references' => 'airports(id)'],
            ],
            'bookings' => [
                ['column' => 'user_id', 'references' => 'users(id)'],
                ['column' => 'flight_id', 'references' => 'flights(id)'],
                ['column' => 'return_flight_id', 'references' => 'flights(id)'],
            ],
            'passengers' => [
                ['column' => 'booking_id', 'references' => 'bookings(id)'],
            ],
            'order_status_logs' => [
                ['column' => 'booking_id', 'references' => 'bookings(id)'],
                ['column' => 'changed_by', 'references' => 'users(id)'],
            ],
        ];

        if ($driver === 'mysql') {
            foreach ($changes as $table => $foreignKeys) {
                foreach ($foreignKeys as $fk) {
                    $column = $fk['column'];
                    $constraintName = "{$table}_{$column}_foreign";

                    // Cek apakah constraint ada sebelum mencoba drop
                    $exists = DB::select("
                        SELECT 1 FROM information_schema.table_constraints
                        WHERE table_schema = DATABASE()
                          AND table_name = ?
                          AND constraint_name = ?
                          AND constraint_type = 'FOREIGN KEY'
                    ", [$table, $constraintName]);

                    if (!empty($exists)) {
                        DB::statement("ALTER TABLE {$table} DROP FOREIGN KEY {$constraintName}");
                    }

                    DB::statement("
                        ALTER TABLE {$table}
                        ADD CONSTRAINT {$constraintName}
                        FOREIGN KEY ({$column}) REFERENCES {$fk['references']} ON DELETE RESTRICT
                    ");
                }
            }
        } elseif ($driver === 'sqlite') {
            // SQLite tidak mendukung drop constraint langsung. Batasan restrict
            # ditangani di controller (destroy) serta query scope. Migration ini
            # dianggap berhasil (no-op) pada SQLite agar test suite tetap jalan.
            DB::statement('PRAGMA foreign_keys = ON;');
        }
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        $driver = DB::getDriverName();

        $changes = [
            'flights' => [
                ['column' => 'airline_id', 'references' => 'airlines(id)'],
                ['column' => 'departure_airport_id', 'references' => 'airports(id)'],
                ['column' => 'arrival_airport_id', 'references' => 'airports(id)'],
            ],
            'bookings' => [
                ['column' => 'user_id', 'references' => 'users(id)'],
                ['column' => 'flight_id', 'references' => 'flights(id)'],
                ['column' => 'return_flight_id', 'references' => 'flights(id)'],
            ],
            'passengers' => [
                ['column' => 'booking_id', 'references' => 'bookings(id)'],
            ],
            'order_status_logs' => [
                ['column' => 'booking_id', 'references' => 'bookings(id)'],
                ['column' => 'changed_by', 'references' => 'users(id)'],
            ],
        ];

        if ($driver === 'mysql') {
            foreach ($changes as $table => $foreignKeys) {
                foreach ($foreignKeys as $fk) {
                    $column = $fk['column'];
                    $constraintName = "{$table}_{$column}_foreign";

                    $exists = DB::select("
                        SELECT 1 FROM information_schema.table_constraints
                        WHERE table_schema = DATABASE()
                          AND table_name = ?
                          AND constraint_name = ?
                          AND constraint_type = 'FOREIGN KEY'
                    ", [$table, $constraintName]);

                    if (!empty($exists)) {
                        DB::statement("ALTER TABLE {$table} DROP FOREIGN KEY {$constraintName}");
                    }

                    $onDelete = $column === 'return_flight_id' ? 'SET NULL' : 'CASCADE';
                    DB::statement("
                        ALTER TABLE {$table}
                        ADD CONSTRAINT {$constraintName}
                        FOREIGN KEY ({$column}) REFERENCES {$fk['references']} ON DELETE {$onDelete}
                    ");
                }
            }
        }
    }
};
