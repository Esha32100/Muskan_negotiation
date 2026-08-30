{{--
    MeetingCard — a scheduled negotiation meeting or slot proposal.

        <x-pc.meeting-card :meeting="[
            'title' => 'Negotiation call · PRC-2291', 'date' => 'Wed, 12 Mar', 'time' => '5:00 PM – 5:45 PM',
            'mode' => 'Video call', 'with' => 'Anita Sharma · Vikram Rao', 'status' => 'scheduled',
            'countdown' => 'Starts in 2h 40m', 'href' => '#',
        ]" />
--}}
@props(['meeting' => []])

@php $m = $meeting; @endphp

<article {{ $attributes->class(['pc-card p-3 d-flex gap-3 align-items-start']) }}>
    <div class="text-center rounded-3 pc-tone-brand px-2 py-2" style="min-width:56px">
        <p class="pc-text-xs fw-bold mb-0 text-uppercase">{{ $m['month'] ?? substr($m['date'] ?? '—', -3) }}</p>
        <p class="h5 pc-fw-800 mb-0">{{ $m['day'] ?? preg_replace('/\D/', '', $m['date'] ?? '') }}</p>
    </div>

    <div class="flex-grow-1 min-w-0">
        <div class="d-flex flex-wrap align-items-center gap-2">
            <h3 class="pc-text-sm fw-bold pc-text-ink mb-0 pc-truncate">{{ $m['title'] ?? 'Meeting' }}</h3>
            @isset($m['status'])<x-pc.status-badge :status="$m['status']" />@endisset
        </div>

        <ul class="list-unstyled d-flex flex-wrap gap-3 pc-text-xs pc-text-muted mb-0 mt-2">
            @isset($m['date'])<li><i class="bi bi-calendar-event"></i> {{ $m['date'] }}</li>@endisset
            @isset($m['time'])<li><i class="bi bi-clock"></i> {{ $m['time'] }}</li>@endisset
            @isset($m['mode'])<li><i class="bi bi-camera-video"></i> {{ $m['mode'] }}</li>@endisset
        </ul>

        @isset($m['with'])
            <p class="pc-text-xs pc-text-muted mb-0 mt-2"><i class="bi bi-people"></i> {{ $m['with'] }}</p>
        @endisset

        @isset($m['countdown'])
            <p class="pc-text-xs fw-semibold mb-0 mt-2" style="color:var(--pc-brand)">
                <i class="bi bi-hourglass-split"></i> {{ $m['countdown'] }}
            </p>
        @endisset

        @isset($actions)
            <div class="d-flex flex-wrap gap-2 mt-3">{{ $actions }}</div>
        @else
            @isset($m['href'])
                <a class="btn btn-primary btn-sm mt-3" href="{{ $m['href'] }}">
                    <i class="bi bi-camera-video"></i> Join meeting
                </a>
            @endisset
        @endisset
    </div>
</article>
