<!doctype html>
<html lang="es">
<head>
    <meta charset="utf-8">
    <style>
        @page { margin: 28px 34px; }
        body { color: #172033; font-family: DejaVu Sans, sans-serif; font-size: 9px; }
        .header { border-bottom: 2px solid #173b63; padding-bottom: 12px; margin-bottom: 15px; }
        .brand { width: 72%; vertical-align: middle; }
        .logo { max-width: 105px; max-height: 62px; margin-right: 12px; vertical-align: middle; }
        .hotel { display: inline-block; vertical-align: middle; }
        .hotel-name { color: #1d4e89; font-size: 10px; font-weight: bold; text-transform: uppercase; }
        h1 { font-size: 19px; margin: 4px 0; }
        h2 { border-bottom: 1px solid #dbe2ea; color: #173b63; font-size: 12px; padding-bottom: 5px; margin: 14px 0 8px; }
        h3 { color: #173b63; font-size: 10px; margin: 10px 0 6px; }
        .muted, .label { color: #64748b; }
        .code-box { background: #f1f5f9; border: 1px solid #dbe2ea; padding: 8px; text-align: right; }
        .code-box span { display: block; color: #64748b; font-size: 8px; }
        .document { color: #173b63; font-size: 12px; font-weight: bold; }
        table { border-collapse: collapse; width: 100%; }
        .grid td { border: 1px solid #e2e8f0; padding: 6px; width: 33.33%; vertical-align: top; }
        .label { display: block; font-size: 7px; margin-bottom: 3px; }
        .value { font-weight: bold; }
        .stay { border: 1px solid #dbe2ea; margin: 10px 0; padding: 9px; page-break-inside: avoid; }
        .stay-head { color: #173b63; font-size: 11px; font-weight: bold; margin-bottom: 7px; }
        .payments th, .payments td { border-bottom: 1px solid #dbe2ea; padding: 5px 4px; text-align: left; }
        .payments th { background: #f1f5f9; color: #334155; font-size: 7px; text-transform: uppercase; }
        .footer { border-top: 1px solid #dbe2ea; color: #64748b; font-size: 8px; margin-top: 15px; padding-top: 8px; }
    </style>
</head>
<body>
    @php
        $reservationStatusLabels = [
            'pending' => 'Pendiente', 'confirmed' => 'Confirmada', 'checked_in' => 'Hospedado',
            'checked_out' => 'Finalizada', 'cancelled' => 'Cancelada', 'expired' => 'Expirada', 'no_show' => 'No se presento',
        ];
        $paymentStatusLabels = [
            'pending' => 'Pendiente de revision', 'confirmed' => 'Confirmado', 'rejected' => 'Rechazado',
            'cancelled' => 'Anulado', 'refunded' => 'Devuelto',
        ];
    @endphp

    <table class="header">
        <tr>
            <td class="brand">
                @if ($logoDataUri)<img class="logo" src="{{ $logoDataUri }}" alt="Logo">@endif
                <div class="hotel">
                    <div class="hotel-name">{{ $hotel->hotel_name ?: 'Hostal Cerro Rico' }}</div>
                    <h1>Ficha del huesped</h1>
                    <div class="muted">{{ collect([$hotel->address, $hotel->city, $hotel->country])->filter()->implode(', ') }}</div>
                    <div class="muted">{{ collect([$hotel->phone, $hotel->email])->filter()->implode(' · ') }}</div>
                </div>
            </td>
            <td>
                <div class="code-box">
                    <span>Documento</span>
                    <strong class="document">{{ strtoupper((string) $customer->document_type ?: 'Huesped') }} {{ $customer->document_number ?: '' }}</strong>
                    <span>Emitida {{ now()->format('d/m/Y H:i') }}</span>
                </div>
            </td>
        </tr>
    </table>

    <section>
        <h2>Datos del huesped</h2>
        <table class="grid">
            <tr>
                <td><span class="label">Nombre completo</span><span class="value">{{ $customer->full_name }}</span></td>
                <td><span class="label">Telefono / WhatsApp</span><span class="value">{{ collect([$customer->phone, $customer->whatsapp])->filter()->unique()->implode(' / ') ?: 'No registrado' }}</span></td>
                <td><span class="label">Correo electronico</span><span class="value">{{ $customer->email ?: 'No registrado' }}</span></td>
            </tr>
            <tr>
                <td><span class="label">Nacionalidad</span><span class="value">{{ $customer->nationality ?: 'No registrada' }}</span></td>
                <td><span class="label">Ciudad / pais</span><span class="value">{{ collect([$customer->city, $customer->country])->filter()->implode(', ') ?: 'No registrado' }}</span></td>
                <td><span class="label">Direccion</span><span class="value">{{ $customer->address ?: 'No registrada' }}</span></td>
            </tr>
        </table>
    </section>

    <section>
        <h2>Estadias y pagos</h2>
        @forelse ($reservations as $record)
            @php($reservation = $record['reservation'])
            <article class="stay">
                <div class="stay-head">Reserva {{ $reservation->code }} · {{ $reservationStatusLabels[$reservation->status] ?? $reservation->status }}</div>
                <table class="grid">
                    <tr>
                        <td><span class="label">Habitacion / categoria</span><span class="value">{{ $reservation->room?->number ? 'Habitacion '.$reservation->room->number : 'Asignacion pendiente' }} · {{ $reservation->roomType?->name ?? $reservation->room?->roomType?->name ?? 'Sin categoria' }}</span></td>
                        <td><span class="label">Entrada</span><span class="value">{{ optional($reservation->check_in)->format('d/m/Y') ?: '-' }}</span></td>
                        <td><span class="label">Salida</span><span class="value">{{ optional($reservation->check_out)->format('d/m/Y') ?: '-' }}</span></td>
                    </tr>
                    <tr>
                        <td><span class="label">Total de estadia</span><span class="value">{{ $record['currency'] }} {{ number_format($record['total'], 2, ',', '.') }}</span></td>
                        <td><span class="label">Pagado confirmado</span><span class="value">{{ $record['currency'] }} {{ number_format($record['paid'], 2, ',', '.') }}</span></td>
                        <td><span class="label">Saldo pendiente</span><span class="value">{{ $record['currency'] }} {{ number_format($record['balance'], 2, ',', '.') }}</span></td>
                    </tr>
                </table>

                @if ($reservation->guests->isNotEmpty())
                    <h3>Acompanantes</h3>
                    <table class="payments">
                        <thead><tr><th>Nombre</th><th>Documento</th><th>Nacionalidad</th><th>Pais</th></tr></thead>
                        <tbody>
                            @foreach ($reservation->guests as $guest)
                                <tr>
                                    <td>{{ $guest->full_name }}</td>
                                    <td>{{ trim(strtoupper((string) $guest->document_type).' '.(string) $guest->document_number) ?: '-' }}</td>
                                    <td>{{ $guest->nationality ?: '-' }}</td>
                                    <td>{{ $guest->country ?: '-' }}</td>
                                </tr>
                            @endforeach
                        </tbody>
                    </table>
                @endif

                <h3>Pagos registrados</h3>
                @if ($reservation->payments->isEmpty())
                    <div class="muted">No hay pagos registrados para esta estadia.</div>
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
                                    <td>{{ $paymentStatusLabels[$payment->status] ?? $payment->status }}</td>
                                    <td>{{ $payment->reference_number ?: '-' }}</td>
                                </tr>
                            @endforeach
                        </tbody>
                    </table>
                @endif
            </article>
        @empty
            <p class="muted">Este huesped aun no tiene estadias registradas.</p>
        @endforelse
    </section>

    <footer class="footer">Documento para control interno de {{ $hotel->hotel_name ?: 'Hostal Cerro Rico' }}. No reemplaza una factura fiscal.</footer>
</body>
</html>
