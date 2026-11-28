<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        if (! Schema::hasColumn('hotel_settings', 'facility_gallery')) {
            Schema::table('hotel_settings', function (Blueprint $table): void {
                $table->json('facility_gallery')->nullable();
            });
        }
    }

    public function down(): void
    {
        if (Schema::hasColumn('hotel_settings', 'facility_gallery')) {
            Schema::table('hotel_settings', function (Blueprint $table): void {
                $table->dropColumn('facility_gallery');
            });
        }
    }
};
