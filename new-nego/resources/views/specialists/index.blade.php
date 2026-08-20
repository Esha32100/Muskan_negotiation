{{--
    Choose Negotiation Specialist
    ─────────────────────────────
    Frontend only. The specialist directory, filter logic and match scoring all live
    in the Alpine store at the bottom of this file. To wire it to the backend later:

        specialists   → echo the collection from the controller (or fetch it)
        applyFilters()→ GET /specialists?location=…&experience=… (or keep it client-side)
        generateLink()→ POST /negotiations/{id}/meeting-link, then show the response

    Nothing here talks to the network today.
--}}
@extends('layouts.app')

@section('title', 'Choose a Negotiation Specialist · PropCid')

@push('styles')
<style>
    @keyframes cardIn { from { opacity: 0; transform: translateY(14px); } to { opacity: 1; transform: none; } }
    @keyframes pulseSlow { 0%, 100% { opacity: .5; } 50% { opacity: .15; } }
    @keyframes toastBar { from { width: 100%; } to { width: 0%; } }
    @keyframes shimmer { 0% { background-position: 150% 0; } 100% { background-position: -150% 0; } }

    .animate-card-in    { animation: cardIn .45s cubic-bezier(.16, 1, .3, 1) both; }
    .animate-pulse-slow { animation: pulseSlow 3s ease-in-out infinite; }
    .toast-bar          { animation: toastBar linear forwards; }

    .skeleton {
        background: linear-gradient(90deg, #eef2f7 0%, #f8fafc 50%, #eef2f7 100%);
        background-size: 200% 100%;
        animation: shimmer 1.4s linear infinite;
    }

    /* Subtle page texture behind the cards */
    .directory-bg {
        background-color: #f8fafc;
        background-image:
            radial-gradient(60rem 30rem at 50% -10%, rgba(79, 70, 229, .07), transparent 60%),
            radial-gradient(40rem 20rem at 100% 0%, rgba(139, 92, 246, .05), transparent 55%);
    }

    @media (prefers-reduced-motion: reduce) {
        .animate-card-in, .animate-pulse-slow, .skeleton { animation: none !important; }
    }
</style>
@endpush

@section('content')
<div x-data="specialistPicker()" class="directory-bg min-h-[calc(100dvh-4rem-1px)] pb-28">

    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">

        {{-- ══════════════ HEADER ══════════════ --}}
        <header class="pt-8 pb-6">
            <div class="flex flex-wrap items-end justify-between gap-4">
                <div class="max-w-2xl">
                    <div class="flex items-center gap-2 mb-2.5">
                        <x-badge color="brand" size="sm" icon="users">Step 2 of 3</x-badge>
                        <span class="text-[11px] text-slate-400 font-medium">Specialist &rarr; Meeting link &rarr; Negotiation room</span>
                    </div>

                    <h1 class="text-2xl sm:text-[28px] font-extrabold text-slate-900 tracking-tight leading-tight">
                        Choose your negotiation specialist
                    </h1>
                    <p class="text-[13.5px] text-slate-500 mt-2 leading-relaxed">
                        Every specialist is verified, deal-tested and scored on outcomes. Pick one yourself,
                        or let PropCid auto-assign the best match for your filters.
                    </p>
                </div>

                {{-- Directory summary --}}
                <dl class="flex items-center gap-6 sm:gap-8 pb-1">
                    @foreach([
                        ['Specialists', 'specialists.length'],
                        ['Avg rating', 'avgRating()'],
                        ['Deals closed', 'totalDeals()'],
                    ] as [$label, $expr])
                        <div>
                            <dt class="text-[10px] uppercase tracking-wide text-slate-400 font-bold">{{ $label }}</dt>
                            <dd class="text-lg font-extrabold text-slate-900 tabular-nums mt-0.5" x-text="{{ $expr }}"></dd>
                        </div>
                    @endforeach
                </dl>
            </div>
        </header>

        {{-- ══════════════ FILTER BAR (lg and up) ══════════════ --}}
        <section class="hidden lg:block sticky top-[4.25rem] z-30 mb-5">
            <div class="rounded-2xl bg-white/85 backdrop-blur-xl ring-1 ring-slate-900/5 shadow-sm p-4">
                @include('specialists.partials.filters', ['layout' => 'bar'])
            </div>
        </section>

        {{-- ══════════════ FILTER TRIGGER (below lg) ══════════════ --}}
        <div class="lg:hidden sticky top-[4.25rem] z-30 mb-4 py-2 -mx-4 px-4 sm:-mx-6 sm:px-6
                    bg-slate-50/90 backdrop-blur-xl">
            <div class="flex items-center gap-2">
                <x-button variant="outline" size="md" icon="funnel" class="flex-1" @click="mobileFilters = true">
                    Filters
                    <span class="ml-1 px-1.5 py-0.5 rounded-md bg-brand-500 text-white text-[10px] font-bold"
                          x-show="activeCount()" x-cloak x-text="activeCount()"></span>
                </x-button>

                {{-- Sort only reorders, so on mobile it writes straight to the applied
                     filters and takes effect immediately (init() keeps draft in step). --}}
                <x-filter-select model="filters.sort" align="right" icon="adjustments" class="flex-1"
                                 :options="[
                                    ['value' => 'recommended', 'label' => 'Recommended'],
                                    ['value' => 'rating', 'label' => 'Highest rating'],
                                    ['value' => 'experience', 'label' => 'Most experienced'],
                                    ['value' => 'success', 'label' => 'Highest success rate'],
                                 ]" />
            </div>
        </div>

        {{-- ══════════════ RESULTS HEADER ══════════════ --}}
        <div class="flex flex-wrap items-center justify-between gap-3 mb-4">
            <div class="flex items-center gap-2 flex-wrap">
                <p class="text-[13px] text-slate-600">
                    <span class="font-bold text-slate-900 tabular-nums" x-text="results.length"></span>
                    <span x-text="results.length === 1 ? 'specialist' : 'specialists'"></span>
                    <span class="text-slate-400" x-show="activeCount()">· filtered</span>
                </p>

                {{-- Active filter chips --}}
                <template x-for="chip in activeChips()" :key="chip.key">
                    <button type="button" @click="removeChip(chip.key)"
                            class="group inline-flex items-center gap-1 h-6 pl-2.5 pr-1.5 rounded-full
                                   bg-brand-50 ring-1 ring-brand-100 text-[11px] font-semibold text-brand-700
                                   hover:bg-brand-100 transition-colors">
                        <span x-text="chip.label"></span>
                        <x-icon name="x-mark" class="w-3 h-3 text-brand-400 group-hover:text-brand-700" stroke="2.5" />
                    </button>
                </template>

                <button type="button" @click="resetFilters()" x-show="activeCount() > 1" x-cloak
                        class="text-[11px] font-semibold text-slate-400 hover:text-rose-600 transition-colors underline underline-offset-2">
                    Clear all
                </button>
            </div>

            <p class="text-[11px] text-slate-400 hidden sm:block" x-show="!selectedId && !autoAssigned">
                Select a specialist to continue
            </p>
        </div>

        {{-- ══════════════ RESULTS GRID ══════════════ --}}

        {{-- Loading skeletons --}}
        <template x-if="loading">
            <div class="grid sm:grid-cols-2 xl:grid-cols-3 gap-4">
                @for($i = 0; $i < 6; $i++)
                    <div class="rounded-2xl bg-white ring-1 ring-slate-900/5 p-5 space-y-4">
                        <div class="flex gap-3">
                            <div class="skeleton w-12 h-12 rounded-full shrink-0"></div>
                            <div class="flex-1 space-y-2">
                                <div class="skeleton h-3.5 rounded w-2/3"></div>
                                <div class="skeleton h-2.5 rounded w-1/2"></div>
                            </div>
                        </div>
                        <div class="grid grid-cols-3 gap-2">
                            <div class="skeleton h-12 rounded-xl"></div>
                            <div class="skeleton h-12 rounded-xl"></div>
                            <div class="skeleton h-12 rounded-xl"></div>
                        </div>
                        <div class="skeleton h-10 rounded-xl"></div>
                    </div>
                @endfor
            </div>
        </template>

        <template x-if="!loading">
            <div>
                {{-- Cards --}}
                <div class="grid sm:grid-cols-2 xl:grid-cols-3 gap-4" x-show="results.length">
                    <x-auto-assign-card />

                    <template x-for="(s, i) in results" :key="s.id">
                        <x-specialist-card specialist="s" index="i" />
                    </template>
                </div>

                {{-- Empty state --}}
                <div x-show="!results.length" x-cloak>
                    <x-empty-state icon="no-symbol" title="No specialists found"
                                   message-expr="emptyMessage()">
                        <x-slot:actions>
                            <x-button variant="primary" icon="arrow-path" @click="resetFilters()">Reset filters</x-button>
                            <x-button variant="outline" icon="funnel" @click="relaxFilters()">Loosen the strictest filter</x-button>
                        </x-slot:actions>
                    </x-empty-state>
                </div>
            </div>
        </template>

        {{-- ══════════════ HOW AUTO-ASSIGN SCORES ══════════════ --}}
        <section class="mt-8 rounded-2xl bg-white ring-1 ring-slate-900/5 p-5">
            <div class="flex items-center gap-2 mb-4">
                <span class="w-7 h-7 rounded-lg bg-slate-100 text-slate-500 flex items-center justify-center">
                    <x-icon name="scale" class="w-4 h-4" />
                </span>
                <h2 class="text-[13px] font-bold text-slate-900">How auto-assignment scores a match</h2>
            </div>

            <div class="grid grid-cols-2 sm:grid-cols-3 lg:grid-cols-5 gap-3">
                @foreach([
                    ['40%', 'Location match', 'map-pin'],
                    ['20%', 'Current workload', 'briefcase'],
                    ['20%', 'Experience', 'trophy'],
                    ['10%', 'Rating', 'star'],
                    ['10%', 'Language match', 'globe-alt'],
                ] as [$weight, $label, $icon])
                    <div class="rounded-xl bg-slate-50 ring-1 ring-slate-100 px-3 py-3 text-center transition-colors hover:bg-brand-50 hover:ring-brand-100">
                        <x-icon :name="$icon" class="w-4 h-4 mx-auto text-slate-300 mb-1.5" />
                        <p class="text-sm font-extrabold text-slate-900">{{ $weight }}</p>
                        <p class="text-[10.5px] text-slate-500 mt-0.5">{{ $label }}</p>
                    </div>
                @endforeach
            </div>
        </section>
    </div>

    {{-- ══════════════ STICKY BOTTOM BAR ══════════════ --}}
    <div class="fixed bottom-0 inset-x-0 z-40 border-t border-slate-200 bg-white/90 backdrop-blur-xl">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-3
                    flex flex-col sm:flex-row sm:items-center gap-3">

            {{-- Current selection --}}
            <div class="flex items-center gap-3 min-w-0 flex-1">
                <template x-if="chosen()">
                    <div class="flex items-center gap-3 min-w-0">
                        <x-avatar size="md" initials-expr="chosen().initials" src-expr="chosen().photo"
                                  status-expr="chosen().online" color="brand" class="shrink-0" />
                        <div class="min-w-0">
                            <p class="text-[13px] font-bold text-slate-900 truncate flex items-center gap-1.5">
                                <span x-text="chosen().name"></span>
                                <span x-show="autoAssigned"
                                      class="px-1.5 py-0.5 rounded bg-brand-50 text-brand-600 text-[9px] font-bold uppercase tracking-wide">
                                    Auto
                                </span>
                            </p>
                            <p class="text-[11px] text-slate-500 truncate"
                               x-text="chosen().area + ' · ' + chosen().rating + '★ · ' + chosen().successRate + '% success'"></p>
                        </div>

                        <button type="button" @click="clearSelection()"
                                class="ml-1 w-7 h-7 rounded-lg text-slate-400 hover:text-rose-600 hover:bg-rose-50
                                       flex items-center justify-center transition shrink-0"
                                aria-label="Clear selection">
                            <x-icon name="x-mark" class="w-3.5 h-3.5" stroke="2.4" />
                        </button>
                    </div>
                </template>

                <template x-if="!chosen()">
                    <div class="flex items-center gap-2.5 text-slate-400">
                        <span class="w-10 h-10 rounded-full border-2 border-dashed border-slate-200 flex items-center justify-center shrink-0">
                            <x-icon name="user-circle" class="w-5 h-5 text-slate-300" />
                        </span>
                        <div>
                            <p class="text-[13px] font-semibold text-slate-500">No specialist selected</p>
                            <p class="text-[11px] text-slate-400">Pick a card above or use auto-assign</p>
                        </div>
                    </div>
                </template>
            </div>

            {{-- Generate --}}
            <x-button variant="primary" size="lg" icon="link"
                      class="w-full sm:w-auto sm:min-w-[16rem] justify-center"
                      ::disabled="!chosen() || generating"
                      ::class="generating ? 'pointer-events-none' : ''"
                      @click="generateLink()">
                <span x-show="!generating">Generate meeting link</span>
                <span x-show="generating" x-cloak class="flex items-center gap-2">
                    <svg class="w-4 h-4 animate-spin" viewBox="0 0 24 24" fill="none">
                        <circle class="opacity-25" cx="12" cy="12" r="10" stroke="currentColor" stroke-width="3"></circle>
                        <path class="opacity-90" fill="currentColor" d="M4 12a8 8 0 0 1 8-8V0C5.4 0 0 5.4 0 12h4Z"></path>
                    </svg>
                    Generating…
                </span>
            </x-button>
        </div>
    </div>

    {{-- ══════════════ MOBILE FILTER DRAWER ══════════════ --}}
    <div x-show="mobileFilters" x-cloak class="fixed inset-0 z-[60] lg:hidden">
        <div x-show="mobileFilters" x-transition.opacity @click="mobileFilters = false"
             class="absolute inset-0 bg-slate-900/50 backdrop-blur-sm"></div>

        <div x-show="mobileFilters"
             x-transition:enter="transition ease-out duration-250"
             x-transition:enter-start="translate-y-full" x-transition:enter-end="translate-y-0"
             x-transition:leave="transition ease-in duration-200"
             x-transition:leave-start="translate-y-0" x-transition:leave-end="translate-y-full"
             class="absolute inset-x-0 bottom-0 max-h-[90dvh] flex flex-col rounded-t-3xl bg-white shadow-2xl">

            <div class="shrink-0 pt-3 pb-1 flex justify-center">
                <span class="w-10 h-1 rounded-full bg-slate-200"></span>
            </div>

            <div class="shrink-0 flex items-center justify-between px-5 py-3 border-b border-slate-100">
                <div class="flex items-center gap-2">
                    <span class="w-8 h-8 rounded-xl bg-brand-50 text-brand-600 flex items-center justify-center">
                        <x-icon name="funnel" class="w-4 h-4" />
                    </span>
                    <h2 class="text-[15px] font-bold text-slate-900">Filters</h2>
                </div>
                <button type="button" @click="mobileFilters = false"
                        class="w-8 h-8 rounded-lg text-slate-400 hover:bg-slate-100 hover:text-slate-700 flex items-center justify-center transition"
                        aria-label="Close filters">
                    <x-icon name="x-mark" class="w-4 h-4" />
                </button>
            </div>

            <div class="flex-1 overflow-y-auto chat-scroll px-5 py-5">
                @include('specialists.partials.filters', ['layout' => 'stack'])
            </div>
        </div>
    </div>

    {{-- ══════════════ MEETING LINK MODAL ══════════════ --}}
    <x-modal show="meetingModal" title="Meeting link ready" icon="link" tone="green" max-width="max-w-md"
             subtitle="Share this link with the buyer and seller — it opens the negotiation room at the scheduled time.">

        {{-- Who is assigned --}}
        <template x-if="chosen()">
            <div class="flex items-center gap-3 rounded-xl bg-slate-50 ring-1 ring-slate-100 px-3.5 py-3 mb-4">
                <x-avatar size="md" initials-expr="chosen().initials" src-expr="chosen().photo"
                          status-expr="chosen().online" color="brand" class="shrink-0" />
                <div class="min-w-0 flex-1">
                    <p class="text-[13px] font-bold text-slate-900 truncate" x-text="chosen().name"></p>
                    <p class="text-[11px] text-slate-500 truncate"
                       x-text="chosen().area + ', ' + chosen().city + ' · ' + chosen().experience + ' years'"></p>
                </div>
                <x-badge color="green" size="sm" icon="check">Assigned</x-badge>
            </div>
        </template>

        {{-- The link --}}
        <label class="block text-[11px] font-semibold text-slate-700 mb-1.5">Meeting link</label>
        <div class="flex items-stretch gap-2">
            <div class="flex-1 min-w-0 flex items-center gap-2 h-11 px-3 rounded-xl bg-slate-50 ring-1 ring-slate-200">
                <x-icon name="link" class="w-4 h-4 text-slate-400 shrink-0" />
                <input type="text" readonly :value="meetingLink" x-ref="linkField"
                       @focus="$event.target.select()"
                       class="flex-1 min-w-0 bg-transparent text-[12.5px] font-medium text-slate-700 focus:outline-none">
            </div>

            <x-button variant="dark" size="md" @click="copyLink()" class="shrink-0 w-11 px-0 justify-center"
                      aria-label="Copy link">
                <x-icon name="check" class="w-4 h-4" stroke="2.5" x-show="copied" x-cloak />
                <x-icon name="clipboard" class="w-4 h-4" x-show="!copied" />
            </x-button>
        </div>

        <div class="flex items-start gap-2 mt-3.5 px-3 py-2.5 rounded-xl bg-emerald-50 ring-1 ring-emerald-100">
            <x-icon name="shield-check" class="w-3.5 h-3.5 text-emerald-500 mt-0.5 shrink-0" />
            <p class="text-[11px] text-emerald-700 leading-snug">
                The link expires 24 hours after the scheduled slot. Only invited participants
                and your specialist can join.
            </p>
        </div>

        <x-slot:footer>
            <x-button variant="outline" @click="meetingModal = false">Close</x-button>
            <x-button variant="success" icon="video-camera" as="a"
                      ::href="`{{ route('negotiation.meeting') }}?specialist=${selectedId ?? 'auto'}`">
                Open meeting room
            </x-button>
        </x-slot:footer>
    </x-modal>

    {{-- ══════════════ TOASTS ══════════════ --}}
    <x-toast />
