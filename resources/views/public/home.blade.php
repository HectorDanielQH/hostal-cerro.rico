@extends('public.layouts.app')

@section('content')
    @php
        $coverImage = $hotelSetting->cover_image ? asset('storage/'.$hotelSetting->cover_image) : null;
        $heroVideo = $hotelSetting->hero_video ? asset('storage/'.$hotelSetting->hero_video) : null;
        $heroYoutubeEmbedUrl = $hotelSetting->youtubeHeroEmbedUrl();
        $mobileHeroImage = $hotelSetting->mobile_hero_image ? asset('storage/'.$hotelSetting->mobile_hero_image) : $coverImage;
        $logoImage = $hotelSetting->logo ? asset('storage/'.$hotelSetting->logo) : null;
        $whatsAppUrl = collect($hotelSetting->publicContactPeople())->first()['whatsapp_url'] ?? null;
        $googleMapsPublicUrl = $hotelSetting->googleMapsPublicUrl();
        $heroCheckIn = now()->toDateString();
        $heroCheckOut = now()->addDay()->toDateString();
        $homeStoryPrimaryImage = $hotelSetting->home_story_image_primary ? asset('storage/'.$hotelSetting->home_story_image_primary) : $coverImage;
        $homeStorySecondaryImage = $hotelSetting->home_story_image_secondary ? asset('storage/'.$hotelSetting->home_story_image_secondary) : $mobileHeroImage;
        $homeStoryStats = $hotelSetting->homeStoryStats();
        $configuredStoryButtonUrl = trim((string) $hotelSetting->home_story_button_url);
        $homeStoryButtonUrl = in_array($configuredStoryButtonUrl, ['', '#habitaciones'], true)
            ? '#instalaciones'
            : $configuredStoryButtonUrl;
    @endphp

    @if (($heroVideo || $heroYoutubeEmbedUrl) && ! $mobileHeroImage)
        <div class="page-loader" data-hero-loader>
            <div class="hero-loader-inner">
                <span class="hero-loader-mark"></span>
                <span class="hero-loader-line">Preparando la experiencia</span>
            </div>
        </div>
    @endif

    @if ($activeAnnouncements->isNotEmpty())
        <div class="modal fade public-announcement-modal" id="public-announcements-modal" tabindex="-1" aria-hidden="true" data-public-announcements-modal>
            <div class="modal-dialog modal-dialog-centered modal-xl">
                <div class="modal-content">
                    <div class="modal-body p-0">
                        <button type="button" class="btn-close public-announcement-close" data-bs-dismiss="modal" aria-label="Cerrar"></button>
                        <div id="public-announcements-carousel" class="carousel slide" data-bs-ride="carousel" data-bs-interval="7000">
                            @if ($activeAnnouncements->count() > 1)
                                <div class="carousel-indicators">
                                    @foreach ($activeAnnouncements as $announcement)
                                        <button type="button" data-bs-target="#public-announcements-carousel" data-bs-slide-to="{{ $loop->index }}" class="{{ $loop->first ? 'active' : '' }}" aria-current="{{ $loop->first ? 'true' : 'false' }}" aria-label="Anuncio {{ $loop->iteration }}"></button>
                                    @endforeach
                                </div>
                            @endif
                            <div class="carousel-inner">
                                @foreach ($activeAnnouncements as $announcement)
                                    <div class="carousel-item {{ $loop->first ? 'active' : '' }}">
                                        <div class="public-announcement-card">
                                            <div class="public-announcement-media">
                                                @if ($announcement->image)
                                                    <img src="{{ asset('storage/'.$announcement->image) }}" alt="{{ $announcement->title }}">
                                                @else
                                                    <div class="public-announcement-placeholder"></div>
                                                @endif
                                            </div>
                                            <div class="public-announcement-copy">
                                                <span class="public-announcement-kicker">Anuncio especial</span>
                                                <h2>{{ $announcement->title }}</h2>
                                                @if ($announcement->subtitle)
                                                    <p class="public-announcement-subtitle">{{ $announcement->subtitle }}</p>
                                                @endif
                                                @if ($announcement->content)
                                                    <div class="public-announcement-content">{{ $announcement->content }}</div>
                                                @endif
                                                <div class="public-announcement-actions">
                                                    @if ($announcement->button_label && $announcement->button_url)
                                                        <a href="{{ $announcement->button_url }}" class="btn btn-public-primary" target="_blank" rel="noopener">{{ $announcement->button_label }}</a>
                                                    @endif
                                                    <button type="button" class="btn btn-public-ghost" data-bs-dismiss="modal">{{ __('public.booking.next') }}</button>
                                                </div>
                                            </div>
                                        </div>
                                    </div>
                                @endforeach
                            </div>
                            @if ($activeAnnouncements->count() > 1)
                                <button class="carousel-control-prev" type="button" data-bs-target="#public-announcements-carousel" data-bs-slide="prev">
                                    <span class="carousel-control-prev-icon" aria-hidden="true"></span>
                                    <span class="visually-hidden">Anterior</span>
                                </button>
                                <button class="carousel-control-next" type="button" data-bs-target="#public-announcements-carousel" data-bs-slide="next">
                                    <span class="carousel-control-next-icon" aria-hidden="true"></span>
                                    <span class="visually-hidden">Siguiente</span>
                                </button>
                            @endif
                        </div>
                    </div>
                </div>
            </div>
        </div>
    @endif

    <section class="hero-section" style="{{ $coverImage ? 'background-image: linear-gradient(180deg, rgba(18, 30, 29, 0.28), rgba(18, 30, 29, 0.72)), url('.$coverImage.');' : '' }}">
        @if ($heroVideo || $heroYoutubeEmbedUrl || $mobileHeroImage)
            <div class="hero-media" data-hero-media @if($mobileHeroImage) data-mobile-hero-image="true" @endif>
                @if ($mobileHeroImage)
                    <img
                        src="{{ $mobileHeroImage }}"
                        alt="{{ $hotelSetting->hotel_name }}"
                        class="hero-mobile-image"
                        data-hero-mobile-image
                        loading="eager"
                        fetchpriority="high"
                    >
                @endif
                @if ($heroVideo)
                    <video class="hero-video" data-hero-video autoplay muted loop playsinline preload="none" poster="{{ $mobileHeroImage ?: $coverImage }}">
                        <source data-src="{{ $heroVideo }}">
                    </video>
                @elseif ($heroYoutubeEmbedUrl)
                    <iframe
                        class="hero-youtube-frame"
                        data-hero-iframe
                        data-src="{{ $heroYoutubeEmbedUrl }}"
                        title="{{ $hotelSetting->hotel_name }}"
                        allow="autoplay; encrypted-media; picture-in-picture"
                        referrerpolicy="strict-origin-when-cross-origin"
                    ></iframe>
                @endif
            </div>
        @endif
        <div class="container hero-shell hero-shell-atg">
            <div class="hero-stage">
                <div class="hero-copy hero-copy-atg" data-reveal>
                    <div class="hero-brand-lockup">
                        <span class="hero-brand-mark">
                            @if ($logoImage)
                                <img src="{{ $logoImage }}" alt="{{ $hotelSetting->hotel_name }}">
                            @else
                                <span class="brand-fallback">{{ \Illuminate\Support\Str::upper(\Illuminate\Support\Str::substr($hotelSetting->hotel_name, 0, 1)) }}</span>
                            @endif
                        </span>
                        <div class="hero-brand-copy visually-hidden">
                            <h1>{{ $hotelSetting->hotel_name ?: 'Hostal Cerro Rico' }}</h1>
                        </div>
                    </div>
                    <p>Hospedaje en {{ $hotelSetting->city ?: 'Potosi' }}, {{ $hotelSetting->country ?: 'Bolivia' }}</p>
                    <div class="hero-actions">
                        <a href="{{ route('public.booking.create') }}" class="btn btn-public-primary"><i class="fa-solid fa-calendar-check me-2"></i>{{ __('public.layout.nav.book_now') }}</a>
                        <a href="{{ route('public.customer-portal.search') }}" class="btn btn-booking-status hero-booking-status-button"><i class="fa-solid fa-magnifying-glass-location me-2"></i>{{ __('public.layout.nav.check_booking') }}</a>
                        <a href="{{ route('public.rooms.index') }}" class="btn btn-public-outline hero-view-rooms-button"><i class="fa-solid fa-bed me-2"></i>{{ __('public.home.view_rooms') }}</a>
                    </div>
                    <div class="hero-facts">
                        <div class="hero-fact">
                            <strong>{{ $availableRoomsCount > 0 ? $availableRoomsCount : '0' }}</strong>
                            <span>Habitaciones disponibles</span>
                        </div>
                        <div class="hero-fact">
                            <strong>{{ $activePromotions->count() > 0 ? $activePromotions->count() : '24/7' }}</strong>
                            <span>{{ $activePromotions->count() > 0 ? __('public.home.hero_fact_active_promotions') : __('public.home.hero_fact_personalized_service') }}</span>
                        </div>
                    </div>
                </div>

                <div class="hero-booking-side" data-reveal>
                    <div class="hero-booking-panel hero-booking-panel-atg">
                        <div class="hero-booking-intro">
                            <span class="section-kicker">{{ __('public.home.booking_kicker') }}</span>
                            <h2>{{ __('public.home.booking_title') }}</h2>
                            <p class="hero-search-note">{{ __('public.home.hero_search_note') }}</p>
                        </div>
                        <form action="{{ route('public.booking.create') }}" method="GET" class="hero-booking-form hero-booking-form-stack">
                            <div class="hero-booking-grid">
                                <div>
                                    <label for="hero-check-in">{{ __('public.home.check_in_short') }}</label>
                                    <input id="hero-check-in" type="date" name="check_in" value="{{ $heroCheckIn }}" min="{{ $heroCheckIn }}" class="form-control" required>
                                </div>
                                <div>
                                    <label for="hero-check-out">{{ __('public.home.check_out_short') }}</label>
                                    <input id="hero-check-out" type="date" name="check_out" value="{{ $heroCheckOut }}" min="{{ $heroCheckOut }}" class="form-control" required>
                                </div>
                                <div>
                                    <label for="hero-adults">{{ __('public.booking.adults_label') }}</label>
                                    <input id="hero-adults" type="number" name="adults" value="2" min="1" max="20" class="form-control" required>
                                </div>
                                <div>
                                    <label for="hero-children">{{ __('public.booking.children_label') }}</label>
                                    <input id="hero-children" type="number" name="children" value="0" min="0" max="20" class="form-control">
                                </div>
                            </div>
                            <button type="submit" class="btn btn-public-primary hero-booking-submit"><i class="fa-solid fa-bell-concierge me-2"></i>{{ __('public.layout.nav.book_now') }}</button>
                        </form>
                        <div class="hero-insight-card">
                            <span>{{ __('public.home.hero_insight_kicker') }}</span>
                            <strong>{{ __('public.home.hero_insight_text') }}</strong>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <section id="instalaciones" class="section-block home-facility-gallery" aria-labelledby="facility-gallery-title">
        <div class="container">
            <div class="facility-gallery-heading">
                <div class="facility-gallery-heading__title">
                    <span class="section-kicker">{{ __('public.home.facility_gallery_kicker') }}</span>
                    <h2 id="facility-gallery-title">{{ __('public.home.facility_gallery_title') }}</h2>
                </div>
                <div class="facility-gallery-heading__copy">
                    <span class="facility-gallery-heading__meta"><i class="fa-solid fa-location-dot" aria-hidden="true"></i> {{ $hotelSetting->city ?: 'Potosi' }}, {{ $hotelSetting->country ?: 'Bolivia' }} <b></b> {{ str_pad((string) count($facilityGallery), 2, '0', STR_PAD_LEFT) }} {{ __('public.home.facility_gallery_items') }}</span>
                    <p>{{ __('public.home.facility_gallery_text', ['hotel' => $hotelSetting->hotel_name]) }}</p>
                </div>
            </div>
            @if (! empty($facilityGallery))
                <div @class([
                    'facility-gallery-grid',
                    'facility-gallery-grid--single' => count($facilityGallery) === 1,
                    'facility-gallery-grid--four' => count($facilityGallery) === 4,
                ])>
                    @foreach ($facilityGallery as $facility)
                        <figure @class(['facility-gallery-item', 'facility-gallery-item--featured' => $loop->first])>
                            <img src="{{ $facility['url'] }}" alt="{{ $facility['title'] }}" loading="lazy" decoding="async">
                            <figcaption>
                                <span class="facility-gallery-item__index">{{ str_pad((string) $loop->iteration, 2, '0', STR_PAD_LEFT) }}</span>
                                <div>
                                    <h3>{{ $facility['title'] }}</h3>
                                    @if ($facility['description'] !== '')
                                        <p>{{ $facility['description'] }}</p>
                                    @endif
                                </div>
                            </figcaption>
                        </figure>
                    @endforeach
                </div>
            @else
                <div class="facility-gallery-empty">
                    <span class="facility-gallery-empty__label">{{ __('public.home.facility_gallery_kicker') }}</span>
                    <p>{{ __('public.home.facility_gallery_empty') }}</p>
                </div>
            @endif
        </div>
    </section>

    <section class="section-block home-story-section">
        <div class="container">
            <div class="home-story-grid" data-reveal>
                <div class="home-story-left">
                    <div class="home-story-photo home-story-photo--primary">
                        @if ($homeStoryPrimaryImage)
                            <img src="{{ $homeStoryPrimaryImage }}" alt="{{ $hotelSetting->home_story_kicker ?: $hotelSetting->hotel_name }}" loading="lazy">
                        @else
                            <div class="placeholder-tile large"><i class="fa-regular fa-image"></i></div>
                        @endif
                    </div>
                    <div class="home-story-stats">
                        @foreach ($homeStoryStats as $stat)
                            <div class="home-story-stat">
                                <strong>{{ $stat['value'] }}<span>{{ $stat['suffix'] }}</span></strong>
                                <small>{{ $stat['label'] }}</small>
                            </div>
                        @endforeach
                    </div>
                </div>

                <div class="home-story-main">
                    <div class="home-story-heading">
                        <span class="home-story-line"></span>
                        <span>{{ $hotelSetting->home_story_kicker ?: 'Villa Imperial de Potosi' }}</span>
                    </div>
                    <div class="home-story-copy-grid">
                        <h2>
                            <span>{{ $hotelSetting->home_story_title ?: 'El plan perfecto' }}</span>
                            <em>{{ $hotelSetting->home_story_highlight ?: 'historia y descanso.' }}</em>
                        </h2>
                        <p>{{ $hotelSetting->home_story_text ?: 'En el corazon de Potosi, cada rincon cuenta historia y combina riqueza cultural con la tranquilidad perfecta para descansar.' }}</p>
                    </div>
                    <div class="home-story-photo home-story-photo--secondary">
                        @if ($homeStorySecondaryImage)
                            <img src="{{ $homeStorySecondaryImage }}" alt="{{ $hotelSetting->home_story_highlight ?: $hotelSetting->hotel_name }}" loading="lazy">
                        @else
                            <div class="placeholder-tile large"><i class="fa-regular fa-image"></i></div>
                        @endif
                        @if ($hotelSetting->home_story_button_label || $homeStoryButtonUrl)
                            <a href="{{ $homeStoryButtonUrl }}" class="home-story-info-button">
                                <span>{{ $hotelSetting->home_story_button_label ?: 'Mas informacion' }}</span>
                                <span class="home-story-info-button__icon" aria-hidden="true">
                                    <svg viewBox="0 0 24 24" focusable="false">
                                        <path d="M5 12h13M12 5l7 7-7 7" />
                                    </svg>
                                </span>
                            </a>
                        @endif
                    </div>
                </div>
            </div>
        </div>
    </section>

    {{--
            <div class="editorial-grid">
                <article class="editorial-card editorial-card-large" data-reveal>
                    <span class="section-kicker">{{ __('public.home.why_choose_kicker') }}</span>
                    <h3>{{ __('public.home.why_choose_title') }}</h3>
                    <p>{{ __('public.home.why_choose_text') }}</p>
                    <div class="editorial-points">
                        <span><i class="bi bi-stars"></i> {{ __('public.home.why_choose_point_1') }}</span>
                        <span><i class="bi bi-phone"></i> {{ __('public.home.why_choose_point_2') }}</span>
                        <span><i class="bi bi-calendar-check"></i> {{ __('public.home.why_choose_point_3') }}</span>
                    </div>
                </article>
                <article class="editorial-card" data-reveal>
                    <i class="bi bi-geo-alt"></i>
                    <h3>{{ __('public.home.editorial_2_title') }}</h3>
                    <p>{{ __('public.home.editorial_2_text') }}</p>
                </article>
                <article class="editorial-card" data-reveal>
                    <i class="bi bi-moon-stars"></i>
                    <h3>{{ __('public.home.editorial_3_title') }}</h3>
                    <p>{{ __('public.home.editorial_3_text') }}</p>
                </article>
                <article class="editorial-card" data-reveal>
                    <i class="bi bi-person-hearts"></i>
                    <h3>{{ __('public.home.editorial_4_title') }}</h3>
                    <p>{{ __('public.home.editorial_4_text') }}</p>
                </article>
                <article class="editorial-card" data-reveal>
                    <i class="bi bi-lightning-charge"></i>
                    <h3>{{ __('public.home.editorial_5_title') }}</h3>
                    <p>{{ __('public.home.editorial_5_text') }}</p>
                </article>
            </div>
        </div>
    </section>

    --}}

    <section id="habitaciones" class="section-block section-soft home-sales-rooms">
        <div class="container">
            @if (($availableRoomsByType ?? collect())->isNotEmpty())
                <div class="section-heading section-heading-split">
                    <div>
                        <span class="section-kicker">{{ __('public.home.available_rooms_kicker') }}</span>
                        <h2>{{ __('public.home.available_rooms_title') }}</h2>
                        <p>{{ __('public.home.available_rooms_text') }}</p>
                    </div>
                    <div class="home-sales-rooms__cta">
                        <a href="{{ route('public.rooms.index') }}" class="btn btn-public-outline">{{ __('public.home.view_all_rooms') }}</a>
                    </div>
                </div>

                <div class="home-room-type-showcase">
                    @foreach ($availableRoomsByType as $roomType)
                        @php
                            $isSimpleRoomCategory = $roomType->publicCategoryOrder() === 0;
                            $promotionLabel = $roomType?->public_promotion
                                ? ($roomType->public_promotion->discount_type === 'percentage'
                                    ? rtrim(rtrim(number_format((float) $roomType->public_promotion->discount_value, 2, '.', ''), '0'), '.').'%'
                                    : 'Descuento directo')
                                : null;
                        @endphp
                        <article class="home-room-type-block">
                            <div class="home-room-type-block__head">
                                <div>
                                    <span class="section-kicker">{{ __('public.rooms.room_type_label') }}</span>
                                    <h3>{{ $roomType?->name ?: 'Habitaciones' }}</h3>
                                    <p>{{ \Illuminate\Support\Str::limit($roomType?->description ?: __('public.home.room_card_fallback'), 130) }}</p>
                                </div>
                                <div class="home-room-type-block__meta">
                                    <span><i class="fa-solid fa-wand-magic-sparkles"></i> {{ __('public.home.direct_booking_badge') }}</span>
                                    <span><i class="fa-solid fa-door-open"></i> {{ __('public.home.available_count', ['count' => $roomType->available_rooms_count]) }}</span>
                                    <span><i class="fa-solid fa-users"></i> {{ __('public.home.max_guests', ['count' => $roomType?->max_guests ?? 0]) }}</span>
                                    @if ($roomType?->public_promotion)
                                        <span class="promo-badge">{{ $roomType->public_promotion->name }} - {{ $promotionLabel }}</span>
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
                                        {{ $roomType->available_rooms_count > 0 ? __('public.home.available_count', ['count' => $roomType->available_rooms_count]) : __('public.home.no_rooms_available') }}
                                    </span>
                                    <div class="room-category-card__details">
                                        <span><i class="fa-solid fa-user-group"></i> {{ __('public.home.max_guests', ['count' => $roomType->max_guests]) }}</span>
                                        @if ($promotionLabel)
                                            <span class="promo-badge">{{ $roomType->public_promotion->name }} - {{ $promotionLabel }}</span>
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
                                            <a href="{{ route('public.booking.create', ['room_type_id' => $roomType->id]) }}" class="btn btn-public-primary btn-sm"><i class="fa-solid fa-calendar-check me-2"></i>{{ __('public.home.book_this_room') }}</a>
                                        @else
                                            <span class="btn btn-public-primary btn-sm disabled" aria-disabled="true">{{ __('public.home.no_rooms_available') }}</span>
                                        @endif
                                        <a href="{{ route('public.rooms.show', $roomType) }}" class="btn btn-public-outline btn-sm"><i class="fa-solid fa-circle-info me-2"></i>{{ __('public.home.detail') }}</a>
                                    </div>
                                </div>
                            </div>
                        </article>
                    @endforeach
                </div>
            @endif

        </div>
    </section>

    <section class="section-block home-promotions-section">
        <div class="container">
            <div class="section-heading section-heading-split">
                <div>
                    <span class="section-kicker">{{ __('public.home.promotions_kicker') }}</span>
                    <h2>{{ __('public.home.promotions_title') }}</h2>
                </div>
                <a href="{{ route('public.promotions.index') }}" class="btn btn-public-outline"><i class="fa-solid fa-tags me-2"></i>{{ __('public.home.view_promotions') }}</a>
            </div>
            <div class="mosaic-grid">
                @forelse ($activePromotions as $promotion)
                    @php
                        $publicPromotionDescription = preg_replace(
                            '/(?:Bs\.?\s*\d+(?:[.,]\d+)?|\$us\s*\d+(?:[.,]\d+)?)/i',
                            'descuento especial',
                            (string) ($promotion->description ?: __('public.home.promotion_fallback'))
                        );
                    @endphp
                    <article class="mosaic-card" data-reveal>
                        <span class="promo-badge"><i class="fa-solid fa-ticket me-2"></i>{{ $promotion->discount_type === 'percentage' ? rtrim(rtrim(number_format((float) $promotion->discount_value, 2, '.', ''), '0'), '.').'%' : 'Descuento directo' }} {{ __('public.home.discount_suffix') }}</span>
                        <h3>{{ $promotion->name }}</h3>
                        <p>{{ $publicPromotionDescription }}</p>
                        <div class="promotion-dates">
                            <i class="fa-regular fa-calendar-days me-1"></i>{{ __('public.promotions.validity') }}:
                            {{ $promotion->starts_at ? $promotion->starts_at->format('d/m/Y') : __('public.promotions.immediate') }}
                            -
                            {{ $promotion->ends_at ? $promotion->ends_at->format('d/m/Y') : __('public.promotions.no_limit') }}
                        </div>
                    </article>
                @empty
                    <div class="empty-state-public">{{ __('public.promotions.empty') }}</div>
                @endforelse
            </div>

        </div>
    </section>
@endsection
