@php
    /*
    | The notification fixture bakes in a specialist name and a fixed amount. Remap
    | them against the deal in scope so the drawer names the same people as the page
    | behind it — this partial sits on every negotiation screen, which is why a stale
    | name here leaked onto the room, the contract and the slot picker alike.
    */
    $notifications = \App\Support\MockData::notifications();

    $navCatalogue = require resource_path('views/partials/catalogue.php');
    $navCast      = require resource_path('views/partials/cast.php');
    $navProperty  = $navCatalogue[request('property')] ?? null;
    $navTrio      = $navCast['deal']($navProperty);

    $navOffer = (float) request('offer', 0);
    $navPrice = $navOffer > 0
        ? '₹' . rtrim(rtrim(number_format($navOffer, 1), '0'), '.') . 'L'
        : '₹' . ($navProperty['price_lakh'] ?? 54) . 'L';

    $notifications = collect($notifications)->map(function ($n) use ($navTrio, $navPrice) {
        $n['text'] = str_replace(
            ['Vikram Rao', 'Specialist ', '₹54L'],
            [$navTrio['specialist']['name'], 'Specialist ', $navPrice],
            $n['text']
        );
        return $n;
    })->all();
@endphp

<header class="no-print sticky top-0 z-40 bg-white/90 backdrop-blur border-b border-slate-200">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 h-16 flex items-center justify-between">
        <a href="{{ route('property.show') }}" class="flex items-center gap-2 font-extrabold text-lg text-brand-700">
            <span class="w-8 h-8 rounded-lg bg-brand-600 text-white flex items-center justify-center text-sm">PC</span>
            PropCid
        </a>

        <nav class="hidden md:flex items-center gap-6 text-sm font-medium text-slate-600">
            <a href="{{ route('property.show') }}" class="hover:text-brand-700 {{ request()->routeIs('property.show') ? 'text-brand-700' : '' }}">Property</a>
            <a href="{{ route('specialists.index') }}" class="hover:text-brand-700 {{ request()->routeIs('specialists.index') ? 'text-brand-700' : '' }}">Specialists</a>
            <a href="{{ route('pricing.index') }}" class="hover:text-brand-700 {{ request()->routeIs('pricing.index') ? 'text-brand-700' : '' }}">Pricing</a>
        </nav>

        <div class="flex items-center gap-3">
            <div x-data="{ open: false }" class="relative">
                <button @click="open = !open" @click.outside="open = false" class="relative w-10 h-10 rounded-full border border-slate-200 flex items-center justify-center hover:bg-slate-50">
                    <svg class="w-5 h-5 text-slate-500" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="1.8">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M14.857 17.082a23.848 23.848 0 0 0 5.454-1.31A8.967 8.967 0 0 1 18 9.75V9A6 6 0 0 0 6 9v.75a8.967 8.967 0 0 1-2.312 6.022c1.733.64 3.56 1.085 5.455 1.31m5.714 0a24.255 24.255 0 0 1-5.714 0m5.714 0a3 3 0 1 1-5.714 0" />
                    </svg>
                    <span class="absolute -top-1 -right-1 w-4 h-4 rounded-full bg-rose-500 text-white text-[10px] flex items-center justify-center">{{ count($notifications) }}</span>
                </button>
                <div x-show="open" x-cloak x-transition class="absolute right-0 mt-2 w-80 bg-white rounded-xl shadow-lg border border-slate-200 overflow-hidden">
                    <div class="px-4 py-3 border-b border-slate-100 font-semibold text-sm">Smart Notifications</div>
                    <ul class="max-h-72 overflow-y-auto divide-y divide-slate-100">
                        @foreach ($notifications as $n)
                            <li class="px-4 py-3 text-sm">
                                <p class="text-slate-700">{{ $n['text'] }}</p>
                                <p class="text-xs text-slate-400 mt-0.5">{{ $n['time'] }}</p>
                            </li>
                        @endforeach
                    </ul>
                </div>
            </div>

            <div class="hidden sm:flex items-center gap-2 pl-3 border-l border-slate-200">
                <span class="w-9 h-9 rounded-full bg-brand-100 text-brand-700 font-semibold flex items-center justify-center text-sm">RM</span>
                <span class="text-sm font-medium text-slate-600">Rohan Mehta</span>
            </div>
        </div>
    </div>
</header>
