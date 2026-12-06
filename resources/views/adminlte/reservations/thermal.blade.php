<!doctype html>
<html lang="es">
<head>
    <meta charset="utf-8">
    <style>
        @page { margin: 16px 18px; }
        body { color: #111; font-family: DejaVu Sans, sans-serif; font-size: 9px; line-height: 1.35; }
        .center { text-align: center; }
        .logo { max-width: 118px; max-height: 55px; margin: 0 auto 5px; }
        .hotel { font-size: 14px; font-weight: bold; }
        .muted { color: #444; }
        .divider { border-top: 1px dashed #333; margin: 8px 0; }
        .code { font-size: 11px; font-weight: bold; }
        .section-title { font-weight: bold; margin: 7px 0 3px; text-transform: uppercase; }
        .line { margin: 2px 0; overflow-wrap: anywhere; }
        table { border-collapse: collapse; width: 100%; }
        .totals td { padding: 2px 0; }
        .totals td:last-child { text-align: right; }
        .strong { font-size: 11px; font-weight: bold; }
        .payment { border-bottom: 1px dotted #999; padding: 3px 0; }
        .qr { display: block; height: 132px; margin: 4px auto; width: 132px; }
        .wifi-key { font-weight: bold; letter-spacing: .4px; }
        .small { font-size: 8px; }
    </style>
</head>
<body>
    <header class="center">
        @if ($logoDataUri)<img class="logo" src="{{ $logoDataUri }}" alt="Logo">@endif
        <div class="hotel">{{ $hotel->hotel_name ?: 'Hostal Cerro Rico' }}</div>
        @if ($hotel->address)<div>{{ $hotel->address }}</div>@endif
        <div>{{ collect([$hotel->city, $hotel->country])->filter()->implode(', ') }}</div>
        @if ($hotel->phone)<div>Tel: {{ $hotel->phone }}</div>@endif
    </header>

    <div class="divider"></div>
    <div class="center">
        <div class="section-title">Comprobante de hospedaje</div>
        <div class="code">{{ $reservation->code }}</div>
        <div class="small">Impreso {{ now()->format('d/m/Y H:i') }}</div>
    </div>
    <div class="divider"></div>

    @php
        $roomName = $reservation->room?->number ? 'Habitacion '.$reservation->room->number : 'Asignacion pendiente';
        $roomTypeName = $reservation->roomType?->name ?? $reservation->room?->roomType?->name ?? 'Sin categoria';
    @endphp
    <div class="section-title">Huesped</div>
    <div class="line"><strong>{{ $reservation->customer?->full_name ?: 'No registrado' }}</strong></div>
    @if ($reservation->customer?->document_number)
        <div class="line">{{ strtoupper((string) $reservation->customer->document_type) }}: {{ $reservation->customer->document_number }}</div>
    @endif
    @if ($reservation->customer?->phone)<div class="line">Telefono: {{ $reservation->customer->phone }}</div>@endif

    <div class="section-title">Estadia</div>
    <div class="line">{{ $roomName }} · {{ $roomTypeName }}</div>
    <div class="line">Entrada: {{ optional($reservation->check_in)->format('d/m/Y') ?: '-' }}</div>
    <div class="line">Salida: {{ optional($reservation->check_out)->format('d/m/Y') ?: '-' }}</div>
    <div class="line">{{ $reservation->nights }} noche(s) · {{ $reservation->adults }} adulto(s) · {{ $reservation->children }} nino(s)</div>

    @if ($reservation->guests->isNotEmpty())
        <div class="section-title">Acompanantes</div>
        @foreach ($reservation->guests as $guest)
            <div class="line">{{ $guest->full_name }}@if ($guest->document_number) · {{ $guest->document_number }}@endif</div>
        @endforeach
    @endif

    <div class="divider"></div>
    <div class="section-title">Resumen de cuenta</div>
    <table class="totals">
        <tr><td>Total estadia</td><td>{{ $currency }} {{ number_format($total, 2, ',', '.') }}</td></tr>
        <tr><td>Pagado</td><td>{{ $currency }} {{ number_format($paid, 2, ',', '.') }}</td></tr>
        <tr class="strong"><td>Saldo pendiente</td><td>{{ $currency }} {{ number_format($balance, 2, ',', '.') }}</td></tr>
    </table>

    <div class="section-title">Pagos registrados</div>
    @forelse ($reservation->payments as $payment)
        <div class="payment">
            {{ optional($payment->payment_date)->format('d/m/Y') ?: '-' }} · {{ $paymentMethods[$payment->payment_method] ?? ucfirst(str_replace('_', ' ', $payment->payment_method)) }}<br>
            {{ $paymentStatuses[$payment->status] ?? ucfirst($payment->status) }} · {{ $payment->currency ?: 'BOB' }} {{ number_format((float) $payment->amount, 2, ',', '.') }}
        </div>
    @empty
        <div class="line muted">Sin pagos registrados.</div>
    @endforelse

    <div class="divider"></div>
    <div class="center">
        <div class="section-title">Wi-Fi para huespedes</div>
        <div>Escanea para conectarte</div>
        <img class="qr" src="{{ $wifiQrDataUri }}" alt="Codigo QR para conectarse al Wi-Fi">
        <div>Red: <strong>{{ $wifi['ssid'] }}</strong></div>
        @if ($wifi['password'])<div>Clave: <span class="wifi-key">{{ $wifi['password'] }}</span></div>@endif
    </div>
    <div class="divider"></div>
    <footer class="center small">
        Gracias por elegir {{ $hotel->hotel_name ?: 'Hostal Cerro Rico' }}.<br>
        Comprobante informativo; no reemplaza una factura fiscal.
    </footer>
</body>
</html>
