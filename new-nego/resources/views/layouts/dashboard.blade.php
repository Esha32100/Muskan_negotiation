{{--
    Dashboard shell — the frame every signed-in page sits in.

    A page picks its role-aware sidebar with:   @section('role', 'seller')
    and its heading/actions with the usual @section('content').

    The shell's Alpine root owns sidebar/drawer state AND the toast stack, so any
    nested page component can simply call toast('success', 'Saved') — Alpine's
    scope chain resolves it upward. <x-toast /> is rendered here once.
--}}
<!doctype html>
<html lang="en">
<head>
    @include('partials.head')
</head>
<body class="bg-slate-50 text-slate-800 antialiased">

@php
    // Sections are resolved by the time the layout renders.
    $role = trim($__env->yieldContent('role', 'buyer')) ?: 'buyer';

    /*
    | Who you are depends on the role AND the deal in scope.
    |
    | The shell used to hardcode seller = Anita Sharma and specialist = Vikram Rao,
    | so switching to the Seller workspace while looking at a Gurugram listing still
    | claimed you were the Bandra seller. Resolving the trio from ?property= keeps all
    | three sides of one negotiation consistent wherever you are in the app.
    */
    $shellCatalogue = require resource_path('views/partials/catalogue.php');
    $shellCast      = require resource_path('views/partials/cast.php');

    $shellProperty = $shellCatalogue[request('property')] ?? null;
    $shellTrio     = $shellCast['deal']($shellProperty);
    $shellMe       = $shellTrio[$role] ?? $shellTrio['buyer'];

    // Keeps the deal in scope when the role switcher moves you to the other side.
    $shellDealQuery = $shellProperty ? ['property' => $shellProperty['id']] : [];
@endphp

