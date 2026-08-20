<!doctype html>
<html lang="en">
<head>
    @include('partials.head')
</head>
<body class="bg-slate-50 text-slate-800 antialiased">

    @include('partials.navbar')

    <main>
        @yield('content')
    </main>

    {{-- App-shell pages (e.g. the negotiation room) own the full viewport and opt out
         of the marketing footer by declaring @section('fullscreen', 'yes'). --}}
    @hasSection('fullscreen')
    @else
    <footer class="no-print border-t border-slate-200 bg-white mt-12">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-6 text-sm text-slate-500 flex flex-wrap items-center justify-between gap-2">
            <span>© {{ date('Y') }} PropCid · Negotiation as a Service (NaaS)</span>
            <span>Frontend prototype — mock data only, no live transactions.</span>
        </div>
    </footer>
    @endif

    @stack('scripts')
</body>
</html>
