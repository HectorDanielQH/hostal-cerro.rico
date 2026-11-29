@extends('public.layouts.app')

@section('content')
    @php
        $availableRoomGroups = $availableRoomsByType ?? collect();
        $availableCount = (int) $availableRoomGroups->sum('available_rooms_count');
        $activePromotionCount = $availableRoomGroups->filter(fn ($roomType) => $roomType->public_promotion)->count();
        $cleanPublicText = fn (?string $text, string $fallback): string => trim((string) preg_replace(
            '/(?:Bs\.?\s*\d+(?:[.,]\d+)?|\$us\s*\d+(?:[.,]\d+)?)/i',
            'consulta la oferta disponible',
            $text ?: $fallback
        ));
    @endphp

    <section class="page-hero-simple page-hero-rooms-atg">
        <div class="container">
            <div class="rooms-hero-grid">
                <div class="rooms-hero-copy" data-reveal>
                    <span class="section-kicker">{{ __('public.rooms.kicker') }}</span>
                    <h1>{{ __('public.rooms.title') }}</h1>
                    <p>{{ __('public.rooms.description') }}</p>
                    <div class="rooms-hero-actions">
                        <a href="{{ route('public.booking.create') }}" class="btn btn-public-primary">{{ __('public.layout.nav.book_now') }}</a>
                        <a href="{{ route('public.contact') }}" class="btn btn-public-outline">{{ __('public.layout.nav.contact') }}</a>
                    </div>
                </div>
                <div class="rooms-hero-aside" data-reveal>
                    <div class="rooms-hero-stats">
                        <div class="rooms-hero-stat">
                            <strong>{{ $availableCount }}</strong>
                            <span>{{ __('public.rooms.available_rooms_count') }}</span>
                        </div>
                        <div class="rooms-hero-stat">
                        <strong>{{ $availableRoomGroups->filter(fn ($roomType) => $roomType->available_rooms_count > 0)->count() }}</strong>
                            <span>{{ __('public.rooms.available_types') }}</span>
                        </div>
                        <div class="rooms-hero-stat">
                            <strong>{{ $activePromotionCount }}</strong>
                            <span>{{ __('public.rooms.active_offers') }}</span>
                        </div>
                    </div>
                    <div class="rooms-hero-note">
                        <span>{{ __('public.rooms.guided_booking') }}</span>
                        <strong>{{ __('public.rooms.compare_summary') }}</strong>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <section class="section-block">
        <div class="container">
            @if ($availableRoomGroups->isNotEmpty())
                <div class="section-heading section-heading-split rooms-list-heading" data-reveal>
                    <div>
                        <span class="section-kicker">{{ __('public.rooms.available_physical_kicker') }}</span>
                        <h2>{{ __('public.rooms.available_physical_title') }}</h2>
                    </div>
                    <div class="rooms-heading-copy">
                        <p>{{ __('public.rooms.available_physical_text') }}</p>
                    </div>
                </div>

                <div class="home-room-type-showcase rooms-room-type-showcase">
                    @foreach ($availableRoomGroups as $roomType)
                        @php
                            $isSimpleRoomCategory = $roomType->publicCategoryOrder() === 0;
                            $promotionLabel = $roomType?->public_promotion
                                ? ($roomType->public_promotion->discount_type === 'percentage'
                                    ? rtrim(rtrim(number_format((float) $roomType->public_promotion->discount_value, 2, '.', ''), '0'), '.').'%'
                                    : 'Descuento directo')
                                : null;
                            $typeDescription = $cleanPublicText($roomType?->description, __('public.rooms.card_fallback_description'));
                        @endphp
                        <article class="home-room-type-block" data-reveal>
                            <div class="home-room-type-block__head">
                                <div>
                                    <span class="section-kicker">{{ __('public.rooms.room_type_label') }}</span>
                                    <h3>{{ $roomType?->name ?? __('public.rooms.physical_room') }}</h3>
                                    <p>{{ \Illuminate\Support\Str::limit($typeDescription, 170) }}</p>
                                </div>
                                <div class="home-room-type-block__meta">
                                    <span>{{ $roomType->available_rooms_count }} {{ __('public.rooms.free_rooms') }}</span>
                                    <span>{{ __('public.rooms.max_guests_label') }} {{ $roomType?->max_guests ?? 0 }}</span>
                                    @if ($promotionLabel)
                                        <span class="promo-badge">{{ __('public.rooms.offer_label') }} {{ $promotionLabel }}</span>
                                    @endif
                                </div>
                            </div>
                            <div class="room-category-card">
                                <div class="room-category-card__gallery">
                                    @forelse (collect($roomType->public_gallery_images)->take(3) as $image)
                                        <img src="{{ asset('storage/'.$image) }}" alt="{{ $roomType->name }}" loading="lazy">
                                    @empty
                                        <div class="placeholder-tile"><i class="fa-regular fa-image"></i></div>
                                    @endforelse
                                </div>
                                <div class="room-category-card__body">
                                    <span @class(['room-category-card__availability', 'room-category-card__availability--none' => $roomType->available_rooms_count === 0])>
                                        <i class="fa-solid {{ $roomType->available_rooms_count > 0 ? 'fa-check' : 'fa-circle-minus' }}"></i>
                                        {{ $roomType->available_rooms_count > 0 ? $roomType->available_rooms_count.' '.__('public.rooms.free_rooms') : __('public.rooms.no_rooms_available') }}
                                    </span>
                                    <div class="room-category-card__details">
                                        <span><i class="fa-solid fa-user-group"></i> {{ __('public.rooms.max_guests_label') }} {{ $roomType->max_guests }}</span>
                                        @if ($promotionLabel)
                                            <span class="promo-badge">{{ __('public.rooms.offer_label') }} {{ $promotionLabel }}</span>
                                        @endif
                                    </div>
                                    <div class="room-category-card__amenities" aria-label="{{ __('public.rooms.amenities') }}">
                                        <span><i class="fa-solid fa-bath" aria-hidden="true"></i>{{ __('public.rooms.private_bath') }}</span>
                                        @if ($isSimpleRoomCategory)
                                            <span><i class="fa-solid fa-bed" aria-hidden="true"></i>{{ __('public.rooms.matrimonial_bed') }}</span>
                                        @endif
                                    </div>
                                    <div class="home-room-card__actions">
                                        @if ($roomType->available_rooms_count > 0)
                                            <a href="{{ route('public.booking.create', ['room_type_id' => $roomType->id]) }}" class="btn btn-public-primary btn-public-sm">{{ __('public.rooms.book_this_room') }}</a>
                                        @else
                                            <span class="btn btn-public-primary btn-public-sm disabled" aria-disabled="true">{{ __('public.rooms.no_rooms_available') }}</span>
                                        @endif
                                        <a href="{{ route('public.rooms.show', $roomType) }}" class="btn btn-public-outline btn-public-sm">{{ __('public.rooms.details') }}</a>
                                    </div>
                                </div>
                            </div>
                        </article>
                    @endforeach
                </div>
            @else
                <div class="empty-state-public">{{ __('public.rooms.empty') }}</div>
            @endif

        </div>
    </section>
@endsection
