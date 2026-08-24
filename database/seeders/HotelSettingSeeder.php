<?php

namespace Database\Seeders;

use App\Models\HotelSetting;
use Illuminate\Database\Seeder;

class HotelSettingSeeder extends Seeder
{
    public function run(): void
    {
        HotelSetting::query()->firstOrCreate(
            ['id' => 1],
            [
                'hotel_name' => 'Hostal Cerro Rico',
                'legal_name' => 'Hostal Cerro Rico',
                'slogan' => 'Hospedaje en Potosi, Bolivia',
                'home_story_kicker' => 'Villa Imperial de Potosi',
                'home_story_title' => 'El plan perfecto',
                'home_story_highlight' => 'historia y descanso.',
                'home_story_text' => 'En el corazon de Potosi, cada rincon cuenta historia y combina riqueza cultural con la tranquilidad perfecta para descansar.',
                'home_story_button_label' => 'Mas informacion',
                'home_story_button_url' => '#habitaciones',
                'home_story_stats' => [
                    ['value' => '25', 'suffix' => '+', 'label' => 'Anos de excelencia'],
                    ['value' => '100', 'suffix' => '%', 'label' => 'Clientes satisfechos'],
                    ['value' => '22', 'suffix' => '+', 'label' => 'Opciones para disfrutar'],
                    ['value' => '14', 'suffix' => '+', 'label' => 'Habitaciones y suites'],
                ],
                'city' => 'Potosi',
                'country' => 'Bolivia',
                'currency' => 'BOB',
                'enabled_currencies' => HotelSetting::defaultCurrencies(),
                'theme_primary_color' => '#2c1458',
                'theme_secondary_color' => '#c6811e',
                'theme_accent_color' => '#d66a55',
                'theme_background_color' => '#f4f0e8',
                'theme_surface_color' => '#fcfaf7',
                'theme_text_color' => '#14293f',
                'theme_muted_color' => '#667789',
                'is_active' => true,
            ]
        );
    }
}
