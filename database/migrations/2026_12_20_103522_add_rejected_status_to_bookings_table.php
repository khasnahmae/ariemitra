<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Support\Facades\DB;

return new class extends Migration
{
    public function up(): void
    {
        if (DB::getDriverName() === 'pgsql') {
            DB::statement("ALTER TABLE bookings DROP CONSTRAINT IF EXISTS bookings_status_check");
            DB::statement("ALTER TABLE bookings ADD CONSTRAINT bookings_status_check CHECK (status IN ('pending', 'pending_verification', 'booked', 'lunas', 'cancelled', 'rejected'))");
        } else {
            DB::statement("ALTER TABLE bookings MODIFY COLUMN status ENUM('pending', 'pending_verification', 'booked', 'lunas', 'cancelled', 'rejected') NOT NULL DEFAULT 'pending'");
        }
    }

    public function down(): void
    {
        if (DB::getDriverName() === 'pgsql') {
            DB::statement("ALTER TABLE bookings DROP CONSTRAINT IF EXISTS bookings_status_check");
            DB::statement("ALTER TABLE bookings ADD CONSTRAINT bookings_status_check CHECK (status IN ('pending', 'pending_verification', 'booked', 'lunas', 'cancelled'))");
        } else {
            DB::statement("ALTER TABLE bookings MODIFY COLUMN status ENUM('pending', 'pending_verification', 'booked', 'lunas', 'cancelled') NOT NULL DEFAULT 'pending'");
        }
    }
};
