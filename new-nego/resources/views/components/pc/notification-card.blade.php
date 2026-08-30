{{--
    NotificationCard — a row on the notifications page (the topbar dropdown uses
    its own condensed markup).

        <x-pc.notification-card title="Counter offer received"
            body="Anita Sharma countered at ₹53.8L on PRC-2291."
            at="2 min ago" icon="arrow-repeat" tone="amber" unread href="#" />
--}}
@props([
    'title',
    'body' => null,
    'at' => null,
    'icon' => 'bell',
    'tone' => 'brand',
    'unread' => false,
    'href' => null,
])

<div {{ $attributes->class(['pc-card p-3 d-flex gap-3 align-items-start position-relative', 'pc-card--hover' => (bool) $href]) }}
     @if($unread) style="border-left:3px solid var(--pc-brand)" @endif>

    <span class="pc-notice__icon pc-tone-{{ $tone }}"><i class="bi bi-{{ $icon }}"></i></span>

    <div class="flex-grow-1 min-w-0">
        <p class="pc-text-sm fw-bold pc-text-ink mb-0">
            @if($href)<a class="stretched-link text-decoration-none pc-text-ink" href="{{ $href }}">{{ $title }}</a>@else{{ $title }}@endif
        </p>
        @if($body)<p class="pc-text-xs pc-text-muted mb-0 mt-1">{{ $body }}</p>@endif
        @if($at)<p class="pc-text-xs pc-text-muted mb-0 mt-2">{{ $at }}</p>@endif
    </div>

    @if($unread)<span class="pc-badge__dot mt-2" style="background:var(--pc-brand)"></span>@endif
</div>
