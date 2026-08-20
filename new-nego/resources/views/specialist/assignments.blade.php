{{--
    Specialist — assigned negotiations. Join the room, post a suggestion to both
    parties, read the AI recommendation, and mark a deal complete.
--}}
@extends('layouts.dashboard')

@section('title', 'Assignments · PropCid')
@section('role', 'specialist')

@section('content')
<div x-data="specialistAssignments()" class="px-4 sm:px-6 lg:px-8 py-6 max-w-[1600px] mx-auto">

    <x-page-header title="My assignments"
                   subtitle="Deals you are mediating, with the AI read-out for each."
                   :crumbs="[['Specialist', route('specialist.dashboard')], ['Assignments', null]]">
        <x-slot:actions>
            <x-button variant="outline" size="md" icon="trophy" as="a" href="{{ route('specialist.history') }}">
                Completed
            </x-button>
        </x-slot:actions>
    </x-page-header>

    <x-tabs model="tab" class="mb-4"
            :items="[['active','Active',2],['pending','Awaiting reply',1],['stalled','Stalled',1]]" />

    <template x-if="loading"><x-skeleton type="list" :rows="3" /></template>

    <template x-if="!loading">
        <div class="space-y-4">
            <template x-for="d in filtered" :key="d.id">
                <article class="rounded-2xl bg-white ring-1 ring-slate-900/5 shadow-sm overflow-hidden animate-rise">

                    {{-- Header --}}
                    <div class="flex flex-wrap items-center gap-4 p-4 sm:p-5 border-b border-slate-100">
                        <div class="w-12 h-12 rounded-xl overflow-hidden bg-slate-100 shrink-0">
                            <img :src="d.image" alt="" loading="lazy" onerror="this.remove()" class="w-full h-full object-cover">
                        </div>

                        <div class="min-w-0 flex-1">
                            <div class="flex items-center gap-2 flex-wrap">
                                <h2 class="text-[15px] font-bold text-slate-900 truncate" x-text="d.property"></h2>
                                <span class="inline-flex items-center h-5 px-2 rounded-full text-[10px] font-bold ring-1 ring-inset"
                                      :class="stateChip(d.state)" x-text="stateLabel(d.state)"></span>
                            </div>
                            <p class="text-[11.5px] text-slate-400 truncate mt-0.5" x-text="d.pid + ' · ' + d.location"></p>
                        </div>

                        {{-- Parties --}}
                        <div class="flex items-center gap-3 shrink-0">
                            <div class="flex items-center gap-1.5">
                                <span class="w-8 h-8 rounded-full bg-brand-50 text-brand-600 flex items-center justify-center text-[10px] font-bold"
                                      x-text="d.buyerInitials"></span>
                                <span class="text-slate-300">↔</span>
                                <span class="w-8 h-8 rounded-full bg-emerald-50 text-emerald-600 flex items-center justify-center text-[10px] font-bold"
                                      x-text="d.sellerInitials"></span>
                            </div>
                        </div>

                        <x-button size="sm" variant="primary" icon="chat-bubble" as="a" href="{{ route('negotiation.room') }}" class="shrink-0">
                            Join room
                        </x-button>
                    </div>

                    {{-- Body --}}
                    <div class="grid lg:grid-cols-3 gap-5 p-4 sm:p-5">

                        {{-- Position --}}
                        <div class="lg:col-span-2 space-y-4">
                            <div>
                                <h3 class="text-[12px] font-bold text-slate-900 mb-3">Where the parties stand</h3>

                                <div class="relative h-11 rounded-xl bg-slate-100 overflow-hidden">
                                    {{-- Zone of agreement --}}
                                    <div class="absolute inset-y-0 bg-emerald-200/60"
                                         :style="`left:${pos(d, d.buyerOffer)}%; right:${100 - pos(d, d.sellerAsk)}%`"></div>

                                    {{-- Markers --}}
                                    <div class="absolute inset-y-0 flex items-center" :style="`left:calc(${pos(d, d.buyerOffer)}% - 1px)`">
                                        <span class="w-0.5 h-full bg-brand-500"></span>
                                    </div>
                                    <div class="absolute inset-y-0 flex items-center" :style="`left:calc(${pos(d, d.sellerAsk)}% - 1px)`">
                                        <span class="w-0.5 h-full bg-emerald-600"></span>
                                    </div>
                                    <div class="absolute inset-y-0 flex items-center" :style="`left:calc(${pos(d, d.market)}% - 1px)`">
                                        <span class="w-0.5 h-full bg-slate-400 border-dashed"></span>
                                    </div>
                                </div>

                                <div class="flex items-center justify-between mt-2 text-[10.5px] font-semibold">
                                    <span class="text-brand-600">Buyer <span x-text="money(d.buyerOffer)"></span></span>
                                    <span class="text-slate-400">Market <span x-text="money(d.market)"></span></span>
                                    <span class="text-emerald-700">Seller <span x-text="money(d.sellerAsk)"></span></span>
                                </div>

                                <p class="text-[11.5px] text-slate-500 mt-3 leading-snug">
                                    Gap of <span class="font-bold text-slate-700" x-text="money(d.sellerAsk - d.buyerOffer)"></span>
                                    after <span x-text="d.rounds"></span> rounds ·
                                    <span x-text="d.lastActivity"></span>
                                </p>
                            </div>

                            {{-- Share a suggestion (UI only) --}}
                            <div class="rounded-xl bg-slate-50 ring-1 ring-slate-100 p-3.5">
                                <label class="block text-[12px] font-bold text-slate-900 mb-2">Share a suggestion</label>
                                <div class="flex flex-col sm:flex-row gap-2">
                                    <input type="text" x-model="d.draft" placeholder="e.g. Both parties settle at ₹54.2L with a 45-day close"
                                           @keydown.enter="share(d)"
                                           class="flex-1 h-10 px-3 rounded-xl bg-white border border-slate-200 text-[12.5px]
                                                  placeholder:text-slate-400 transition
                                                  focus:outline-none focus:ring-4 focus:ring-brand-500/10 focus:border-brand-500">
                                    <x-button size="md" variant="primary" icon="paper-airplane" ::disabled="!d.draft" @click="share(d)">
                                        Send to both
                                    </x-button>
                                </div>

                                {{-- Sent suggestions --}}
                                <ul class="mt-3 space-y-1.5" x-show="d.suggestions.length" x-cloak>
                                    <template x-for="(s, i) in d.suggestions" :key="i">
                                        <li class="flex items-start gap-2 text-[11.5px] text-slate-600 bg-white rounded-lg px-2.5 py-2 ring-1 ring-slate-100">
                                            <x-icon name="light-bulb" class="w-3.5 h-3.5 text-amber-500 shrink-0 mt-0.5" />
                                            <span class="flex-1" x-text="s.text"></span>
                                            <span class="text-[10px] text-slate-400 shrink-0" x-text="s.at"></span>
                                        </li>
                                    </template>
                                </ul>
                            </div>
                        </div>

                        {{-- AI panel --}}
                        <div class="space-y-3">
                            <div class="rounded-2xl bg-gradient-to-br from-brand-500 to-violet-600 text-white p-4">
                                <div class="flex items-center gap-2 mb-3">
                                    <span class="w-7 h-7 rounded-lg bg-white/15 flex items-center justify-center">
                                        <x-icon name="sparkles" class="w-4 h-4" />
                                    </span>
                                    <div>
                                        <p class="text-[12.5px] font-bold leading-none">AI recommendation</p>
                                        <p class="text-[10px] text-white/60 mt-1">Updated just now</p>
                                    </div>
                                </div>

                                <div class="rounded-xl bg-white/10 backdrop-blur px-3 py-2.5">
                                    <p class="text-[9.5px] uppercase tracking-wider text-white/60 font-bold">Settle around</p>
                                    <p class="text-[24px] font-extrabold leading-none mt-1" x-text="money(d.aiTarget)"></p>
                                    <p class="text-[10.5px] text-white/70 mt-1.5">
                                        Range <span x-text="money(d.aiLow) + ' – ' + money(d.aiHigh)"></span>
                                    </p>
                                </div>

                                <div class="space-y-2.5 mt-3.5">
                                    <div>
                                        <div class="flex justify-between text-[10.5px] mb-1">
                                            <span class="text-white/70">Close probability</span>
                                            <span class="font-bold" x-text="d.probability + '%'"></span>
                                        </div>
                                        <div class="h-1.5 rounded-full bg-white/20 overflow-hidden">
                                            <div class="h-full rounded-full bg-white transition-[width] duration-700" :style="`width:${d.probability}%`"></div>
                                        </div>
                                    </div>
                                    <div>
                                        <div class="flex justify-between text-[10.5px] mb-1">
                                            <span class="text-white/70">Stall risk</span>
                                            <span class="font-bold" x-text="d.risk + '%'"></span>
                                        </div>
                                        <div class="h-1.5 rounded-full bg-white/20 overflow-hidden">
                                            <div class="h-full rounded-full bg-white transition-[width] duration-700" :style="`width:${d.risk}%`"></div>
                                        </div>
                                    </div>
                                </div>

                                <p class="text-[10.5px] text-white/70 leading-snug mt-3.5 pt-3 border-t border-white/15" x-text="d.aiNote"></p>
                            </div>

                            <x-button size="sm" variant="success" icon="check-circle" block @click="askComplete(d)">
                                Mark as completed
                            </x-button>
                        </div>
                    </div>
                </article>
            </template>

            <div x-show="!filtered.length" x-cloak>
                <x-empty-state icon="inbox" title="Nothing in this view"
                               message="No assignments match this filter right now.">
                    <x-slot:actions>
                        <x-button variant="outline" size="sm" icon="arrow-path" @click="tab = 'active'">Show active</x-button>
                    </x-slot:actions>
                </x-empty-state>
            </div>
        </div>
    </template>

    {{-- Complete confirmation --}}
    <x-modal show="completeModal" icon="check-circle" tone="green" max-width="max-w-md"
             title="Mark this negotiation complete?"
             subtitle="Both parties are asked to confirm before the deal is archived.">
        <template x-if="target">
            <div>
                <div class="rounded-xl bg-slate-50 ring-1 ring-slate-100 px-3.5 py-3">
                    <p class="text-[13px] font-bold text-slate-900" x-text="target.property"></p>
                    <p class="text-[11.5px] text-slate-500 mt-0.5">
                        <span x-text="target.pid"></span> · settled around
                        <span class="font-semibold" x-text="money(target.aiTarget)"></span>
                    </p>
                </div>

                <div class="flex items-start gap-2 mt-4 px-3 py-2.5 rounded-xl bg-emerald-50 ring-1 ring-emerald-100">
                    <x-icon name="shield-check" class="w-3.5 h-3.5 text-emerald-500 mt-0.5 shrink-0" />
                    <p class="text-[11px] text-emerald-700 leading-snug">
                        Completing generates the agreement, releases your fee and adds this deal
                        to your public success record.
                    </p>
                </div>
            </div>
        </template>

        <x-slot:footer>
            <x-button variant="outline" @click="completeModal = false">Not yet</x-button>
            <x-button variant="success" icon="check" @click="complete()">Mark completed</x-button>
        </x-slot:footer>
    </x-modal>
