{{--
    NegotiationCard — one live deal in the "My negotiations" list.

        <x-pc.negotiation-card :deal="[
            'id' => 'PRC-2291', 'property' => '3BHK Sea-View Apartment', 'location' => 'Bandra West',
            'counterparty' => 'Anita Sharma', 'initials' => 'AS', 'role' => 'Seller',
            'specialist' => 'Vikram Rao', 'latest' => '₹53.8L counter', 'status' => 'negotiating',
            'progress' => 60, 'step' => 'Step 3 of 5 · Meeting scheduled', 'updated' => '12 min ago',
            'href' => '#',
        ]" />
--}}
@props(['deal' => []])

@php $d = $deal; @endphp

<article {{ $attributes->class(['pc-card pc-card--hover p-3 position-relative']) }}>
    <div class="d-flex flex-wrap align-items-start justify-content-between gap-2">
        <div class="min-w-0">
            <h3 class="pc-text-sm fw-bold pc-text-ink mb-0 pc-truncate">
                <a class="stretched-link text-decoration-none pc-text-ink" href="{{ $d['href'] ?? '#' }}">
                    {{ $d['property'] ?? 'Negotiation' }}
                </a>
            </h3>
            <p class="pc-text-xs pc-text-muted mb-0 mt-1">
                {{ $d['id'] ?? '' }}@isset($d['location']) · {{ $d['location'] }}@endisset
            </p>
        </div>
        @isset($d['status'])<x-pc.status-badge :status="$d['status']" />@endisset
    </div>

    <div class="d-flex flex-wrap align-items-center gap-3 mt-3">
        <div class="d-flex align-items-center gap-2">
            <x-pc.avatar :initials="$d['initials'] ?? '··'" tone="green" size="sm" />
            <div>
                <p class="pc-text-xs fw-semibold pc-text-ink mb-0">{{ $d['counterparty'] ?? '—' }}</p>
                <p class="pc-text-xs pc-text-muted mb-0">{{ $d['role'] ?? '' }}</p>
            </div>
        </div>

        @isset($d['specialist'])
            <div class="d-flex align-items-center gap-2">
                <x-pc.avatar initials="SP" tone="violet" size="sm" />
                <div>
                    <p class="pc-text-xs fw-semibold pc-text-ink mb-0">{{ $d['specialist'] }}</p>
                    <p class="pc-text-xs pc-text-muted mb-0">Specialist</p>
                </div>
            </div>
        @endisset

        @isset($d['latest'])
            <span class="pc-badge pc-tone-amber ms-auto"><i class="bi bi-arrow-repeat"></i>{{ $d['latest'] }}</span>
        @endisset
    </div>

    @isset($d['progress'])
        <div class="mt-3">
            <x-pc.progress-card bare :value="$d['progress']" :caption="$d['step'] ?? null" />
        </div>
    @endisset

    @isset($d['updated'])
        <p class="pc-text-xs pc-text-muted mb-0 mt-2"><i class="bi bi-clock"></i> Updated {{ $d['updated'] }}</p>
    @endisset

    {{ $slot }}
</article>
