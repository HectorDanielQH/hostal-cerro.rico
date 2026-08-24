<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('hotel_settings', function (Blueprint $table): void {
            if (! Schema::hasColumn('hotel_settings', 'home_story_kicker')) {
                $table->string('home_story_kicker', 160)->nullable()->after('mobile_hero_image');
            }

            if (! Schema::hasColumn('hotel_settings', 'home_story_title')) {
                $table->string('home_story_title', 255)->nullable()->after('home_story_kicker');
            }

            if (! Schema::hasColumn('hotel_settings', 'home_story_highlight')) {
                $table->string('home_story_highlight', 160)->nullable()->after('home_story_title');
            }

            if (! Schema::hasColumn('hotel_settings', 'home_story_text')) {
                $table->text('home_story_text')->nullable()->after('home_story_highlight');
            }

            if (! Schema::hasColumn('hotel_settings', 'home_story_button_label')) {
                $table->string('home_story_button_label', 120)->nullable()->after('home_story_text');
            }

            if (! Schema::hasColumn('hotel_settings', 'home_story_button_url')) {
                $table->string('home_story_button_url', 500)->nullable()->after('home_story_button_label');
            }

            if (! Schema::hasColumn('hotel_settings', 'home_story_image_primary')) {
                $table->string('home_story_image_primary')->nullable()->after('home_story_button_url');
            }

            if (! Schema::hasColumn('hotel_settings', 'home_story_image_secondary')) {
                $table->string('home_story_image_secondary')->nullable()->after('home_story_image_primary');
            }

            if (! Schema::hasColumn('hotel_settings', 'home_story_stats')) {
                $table->json('home_story_stats')->nullable()->after('home_story_image_secondary');
            }
        });
    }

    public function down(): void
    {
        Schema::table('hotel_settings', function (Blueprint $table): void {
            foreach ([
                'home_story_stats',
                'home_story_image_secondary',
                'home_story_image_primary',
                'home_story_button_url',
                'home_story_button_label',
                'home_story_text',
                'home_story_highlight',
                'home_story_title',
                'home_story_kicker',
            ] as $column) {
                if (Schema::hasColumn('hotel_settings', $column)) {
                    $table->dropColumn($column);
                }
            }
        });
    }
};
