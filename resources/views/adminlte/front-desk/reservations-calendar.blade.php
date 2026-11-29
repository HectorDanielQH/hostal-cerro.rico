@extends('adminlte::page')

@section('title', 'Calendario de reservas')

@section('content_header')
    <div class="reception-calendar-header">
        <div>
            <span class="reception-calendar-kicker"><i class="bi bi-calendar3-week me-1"></i> Recepcion</span>
            <h1>Calendario de reservas</h1>
            <p>Consulta de un vistazo quien llega, quien se hospeda y que habitaciones estan ocupadas.</p>
        </div>
        <a href="{{ route('adminlte.front-desk.index') }}" class="btn btn-outline-primary">
            <i class="bi bi-grid me-1"></i> Ver habitaciones
        </a>
    </div>
@stop

@section('content')
    <section class="reception-calendar-filters" aria-label="Buscar reservas">
        <label class="reception-calendar-search">
            <span>Buscar huésped, habitación o código</span>
            <span class="input-group">
                <span class="input-group-text"><i class="bi bi-search"></i></span>
                <input type="search" class="form-control" id="reservation-calendar-search" placeholder="Ejemplo: Maria, 12D o RES-2026">
            </span>
        </label>
        <label>
            <span>Estado</span>
            <select class="form-select" id="reservation-calendar-status">
                <option value="all">Todos los estados</option>
                <option value="pending">Pendiente</option>
                <option value="confirmed">Confirmada</option>
                <option value="checked_in">Ocupada</option>
                <option value="checked_out">Finalizada</option>
                <option value="cancelled">Cancelada</option>
                <option value="expired">Expirada</option>
                <option value="no_show">No se presento</option>
            </select>
        </label>
        <label>
            <span>Habitación</span>
            <select class="form-select" id="reservation-calendar-room">
                <option value="">Todas las habitaciones</option>
                @foreach ($rooms as $room)
                    <option value="{{ $room->id }}">{{ $room->number }} · {{ $room->roomType?->name ?? 'Sin categoria' }}</option>
                @endforeach
            </select>
        </label>
        <button type="button" class="btn btn-light border" id="reservation-calendar-clear"><i class="bi bi-x-circle me-1"></i> Limpiar</button>
    </section>

    <section class="reception-calendar-legend" aria-label="Colores del calendario">
        <span><i class="legend-dot legend-dot--pending"></i> Pendiente</span>
        <span><i class="legend-dot legend-dot--confirmed"></i> Confirmada</span>
        <span><i class="legend-dot legend-dot--occupied"></i> Hospedado</span>
        <span><i class="legend-dot legend-dot--closed"></i> Finalizada o anulada</span>
        <small>Pulsa una reserva para ver toda su informacion.</small>
    </section>

    <section class="reception-calendar-card">
        <div class="reception-calendar-view-toggle" role="group" aria-label="Forma de ver las reservas">
            <button type="button" class="btn btn-primary" data-calendar-mode="calendar"><i class="bi bi-calendar3 me-1"></i> Calendario</button>
            <button type="button" class="btn btn-outline-primary" data-calendar-mode="rooms"><i class="bi bi-door-open me-1"></i> Por habitacion</button>
            <span>La vista por habitacion muestra quien ocupa cada cuarto en el periodo seleccionado.</span>
        </div>
        <div id="reception-reservations-calendar" aria-live="polite"></div>
        <div id="reception-room-occupancy" class="d-none" aria-live="polite"></div>
        <div id="reception-calendar-error" class="alert alert-danger d-none m-3" role="alert">No se pudo cargar el calendario. Recarga la pagina o revisa tu conexion.</div>
    </section>

    <div class="modal fade" id="reservationCalendarDetailModal" tabindex="-1" aria-labelledby="reservationCalendarDetailTitle" aria-hidden="true">
        <div class="modal-dialog modal-lg modal-dialog-scrollable modal-dialog-centered">
            <div class="modal-content reception-reservation-modal">
                <div class="modal-header">
                    <div>
                        <span class="reception-calendar-kicker">Informacion de la reserva</span>
                        <h2 class="modal-title" id="reservationCalendarDetailTitle">Reserva</h2>
                    </div>
                    <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Cerrar"></button>
                </div>
                <div class="modal-body" id="reservation-calendar-detail-body"></div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-outline-secondary" data-bs-dismiss="modal">Cerrar</button>
                </div>
            </div>
        </div>
    </div>
