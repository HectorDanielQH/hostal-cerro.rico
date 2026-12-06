<?php

return [
    'ssid' => env('HOTEL_WIFI_SSID', 'CERRO RICO'),
    'password' => env('HOTEL_WIFI_PASSWORD', '1316579018'),
    'encryption' => env('HOTEL_WIFI_ENCRYPTION', 'WPA'),
    'hidden' => filter_var(env('HOTEL_WIFI_HIDDEN', false), FILTER_VALIDATE_BOOLEAN),
];
