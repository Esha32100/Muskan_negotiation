{{--
    Top navbar: drawer trigger, global search, quick action, notifications,
    role switcher and the profile menu. Dropdowns are plain Bootstrap; the
    search is progressively enhanced by propcid.js.

    Expects: $role, $user. Optional: $searchIndex, $notifications, $quickAction.
--}}
@php
    $pcRoleMeta = (require resource_path('views/partials/propcid/nav-map.php'))['roles'];
    $meta = $pcRoleMeta[$role] ?? $pcRoleMeta['buyer'];

    /* Demo search index — replace the array with server data when the backend lands. */
    $searchIndex = $searchIndex ?? [
        ['label' => '3BHK Sea-View Apartment', 'meta' => 'PRC-2291 · Bandra West', 'href' => url('/')],
        ['label' => 'Negotiation room',        'meta' => 'Live · ₹53.8L counter pending', 'href' => Route::has('negotiation.room') ? route('negotiation.room') : '#'],
        ['label' => 'Vikram Rao',              'meta' => 'Specialist · 4.9 ★ · Bandra West', 'href' => Route::has('specialists.index') ? route('specialists.index') : '#'],
        ['label' => 'Settings',                'meta' => 'Account · notifications · security', 'href' => Route::has('account.settings') ? route('account.settings') : '#'],
    ];

    $notifications = $notifications ?? [
        ['title' => 'Counter offer received', 'body' => 'Anita Sharma countered at ₹53.8L on PRC-2291.', 'at' => '2 min ago',  'icon' => 'arrow-repeat',    'tone' => 'pc-tone-amber',  'unread' => true],
        ['title' => 'Specialist assigned',    'body' => 'Vikram Rao joined as your mediator.',           'at' => '18 min ago', 'icon' => 'person-badge',    'tone' => 'pc-tone-violet', 'unread' => true],
        ['title' => 'Meeting link ready',     'body' => 'Your negotiation room opens today at 5:00 PM.', 'at' => '1 hr ago',   'icon' => 'camera-video',    'tone' => 'pc-tone-brand',  'unread' => true],
        ['title' => 'Property verified',      'body' => 'PRC-4417 passed document verification.',        'at' => 'Yesterday',  'icon' => 'patch-check',     'tone' => 'pc-tone-green',  'unread' => false],
    ];

    $unread = collect($notifications)->where('unread', true)->count();

    $roleSwitch = [
        'buyer'      => ['Buyer',      'buyer.dashboard'],
        'seller'     => ['Seller',     'seller.dashboard'],
        'specialist' => ['Specialist', 'specialist.dashboard'],
        'admin'      => ['Admin',      'admin.dashboard'],
    ];
@endphp

