{{--
    OfferCard — a single offer or counter offer awaiting a decision.

        <x-pc.offer-card :offer="[
            'amount' => '₹52.0L', 'listed' => '₹56.0L', 'gap' => '-7.1%',
            'party' => 'Rohan Mehta', 'initials' => 'RM', 'role' => 'Buyer',
            'property' => '3BHK Sea-View Apartment · PRC-2291',
            'status' => 'pending', 'expires' => 'Expires in 6h 12m', 'note' => 'Financing pre-approved.',
        ]">
            <x-slot:actions> ...accept / counter / reject buttons... </x-slot:actions>
        </x-pc.offer-card>
--}}
@props([
    'offer' => [],
    'tone' => 'brand',
])

@php $o = $offer; @endphp

<article {{ $attributes->class(['pc-card p-3']) }}>
    <div class="d-flex align-items-start gap-3">
        <x-pc.avatar :initials="$o['initials'] ?? '··'" :tone="$tone" size="md" />

        <div class="flex-grow-1 min-w-0">
            <div class="d-flex flex-wrap align-items-center gap-2">
                <span class="pc-text-sm fw-bold pc-text-ink">{{ $o['party'] ?? 'Unknown party' }}</span>
                @isset($o['role'])<span class="pc-badge pc-tone-slate">{{ $o['role'] }}</span>@endisset
                @isset($o['status'])<x-pc.status-badge :status="$o['status']" class="ms-auto" />@endisset
            </div>

            @isset($o['property'])
                <p class="pc-text-xs pc-text-muted mb-0 mt-1 pc-truncate">{{ $o['property'] }}</p>
            @endisset

            <div class="d-flex flex-wrap align-items-baseline gap-2 mt-2">
                <span class="h5 pc-fw-800 pc-text-ink mb-0">{{ $o['amount'] ?? '—' }}</span>
                @isset($o['listed'])
                    <span class="pc-text-xs pc-text-muted text-decoration-line-through">{{ $o['listed'] }}</span>
                @endisset
                @isset($o['gap'])
                    <span class="pc-stat__delta pc-stat__delta--down">{{ $o['gap'] }}</span>
                @endisset
            </div>

            @isset($o['note'])
                <p class="pc-text-xs pc-text-muted mb-0 mt-2 fst-italic">“{{ $o['note'] }}”</p>
            @endisset

            @isset($o['expires'])
                <p class="pc-text-xs mb-0 mt-2" style="color:#be123c">
                    <i class="bi bi-clock-history"></i> {{ $o['expires'] }}
                </p>
            @endisset

            @isset($actions)
                <div class="d-flex flex-wrap gap-2 mt-3">{{ $actions }}</div>
            @endisset

            {{ $slot }}
        </div>
    </div>
</article>