</div>
@endsection

@push('scripts')
<script>
/**
 * Specialist directory state.
 *
 * Filters use a draft/applied split: every control writes to `draft`, and the grid
 * only re-filters when applyFilters() copies draft over `filters`. That is what makes
 * the Apply button meaningful — and it lets the button show a live result count.
 */
document.addEventListener('alpine:init', () => {
    Alpine.data('specialistPicker', () => ({

        /* ────────── UI ────────── */
        loading: true,
        mobileFilters: false,
        meetingModal: false,
        generating: false,
        copied: false,
        meetingLink: '',

        /* ────────── Selection ────────── */
        selectedId: null,
        autoAssigned: false,

        /* ────────── Filters ────────── */
        defaults: {
            location: '', experience: '', rating: '',
            languages: [], success: '', availability: '', sort: 'recommended',
        },
        filters: {},   // applied — drives the grid
        draft: {},     // what the controls write to

        /* ────────── Toasts ────────── */
        toasts: [],
        toastSeq: 0,

        /* ══════════════════ DUMMY DATA ══════════════════ */

        specialists: [
            { id: 'sp1',  name: 'Vikram Rao',       initials: 'VR', photo: 'https://i.pravatar.cc/160?img=12', city: 'Mumbai',    area: 'Bandra West',   experience: 8,  rating: 4.9, reviews: 184, languages: ['English', 'Hindi', 'Marathi'],            successRate: 91, deals: 212, availability: 'now',   online: true,  recommended: true,  responseMins: 4,  workload: 3, expertise: ['Residential', 'Luxury'] },
            { id: 'sp2',  name: 'Neha Kulkarni',    initials: 'NK', photo: 'https://i.pravatar.cc/160?img=45', city: 'Pune',      area: 'Koregaon Park', experience: 5,  rating: 4.7, reviews: 121, languages: ['English', 'Hindi', 'Marathi'],            successRate: 87, deals: 148, availability: 'today', online: true,  recommended: false, responseMins: 7,  workload: 5, expertise: ['Residential', 'Commercial'] },
            { id: 'sp3',  name: 'Farhan Ali',       initials: 'FA', photo: 'https://i.pravatar.cc/160?img=33', city: 'Mumbai',    area: 'Andheri West',  experience: 11, rating: 4.8, reviews: 246, languages: ['English', 'Hindi', 'Urdu'],               successRate: 94, deals: 301, availability: 'week',  online: false, recommended: true,  responseMins: 9,  workload: 6, expertise: ['Luxury', 'Land'] },
            { id: 'sp4',  name: 'Ananya Iyer',      initials: 'AI', photo: 'https://i.pravatar.cc/160?img=47', city: 'Bengaluru', area: 'Indiranagar',   experience: 7,  rating: 4.9, reviews: 158, languages: ['English', 'Kannada', 'Tamil'],            successRate: 92, deals: 186, availability: 'now',   online: true,  recommended: true,  responseMins: 3,  workload: 2, expertise: ['Residential', 'Rental'] },
            { id: 'sp5',  name: 'Rajesh Menon',     initials: 'RM', photo: 'https://i.pravatar.cc/160?img=51', city: 'Chennai',   area: 'Adyar',         experience: 13, rating: 4.6, reviews: 302, languages: ['English', 'Tamil', 'Malayalam'],          successRate: 89, deals: 340, availability: 'today', online: true,  recommended: false, responseMins: 12, workload: 7, expertise: ['Commercial', 'Land'] },
            { id: 'sp6',  name: 'Sana Qureshi',     initials: 'SQ', photo: 'https://i.pravatar.cc/160?img=44', city: 'Delhi NCR', area: 'Gurugram',      experience: 4,  rating: 4.5, reviews: 88,  languages: ['English', 'Hindi', 'Punjabi'],            successRate: 82, deals: 96,  availability: 'now',   online: true,  recommended: false, responseMins: 5,  workload: 4, expertise: ['Residential'] },
            { id: 'sp7',  name: 'Arjun Deshpande',  initials: 'AD', photo: 'https://i.pravatar.cc/160?img=15', city: 'Pune',      area: 'Baner',         experience: 2,  rating: 4.4, reviews: 37,  languages: ['English', 'Hindi', 'Marathi'],            successRate: 76, deals: 41,  availability: 'week',  online: false, recommended: false, responseMins: 15, workload: 3, expertise: ['Residential'] },
            { id: 'sp8',  name: 'Priya Nair',       initials: 'PN', photo: 'https://i.pravatar.cc/160?img=32', city: 'Bengaluru', area: 'Whitefield',    experience: 9,  rating: 5.0, reviews: 211, languages: ['English', 'Malayalam', 'Kannada'],        successRate: 96, deals: 254, availability: 'now',   online: true,  recommended: true,  responseMins: 2,  workload: 1, expertise: ['Luxury', 'Residential'] },
            { id: 'sp9',  name: 'Imran Shaikh',     initials: 'IS', photo: 'https://i.pravatar.cc/160?img=68', city: 'Mumbai',    area: 'Powai',         experience: 6,  rating: 4.7, reviews: 143, languages: ['English', 'Hindi', 'Urdu', 'Marathi'],    successRate: 88, deals: 167, availability: 'today', online: true,  recommended: false, responseMins: 6,  workload: 5, expertise: ['Commercial'] },
            { id: 'sp10', name: 'Kavya Reddy',      initials: 'KR', photo: 'https://i.pravatar.cc/160?img=27', city: 'Hyderabad', area: 'Gachibowli',    experience: 3,  rating: 4.3, reviews: 54,  languages: ['English', 'Telugu', 'Hindi'],             successRate: 79, deals: 63,  availability: 'week',  online: false, recommended: false, responseMins: 18, workload: 6, expertise: ['Residential', 'Rental'] },
            { id: 'sp11', name: 'Sameer Gupta',     initials: 'SG', photo: 'https://i.pravatar.cc/160?img=59', city: 'Delhi NCR', area: 'Noida',         experience: 10, rating: 4.8, reviews: 197, languages: ['English', 'Hindi'],                       successRate: 90, deals: 228, availability: 'today', online: true,  recommended: false, responseMins: 8,  workload: 4, expertise: ['Commercial', 'Land'] },
            { id: 'sp12', name: 'Meera Joshi',      initials: 'MJ', photo: 'https://i.pravatar.cc/160?img=20', city: 'Mumbai',    area: 'Bandra West',   experience: 1,  rating: 4.2, reviews: 19,  languages: ['English', 'Hindi', 'Gujarati'],           successRate: 71, deals: 22,  availability: 'now',   online: true,  recommended: false, responseMins: 11, workload: 2, expertise: ['Rental'] },
        ],

        // Label lookups shared by the chips and the card badges.
        labels: {
            experience:   { '0-2': '0–2 years', '3-5': '3–5 years', '6-10': '6–10 years', '10+': '10+ years' },
            rating:       { '4': '4.0★+', '4.5': '4.5★+', '5': '5.0★ only' },
            success:      { '70': '70%+ success', '80': '80%+ success', '90': '90%+ success' },
            availability: { now: 'Available now', today: 'Available today', week: 'This week' },
            sort:         { recommended: 'Recommended', rating: 'Highest rating', experience: 'Most experienced', success: 'Highest success rate' },
        },

        /* ══════════════════ LIFECYCLE ══════════════════ */

        init() {
            this.filters = this.cloneDefaults();
            this.draft = this.cloneDefaults();

            // The mobile sort control writes to filters.sort directly; mirror it back
            // into the draft so the filter drawer never shows a stale value.
            this.$watch('filters.sort', v => { this.draft.sort = v; });

            // Brief skeleton so the loading state is visible in the prototype.
            setTimeout(() => { this.loading = false; }, 550);
        },

        cloneDefaults() { return JSON.parse(JSON.stringify(this.defaults)); },

        /* ══════════════════ FILTERING ══════════════════ */

        // One specialist against one filter set.
        matches(s, f) {
            if (f.location && s.city !== f.location) return false;

            if (f.experience) {
                const y = s.experience;
                const ok = { '0-2': y <= 2, '3-5': y >= 3 && y <= 5, '6-10': y >= 6 && y <= 10, '10+': y >= 10 }[f.experience];
                if (!ok) return false;
            }

            if (f.rating) {
                if (f.rating === '5' ? s.rating < 5 : s.rating < parseFloat(f.rating)) return false;
            }

            if (f.success && s.successRate < parseInt(f.success, 10)) return false;

            // Availability is cumulative: "this week" includes today and now.
            if (f.availability) {
                const rank = { now: 0, today: 1, week: 2 };
                if (rank[s.availability] > rank[f.availability]) return false;
            }

            // Must speak every selected language.
            if (f.languages.length && !f.languages.every(l => s.languages.includes(l))) return false;

            return true;
        },

        sortList(list, sort) {
            const copy = [...list];
            const by = {
                rating:     (a, b) => b.rating - a.rating || b.reviews - a.reviews,
                experience: (a, b) => b.experience - a.experience || b.deals - a.deals,
                success:    (a, b) => b.successRate - a.successRate || b.deals - a.deals,
                recommended:(a, b) => this.scoreOf(b) - this.scoreOf(a),
            }[sort] || ((a, b) => 0);

            return copy.sort(by);
        },

        get results() {
            return this.sortList(
                this.specialists.filter(s => this.matches(s, this.filters)),
                this.filters.sort,
            );
        },

        // Live count for the Apply button — uses the *draft*, not the applied set.
        get previewCount() {
            return this.specialists.filter(s => this.matches(s, this.draft)).length;
        },

        dirty() { return JSON.stringify(this.draft) !== JSON.stringify(this.filters); },

        hasFilters() {
            return JSON.stringify(this.filters) !== JSON.stringify(this.defaults);
        },

        activeCount() {
            const f = this.filters;
            return ['location', 'experience', 'rating', 'success', 'availability'].filter(k => f[k]).length
                + (f.languages.length ? 1 : 0)
                + (f.sort !== 'recommended' ? 1 : 0);
        },

        activeChips() {
            const f = this.filters, chips = [];

            if (f.location)     chips.push({ key: 'location',     label: f.location });
            if (f.experience)   chips.push({ key: 'experience',   label: this.labels.experience[f.experience] });
            if (f.rating)       chips.push({ key: 'rating',       label: this.labels.rating[f.rating] });
            if (f.success)      chips.push({ key: 'success',      label: this.labels.success[f.success] });
            if (f.availability) chips.push({ key: 'availability', label: this.labels.availability[f.availability] });
            if (f.languages.length) {
                chips.push({ key: 'languages', label: f.languages.length === 1 ? f.languages[0] : f.languages.length + ' languages' });
            }
            if (f.sort !== 'recommended') chips.push({ key: 'sort', label: this.labels.sort[f.sort] });

            return chips;
        },

        removeChip(key) {
            const blank = key === 'languages' ? [] : (key === 'sort' ? 'recommended' : '');
            this.filters[key] = blank;
            this.draft[key] = key === 'languages' ? [] : blank;
            this.pruneSelection();
        },

        applyFilters(silent = false) {
            this.filters = JSON.parse(JSON.stringify(this.draft));
            this.mobileFilters = false;
            this.pruneSelection();

            if (silent) return;

            const n = this.results.length;
            n === 0
                ? this.toast('warn', 'No specialists match', 'Try loosening a filter or two.')
                : this.toast('filter', 'Filters applied', `${n} specialist${n === 1 ? '' : 's'} match your criteria.`);
        },

        resetFilters() {
            this.filters = this.cloneDefaults();
            this.draft = this.cloneDefaults();
            this.mobileFilters = false;
            this.toast('reset', 'Filters reset', 'Showing all ' + this.specialists.length + ' specialists.');
        },

        // Drops the single most restrictive filter — the escape hatch on the empty state.
        relaxFilters() {
            const order = ['success', 'rating', 'experience', 'languages', 'availability', 'location'];
            const key = order.find(k => (k === 'languages' ? this.filters.languages.length : this.filters[k]));

            if (!key) { this.resetFilters(); return; }

            this.filters[key] = key === 'languages' ? [] : '';
            this.draft[key] = key === 'languages' ? [] : '';
            this.toast('filter', 'Filter loosened', `Removed the ${key} filter — ${this.results.length} now match.`);
        },

        // A selection that no longer survives the filters must not silently persist.
        pruneSelection() {
            if (this.autoAssigned) {
                if (!this.bestMatch()) { this.autoAssigned = false; this.selectedId = null; }
                else this.selectedId = this.bestMatch().id;
                return;
            }

            if (this.selectedId && !this.results.some(s => s.id === this.selectedId)) {
                this.selectedId = null;
                this.toast('warn', 'Selection cleared', 'Your specialist is not in the filtered results.');
            }
        },

        emptyMessage() {
            const bits = this.activeChips().map(c => c.label).join(' · ');
            return bits
                ? `Nothing matches ${bits}. Loosen a filter or reset to see all ${this.specialists.length} specialists.`
                : 'There are no specialists to show right now.';
        },

        /* ══════════════════ SCORING & SELECTION ══════════════════ */

        // location 40 · workload 20 · experience 20 · rating 10 · language 10
        scoreOf(s) {
            if (!s) return 0;

            const location = this.filters.location ? (s.city === this.filters.location ? 1 : 0) : 0.75;
            const workload = 1 - Math.min(s.workload, 10) / 10;
            const experience = Math.min(s.experience, 12) / 12;
            const rating = s.rating / 5;
            const language = this.filters.languages.length
                ? this.filters.languages.filter(l => s.languages.includes(l)).length / this.filters.languages.length
                : 0.75;

            return Math.round(location * 40 + workload * 20 + experience * 20 + rating * 10 + language * 10);
        },

        bestMatch() {
            const list = this.results;
            if (!list.length) return null;

            return [...list].sort((a, b) => this.scoreOf(b) - this.scoreOf(a))[0];
        },

        matchReasons() {
            const s = this.bestMatch();
            if (!s) return [];

            const reasons = [];
            if (this.filters.location && s.city === this.filters.location) reasons.push(`Based in ${s.area}, ${s.city}`);
            else reasons.push(`${s.deals} deals closed in ${s.city}`);

            reasons.push(`${s.rating}★ from ${s.reviews} reviews · replies in ~${s.responseMins} min`);
            reasons.push(s.workload <= 3 ? 'Light current workload — starts immediately' : 'Available for a new negotiation');

            if (this.filters.languages.length) {
                const spoken = this.filters.languages.filter(l => s.languages.includes(l));
                if (spoken.length) reasons.push('Speaks ' + spoken.join(', '));
            }

            return reasons.slice(0, 3);
        },

        isSelected(id) { return this.selectedId === id && !this.autoAssigned; },

        select(id) {
            const wasAuto = this.autoAssigned;
            this.autoAssigned = false;

            // Clicking the selected card again clears it.
            if (this.selectedId === id && !wasAuto) { this.selectedId = null; return; }

            this.selectedId = id;
            const s = this.specialists.find(x => x.id === id);
            this.toast('select', 'Specialist selected', `${s.name} · ${s.area}, ${s.city}`);
        },

        autoAssign() {
            const best = this.bestMatch();
            if (!best) return;

            this.autoAssigned = true;
            this.selectedId = best.id;
            this.toast('auto', 'Auto-assigned', `${best.name} scored ${this.scoreOf(best)} against your filters.`);
        },

        clearSelection() {
            this.selectedId = null;
            this.autoAssigned = false;
        },

        chosen() { return this.specialists.find(s => s.id === this.selectedId) || null; },

        /* ══════════════════ DIRECTORY SUMMARY ══════════════════ */

        avgRating() {
            const sum = this.specialists.reduce((t, s) => t + s.rating, 0);
            return (sum / this.specialists.length).toFixed(1);
        },

        totalDeals() {
            return this.specialists.reduce((t, s) => t + s.deals, 0).toLocaleString('en-IN');
        },

        availabilityLabel(a) {
            return { now: 'Available now', today: 'Today', week: 'This week' }[a] || a;
        },

        availabilityChip(a) {
            return {
                now:   'bg-emerald-50 text-emerald-700 ring-emerald-200',
                today: 'bg-amber-50 text-amber-700 ring-amber-200',
                week:  'bg-slate-100 text-slate-500 ring-slate-200',
            }[a] || 'bg-slate-100 text-slate-500 ring-slate-200';
        },

        /* ══════════════════ MEETING LINK ══════════════════ */

        generateLink() {
            if (!this.chosen() || this.generating) return;

            this.generating = true;
            this.copied = false;

            // Stands in for the POST that mints the room. Swap for a real request.
            setTimeout(() => {
                const token = Array.from({ length: 6 }, (_, i) => 'PRC8F3K2XZ'[(this.selectedId.length * (i + 3)) % 10]).join('');
                this.meetingLink = `https://meet.propcid.com/n/${this.chosen().id.toUpperCase()}-${token}`;
                this.generating = false;
                this.meetingModal = true;
                this.toast('link', 'Meeting link generated', 'Valid for 24 hours after the scheduled slot.');
            }, 900);
        },

        async copyLink() {
            try {
                await navigator.clipboard.writeText(this.meetingLink);
            } catch (e) {
                // Clipboard API needs a secure context — fall back to selecting the field.
                this.$refs.linkField?.select();
                this.toast('warn', 'Copy blocked', 'Select the link and copy it manually.');
                return;
            }

            this.copied = true;
            this.toast('link', 'Link copied', 'Paste it into your email or WhatsApp.');
            setTimeout(() => { this.copied = false; }, 2200);
        },

        /* ══════════════════ TOASTS ══════════════════ */

        toastTones: {
            select: { chip: 'bg-brand-50 text-brand-600',     bar: 'bg-brand-500',   path: 'M9 12.75 11.25 15 15 9.75M21 12a9 9 0 1 1-18 0 9 9 0 0 1 18 0Z' },
            auto:   { chip: 'bg-violet-50 text-violet-600',   bar: 'bg-violet-500',  path: 'm3.75 13.5 10.5-11.25L12 10.5h8.25L9.75 21.75 12 13.5H3.75Z' },
            filter: { chip: 'bg-slate-100 text-slate-600',    bar: 'bg-slate-400',   path: 'M12 3c2.755 0 5.455.232 8.083.678.533.09.917.556.917 1.096v1.044a2.25 2.25 0 0 1-.659 1.591l-5.432 5.432a2.25 2.25 0 0 0-.659 1.591v2.927a2.25 2.25 0 0 1-1.244 2.013L9.75 21v-6.568a2.25 2.25 0 0 0-.659-1.591L3.659 7.409A2.25 2.25 0 0 1 3 5.818V4.774c0-.54.384-1.006.917-1.096A48.32 48.32 0 0 1 12 3Z' },
            reset:  { chip: 'bg-slate-100 text-slate-600',    bar: 'bg-slate-400',   path: 'M16.023 9.348h4.992V4.356m0 4.992-3.181-3.183a8.25 8.25 0 0 0-13.803 3.7M2.985 19.644v-4.992m0 0h4.992m-4.993 0 3.181 3.183a8.25 8.25 0 0 0 13.803-3.7' },
            link:   { chip: 'bg-emerald-50 text-emerald-600', bar: 'bg-emerald-500', path: 'M13.19 8.688a4.5 4.5 0 0 1 1.242 7.244l-4.5 4.5a4.5 4.5 0 0 1-6.364-6.364l1.757-1.757m13.35-.622 1.757-1.757a4.5 4.5 0 0 0-6.364-6.364l-4.5 4.5a4.5 4.5 0 0 0 1.242 7.244' },
            warn:   { chip: 'bg-amber-50 text-amber-600',     bar: 'bg-amber-500',   path: 'M12 9v3.75m-9.303 3.376c-.866 1.5.217 3.374 1.948 3.374h14.71c1.73 0 2.813-1.874 1.948-3.374L13.949 3.378c-.866-1.5-3.032-1.5-3.898 0L2.697 16.126ZM12 15.75h.007v.008H12v-.008Z' },
        },

        toast(type, title, message = '', duration = 3800) {
            const id = ++this.toastSeq;

            this.toasts.push({
                id, title, message, duration,
                visible: false,
                tone: this.toastTones[type] || this.toastTones.filter,
            });

            if (this.toasts.length > 3) this.toasts.shift();

            this.$nextTick(() => {
                const t = this.toasts.find(x => x.id === id);
                if (t) t.visible = true;
            });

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
@endpush