@stop

@push('css')
    <style>
        .reception-calendar-header{display:flex;align-items:center;justify-content:space-between;gap:1rem;margin:.25rem 0 1rem}.reception-calendar-header h1{margin:.15rem 0;color:#172b4d;font-size:clamp(1.55rem,2.4vw,2.15rem);font-weight:800}.reception-calendar-header p{margin:0;color:#64748b}.reception-calendar-kicker{color:#2563eb;font-size:.72rem;font-weight:900;letter-spacing:.08em;text-transform:uppercase}.reception-calendar-filters{display:grid;grid-template-columns:minmax(15rem,1.5fr) minmax(10rem,.7fr) minmax(12rem,.9fr) auto;gap:.8rem;align-items:end;margin-bottom:.8rem;padding:1rem;border:1px solid #e2e8f0;border-radius:1rem;background:#fff;box-shadow:0 .5rem 1.5rem rgba(15,23,42,.05)}.reception-calendar-filters label{display:grid;gap:.35rem;margin:0;color:#475569;font-size:.78rem;font-weight:800}.reception-calendar-filters .form-control,.reception-calendar-filters .form-select,.reception-calendar-filters .input-group-text{min-height:2.65rem}.reception-calendar-filters .btn{min-height:2.65rem}.reception-calendar-legend{display:flex;flex-wrap:wrap;gap:.7rem 1.1rem;align-items:center;margin-bottom:.75rem;padding:.55rem .8rem;color:#475569;font-size:.8rem}.reception-calendar-legend span{display:inline-flex;align-items:center;gap:.4rem}.reception-calendar-legend small{margin-left:auto;color:#64748b}.legend-dot{width:.65rem;height:.65rem;border-radius:50%}.legend-dot--pending{background:#f59e0b}.legend-dot--confirmed{background:#198754}.legend-dot--occupied{background:#dc3545}.legend-dot--closed{background:#6c757d}.reception-calendar-card{min-height:600px;padding:1rem;border:1px solid #e2e8f0;border-radius:1.15rem;background:#fff;box-shadow:0 1rem 2.5rem rgba(15,23,42,.07)}.reception-calendar-view-toggle{display:flex;flex-wrap:wrap;gap:.45rem;align-items:center;margin-bottom:.8rem}.reception-calendar-view-toggle .btn{font-weight:750}.reception-calendar-view-toggle span{margin-left:auto;color:#64748b;font-size:.78rem}.reception-room-grid{display:grid;grid-template-columns:repeat(auto-fit,minmax(17rem,1fr));gap:.75rem}.reception-room-card{padding:.9rem;border:1px solid #e2e8f0;border-top:3px solid #2563eb;border-radius:.9rem;background:#fff}.reception-room-card--unassigned{border-top-color:#f59e0b}.reception-room-card__head{display:flex;justify-content:space-between;gap:.5rem;align-items:flex-start;margin-bottom:.65rem}.reception-room-card__head strong{color:#172b4d;font-size:1rem}.reception-room-card__head small{display:block;color:#64748b}.reception-room-booking{display:block;width:100%;margin-top:.45rem;padding:.65rem .7rem;border:1px solid #e8edf3;border-radius:.7rem;background:#f8fafc;color:#334155;text-align:left}.reception-room-booking:hover{border-color:#93c5fd;background:#eff6ff}.reception-room-booking strong,.reception-room-booking span,.reception-room-booking small{display:block}.reception-room-booking strong{color:#172b4d}.reception-room-booking span{margin-top:.12rem;font-size:.82rem}.reception-room-booking small{margin-top:.15rem;color:#64748b}.reception-room-empty{grid-column:1/-1;padding:2rem;border:1px dashed #cbd5e1;border-radius:.9rem;color:#64748b;text-align:center}.reception-calendar-card #reception-reservations-calendar{min-height:620px}.reception-calendar-card .fc{--fc-border-color:#e8edf3;--fc-page-bg-color:#fff;--fc-neutral-bg-color:#f8fafc;--fc-today-bg-color:rgba(37,99,235,.07);color:#334155}.reception-calendar-card .fc .fc-toolbar-title{color:#172b4d;font-size:1.25rem;font-weight:800;text-transform:capitalize}.reception-calendar-card .fc .fc-button{border-color:#d6deea;background:#fff;color:#334155;box-shadow:none;font-weight:700}.reception-calendar-card .fc .fc-button:hover,.reception-calendar-card .fc .fc-button-active{border-color:#1d4ed8;background:#1d4ed8;color:#fff}.reception-calendar-card .fc .fc-daygrid-day-number{padding:.45rem;color:#475569;text-decoration:none}.reception-calendar-card .fc .fc-event{padding:2px 4px;border-radius:5px;font-weight:700;cursor:pointer}.reception-calendar-card .fc .fc-daygrid-event-dot{display:none}.reception-calendar-card .fc .fc-list-event:hover td{background:#eff6ff}.reception-reservation-modal{border:0;border-radius:1rem;overflow:hidden}.reception-reservation-modal .modal-header{padding:1.1rem 1.3rem;background:#f8fafc}.reception-reservation-modal .modal-title{margin-top:.2rem;color:#172b4d;font-size:1.35rem;font-weight:800}.reservation-info-grid{display:grid;grid-template-columns:repeat(2,minmax(0,1fr));gap:.65rem}.reservation-info-item{min-width:0;padding:.8rem;border:1px solid #e5eaf0;border-radius:.8rem;background:#fff}.reservation-info-item span,.reservation-info-item strong{display:block;overflow-wrap:anywhere}.reservation-info-item span{margin-bottom:.2rem;color:#64748b;font-size:.68rem;font-weight:900;letter-spacing:.04em;text-transform:uppercase}.reservation-info-item strong{color:#1e293b;font-size:.95rem}.reservation-info-section{margin-top:1rem}.reservation-info-section h3{margin:0 0 .55rem;color:#172b4d;font-size:.95rem;font-weight:850}.reservation-info-list{display:grid;gap:.45rem}.reservation-info-row{display:flex;flex-wrap:wrap;justify-content:space-between;gap:.35rem;padding:.65rem .75rem;border-radius:.7rem;background:#f8fafc;color:#334155;font-size:.85rem}.reservation-info-notes{padding:.8rem;border-left:3px solid #94a3b8;border-radius:.5rem;background:#f8fafc;color:#475569;white-space:pre-wrap}.reservation-calendar-contact{display:inline-flex;gap:.35rem;align-items:center;margin-top:.6rem}.reservation-calendar-empty{padding:1rem;color:#64748b;text-align:center}
        @media(max-width:767.98px){.reception-calendar-header{align-items:stretch;flex-direction:column}.reception-calendar-header .btn{width:100%}.reception-calendar-filters{grid-template-columns:1fr}.reception-calendar-legend small{width:100%;margin-left:0}.reception-calendar-card{min-height:500px;padding:.5rem}.reception-calendar-view-toggle span{width:100%;margin-left:0}.reception-calendar-view-toggle .btn{flex:1}.reception-calendar-card .fc .fc-toolbar{align-items:flex-start;flex-direction:column;gap:.5rem}.reception-calendar-card .fc .fc-toolbar-chunk{display:flex;flex-wrap:wrap;gap:.2rem}.reception-calendar-card .fc .fc-toolbar-title{font-size:1.05rem}.reception-calendar-card .fc .fc-button{padding:.35rem .5rem;font-size:.8rem}#reception-reservations-calendar{min-height:500px}.reservation-info-grid{grid-template-columns:1fr}}
    </style>
@endpush

@push('js')
    <script>
        document.addEventListener('DOMContentLoaded', () => {
            const calendarElement = document.getElementById('reception-reservations-calendar');
            const errorElement = document.getElementById('reception-calendar-error');
            const statusFilter = document.getElementById('reservation-calendar-status');
            const roomFilter = document.getElementById('reservation-calendar-room');
            const searchInput = document.getElementById('reservation-calendar-search');
            const detailModalElement = document.getElementById('reservationCalendarDetailModal');
            const occupancyBoard = document.getElementById('reception-room-occupancy');
            const modeButtons = document.querySelectorAll('[data-calendar-mode]');

            if (!calendarElement || !window.FullCalendar?.Calendar) {
                errorElement?.classList.remove('d-none');
                return;
            }

            const calendar = new FullCalendar.Calendar(calendarElement, {
                initialView: 'dayGridMonth',
                timeZone: 'America/La_Paz',
                height: 'auto',
                contentHeight: 680,
                nowIndicator: true,
                dayMaxEvents: 3,
                navLinks: true,
                selectable: false,
                locale: 'es',
                locales: [{
                    code: 'es',
                    week: { dow: 1, doy: 4 },
                    buttonText: { today: 'Hoy', month: 'Mes', week: 'Semana', day: 'Dia', list: 'Agenda' },
                    allDayText: 'Todo el dia',
                    moreLinkText: 'mas',
                    noEventsText: 'No hay reservas para mostrar',
                    dayHeaderFormat: { weekday: 'short' },
                }],
                headerToolbar: { left: 'prev,next today', center: 'title', right: 'dayGridMonth,timeGridWeek,timeGridDay,listWeek' },
                buttonText: { today: 'Hoy', month: 'Mes', week: 'Semana', day: 'Dia', list: 'Agenda' },
                events: async (info, successCallback, failureCallback) => {
                    const url = new URL(@json($eventsUrl), window.location.origin);
                    url.searchParams.set('start', info.startStr);
                    url.searchParams.set('end', info.endStr);
                    url.searchParams.set('status', statusFilter.value);
                    if (roomFilter.value) url.searchParams.set('room_id', roomFilter.value);
                    if (searchInput.value.trim()) url.searchParams.set('q', searchInput.value.trim());
                    try {
                        const response = await fetch(url, { headers: { Accept: 'application/json', 'X-Requested-With': 'XMLHttpRequest' } });
                        if (!response.ok) throw new Error('No se pudo cargar el calendario.');
                        errorElement.classList.add('d-none');
                        successCallback(await response.json());
                    } catch (error) {
                        errorElement.classList.remove('d-none');
                        failureCallback(error);
                    }
                },
                eventsSet: renderRoomOccupancy,
                eventClick: (info) => showReservation(info.event),
            });

            calendar.render();
            [statusFilter, roomFilter].forEach((filter) => filter.addEventListener('change', () => calendar.refetchEvents()));
            let searchTimer;
            searchInput.addEventListener('input', () => {
                window.clearTimeout(searchTimer);
                searchTimer = window.setTimeout(() => calendar.refetchEvents(), 300);
            });
            document.getElementById('reservation-calendar-clear').addEventListener('click', () => {
                statusFilter.value = 'all';
                roomFilter.value = '';
                searchInput.value = '';
                calendar.refetchEvents();
            });
            modeButtons.forEach((button) => button.addEventListener('click', () => {
                const showRooms = button.dataset.calendarMode === 'rooms';
                calendarElement.classList.toggle('d-none', showRooms);
                occupancyBoard.classList.toggle('d-none', !showRooms);
                modeButtons.forEach((modeButton) => {
                    const active = modeButton === button;
                    modeButton.classList.toggle('btn-primary', active);
                    modeButton.classList.toggle('btn-outline-primary', !active);
                });
                if (!showRooms) calendar.updateSize();
            }));
            occupancyBoard.addEventListener('click', (event) => {
                const reservationButton = event.target.closest('[data-occupancy-event-id]');
                const reservationEvent = reservationButton ? calendar.getEventById(reservationButton.dataset.occupancyEventId) : null;
                if (reservationEvent) showReservation(reservationEvent);
            });

            function renderRoomOccupancy(events) {
                const grouped = new Map();
                events.forEach((event) => {
                    const roomName = event.extendedProps.room ? `Habitacion ${event.extendedProps.room}` : 'Sin habitacion asignada';
                    if (!grouped.has(roomName)) grouped.set(roomName, []);
                    grouped.get(roomName).push(event);
                });
                if (!grouped.size) {
                    occupancyBoard.innerHTML = '<div class="reception-room-empty">No hay reservas para los filtros y fechas seleccionados.</div>';
                    return;
                }

                occupancyBoard.innerHTML = `<div class="reception-room-grid">${Array.from(grouped.entries()).map(([roomName, roomEvents]) => {
                    const firstEvent = roomEvents[0];
                    const isUnassigned = !firstEvent.extendedProps.room;
                    const sortedEvents = roomEvents.sort((left, right) => left.start - right.start);
                    return `<article class="reception-room-card ${isUnassigned ? 'reception-room-card--unassigned' : ''}">
                        <div class="reception-room-card__head"><div><strong>${escapeHtml(roomName)}</strong><small>${escapeHtml(firstEvent.extendedProps.room_type || 'Categoria no indicada')}</small></div><span class="badge text-bg-light border">${sortedEvents.length} reserva(s)</span></div>
                        ${sortedEvents.map((event) => {
                            const item = event.extendedProps;
                            return `<button type="button" class="reception-room-booking" data-occupancy-event-id="${escapeHtml(event.id)}">
                                <strong>${escapeHtml(item.customer)}</strong>
                                <span>${escapeHtml(item.status_label)} · ${item.adults} adulto(s), ${item.children} nino(s)</span>
                                <small>${escapeHtml(item.check_in)} al ${escapeHtml(item.check_out)} · ${escapeHtml(item.code)}</small>
                            </button>`;
                        }).join('')}
                    </article>`;
                }).join('')}</div>`;
            }

            function showReservation(event) {
                const item = event.extendedProps;
                const title = document.getElementById('reservationCalendarDetailTitle');
                const body = document.getElementById('reservation-calendar-detail-body');
                const guests = (item.guests || []).filter((guest) => guest.name).map((guest) => `<div class="reservation-info-row"><span>${escapeHtml(guest.name)}</span><span>${escapeHtml([guest.document, guest.nationality].filter(Boolean).join(' · ') || 'Sin datos adicionales')}</span></div>`).join('');
                const payments = (item.payments || []).map((payment) => `<div class="reservation-info-row"><span><strong>${escapeHtml(payment.code)}</strong> · ${escapeHtml(payment.method)} · ${escapeHtml(payment.status)}${payment.date ? ` · ${escapeHtml(payment.date)}` : ''}</span><strong>${escapeHtml(payment.currency)} ${Number(payment.amount || 0).toFixed(2)}${payment.receipt ? ` · <a href="${escapeHtml(payment.receipt)}" target="_blank" rel="noopener">Ver comprobante</a>` : ''}</strong></div>`).join('');
                const phone = (item.whatsapp || item.phone || '').replace(/\D/g, '');
                const contact = phone ? `<a class="reservation-calendar-contact" href="https://wa.me/${escapeHtml(phone)}" target="_blank" rel="noopener"><i class="bi bi-whatsapp"></i> Contactar por WhatsApp</a>` : '';
                const financial = item.payments_visible ? `<div class="reservation-info-section"><h3>Pagos de esta reserva</h3><div class="reservation-info-grid"><div class="reservation-info-item"><span>Total</span><strong>${money(item.total, item.currency)}</strong></div><div class="reservation-info-item"><span>Pagado</span><strong>${money(item.paid, item.currency)}</strong></div><div class="reservation-info-item"><span>Saldo pendiente</span><strong>${money(item.balance, item.currency)}</strong></div><div class="reservation-info-item"><span>Pagos registrados</span><strong>${(item.payments || []).length}</strong></div></div><div class="reservation-info-list mt-2">${payments || '<div class="reservation-calendar-empty">Aun no hay pagos registrados.</div>'}</div></div>` : '';

                title.textContent = `${item.code} · ${item.customer}`;
                body.innerHTML = `<div class="d-flex flex-wrap gap-2 align-items-center mb-3"><span class="badge ${statusClass(item.status)}">${escapeHtml(item.status_label)}</span><span class="badge text-bg-light border">${escapeHtml(item.source)}</span></div>
                    <div class="reservation-info-grid">
                        ${info('Habitacion', item.room ? `Habitacion ${item.room}` : 'Sin asignar')}${info('Categoria', item.room_type || 'Sin categoria')}
                        ${info('Entrada', item.check_in)}${info('Salida prevista', item.check_out)}
                        ${info('Entrada registrada', item.checked_in_at || 'Aun no ingreso')}${info('Salida registrada', item.checked_out_at || 'Aun no salio')}
                        ${info('Huespedes', `${item.adults} adulto(s) · ${item.children} nino(s)`)}${info('Noches', item.nights)}
                        ${info('Telefono', item.phone || 'No registrado')}${info('Correo', item.email || 'No registrado')}
                        ${info('Documento', item.document || 'No registrado')}${info('Nacionalidad', item.nationality || 'No indicada')}
                        ${info('Ciudad / pais', [item.city, item.country].filter(Boolean).join(' · ') || 'No indicado')}
                    </div>${contact}
                    ${guests ? `<div class="reservation-info-section"><h3>Acompanantes</h3><div class="reservation-info-list">${guests}</div></div>` : ''}
                    ${financial}
                    ${item.cancellation_reason ? `<div class="reservation-info-section"><h3>Motivo de cancelacion</h3><div class="reservation-info-notes">${escapeHtml(item.cancellation_reason)}${item.cancelled_at ? ` · ${escapeHtml(item.cancelled_at)}` : ''}</div></div>` : ''}
                    ${item.notes ? `<div class="reservation-info-section"><h3>Observaciones</h3><div class="reservation-info-notes">${escapeHtml(item.notes)}</div></div>` : ''}`;
                bootstrap.Modal.getOrCreateInstance(detailModalElement).show();
            }

            function info(label, value) {
                return `<div class="reservation-info-item"><span>${escapeHtml(label)}</span><strong>${escapeHtml(String(value ?? '-'))}</strong></div>`;
            }

            function money(amount, currency) {
                const symbol = currency === 'USD' ? '$us' : currency === 'BOB' ? 'Bs.' : currency;
                return `${symbol} ${Number(amount || 0).toFixed(2)}`;
            }

            function statusClass(status) {
                return ({ pending: 'text-bg-warning', confirmed: 'text-bg-success', checked_in: 'text-bg-danger', checked_out: 'text-bg-secondary', cancelled: 'text-bg-secondary', expired: 'text-bg-secondary', no_show: 'text-bg-dark' })[status] || 'text-bg-secondary';
            }

            function escapeHtml(value) {
                return String(value ?? '').replace(/[&<>"']/g, (char) => ({ '&': '&amp;', '<': '&lt;', '>': '&gt;', '"': '&quot;', "'": '&#039;' }[char]));
            }
        });
    </script>
@endpush
