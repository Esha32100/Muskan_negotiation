{{--
    Sidebar navigation, rendered twice: fixed column on lg+, and inside the mobile
    drawer. Nav items are declared per role in one place so the three dashboards
    stay structurally identical.
--}}
@php
    $drawer = $drawer ?? false;

    /*
    | One nav per role. Every entry points at a route that exists — a sidebar that
    | links to a 404 is worse than a shorter sidebar, so items land here as their
    | pages are built rather than ahead of them.
    |
    | The shared workspace pages take ?role so a buyer, seller and specialist can
    | each reach Messages / Documents / Meetings / Activity without three copies.
    */
    $navs = [
        'buyer' => [
            ['Overview', [
                ['Dashboard',        'buyer.dashboard',    'squares-2x2'],
                ['Discover property','buyer.discover',    'home-modern'],
            ]],
            ['Negotiating', [
                ['My negotiations',  'buyer.negotiations', 'scale'],
                ['Negotiation room', 'negotiation.room',   'chat-bubble', 'Live'],
                ['Specialists',      'specialists.index',  'users'],
            ]],
            ['Workspace', [
                ['Messages',         'workspace.messages', 'envelope', '3'],
                ['Meetings',         'workspace.meetings', 'calendar-days', '2'],
                ['Documents',        'workspace.documents','document-text'],
                ['Activity log',     'workspace.activity', 'clock'],
            ]],
            ['Closing', [
                ['Deal summary',     'buyer.deal',         'check-circle'],
                ['Meeting link',     'meeting.link',       'link'],
            ]],
        ],

        'seller' => [
            ['Overview', [
                ['Dashboard',        'seller.dashboard',   'squares-2x2'],
                ['My listings',      'property.show',      'home-modern'],
                ['List property',    'seller.properties.create', 'plus-circle'],
            ]],
            ['Deal flow', [
                ['Buyer requests',   'seller.offers',      'banknotes', '6'],
                ['Negotiations',     'seller.negotiations','scale'],
                ['Negotiation room', 'negotiation.room',   'chat-bubble', 'Live'],
            ]],
            ['Workspace', [
                ['Messages',         'workspace.messages', 'envelope', '3'],
                ['Meetings',         'workspace.meetings', 'calendar-days', '2'],
                ['Documents',        'workspace.documents','document-text'],
                ['Activity log',     'workspace.activity', 'clock'],
            ]],
            ['Closing', [
                ['Agreement',        'negotiation.agreement', 'check-circle'],
                ['Meeting link',     'meeting.link',       'link'],
            ]],
        ],

        'specialist' => [
            ['Overview', [
                ['Dashboard',        'specialist.dashboard',  'squares-2x2'],
                ['Assignments',      'specialist.assignments','briefcase', '3'],
            ]],
            ['Active work', [
                ['Negotiation room', 'negotiation.room',   'chat-bubble', 'Live'],
                ['Meeting link',     'meeting.link',       'link'],
            ]],
            ['Workspace', [
                ['Messages',         'workspace.messages', 'envelope', '3'],
                ['Meeting schedule', 'workspace.meetings', 'calendar-days', '2'],
                ['Documents',        'workspace.documents','document-text'],
                ['Activity log',     'workspace.activity', 'clock'],
            ]],
            ['Record', [
                ['Completed',        'specialist.history', 'trophy'],
            ]],
        ],
    ];

    $nav = $navs[$role] ?? $navs['buyer'];

    /*
    | The sidebar names the same person the topbar does. Both read the trio resolved
    | from the deal in scope, so a seller looking at a Gurugram listing is that
    | listing's seller rather than a fixed fixture name.
    */
    $navCatalogue = require resource_path('views/partials/catalogue.php');
    $navCast      = require resource_path('views/partials/cast.php');
    $navProperty  = $navCatalogue[request('property')] ?? null;
    $navTrio      = $navCast['deal']($navProperty);
    $navMe        = $navTrio[$role] ?? $navTrio['buyer'];

    $roleMeta = [
        'buyer'      => ['Buyer workspace',      'bg-brand-50 text-brand-600'],
        'seller'     => ['Seller workspace',     'bg-emerald-50 text-emerald-600'],
        'specialist' => ['Specialist workspace', 'bg-violet-50 text-violet-600'],
    ][$role];

    $roleMeta = [$roleMeta[0], $roleMeta[1], $navMe['initials'], $navMe['name'], $navMe['email']];
@endphp

{{-- Brand --}}
<div class="shrink-0 flex items-center justify-between gap-2 h-16 px-4 border-b border-slate-100">
    <a href="{{ route($role . '.dashboard') }}" class="flex items-center gap-2.5 min-w-0">
        <span class="w-8 h-8 rounded-xl bg-brand-500 text-white flex items-center justify-center text-[11px] font-extrabold shrink-0">PC</span>
        <span class="min-w-0">
            <span class="block text-[14px] font-extrabold text-slate-900 leading-none">PropCid</span>
            <span class="block text-[10px] text-slate-400 font-medium truncate mt-0.5">{{ $roleMeta[0] }}</span>
        </span>
    </a>

    @if($drawer)
        <button type="button" @click="drawer = false"
                class="w-8 h-8 rounded-lg text-slate-400 hover:bg-slate-100 hover:text-slate-700 flex items-center justify-center transition"
                aria-label="Close menu">
            <x-icon name="x-mark" class="w-4 h-4" />
        </button>
    @endif