<header class="pc-topbar">

    <button type="button" class="pc-iconbtn d-lg-none" data-pc-toggle="sidebar"
            aria-expanded="false" aria-controls="pc-sidebar" aria-label="Open navigation">
        <i class="bi bi-list"></i>
    </button>

    <a class="d-flex d-lg-none align-items-center gap-2 text-decoration-none" href="{{ url('/') }}">
        <span class="pc-sidebar__mark" style="width:28px;height:28px;font-size:.8125rem"><i class="bi bi-hexagon-fill"></i></span>
        <span class="pc-sidebar__wordmark" style="font-size:.9375rem">PropCid</span>
    </a>

    {{-- Global search --}}
    <div class="pc-search d-none d-md-block" data-pc-search='@json($searchIndex)'>
        <i class="bi bi-search"></i>
        <input type="search" class="form-control" placeholder="Search properties, offers, specialists…"
               aria-label="Global search" autocomplete="off">
        <kbd>/</kbd>
        <div class="pc-search__results" data-pc-search-results role="listbox"></div>
    </div>

    <div class="d-flex align-items-center gap-1 ms-auto">

        <button type="button" class="pc-iconbtn d-md-none" data-pc-toggle="search" aria-label="Search">
            <i class="bi bi-search"></i>
        </button>

        @isset($quickAction)
            <a class="btn btn-primary btn-sm d-none d-sm-inline-flex align-items-center gap-1 me-1"
               href="{{ $quickAction['href'] }}">
                <i class="bi bi-{{ $quickAction['icon'] ?? 'plus-lg' }}"></i>{{ $quickAction['label'] }}
            </a>
        @endisset

        {{-- Notifications --}}
        <div class="dropdown">
            <button type="button" class="pc-iconbtn" data-bs-toggle="dropdown" data-bs-auto-close="outside"
                    aria-expanded="false" aria-label="Notifications">
                <i class="bi bi-bell"></i>
                @if($unread)<span class="pc-iconbtn__dot">{{ $unread }}</span>@endif
            </button>

            <div class="dropdown-menu dropdown-menu-end p-0" style="width:min(22rem,94vw)">
                <div class="d-flex align-items-center justify-content-between px-3 py-2 border-bottom">
                    <span class="pc-text-sm fw-bold pc-text-ink">Notifications</span>
                    @if(Route::has('account.notifications'))
                        <a class="pc-text-xs fw-semibold text-decoration-none" href="{{ route('account.notifications') }}">View all</a>
                    @endif
                </div>

                <div style="max-height:19rem;overflow-y:auto">
                    @foreach($notifications as $note)
                        <a class="dropdown-item d-flex gap-2 align-items-start py-2 rounded-0" href="#">
                            <span class="pc-notice__icon {{ $note['tone'] }}"><i class="bi bi-{{ $note['icon'] }}"></i></span>
                            <span class="flex-grow-1 min-w-0">
                                <span class="d-block pc-text-xs fw-bold pc-text-ink text-wrap">{{ $note['title'] }}</span>
                                <span class="d-block pc-text-xs pc-text-muted text-wrap">{{ $note['body'] }}</span>
                                <span class="d-block pc-text-xs pc-text-muted mt-1">{{ $note['at'] }}</span>
                            </span>
                            @if($note['unread'])<span class="pc-badge__dot mt-2" style="background:var(--pc-brand)"></span>@endif
                        </a>
                    @endforeach
                </div>
            </div>
        </div>

        {{-- Role switcher (prototype convenience) --}}
        <div class="dropdown d-none d-sm-block">
            <button type="button" class="pc-iconbtn" data-bs-toggle="dropdown" aria-expanded="false" aria-label="Switch workspace">
                <i class="bi bi-arrow-left-right"></i>
            </button>
            <ul class="dropdown-menu dropdown-menu-end">
                <li><h6 class="dropdown-header pc-text-xs">Switch workspace</h6></li>
                @foreach($roleSwitch as $key => [$label, $target])
                    <li>
                        <a class="dropdown-item d-flex align-items-center gap-2 @if($key === $role) active @endif"
                           href="{{ Route::has($target) ? route($target) : '#' }}">
                            <i class="bi bi-{{ $pcRoleMeta[$key]['icon'] }}"></i>{{ $label }}
                            @if($key === $role)<i class="bi bi-check2 ms-auto"></i>@endif
                        </a>
                    </li>
                @endforeach
            </ul>
        </div>

        {{-- Profile --}}
        <div class="dropdown">
            <button type="button" class="btn btn-link p-1 text-decoration-none d-flex align-items-center gap-2"
                    data-bs-toggle="dropdown" aria-expanded="false">
                <span class="pc-avatar pc-avatar--sm {{ $meta['tone'] }}">{{ $user['initials'] }}</span>
                <span class="d-none d-md-block pc-text-sm fw-semibold pc-text-ink pc-truncate" style="max-width:8rem">{{ $user['name'] }}</span>
                <i class="bi bi-chevron-down pc-text-xs pc-text-muted d-none d-md-block"></i>
            </button>

            <ul class="dropdown-menu dropdown-menu-end" style="width:14rem">
                <li class="px-2 py-2 border-bottom mb-1">
                    <p class="pc-text-sm fw-bold pc-text-ink mb-0 pc-truncate">{{ $user['name'] }}</p>
                    <p class="pc-text-xs pc-text-muted mb-0 pc-truncate">{{ $user['email'] }}</p>
                </li>
                @foreach([['Profile', 'account.profile', 'person-circle'], ['Settings', 'account.settings', 'sliders'], ['Notifications', 'account.notifications', 'bell']] as [$label, $target, $icon])
                    <li>
                        <a class="dropdown-item d-flex align-items-center gap-2" href="{{ Route::has($target) ? route($target) : '#' }}">
                            <i class="bi bi-{{ $icon }} pc-text-muted"></i>{{ $label }}
                        </a>
                    </li>
                @endforeach
                <li><hr class="dropdown-divider"></li>
                <li>
                    <a class="dropdown-item d-flex align-items-center gap-2 text-danger" href="{{ Route::has('auth.login') ? route('auth.login') : '#' }}">
                        <i class="bi bi-box-arrow-left"></i>Sign out
                    </a>
                </li>
            </ul>
        </div>
    </div>
</header>

{{-- Search collapses into its own row on phones. --}}
<div class="d-md-none px-3 py-2 bg-white border-bottom">
    <div class="pc-search" style="max-width:none" data-pc-search='@json($searchIndex)'>
        <i class="bi bi-search"></i>
        <input type="search" class="form-control" placeholder="Search…" aria-label="Global search" autocomplete="off">
        <div class="pc-search__results" data-pc-search-results role="listbox"></div>
    </div>
</div>
