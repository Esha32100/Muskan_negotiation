{{--
    Buyer — Discover properties.

    The buyer's entry point into the whole product: a catalogue they can filter, and
    from which they can open a negotiation without first drilling into a detail page.
    The offer modal here posts to the same negotiation.offer-sent route the property
    page uses, so both paths land in one flow.
--}}
@extends('layouts.dashboard')

@section('title', 'Discover properties · PropCid')
@section('role', 'buyer')

@php
    // Shared with every downstream page, so the grid and the flow cannot disagree.
    $catalogue = require resource_path('views/partials/catalogue.php');
@endphp

@section('content')
<div x-data="buyerDiscover({{ \Illuminate\Support\Js::from(array_values($catalogue)) }})"
     class="px-4 sm:px-6 lg:px-8 py-6 max-w-[1600px] mx-auto">

    <x-page-header title="Discover properties"
                   subtitle="Every listing here is open to negotiation. Send an offer straight from the grid."
                   :crumbs="[['Buyer', route('buyer.dashboard')], ['Discover', null]]">
        <x-slot:actions>
            <x-button variant="outline" size="md" icon="star"
                      @click="onlySaved = !onlySaved"
                      ::class="onlySaved ? 'border-brand-400 ring-2 ring-brand-500/15' : ''">
                <span x-text="onlySaved ? 'Showing saved' : 'Saved (' + saved.length + ')'">Saved</span>
            </x-button>
            <x-button variant="primary" size="md" icon="scale" as="a" href="{{ route('buyer.negotiations') }}">
                My negotiations
            </x-button>
        </x-slot:actions>
    </x-page-header>

    {{-- ══════════════ Market summary ══════════════ --}}
    <div class="grid grid-cols-2 lg:grid-cols-4 gap-3">
        <x-stat-card label="Listings open to offers" value-expr="stats.total" value="0"
                     icon="home-modern" tone="brand" hint="matching your filters" />
        <x-stat-card label="Below fair value" value-expr="stats.underValued" value="0"
                     icon="arrow-trending-down" tone="green" hint="priced under AI estimate" />
        <x-stat-card label="Median asking" value-expr="stats.median" value="—"
                     icon="currency-rupee" tone="violet" hint="across results" />
        <x-stat-card label="Fresh this week" value-expr="stats.fresh" value="0"
                     icon="sparkles" tone="amber" hint="new listings" />
    </div>

    {{-- ══════════════ Filters ══════════════ --}}
    <section class="rounded-2xl bg-white ring-1 ring-slate-900/5 shadow-sm p-4 mt-4">
        <div class="grid sm:grid-cols-2 lg:grid-cols-3 xl:grid-cols-6 gap-3">
            <div class="xl:col-span-2">
                <label class="block text-[11px] font-semibold text-slate-500 mb-1.5">Search</label>
                <div class="relative">
                    <x-icon name="magnifying-glass" class="absolute left-3 top-1/2 -translate-y-1/2 w-4 h-4 text-slate-400 pointer-events-none" />
                    <input type="text" x-model="q" placeholder="Title, locality or property ID…"
                           class="w-full h-11 pl-9 pr-3 rounded-xl bg-white border border-slate-200 shadow-sm text-[13px]
                                  placeholder:text-slate-400 transition
                                  focus:outline-none focus:ring-4 focus:ring-brand-500/10 focus:border-brand-500">
                </div>
            </div>

            <x-filter-select label="City" icon="building-office" model="city" searchable search-placeholder="Search city…"
                             :options="[
                                ['value' => '',          'label' => 'All cities'],
                                ['value' => 'Mumbai',    'label' => 'Mumbai'],
                                ['value' => 'Pune',      'label' => 'Pune'],
                                ['value' => 'Bengaluru', 'label' => 'Bengaluru'],
                                ['value' => 'Hyderabad', 'label' => 'Hyderabad'],
                                ['value' => 'Chennai',   'label' => 'Chennai'],
                                ['value' => 'Delhi NCR', 'label' => 'Delhi NCR'],
                             ]" />

            <x-filter-select label="Budget" icon="currency-rupee" model="budget"
                             :options="[
                                ['value' => '',      'label' => 'Any budget'],
                                ['value' => '0-45',  'label' => 'Under ₹45L'],
                                ['value' => '45-60', 'label' => '₹45L – ₹60L'],
                                ['value' => '60-90', 'label' => '₹60L – ₹90L'],
                                ['value' => '90-999','label' => 'Above ₹90L'],
                             ]" />

            <x-filter-select label="Bedrooms" icon="squares-2x2" model="beds"
                             :options="[
                                ['value' => '',  'label' => 'Any'],
                                ['value' => '1', 'label' => '1 BHK'],
                                ['value' => '2', 'label' => '2 BHK'],
                                ['value' => '3', 'label' => '3 BHK'],
                                ['value' => '4', 'label' => '4 BHK and above'],
                             ]" />

            <x-filter-select label="Sort by" icon="adjustments" model="sort" align="right"
                             :options="[
                                ['value' => 'best',    'label' => 'Best value first'],
                                ['value' => 'low',     'label' => 'Price: low to high'],
                                ['value' => 'high',    'label' => 'Price: high to low'],
                                ['value' => 'fresh',   'label' => 'Newest listings'],
                                ['value' => 'gap',     'label' => 'Biggest discount room'],
                             ]" />
        </div>

        {{-- Type chips + quick toggles --}}
        <div class="flex flex-wrap items-center gap-2 mt-4 pt-4 border-t border-slate-100">
            <template x-for="t in types" :key="t.value">
                <button type="button" @click="type = (type === t.value ? '' : t.value)"
                        class="h-8 px-3 rounded-lg text-[12px] font-semibold transition-colors"
                        :class="type === t.value ? 'bg-brand-500 text-white' : 'bg-slate-100 text-slate-600 hover:bg-slate-200'">
                    <span x-text="t.label"></span>
                </button>
            </template>

            <span class="w-px h-6 bg-slate-200 mx-1 hidden sm:block"></span>

            <button type="button" @click="underValuedOnly = !underValuedOnly"
                    class="h-8 px-3 rounded-lg text-[12px] font-semibold flex items-center gap-1.5 transition-colors"
                    :class="underValuedOnly ? 'bg-emerald-500 text-white' : 'bg-slate-100 text-slate-600 hover:bg-slate-200'">
                <x-icon name="arrow-trending-down" class="w-3.5 h-3.5" />
                Below fair value
            </button>

            <p class="ml-auto text-[12px] text-slate-500">
                <span class="font-bold text-slate-900 tabular-nums" x-text="filtered.length"></span>
                of <span class="tabular-nums" x-text="properties.length"></span> listings
                <button type="button" x-show="activeFilters > 0" x-cloak @click="reset()"
                        class="ml-2 font-semibold text-brand-600 hover:text-brand-700">Clear filters</button>
            </p>
        </div>
    </section>

    {{-- ══════════════ Results ══════════════ --}}
    <template x-if="loading"><div class="mt-4"><x-skeleton type="cards" :rows="6" /></div></template>

    <template x-if="!loading">
        <div class="mt-4">
            <template x-if="filtered.length">
                <div class="grid sm:grid-cols-2 xl:grid-cols-3 2xl:grid-cols-4 gap-3">
                    <template x-for="(p, i) in filtered" :key="p.id">
                        <x-listing-card property="p" index="i">
                            {{-- Save to shortlist --}}
                            <x-slot:corner>
                                <button type="button" @click="toggleSave(p.id)"
                                        class="w-8 h-8 rounded-lg bg-white/90 backdrop-blur flex items-center justify-center transition-colors shadow-sm"
                                        :class="isSaved(p.id) ? 'text-amber-500' : 'text-slate-400 hover:text-slate-700'"
                                        :title="isSaved(p.id) ? 'Remove from saved' : 'Save this listing'">
                                    <svg class="w-4 h-4" viewBox="0 0 24 24" stroke-width="1.9" stroke="currentColor"
                                         :fill="isSaved(p.id) ? 'currentColor' : 'none'">
                                        <path stroke-linecap="round" stroke-linejoin="round"
                                              d="M11.48 3.499a.562.562 0 0 1 1.04 0l2.125 5.111a.563.563 0 0 0 .475.345l5.518.442c.499.04.701.663.321.988l-4.204 3.602a.563.563 0 0 0-.182.557l1.285 5.385a.562.562 0 0 1-.84.61l-4.725-2.885a.562.562 0 0 0-.586 0L6.982 20.54a.562.562 0 0 1-.84-.61l1.285-5.386a.562.562 0 0 0-.182-.557l-4.204-3.602a.562.562 0 0 1 .321-.988l5.518-.442a.563.563 0 0 0 .475-.345L11.48 3.5Z" />
                                    </svg>
                                </button>
                            </x-slot:corner>

                            {{-- Negotiate straight from the grid --}}
                            <x-slot:actions>
                                <button type="button" @click="openOffer(p)"
                                        class="flex-1 h-9 rounded-xl bg-brand-500 text-white text-[12.5px] font-semibold
                                               flex items-center justify-center gap-1.5 transition-all duration-150
                                               hover:bg-brand-600 active:scale-[.97]">
                                    <x-icon name="scale" class="w-3.5 h-3.5" />
                                    Start negotiation
                                </button>
                                <a :href="`{{ route('property.show') }}?property=${p.id}`"
                                   class="w-9 h-9 shrink-0 rounded-xl bg-slate-100 text-slate-500 flex items-center justify-center
                                          transition-colors hover:bg-slate-900 hover:text-white" title="View full details">
                                    <x-icon name="eye" class="w-3.5 h-3.5" />
                                </a>
                            </x-slot:actions>
                        </x-listing-card>
                    </template>
                </div>
            </template>

            <template x-if="!filtered.length">
                <x-empty-state icon="magnifying-glass" title="No listings match those filters"
                               message="Widen the budget, clear a filter, or search a different locality.">
                    <x-slot:actions>
                        <x-button variant="primary" size="md" icon="arrow-path" @click="reset()">Clear all filters</x-button>
                        <x-button variant="outline" size="md" as="a" href="{{ route('buyer.dashboard') }}">Back to dashboard</x-button>
                    </x-slot:actions>
                </x-empty-state>
            </template>
        </div>
    </template>

    {{-- ══════════════ Offer modal — step 1 of the negotiation flow ══════════════ --}}
    <x-modal show="offerOpen" title="Start negotiation" icon="scale" tone="brand"
             subtitle-expr="offer.title + ' · ' + offer.location">

        <form action="{{ route('negotiation.offer-sent') }}" method="get" class="space-y-4">
            {{-- Rides through every step of the flow, so each screen shows this listing. --}}
            <input type="hidden" name="property" :value="offer.id">

            <x-input label="Your offer" type="number" min="0" step="0.1" prefix="₹" suffix="Lakh"
                     name="offer" x-model.number="offer.amount"
                     hint-expr="offerHint" />

            <x-input label="Reason" textarea rows="3" name="reason" optional
                     x-model="offer.reason"
                     placeholder="e.g. Comparable flats in the tower closed near this figure, and my loan is pre-approved." />

            <div>
                <p class="text-xs font-semibold text-slate-700 mb-2">Financing</p>
                <div class="grid grid-cols-3 gap-2.5">
                    @foreach([['cash','Cash','banknotes'],['loan','Loan','credit-card'],['partial','Partial','scale']] as [$v,$l,$i])
                        <x-choice-card model="offer.financing" :value="$v" :label="$l" :icon="$i" />
                    @endforeach
                </div>
                <input type="hidden" name="financing" :value="offer.financing">
            </div>

            <div>
                <p class="text-xs font-semibold text-slate-700 mb-2">Expected closing time</p>
                <div class="grid grid-cols-3 gap-2.5">
                    @foreach([['7','7 days','bolt'],['30','30 days','calendar-days'],['60','60 days','clock']] as [$v,$l,$i])
                        <x-choice-card model="offer.closing" :value="$v" :label="$l" :icon="$i" />
                    @endforeach
                </div>
                <input type="hidden" name="closing" :value="offer.closing">
            </div>

            <div class="flex items-start gap-2.5 rounded-xl bg-brand-50 ring-1 ring-brand-200 p-3.5">
                <x-icon name="information-circle" class="w-4 h-4 text-brand-600 shrink-0 mt-px" />
                <p class="text-[11.5px] text-brand-800 leading-relaxed">
                    No commitment yet. You will agree a meeting slot with the seller before anything is binding,
                    and the ₹500 room fee only applies if you open the room early.
                </p>
            </div>

            <label class="flex items-start gap-2.5 cursor-pointer">
                <input type="checkbox" x-model="offer.terms"
                       class="mt-0.5 w-4 h-4 rounded border-slate-300 text-brand-600 focus:ring-brand-500/30">
                <span class="text-[11.5px] text-slate-600 leading-relaxed">
                    I agree to PropCid's negotiation terms and confirm this offer is genuine.
                </span>
            </label>

            <div class="flex flex-wrap justify-end gap-2 pt-2 border-t border-slate-100">
                <x-button variant="outline" size="md" @click.prevent="offerOpen = false">Cancel</x-button>
                <button type="submit" :disabled="!canSubmit"
                        class="inline-flex items-center justify-center gap-2 h-10 px-4 rounded-xl bg-brand-500 text-white text-sm font-semibold
                               transition-all duration-150 hover:bg-brand-600 active:scale-[.97]
                               disabled:opacity-40 disabled:pointer-events-none">
                    <x-icon name="paper-airplane" class="w-4 h-4" />
                    Submit offer to seller
                </button>
            </div>
        </form>
    </x-modal>