</div>

{{-- Links --}}
<nav class="flex-1 overflow-y-auto chat-scroll px-3 py-4 space-y-5">
    @foreach($nav as [$section, $items])
        <div>
            <p class="px-2.5 mb-1.5 text-[10px] font-bold uppercase tracking-wider text-slate-400">{{ $section }}</p>
            <ul class="space-y-0.5">
                @foreach($items as $item)
                    @php
                        [$label, $target, $icon] = $item;
                        $pill = $item[3] ?? null;
                        $active = request()->routeIs($target);
                    @endphp
                    @php
                        // Shared workspace pages need to know which sidebar sent the user.
                        $href = \Illuminate\Support\Str::startsWith($target, 'workspace.')
                            ? route($target, ['role' => $role])
                            : route($target);
                    @endphp
                    <li>
                        <a href="{{ $href }}"
                           @if($drawer) @click="drawer = false" @endif
                           class="group flex items-center gap-2.5 h-9 px-2.5 rounded-xl text-[13px] font-medium transition-all duration-150
                                  {{ $active
                                     ? 'bg-brand-50 text-brand-700 font-semibold'
                                     : 'text-slate-600 hover:bg-slate-100/70 hover:text-slate-900' }}">
                            <x-icon :name="$icon" class="w-4 h-4 shrink-0 {{ $active ? 'text-brand-600' : 'text-slate-400 group-hover:text-slate-600' }}" />
                            <span class="flex-1 truncate">{{ $label }}</span>

                            @if($pill)
                                <span class="px-1.5 py-0.5 rounded-md text-[9.5px] font-bold
                                             {{ $pill === 'Live'
                                                ? 'bg-rose-50 text-rose-600'
                                                : ($active ? 'bg-brand-100 text-brand-700' : 'bg-slate-100 text-slate-500') }}">
                                    @if($pill === 'Live')
                                        <span class="inline-block w-1 h-1 rounded-full bg-rose-500 animate-pulse mr-0.5 align-middle"></span>
                                    @endif
                                    {{ $pill }}
                                </span>
                            @endif
                        </a>
                    </li>
                @endforeach
            </ul>
        </div>
    @endforeach

    {{-- Account --}}
    <div class="pt-1 border-t border-slate-100">
        <p class="px-2.5 mb-1.5 mt-4 text-[10px] font-bold uppercase tracking-wider text-slate-400">Account</p>
        <ul class="space-y-0.5">
            @foreach([
                ['Notifications', 'account.notifications', 'bell'],
                ['Profile',       'account.profile',       'user-circle'],
                ['Settings',      'account.settings',      'adjustments'],
            ] as [$label, $target, $icon])
                @php $active = request()->routeIs($target); @endphp
                <li>
                    <a href="{{ route($target) }}"
                       @if($drawer) @click="drawer = false" @endif
                       class="group flex items-center gap-2.5 h-9 px-2.5 rounded-xl text-[13px] font-medium transition-all duration-150
                              {{ $active ? 'bg-brand-50 text-brand-700 font-semibold' : 'text-slate-600 hover:bg-slate-100/70 hover:text-slate-900' }}">
                        <x-icon :name="$icon" class="w-4 h-4 shrink-0 {{ $active ? 'text-brand-600' : 'text-slate-400 group-hover:text-slate-600' }}" />
                        {{ $label }}
                    </a>
                </li>
            @endforeach
        </ul>
    </div>
</nav>

{{-- Upgrade nudge + user --}}
<div class="shrink-0 p-3 space-y-3 border-t border-slate-100">
    <div class="relative overflow-hidden rounded-2xl bg-gradient-to-br from-brand-500 to-violet-600 p-3.5 text-white">
        <span class="pointer-events-none absolute -top-8 -right-8 w-24 h-24 rounded-full bg-white/10 blur-xl"></span>
        <div class="relative">
            <p class="text-[12px] font-bold leading-tight">Close faster with a specialist</p>
            <p class="text-[10.5px] text-white/70 mt-1 leading-snug">Premium deals settle 2.3 rounds sooner on average.</p>
            <a href="{{ route('pricing.index') }}"
               class="mt-2.5 inline-flex items-center gap-1 h-7 px-2.5 rounded-lg bg-white text-brand-600 text-[11px] font-bold hover:bg-brand-50 transition">
                See plans
                <x-icon name="chevron-right" class="w-3 h-3" stroke="2.5" />
            </a>
        </div>
    </div>

    <div class="flex items-center gap-2.5 px-1">
        <span class="w-9 h-9 rounded-full flex items-center justify-center text-[11px] font-bold shrink-0 {{ $roleMeta[1] }}">{{ $roleMeta[2] }}</span>
        <div class="min-w-0 flex-1">
            <p class="text-[12.5px] font-semibold text-slate-800 truncate">{{ $roleMeta[3] }}</p>
            <p class="text-[10.5px] text-slate-400 truncate">{{ $roleMeta[4] }}</p>
        </div>
        <a href="{{ route('auth.login') }}" class="w-7 h-7 rounded-lg text-slate-400 hover:text-rose-600 hover:bg-rose-50 flex items-center justify-center transition" title="Sign out">
            <x-icon name="arrow-uturn-left" class="w-3.5 h-3.5" />
        </a>
    </div>
</div>
