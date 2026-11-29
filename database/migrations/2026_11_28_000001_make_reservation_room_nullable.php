<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('reservations', function (Blueprint $table): void {
            $table->foreignId('room_id')->nullable()->change();
        });
    }

    public function down(): void
    {
        if (DB::table('reservations')->whereNull('room_id')->exists()) {
            throw new \RuntimeException('No se puede revertir: hay solicitudes sin habitación asignada. Asígnales habitación antes de revertir esta migración.');
        }

        Schema::table('reservations', function (Blueprint $table): void {
            $table->foreignId('room_id')->nullable(false)->change();
        });
    }
};
