<?php

namespace App\Services\Printing;

use chillerlan\QRCode\QRCode;
use chillerlan\QRCode\QROptions;

class WifiQrCodeService
{
    /** @param array{ssid: string, password: string, encryption: string, hidden: bool} $wifi */
    public function svg(array $wifi): string
    {
        $ssid = $this->escapeWifiValue($wifi['ssid']);
        $password = $this->escapeWifiValue($wifi['password']);
        $encryption = strtoupper($wifi['encryption']) === 'NOPASS' ? 'nopass' : strtoupper($wifi['encryption']);
        $hidden = $wifi['hidden'] ? 'true' : 'false';
        $payload = "WIFI:T:{$encryption};S:{$ssid};P:{$password};H:{$hidden};;";

        $options = new QROptions;
        $options->outputBase64 = false;
        $options->scale = 5;

        $svg = (new QRCode($options))->render($payload);

        return preg_replace('/^<\?xml[^>]*>\s*/', '', $svg) ?? $svg;
    }

    private function escapeWifiValue(string $value): string
    {
        return str_replace(['\\', ';', ',', ':', '"'], ['\\\\', '\\;', '\\,', '\\:', '\\"'], $value);
    }
}