</div>
@endsection

@push('scripts')
<script>
document.addEventListener('alpine:init', () => {
    Alpine.data('buyerDiscover', (catalogue = []) => ({
        properties: catalogue,
        loading: true,
        q: '',
        city: '',
        budget: '',
        beds: '',
        type: '',
        sort: 'best',
        onlySaved: false,
        underValuedOnly: false,
        saved: ['PRC-6620'],
        offerOpen: false,
        offer: { id: null, title: '', location: '', listed: 0, fair: 0, amount: null, reason: '', financing: 'loan', closing: '30', terms: false },

        init() { setTimeout(() => { this.loading = false; }, 500); },

        types: [
            { value: 'apartment',  label: 'Apartment' },
            { value: 'villa',      label: 'Villa' },
            { value: 'builder',    label: 'Builder floor' },
            { value: 'plot',       label: 'Plot' },
        ],

        /* ── Filtering ─────────────────────────────────────────────────── */
        get filtered() {
            const q = this.q.trim().toLowerCase();

            let out = this.properties.filter(p => {
                if (this.onlySaved && ! this.saved.includes(p.id)) return false;
                if (this.city && p.city !== this.city) return false;
                if (this.type && p.type !== this.type) return false;
                if (this.underValuedOnly && p.price >= p.fair) return false;

                if (this.beds) {
                    const want = Number(this.beds);
                    if (want === 4 ? p.beds < 4 : p.beds !== want) return false;
                }

                if (this.budget) {
                    const [lo, hi] = this.budget.split('-').map(Number);
                    if (p.price < lo || p.price > hi) return false;
                }

                if (q && ! (p.title + ' ' + p.location + ' ' + p.id).toLowerCase().includes(q)) return false;
                return true;
            });

            const byValue = (a, b) => ((b.fair - b.price) / b.fair) - ((a.fair - a.price) / a.fair);

            return out.sort({
                low:   (a, b) => a.price - b.price,
                high:  (a, b) => b.price - a.price,
                fresh: (a, b) => a.days - b.days,
                gap:   (a, b) => (b.fair - b.price) - (a.fair - a.price),
                best:  byValue,
            }[this.sort] ?? byValue);
        },

        get activeFilters() {
            return [this.q, this.city, this.budget, this.beds, this.type].filter(Boolean).length
                 + (this.underValuedOnly ? 1 : 0)
                 + (this.onlySaved ? 1 : 0);
        },

        reset() {
            this.q = ''; this.city = ''; this.budget = ''; this.beds = '';
            this.type = ''; this.underValuedOnly = false; this.onlySaved = false;
            this.sort = 'best';
        },

        get stats() {
            const f = this.filtered;
            if (! f.length) return { total: 0, underValued: 0, median: '—', fresh: 0 };

            const prices = f.map(p => p.price).sort((a, b) => a - b);
            const mid = prices.length % 2
                ? prices[(prices.length - 1) / 2]
                : (prices[prices.length / 2 - 1] + prices[prices.length / 2]) / 2;

            return {
                total: f.length,
                underValued: f.filter(p => p.price < p.fair).length,
                median: this.money(mid),
                fresh: f.filter(p => p.days <= 7).length,
            };
        },

        /* ── Shortlist ─────────────────────────────────────────────────── */
        isSaved(id) { return this.saved.includes(id); },

        toggleSave(id) {
            if (this.isSaved(id)) {
                this.saved = this.saved.filter(x => x !== id);
                this.toast('info', 'Removed from saved', id);
            } else {
                this.saved.push(id);
                this.toast('success', 'Saved', 'Find it under Saved listings.');
            }
        },

        /* ── Offer modal ───────────────────────────────────────────────── */
        openOffer(p) {
            this.offer = {
                id: p.id,
                title: p.title,
                location: p.location,
                listed: p.price,
                fair: p.fair,
                /* Open just under fair value — the figure most deals actually settle near. */
                amount: Number(Math.min(p.fair, p.price * 0.96).toFixed(1)),
                reason: '',
                financing: 'loan',
                closing: '30',
                terms: false,
            };
            this.offerOpen = true;
        },

        get offerHint() {
            const { amount, listed, fair } = this.offer;
            if (! amount) return `<span class="text-slate-400">Listed at ${this.money(listed)} · AI fair value ${this.money(fair)}</span>`;
            if (amount > listed) return '<span class="text-rose-600 font-medium">That is above the asking price — you can accept the listing instead.</span>';

            const off = ((listed - amount) / listed) * 100;
            const tone = off > 12 ? 'text-amber-600' : 'text-emerald-600';
            const verdict = off > 12 ? 'aggressive — expect a firm counter' : 'inside the range most deals settle in';

            return `<span class="${tone} font-medium">${off.toFixed(1)}% below asking</span>`
                 + `<span class="text-slate-400"> — ${verdict}. Fair value ${this.money(fair)}.</span>`;
        },

        get canSubmit() {
            const { amount, listed, terms } = this.offer;
            return !!(terms && amount > 0 && amount <= listed);
        },

        /* ── Shared formatting (same shape as the dashboards) ──────────── */
        money(v) {
            if (v === null || v === undefined || isNaN(v)) return '—';
            const n = Number(v);
            return '₹' + (Number.isInteger(n) ? n : n.toFixed(2).replace(/0+$/, '').replace(/\.$/, '')) + 'L';
        },

        dealLabel(s) {
            return { pending: 'Offer pending', counter: 'Counter pending', accepted: 'Accepted',
                     rejected: 'Rejected', expired: 'Expired', new: 'Open to offers' }[s] || s;
        },

        dealChip(s) {
            return {
                pending:  'bg-amber-50 text-amber-700 ring-amber-200',
                counter:  'bg-brand-50 text-brand-700 ring-brand-200',
                accepted: 'bg-emerald-50 text-emerald-700 ring-emerald-200',
                rejected: 'bg-rose-50 text-rose-700 ring-rose-200',
                expired:  'bg-slate-100 text-slate-500 ring-slate-200',
                new:      'bg-white/90 text-slate-700 ring-slate-200',
            }[s] || 'bg-slate-100 text-slate-500 ring-slate-200';
        },
    }));
});
</script>
@endpush
