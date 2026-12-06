<!doctype html>
<html lang="es">
<head>
    <meta charset="utf-8">
    <style>
        @page { margin: 28px 34px; }
        body { color: #172033; font-family: DejaVu Sans, sans-serif; font-size: 10px; }
        .header { border-bottom: 2px solid #173b63; padding-bottom: 12px; margin-bottom: 16px; }
        .brand { width: 72%; vertical-align: middle; }
        .logo { max-width: 110px; max-height: 65px; margin-right: 12px; vertical-align: middle; }
        .hotel { display: inline-block; vertical-align: middle; }
        .hotel-name { color: #1d4e89; font-size: 10px; font-weight: bold; text-transform: uppercase; }
        h1 { font-size: 21px; margin: 4px 0; }
        .muted { color: #64748b; }
        .code-box { background: #f1f5f9; border: 1px solid #dbe2ea; padding: 9px; text-align: right; }
        .code { color: #173b63; font-size: 13px; font-weight: bold; }
        .section { margin: 14px 0; page-break-inside: avoid; }
        h2 { border-bottom: 1px solid #dbe2ea; color: #173b63; font-size: 13px; padding-bottom: 5px; margin: 0 0 8px; }
        table { border-collapse: collapse; width: 100%; }
        .details td { border: 1px solid #e2e8f0; padding: 7px; width: 33.33%; vertical-align: top; }
        .label { color: #64748b; display: block; font-size: 8px; margin-bottom: 3px; }
        .value { font-weight: bold; }
        .totals td { border: 1px solid #e2e8f0; padding: 8px; width: 25%; }
        .balance { background: #f1f6fb; border-color: #173b63 !important; }
        .payments th, .payments td { border-bottom: 1px solid #dbe2ea; padding: 6px 5px; text-align: left; }
        .payments th { background: #f1f5f9; color: #334155; font-size: 8px; text-transform: uppercase; }
        .footer { border-top: 1px solid #dbe2ea; color: #64748b; font-size: 8px; margin-top: 18px; padding-top: 9px; }
        .footer strong { color: #173b63; font-size: 10px; }
    </style>
</head>
<body>
    @php
        $discount = (float) app(\App\Services\HotelOperations\ReservationLedgerService::class)
            ->amountFromBaseForDisplay($reservation, (float) $reservation->discount_amount, $currency);
        $roomName = $reservation->room?->number ? 'Habitacion '.$reservation->room->number : 'Asignacion pendiente';
        $roomTypeName = $reservation->roomType?->name ?? $reservation->room?->roomType?->name ?? 'Sin categoria';
    @endphp

    <table class="header">
        <tr>
            <td class="brand">
                @if ($logoDataUri)<img class="logo" src="{{ $logoDataUri }}" alt="Logo">@endif
                <div class="hotel">
                    <div class="hotel-name">{{ $hotel->hotel_name ?: 'Hostal Cerro Rico' }}</div>
                    <h1>Detalle de hospedaje</h1>
                    <div class="muted">{{ collect([$hotel->address, $hotel->city, $hotel->country])->filter()->implode(', ') }}</div>
                    <div class="muted">{{ collect([$hotel->phone, $hotel->email])->filter()->implode(' · ') }}</div>
                </div>
            </td>
            <td>
                <div class="code-box">
                    <span class="label">Codigo de reserva</span>
                    <span class="code">{{ $reservation->code }}</span>
                    <div class="muted">Emitido {{ now()->format('d/m/Y H:i') }}</div>
                </div>
            </td>
        </tr>
    </table>

    <section class="section">
        <h2>Huesped y estadia</h2>
        <table class="details">
            <tr>
                <td><span class="label">Huesped principal</span><span class="value">{{ $reservation->customer?->full_name ?: 'No registrado' }}</span></td>
                <td><span class="label">Documento</span><span class="value">{{ trim(strtoupper((string) $reservation->customer?->document_type).' '.(string) $reservation->customer?->document_number) ?: 'No registrado' }}</span></td>
                <td><span class="label">Telefono</span><span class="value">{{ $reservation->customer?->phone ?: 'No registrado' }}</span></td>
            </tr>
            <tr>
                <td><span class="label">Habitacion / categoria</span><span class="value">{{ $roomName }} · {{ $roomTypeName }}</span></td>
                <td><span class="label">Entrada</span><span class="value">{{ optional($reservation->check_in)->format('d/m/Y') ?: '-' }}</span></td>
                <td><span class="label">Salida</span><span class="value">{{ optional($reservation->check_out)->format('d/m/Y') ?: '-' }}</span></td>
            </tr>
            <tr>
                <td><span class="label">Duracion</span><span class="value">{{ $reservation->nights }} noche(s)</span></td>
                <td><span class="label">Huespedes</span><span class="value">{{ $reservation->adults }} adulto(s) · {{ $reservation->children }} nino(s)</span></td>
                <td><span class="label">Estado</span><span class="value">{{ $reservationStatuses[$reservation->status] ?? ucfirst($reservation->status) }}</span></td>
            </tr>
        </table>
    </section>

    @if ($reservation->guests->isNotEmpty())
        <section class="section">
            <h2>Acompanantes registrados</h2>
            <table class="payments">
                <thead><tr><th>Nombre</th><th>Documento</th><th>Nacionalidad</th></tr></thead>
                <tbody>
                    @foreach ($reservation->guests as $guest)
                        <tr>
                            <td>{{ $guest->full_name }}</td>
                            <td>{{ trim(strtoupper((string) $guest->document_type).' '.(string) $guest->document_number) ?: '-' }}</td>
                            <td>{{ $guest->nationality ?: '-' }}</td>
                        </tr>
                    @endforeach
                </tbody>
            </table>
        </section>
    @endif

    <section class="section">
        <h2>Resumen de cuenta</h2>
        <table class="totals">
            <tr>
                <td><span class="label">Total de estadia</span><span class="value">{{ $currency }} {{ number_format($total, 2, ',', '.') }}</span></td>
                @if ($discount > 0)<td><span class="label">Descuento aplicado</span><span class="value">- {{ $currency }} {{ number_format($discount, 2, ',', '.') }}</span></td>@endif
                <td><span class="label">Pagos confirmados</span><span class="value">{{ $currency }} {{ number_format($paid, 2, ',', '.') }}</span></td>
                <td class="balance"><span class="label">Saldo pendiente</span><span class="value">{{ $currency }} {{ number_format($balance, 2, ',', '.') }}</span></td>
            </tr>
        </table>
        <h2 style="margin-top:12px">Detalle de pagos registrados</h2>
        @if ($reservation->payments->isEmpty())
            <p class="muted">Aun no hay pagos registrados.</p>
        @else
            <table class="payments">
                <thead><tr><th>Fecha</th><th>Codigo</th><th>Monto</th><th>Metodo</th><th>Estado</th><th>Referencia</th></tr></thead>
                <tbody>
                    @foreach ($reservation->payments as $payment)
                        <tr>
                            <td>{{ optional($payment->payment_date)->format('d/m/Y') ?: '-' }}</td>
                            <td>{{ $payment->code }}</td>
                            <td>{{ $payment->currency ?: 'BOB' }} {{ number_format((float) $payment->amount, 2, ',', '.') }}</td>
                            <td>{{ $paymentMethods[$payment->payment_method] ?? ucfirst(str_replace('_', ' ', $payment->payment_method)) }}</td>
                            <td>{{ $paymentStatuses[$payment->status] ?? ucfirst($payment->status) }}</td>
                            <td>{{ $payment->reference_number ?: '-' }}</td>
                        </tr>
                    @endforeach
                </tbody>
            </table>
        @endif
    </section>

    <footer class="footer">
        <strong>Gracias por hospedarse en {{ $hotel->hotel_name ?: 'Hostal Cerro Rico' }}.</strong><br>
        Este documento es un detalle informativo de la reserva y sus pagos; no reemplaza una factura fiscal.
    </footer>
</body>
</html>
