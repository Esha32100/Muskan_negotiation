{{--
    PropCid dashboard shell (Bootstrap 5).

    Usage from any role page:

        @extends('layouts.propcid', ['role' => 'seller', 'active' => 'seller.dashboard'])
        @section('title', 'Seller dashboard')
        @section('content') ... @endsection

    Optional per-page data passed the same way as `role`:
        $user          — ['name', 'initials', 'email', 'plan']
        $breadcrumbs   — [['Label', url|null], ...]
        $quickAction   — ['label', 'href', 'icon']
        $searchIndex   — [['label', 'meta', 'href'], ...]
        $notifications — [['title', 'body', 'at', 'icon', 'tone', 'unread'], ...]
--}}
@php
    $role = $role ?? 'buyer';
    $active = $active ?? null;

    /* Demo identities — swap for the authenticated user once auth is wired. */
    $user = $user ?? [
        'buyer'      => ['name' => 'Rohan Mehta',  'initials' => 'RM', 'email' => 'rohan@example.com',  'plan' => 'Buyer · Free plan'],
        'seller'     => ['name' => 'Anita Sharma', 'initials' => 'AS', 'email' => 'anita@example.com',  'plan' => 'Seller · 3 listings'],
        'specialist' => ['name' => 'Vikram Rao',   'initials' => 'VR', 'email' => 'vikram@example.com', 'plan' => 'Specialist · Verified'],
        'admin'      => ['name' => 'Priya Nair',   'initials' => 'PN', 'email' => 'priya@propcid.in',   'plan' => 'Trust & Compliance'],
    ][$role];
@endphp
<!doctype html>
<html lang="en">
<head>
    @include('partials.propcid.head')
</head>
<body class="pc-body">

<div class="pc-shell">
    @include('partials.propcid.sidebar')

    <div class="pc-main">
        @include('partials.propcid.topbar')

        <main class="pc-page">
            <div class="container-fluid px-0">
                @isset($breadcrumbs)
                    @include('partials.propcid.breadcrumbs', ['breadcrumbs' => $breadcrumbs])
                @endisset

                @yield('content')
            </div>
        </main>
    </div>
</div>

<div class="pc-toast-host" aria-live="polite" aria-atomic="true"></div>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"
        integrity="sha384-YvpcrYf0tY3lHB60NNkmXc5s9fDVZLESaAA55NDzOxhy9GkcIdslK1eN7N6jIeHz" crossorigin="anonymous"></script>
<script src="{{ asset('js/propcid.js') }}"></script>

@stack('scripts')
</body>
</html>