</div>
@endsection

@push('scripts')
<script>
document.addEventListener('alpine:init', () => {
    Alpine.data('specialistAssignments', () => ({
        loading: true,
        tab: 'active',
        completeModal: false,
        target: null,

        init() { setTimeout(() => { this.loading = false; }, 550); },

        deals: [
            { id: 1, pid: 'PRC-2291', property: '3BHK Sea-View Apartment', location: 'Bandra West, Mumbai', state: 'active',
              buyerInitials: 'RM', sellerInitials: 'AS', buyerOffer: 53, sellerAsk: 54, market: 54, listed: 56,
              rounds: 4, lastActivity: 'last message 2 min ago', aiTarget: 53.5, aiLow: 53.2, aiHigh: 53.9,
              probability: 82, risk: 24, draft: '', suggestions: [],
              aiNote: 'Both sides moved 3 times. A midpoint now closes faster than another round.',
              image: 'https://images.unsplash.com/photo-1545324418-cc1a3fa10c00?auto=format&fit=crop&w=200&q=70' },

            { id: 2, pid: 'PRC-9042', property: '2BHK Riverside Flat', location: 'Adyar, Chennai', state: 'active',
              buyerInitials: 'SK', sellerInitials: 'RN', buyerOffer: 41, sellerAsk: 44, market: 42.5, listed: 44,
              rounds: 2, lastActivity: 'last message 1 hr ago', aiTarget: 42.5, aiLow: 42, aiHigh: 43,
              probability: 74, risk: 31, draft: '', suggestions: [],
              aiNote: 'Buyer is financed and flexible on timing — trade closing speed for price.',
              image: 'https://images.unsplash.com/photo-1560448204-e02f11c3d0e2?auto=format&fit=crop&w=200&q=70' },

            { id: 3, pid: 'PRC-6620', property: '4BHK Sky Villa', location: 'Whitefield, Bengaluru', state: 'pending',
              buyerInitials: 'KS', sellerInitials: 'MJ', buyerOffer: 86, sellerAsk: 92, market: 88.5, listed: 92,
              rounds: 1, lastActivity: 'awaiting seller reply · 26 hrs', aiTarget: 88.5, aiLow: 87.5, aiHigh: 89.5,
              probability: 61, risk: 48, draft: '', suggestions: [],
              aiNote: 'Seller has not moved yet. Anchor the conversation on the ₹88.5L comparable set.',
              image: 'https://images.unsplash.com/photo-1616594039964-ae9021a400a0?auto=format&fit=crop&w=200&q=70' },

            { id: 4, pid: 'PRC-1180', property: '2BHK Metro Corner', location: 'Noida, Delhi NCR', state: 'stalled',
              buyerInitials: 'NR', sellerInitials: 'SG', buyerOffer: 34, sellerAsk: 41, market: 38, listed: 41,
              rounds: 2, lastActivity: 'no movement in 5 days', aiTarget: 38, aiLow: 37, aiHigh: 39,
              probability: 29, risk: 78, draft: '', suggestions: [],
              aiNote: 'Gap exceeds 17%. Reset expectations with both parties or release the deal.',
              image: 'https://images.unsplash.com/photo-1556909212-d5b604d0c90d?auto=format&fit=crop&w=200&q=70' },
        ],

        get filtered() { return this.deals.filter(d => d.state === this.tab); },

        // Position of a value on the buyer→seller scale, as a percentage.
        pos(d, value) {
            const min = Math.min(d.buyerOffer, d.sellerAsk, d.market) - 1;
            const max = Math.max(d.buyerOffer, d.sellerAsk, d.market) + 1;
            return Math.max(0, Math.min(100, ((value - min) / (max - min)) * 100));
        },

        // UI only — this would POST a mediator note into the room.
        share(d) {
            if (!d.draft.trim()) return;
            d.suggestions.unshift({ text: d.draft.trim(), at: 'just now' });
            d.draft = '';
            this.toast('success', 'Suggestion shared', 'Both parties can see it in the room.');
        },

        askComplete(d) { this.target = d; this.completeModal = true; },

        complete() {
            const d = this.target;
            this.deals = this.deals.filter(x => x.id !== d.id);
            this.completeModal = false;
            this.toast('success', 'Negotiation completed', `${d.property} moved to your completed record.`);
        },

        money(v) {
            if (v === null || v === undefined) return '—';
            const n = Number(v);
            return '₹' + (Number.isInteger(n) ? n : n.toFixed(2).replace(/0+$/, '').replace(/\.$/, '')) + 'L';
        },

        stateLabel(s) { return { active: 'Active', pending: 'Awaiting reply', stalled: 'Stalled' }[s] || s; },
        stateChip(s) {
            return {
                active:  'bg-emerald-50 text-emerald-700 ring-emerald-200',
                pending: 'bg-amber-50 text-amber-700 ring-amber-200',
                stalled: 'bg-rose-50 text-rose-700 ring-rose-200',
            }[s] || 'bg-slate-100 text-slate-500 ring-slate-200';
        },
    }));
});
</script>
@endpush
