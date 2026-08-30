{{--
    Responsive sidebar. Fixed column from lg up, off-canvas drawer below that —
    the same markup in both cases, toggled by `.is-open` from propcid.js.

    Expects: $role (buyer|seller|specialist|admin), $active (route name), $user.
--}}
@php
    $map = require resource_path('views/partials/propcid/nav-map.php');
    $sections = $map['nav'][$role] ?? $map['nav']['buyer'];
    $meta = $map['roles'][$role] ?? $map['roles']['buyer'];
@endphp

<aside class="pc-sidebar" data-pc-sidebar aria-label="Primary navigation">

    <div class="pc-sidebar__brand">
        <span class="pc-sidebar__mark"><i class="bi bi-hexagon-fill"></i></span>
        <span class="flex-grow-1 min-w-0">
            <span class="pc-sidebar__wordmark d-block">PropCid</span>
            <span class="pc-sidebar__role">{{ $meta['label'] }}</span>
        </span>
        <button type="button" class="pc-iconbtn d-lg-none" data-pc-close="sidebar" aria-label="Close navigation">
            <i class="bi bi-x-lg"></i>
        </button>
    </div>

    <nav class="pc-sidebar__scroll">
        @foreach($sections as [$caption, $items])
            <div class="pc-sidebar__group">
                <p class="pc-sidebar__caption">{{ $caption }}</p>

                @foreach($items as $item)
                    @php
                        [$label, $routeName, $icon] = $item;
                        $badge = $item[3] ?? null;
                        $exists = Route::has($routeName);
                        $isActive = $exists && $active === $routeName;
                    @endphp

                    <a class="pc-navlink @if($isActive) is-active @endif @if(! $exists) is-disabled @endif"
                       href="{{ $exists ? route($routeName) : '#' }}"
                       @if(! $exists) tabindex="-1" aria-disabled="true" title="Coming in a later module" @endif
                       @if($isActive) aria-current="page" @endif>
                        <i class="bi bi-{{ $icon }}"></i>
                        <span class="pc-navlink__label">{{ $label }}</span>
                        @if($badge)
                            <span class="pc-badge {{ $badge === 'Live' ? 'pc-tone-red' : 'pc-tone-slate' }}">
                                @if($badge === 'Live')<span class="pc-badge__dot pc-badge__dot--pulse"></span>@endif
                                {{ $badge }}
                            </span>
                        @endif
                    </a>
                @endforeach
            </div>
        @endforeach
    </nav>

    <div class="pc-sidebar__foot">
        <div class="pc-notice {{ $meta['tone'] }}">
            <span class="pc-notice__icon bg-white"><i class="bi bi-{{ $meta['icon'] }}"></i></span>
            <div class="min-w-0">
                <p class="pc-text-xs fw-bold mb-0 pc-truncate">{{ $user['name'] }}</p>
                <p class="pc-text-xs mb-0 opacity-75 pc-truncate">{{ $user['plan'] ?? 'Free plan' }}</p>
            </div>
        </div>
    </div>
</aside>

<div class="pc-backdrop d-lg-none" data-pc-backdrop hidden-lg></div>
