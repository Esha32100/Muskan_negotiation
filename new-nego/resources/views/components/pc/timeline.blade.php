{{--
    Timeline — offer history, activity log, verification trail.

        <x-pc.timeline :items="[
            ['title' => 'Offer submitted', 'meta' => 'Today, 10:02', 'body' => '₹52.0L by Rohan Mehta', 'icon' => 'cash-coin', 'tone' => 'brand'],
            ['title' => 'Counter offer',   'meta' => 'Today, 11:40', 'body' => '₹53.8L by Anita Sharma', 'icon' => 'arrow-repeat', 'tone' => 'amber'],
        ]" />

    Each item accepts: title, meta, body, icon, tone, badge (a status key).
--}}
@props(['items' => []])

<ol {{ $attributes->class(['pc-timeline']) }}>
    @foreach($items as $item)
        <li class="pc-timeline__item">
            <span class="pc-timeline__dot pc-tone-{{ $item['tone'] ?? 'slate' }}">
                <i class="bi bi-{{ $item['icon'] ?? 'circle-fill' }}"></i>
            </span>

            <div class="d-flex flex-wrap align-items-center gap-2">
                <p class="pc-timeline__title">{{ $item['title'] }}</p>
                @isset($item['badge'])<x-pc.status-badge :status="$item['badge']" />@endisset
                @isset($item['meta'])<span class="pc-timeline__meta ms-auto">{{ $item['meta'] }}</span>@endisset
            </div>

            @isset($item['body'])<p class="pc-timeline__body">{{ $item['body'] }}</p>@endisset
        </li>
    @endforeach

    {{ $slot }}
</ol>
