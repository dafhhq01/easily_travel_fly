<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     *
     * Membuat kolom changed_by pada order_status_logs menjadi nullable,
     * karena transisi status yang dipicu webhook/system tidak memiliki
     * pelaku user (P0-3).
     *
     * MySQL: ALTER COLUMN.
     * SQLite: re-create tabel (SQLite tidak mendukung ubah constraint kolom).
     */
    public function up(): void
    {
        $driver = DB::getDriverName();

        if ($driver === 'mysql') {
            DB::statement('ALTER TABLE order_status_logs MODIFY changed_by BIGINT UNSIGNED NULL');
        } elseif ($driver === 'sqlite') {
            $this->recreateOrderStatusLogsNullable();
        }
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        $driver = DB::getDriverName();

        if ($driver === 'mysql') {
            DB::statement('ALTER TABLE order_status_logs MODIFY changed_by BIGINT UNSIGNED NOT NULL');
        }
        // SQLite: down diabaikan (re-create tabel tidak reversible secara sederhana).
    }

    protected function recreateOrderStatusLogsNullable(): void
    {
        DB::transaction(function () {
            DB::statement('CREATE TABLE order_status_logs_new (
                id INTEGER PRIMARY KEY AUTOINCREMENT,
                booking_id INTEGER NOT NULL,
                from_status TEXT NOT NULL,
                to_status TEXT NOT NULL,
                changed_by INTEGER NULL,
                note TEXT,
                source TEXT,
                provider_event_id TEXT,
                created_at TIMESTAMP,
                updated_at TIMESTAMP,
                FOREIGN KEY (booking_id) REFERENCES bookings(id),
                FOREIGN KEY (changed_by) REFERENCES users(id)
            )');

            DB::statement('INSERT INTO order_status_logs_new (id, booking_id, from_status, to_status, changed_by, note, source, provider_event_id, created_at, updated_at)
                SELECT id, booking_id, from_status, to_status, changed_by, note, source, provider_event_id, created_at, updated_at FROM order_status_logs');

            DB::statement('DROP TABLE order_status_logs');
            DB::statement('ALTER TABLE order_status_logs_new RENAME TO order_status_logs');

            DB::statement('CREATE INDEX order_status_logs_booking_id_index ON order_status_logs (booking_id)');
            DB::statement('CREATE INDEX order_status_logs_provider_event_id_index ON order_status_logs (provider_event_id)');
        });
    }
};