<div x-data="appShell('{{ $role }}', {{ \Illuminate\Support\Js::from($shellTrio) }})" class="min-h-screen lg:flex">

    {{-- ══════════════ SIDEBAR (lg and up) ══════════════ --}}
    <aside class="hidden lg:flex lg:flex-col lg:w-64 xl:w-[17rem] shrink-0 border-r border-slate-200 bg-white">
        @include('partials.dash-nav', ['role' => $role])
    </aside>

    {{-- ══════════════ MAIN ══════════════ --}}
    <div class="flex-1 min-w-0 flex flex-col">

        {{-- Topbar --}}
        <header class="sticky top-0 z-40 border-b border-slate-200 bg-white/85 backdrop-blur-xl">
            <div class="flex items-center gap-2 sm:gap-3 px-3 sm:px-5 h-16">

                {{-- Drawer toggle --}}
                <button type="button" @click="drawer = true"
                        class="lg:hidden w-9 h-9 shrink-0 rounded-xl text-slate-500 hover:bg-slate-100 hover:text-slate-900 flex items-center justify-center transition"
                        aria-label="Open menu">
                    <x-icon name="bars-3" class="w-5 h-5" />
                </button>

                {{-- Search --}}
                <div class="relative flex-1 max-w-md" x-data="{ open: false }" @click.outside="open = false">
                    <x-icon name="magnifying-glass" class="absolute left-3 top-1/2 -translate-y-1/2 w-4 h-4 text-slate-400 pointer-events-none" />
                    <input type="text" x-model="search" @focus="open = true"
                           placeholder="Search properties, offers, people…"
                           class="w-full h-10 pl-9 pr-3 rounded-xl bg-slate-100/70 border border-transparent text-[13px]
                                  placeholder:text-slate-400 transition
                                  focus:outline-none focus:bg-white focus:border-brand-500 focus:ring-4 focus:ring-brand-500/10">

                    {{-- Type-ahead results --}}
                    <div x-show="open && search.length > 0" x-cloak x-transition
                         class="absolute left-0 right-0 mt-1.5 p-1.5 rounded-xl bg-white shadow-xl ring-1 ring-slate-900/5 max-h-72 overflow-y-auto chat-scroll">
                        <template x-for="r in searchResults()" :key="r.label">
                            <a :href="r.href" class="flex items-center gap-2.5 px-2.5 py-2 rounded-lg hover:bg-slate-50 transition">
                                <span class="w-7 h-7 rounded-lg bg-slate-100 text-slate-500 flex items-center justify-center shrink-0">
                                    <svg class="w-3.5 h-3.5" fill="none" viewBox="0 0 24 24" stroke-width="1.8" stroke="currentColor">
                                        <path stroke-linecap="round" stroke-linejoin="round" :d="r.path" />
                                    </svg>
                                </span>
                                <span class="min-w-0">
                                    <span class="block text-[12.5px] font-semibold text-slate-800 truncate" x-text="r.label"></span>
                                    <span class="block text-[11px] text-slate-400 truncate" x-text="r.meta"></span>
                                </span>
                            </a>
                        </template>
                        <p x-show="!searchResults().length" class="px-2.5 py-3 text-[12px] text-slate-400 text-center">
                            No matches for “<span x-text="search"></span>”
                        </p>
                    </div>
                </div>

                <div class="flex-1"></div>

                {{-- Role switcher (prototype affordance — lets one demo cover all three roles) --}}
                <div class="relative hidden sm:block" x-data="{ open: false }" @click.outside="open = false">
                    <button type="button" @click="open = !open"
                            class="h-9 pl-2.5 pr-2 rounded-xl border border-slate-200 bg-white hover:bg-slate-50 flex items-center gap-2 transition">
                        <span class="w-1.5 h-1.5 rounded-full" :class="roleDot"></span>
                        <span class="text-[12px] font-semibold text-slate-700 capitalize">{{ $role }}</span>
                        <x-icon name="chevron-down" class="w-3.5 h-3.5 text-slate-400" />
                    </button>

                    <div x-show="open" x-cloak x-transition
                         class="absolute right-0 mt-1.5 w-52 p-1.5 rounded-xl bg-white shadow-xl ring-1 ring-slate-900/5">
                        <p class="px-2.5 py-1.5 text-[10px] font-bold uppercase tracking-wide text-slate-400">
                            View the app as
                        </p>
                        @if($shellProperty)
                            <p class="px-2.5 pb-1.5 text-[10.5px] text-slate-500 leading-snug">
                                On <span class="font-semibold text-slate-700">{{ $shellProperty['title'] }}</span>
                            </p>
                        @endif
                        @foreach([
                            ['buyer', 'Buyer', 'buyer.dashboard'],
                            ['seller', 'Seller', 'seller.dashboard'],
                            ['specialist', 'Specialist', 'specialist.dashboard'],
                        ] as [$key, $label, $target])
                            {{-- Carries ?property= across, so switching sides keeps you on the same deal. --}}
                            <a href="{{ route($target, $shellDealQuery) }}"
                               class="flex items-center gap-2.5 px-2.5 py-2 rounded-lg text-[12.5px] font-medium transition
                                      {{ $role === $key ? 'bg-brand-50 text-brand-700' : 'text-slate-600 hover:bg-slate-50' }}">
                                <span class="w-1.5 h-1.5 rounded-full shrink-0 {{ ['buyer' => 'bg-brand-500', 'seller' => 'bg-emerald-500', 'specialist' => 'bg-violet-500'][$key] }}"></span>
                                <span class="min-w-0">
                                    <span class="block">{{ $label }}</span>
                                    <span class="block text-[10.5px] text-slate-400 truncate">{{ $shellTrio[$key]['name'] ?? '' }}</span>
                                </span>
                                @if($role === $key)
                                    <x-icon name="check" class="w-3.5 h-3.5 ml-auto text-brand-600" stroke="2.5" />
                                @endif
                            </a>
                        @endforeach
                    </div>
                </div>

                {{-- Notifications --}}
                <div class="relative" x-data="{ open: false }" @click.outside="open = false">
                    <button type="button" @click="open = !open; if (open) seenAll()"
                            class="relative w-9 h-9 rounded-xl text-slate-500 hover:bg-slate-100 hover:text-slate-900 flex items-center justify-center transition"
                            aria-label="Notifications">
                        <x-icon name="bell" class="w-5 h-5" />
                        <span x-show="unread > 0" x-cloak
                              class="absolute top-1 right-1 min-w-[15px] h-[15px] px-1 rounded-full bg-rose-500 text-white text-[9px] font-bold flex items-center justify-center ring-2 ring-white"
                              x-text="unread"></span>
                    </button>

                    <div x-show="open" x-cloak
                         x-transition:enter="transition ease-out duration-150"
                         x-transition:enter-start="opacity-0 -translate-y-1" x-transition:enter-end="opacity-100"
                         class="absolute right-0 mt-1.5 w-[min(21rem,92vw)] rounded-2xl bg-white shadow-xl ring-1 ring-slate-900/5 overflow-hidden">
                        <div class="flex items-center justify-between px-4 py-3 border-b border-slate-100">
                            <p class="text-[13px] font-bold text-slate-900">Notifications</p>
                            <a href="{{ route('account.notifications') }}" class="text-[11px] font-semibold text-brand-600 hover:text-brand-700">View all</a>
                        </div>

                        <ul class="max-h-80 overflow-y-auto chat-scroll divide-y divide-slate-50">
                            <template x-for="n in notifications.slice(0, 5)" :key="n.id">
                                <li class="flex gap-3 px-4 py-3 hover:bg-slate-50/70 transition">
                                    <span class="w-8 h-8 rounded-xl flex items-center justify-center shrink-0" :class="n.chip">
                                        <svg class="w-4 h-4" fill="none" viewBox="0 0 24 24" stroke-width="1.9" stroke="currentColor">
                                            <path stroke-linecap="round" stroke-linejoin="round" :d="n.path" />
                                        </svg>
                                    </span>
                                    <div class="min-w-0 flex-1">
                                        <p class="text-[12.5px] font-semibold text-slate-800 leading-snug" x-text="n.title"></p>
                                        <p class="text-[11.5px] text-slate-500 leading-snug mt-0.5" x-text="n.body"></p>
                                        <p class="text-[10.5px] text-slate-400 mt-1" x-text="n.at"></p>
                                    </div>
                                    <span x-show="!n.read" class="w-1.5 h-1.5 rounded-full bg-brand-500 mt-1.5 shrink-0"></span>
                                </li>
                            </template>
                        </ul>
                    </div>
                </div>

                {{-- Account --}}
                <div class="relative" x-data="{ open: false }" @click.outside="open = false">
                    <button type="button" @click="open = !open" class="flex items-center gap-2 pl-1 pr-1.5 h-9 rounded-xl hover:bg-slate-100 transition">
                        <x-avatar size="sm" initials-expr="me.initials" color-expr="roleAvatar" />
                        <span class="hidden md:block text-[12.5px] font-semibold text-slate-700 max-w-[7rem] truncate" x-text="me.name"></span>
                        <x-icon name="chevron-down" class="w-3.5 h-3.5 text-slate-400 hidden md:block" />
                    </button>

                    <div x-show="open" x-cloak x-transition
                         class="absolute right-0 mt-1.5 w-56 p-1.5 rounded-xl bg-white shadow-xl ring-1 ring-slate-900/5">
                        <div class="px-2.5 py-2 border-b border-slate-100 mb-1.5">
                            <p class="text-[12.5px] font-bold text-slate-900 truncate" x-text="me.name"></p>
                            <p class="text-[11px] text-slate-400 truncate" x-text="me.email"></p>
                        </div>
                        @foreach([
                            ['Profile', 'account.profile', 'user-circle'],
                            ['Settings', 'account.settings', 'adjustments'],
                            ['Notifications', 'account.notifications', 'bell'],
                        ] as [$label, $target, $icon])
                            <a href="{{ route($target) }}" class="flex items-center gap-2.5 px-2.5 py-2 rounded-lg text-[12.5px] font-medium text-slate-600 hover:bg-slate-50 transition">
                                <x-icon :name="$icon" class="w-4 h-4 text-slate-400" />{{ $label }}
                            </a>
                        @endforeach
                        <a href="{{ route('auth.login') }}" class="flex items-center gap-2.5 px-2.5 py-2 mt-1 rounded-lg text-[12.5px] font-medium text-rose-600 hover:bg-rose-50 transition border-t border-slate-100">
                            <x-icon name="arrow-uturn-left" class="w-4 h-4" />Sign out
                        </a>
                    </div>
                </div>
            </div>
        </header>

        {{-- Page --}}
        <main class="flex-1 min-w-0">
            @yield('content')
        </main>
    </div>

    {{-- ══════════════ MOBILE DRAWER ══════════════ --}}
    <div x-show="drawer" x-cloak class="fixed inset-0 z-[60] lg:hidden">
        <div x-show="drawer" x-transition.opacity @click="drawer = false"
             class="absolute inset-0 bg-slate-900/40 backdrop-blur-sm"></div>

        <div x-show="drawer"
             x-transition:enter="transition ease-out duration-250"
             x-transition:enter-start="-translate-x-full" x-transition:enter-end="translate-x-0"
             x-transition:leave="transition ease-in duration-200"
             x-transition:leave-start="translate-x-0" x-transition:leave-end="-translate-x-full"
             class="absolute inset-y-0 left-0 w-[min(17rem,86vw)] bg-white shadow-2xl flex flex-col">
            @include('partials.dash-nav', ['role' => $role, 'drawer' => true])
        </div>
    </div>

    {{-- Toast host — shared by every page inside this shell --}}
    <x-toast />
