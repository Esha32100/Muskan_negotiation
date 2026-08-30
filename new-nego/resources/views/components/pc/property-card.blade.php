{{--
    PropertyCard — discover grid, saved properties, seller listings.

        <x-pc.property-card :property="[
            'id' => 'PRC-2291', 'title' => '3BHK Sea-View Apartment', 'location' => 'Bandra West, Mumbai',
            'price' => '₹56.0L', 'beds' => 3, 'baths' => 3, 'area' => 1450,
            'image' => '...', 'status' => 'verified', 'href' => '#',
        ]" saveable />
--}}
@props([
    'property' => [],
    'saveable' => false,
    'saved' => false,
])

@php
    $p = $property;
    $href = $p['href'] ?? '#';
@endphp

<article {{ $attributes->class(['pc-card pc-card--hover overflow-hidden h-100 d-flex flex-column']) }}>

    <div class="pc-media">
        @if(! empty($p['image']))
            <img src="{{ $p['image'] }}" alt="{{ $p['title'] ?? 'Property' }}" loading="lazy">
        @else
            <span class="w-100 h-100 d-grid pc-text-muted" style="place-items:center;font-size:2rem">
                <i class="bi bi-building"></i>
            </span>
        @endif

        <div class="pc-media__tags">
            @isset($p['status'])<x-pc.status-badge :status="$p['status']" />@endisset
            @isset($p['tag'])<span class="pc-badge pc-tone-slate bg-white">{{ $p['tag'] }}</span>@endisset
        </div>

        @if($saveable)
            <button type="button" class="pc-media__fav @if($saved) is-on @endif" data-pc-fav
                    aria-pressed="{{ $saved ? 'true' : 'false' }}" aria-label="Save property">
                <i class="bi bi-heart{{ $saved ? '-fill' : '' }}"></i>
            </button>
        @endif
    </div>

    <div class="p-3 d-flex flex-column flex-grow-1">
        <div class="d-flex align-items-start justify-content-between gap-2">
            <div class="min-w-0">
                <h3 class="pc-text-sm fw-bold pc-text-ink mb-0 pc-truncate">
                    <a class="stretched-link text-decoration-none pc-text-ink" href="{{ $href }}">{{ $p['title'] ?? 'Untitled property' }}</a>
                </h3>
                <p class="pc-text-xs pc-text-muted mb-0 mt-1">
                    <i class="bi bi-geo-alt"></i> {{ $p['location'] ?? '—' }}
                </p>
            </div>
            <span class="pc-text-sm pc-fw-800 pc-text-ink text-nowrap">{{ $p['price'] ?? '—' }}</span>
        </div>

        <ul class="list-unstyled d-flex flex-wrap gap-3 pc-text-xs pc-text-muted mb-0 mt-3">
            @isset($p['beds'])<li><i class="bi bi-door-closed"></i> {{ $p['beds'] }} bed</li>@endisset
            @isset($p['baths'])<li><i class="bi bi-droplet"></i> {{ $p['baths'] }} bath</li>@endisset
            @isset($p['area'])<li><i class="bi bi-rulers"></i> {{ $p['area'] }} sqft</li>@endisset
        </ul>

        @isset($p['id'])
            <div class="d-flex align-items-center justify-content-between gap-2 mt-3 pt-3 border-top">
                <span class="pc-text-xs pc-text-muted">{{ $p['id'] }}</span>
                @isset($p['offers'])
                    <span class="pc-text-xs fw-semibold pc-text-ink">{{ $p['offers'] }} active offers</span>
                @endisset
            </div>
        @endisset

        {{ $slot }}
    </div>
</article>
