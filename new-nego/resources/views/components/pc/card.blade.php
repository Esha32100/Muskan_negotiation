{{--
    Card — the generic surface. Optional header with a title, subtitle and an
    `actions` slot; pass `flush` when the body supplies its own padding
    (tables, chat panes, lists).

        <x-pc.card title="Offer history" subtitle="6 rounds" flush>
            <x-slot:actions><button class="btn btn-sm btn-outline-secondary">Export</button></x-slot:actions>
            ...
        </x-pc.card>
--}}
@props([
    'title' => null,
    'subtitle' => null,
    'icon' => null,
    'tone' => 'brand',
    'flush' => false,
    'hover' => false,
])

<div {{ $attributes->class(['pc-card', 'pc-card--hover' => $hover]) }}>
    @if($title || isset($actions))
        <div class="pc-card__head">
            <div class="d-flex align-items-center gap-2 min-w-0">
                @if($icon)<span class="pc-stat__icon pc-tone-{{ $tone }}"><i class="bi bi-{{ $icon }}"></i></span>@endif
                <div class="min-w-0">
                    @if($title)<h2 class="pc-card__title pc-truncate">{{ $title }}</h2>@endif
                    @if($subtitle)<p class="pc-card__sub">{{ $subtitle }}</p>@endif
                </div>
            </div>

            @isset($actions)
                <div class="d-flex align-items-center gap-2 flex-shrink-0">{{ $actions }}</div>
            @endisset
        </div>
    @endif

    <div @class(['pc-card__body' => ! $flush])>{{ $slot }}</div>
</div>