</div>

@stack('scripts')

<script>
/**
 * Shell state: navigation, search, notifications and the toast stack.
 * Nested page components inherit toast() through Alpine's scope chain.
 */
document.addEventListener('alpine:init', () => {
    Alpine.data('appShell', (role = 'buyer', trio = {}) => ({
        role,
        trio,
        drawer: false,
        search: '',
        toasts: [],
        toastSeq: 0,

        get roleDot() {
            return { buyer: 'bg-brand-500', seller: 'bg-emerald-500', specialist: 'bg-violet-500' }[this.role];
        },
        get roleAvatar() {
            return { buyer: 'bg-brand-50 text-brand-600', seller: 'bg-emerald-50 text-emerald-600', specialist: 'bg-violet-50 text-violet-600' }[this.role];
        },

        /* Resolved server-side from the deal in scope — see the layout's @php block. */
        get me() {
            return this.trio[this.role] ?? this.trio.buyer ?? { name: '', initials: '', email: '' };
        },

        /* The other two sides of this same negotiation. */
        get counterparties() {
            return ['buyer', 'seller', 'specialist']
                .filter(r => r !== this.role)
                .map(r => this.trio[r])
                .filter(Boolean);
        },

        /* ── Notifications (dummy) ── */
        notifications: [
            { id: 1, read: false, title: 'Counter offer received', body: 'Anita Sharma countered at ₹53.8L on PRC-2291.', at: '2 min ago',
              chip: 'bg-amber-50 text-amber-600', path: 'M16.023 9.348h4.992V4.356m0 4.992-3.181-3.183a8.25 8.25 0 0 0-13.803 3.7M2.985 19.644v-4.992m0 0h4.992m-4.993 0 3.181 3.183a8.25 8.25 0 0 0 13.803-3.7' },
            { id: 2, read: false, title: 'Specialist assigned', body: 'Vikram Rao joined your negotiation as mediator.', at: '18 min ago',
              chip: 'bg-violet-50 text-violet-600', path: 'M15 19.128a9.38 9.38 0 0 0 2.625.372 9.337 9.337 0 0 0 4.121-.952 4.125 4.125 0 0 0-7.533-2.493M15 19.128v-.003c0-1.113-.285-2.16-.786-3.07M12 6.375a3.375 3.375 0 1 1-6.75 0 3.375 3.375 0 0 1 6.75 0Z' },
            { id: 3, read: false, title: 'Meeting link ready', body: 'Your negotiation room opens today at 5:00 PM.', at: '1 hr ago',
              chip: 'bg-brand-50 text-brand-600', path: 'M13.19 8.688a4.5 4.5 0 0 1 1.242 7.244l-4.5 4.5a4.5 4.5 0 0 1-6.364-6.364l1.757-1.757m13.35-.622 1.757-1.757a4.5 4.5 0 0 0-6.364-6.364l-4.5 4.5a4.5 4.5 0 0 0 1.242 7.244' },
            { id: 4, read: true, title: 'Offer expiring soon', body: '₹52.0L on PRC-4417 expires in 2 hours.', at: '3 hr ago',
              chip: 'bg-rose-50 text-rose-600', path: 'M12 6v6h4.5m4.5 0a9 9 0 1 1-18 0 9 9 0 0 1 18 0Z' },
            { id: 5, read: true, title: 'Deal completed', body: 'PRC-8823 closed at ₹47.5L — agreement ready to sign.', at: 'Yesterday',
              chip: 'bg-emerald-50 text-emerald-600', path: 'M9 12.75 11.25 15 15 9.75M21 12a9 9 0 1 1-18 0 9 9 0 0 1 18 0Z' },
        ],

        get unread() { return this.notifications.filter(n => !n.read).length; },
        seenAll() { setTimeout(() => this.notifications.forEach(n => { n.read = true; }), 1200); },

        /* ── Global search (dummy index) ── */
        searchIndex: [
            { label: '3BHK Sea-View Apartment', meta: 'PRC-2291 · Bandra West', href: '{{ route('property.show') }}', path: 'M2.25 12l8.954-8.955a1.126 1.126 0 0 1 1.591 0L21.75 12M4.5 9.75v10.125c0 .621.504 1.125 1.125 1.125H9.75v-4.875c0-.621.504-1.125 1.125-1.125h2.25c.621 0 1.125.504 1.125 1.125V21h4.125c.621 0 1.125-.504 1.125-1.125V9.75' },
            { label: 'Negotiation room', meta: 'Live · ₹53.8L counter pending', href: '{{ route('negotiation.room') }}', path: 'M8.625 12a.375.375 0 1 1-.75 0 .375.375 0 0 1 .75 0Zm3.75 0a.375.375 0 1 1-.75 0 .375.375 0 0 1 .75 0Zm3.75 0a.375.375 0 1 1-.75 0 .375.375 0 0 1 .75 0Z' },
            { label: 'Vikram Rao', meta: 'Specialist · 4.9★ · Bandra West', href: '{{ route('specialists.index') }}', path: 'M17.982 18.725A7.488 7.488 0 0 0 12 15.75a7.488 7.488 0 0 0-5.982 2.975m11.964 0a9 9 0 1 0-11.964 0M15 9.75a3 3 0 1 1-6 0 3 3 0 0 1 6 0Z' },
            { label: 'Offers received', meta: '6 open · 2 need a response', href: '{{ route('seller.offers') }}', path: 'M2.25 18.75a60.07 60.07 0 0 1 15.797 2.101c.727.198 1.453-.342 1.453-1.096V18.75M15 12a3 3 0 1 1-6 0 3 3 0 0 1 6 0Z' },
            { label: 'Deal summary', meta: 'PRC-8823 · closed at ₹47.5L', href: '{{ route('buyer.deal') }}', path: 'M9 12.75 11.25 15 15 9.75M21 12a9 9 0 1 1-18 0 9 9 0 0 1 18 0Z' },
            { label: 'Settings', meta: 'Account · notifications · security', href: '{{ route('account.settings') }}', path: 'M10.5 6h9.75M10.5 6a1.5 1.5 0 1 1-3 0m3 0a1.5 1.5 0 1 0-3 0M3.75 6H7.5m3 12h9.75' },
        ],

        searchResults() {
            const q = this.search.trim().toLowerCase();
            if (!q) return [];
            return this.searchIndex.filter(r => (r.label + ' ' + r.meta).toLowerCase().includes(q)).slice(0, 5);
        },

        /* ── Toasts (inherited by nested page components) ── */
        toastTones: {
            success: { chip: 'bg-emerald-50 text-emerald-600', bar: 'bg-emerald-500', path: 'M9 12.75 11.25 15 15 9.75M21 12a9 9 0 1 1-18 0 9 9 0 0 1 18 0Z' },
            error:   { chip: 'bg-rose-50 text-rose-600',       bar: 'bg-rose-500',    path: 'm9.75 9.75 4.5 4.5m0-4.5-4.5 4.5M21 12a9 9 0 1 1-18 0 9 9 0 0 1 18 0Z' },
            warn:    { chip: 'bg-amber-50 text-amber-600',     bar: 'bg-amber-500',   path: 'M12 9v3.75m-9.303 3.376c-.866 1.5.217 3.374 1.948 3.374h14.71c1.73 0 2.813-1.874 1.948-3.374L13.949 3.378c-.866-1.5-3.032-1.5-3.898 0L2.697 16.126ZM12 15.75h.007v.008H12v-.008Z' },
            info:    { chip: 'bg-brand-50 text-brand-600',     bar: 'bg-brand-500',   path: 'm11.25 11.25.041-.02a.75.75 0 0 1 1.063.852l-.708 2.836a.75.75 0 0 0 1.063.853l.041-.021M21 12a9 9 0 1 1-18 0 9 9 0 0 1 18 0Zm-9-3.75h.008v.008H12V8.25Z' },
        },

        toast(type, title, message = '', duration = 4000) {
            const id = ++this.toastSeq;
            this.toasts.push({ id, title, message, duration, visible: false, tone: this.toastTones[type] || this.toastTones.info });
            if (this.toasts.length > 4) this.toasts.shift();
            this.$nextTick(() => { const t = this.toasts.find(x => x.id === id); if (t) t.visible = true; });
            setTimeout(() => this.dismissToast(id), duration);
        },

        dismissToast(id) {
            const t = this.toasts.find(x => x.id === id);
            if (!t) return;
            t.visible = false;
            setTimeout(() => { this.toasts = this.toasts.filter(x => x.id !== id); }, 250);
        },
    }));
});
</script>
</body>
</html>
