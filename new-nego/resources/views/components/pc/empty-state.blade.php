{{--
    EmptyState — zero results, no listings yet, filters that match nothing.

        <x-pc.empty-state icon="inbox" title="No offers yet"
                          message="Buyer offers will appear here as soon as they arrive.">
            <x-slot:actions><a class="btn btn-primary btn-sm" href="#">Share listing</a></x-slot:actions>
        </x-pc.empty-state>
--}}
@props([
    'icon' => 'inbox',
    'title' => 'Nothing here yet',
    'message' => null,
    'bare' => false,      // drop the card chrome when nested inside a card
])

<div {{ $attributes->class(['pc-empty', 'pc-card' => ! $bare]) }}>
    <div class="pc-empty__icon"><i class="bi bi-{{ $icon }}"></i></div>
    <h3 class="pc-empty__title">{{ $title }}</h3>
    @if($message)<p class="pc-empty__text">{{ $message }}</p>@endif

    @isset($actions)
        <div class="d-flex flex-wrap justify-content-center gap-2 mt-3">{{ $actions }}</div>
    @endisset
</div>
