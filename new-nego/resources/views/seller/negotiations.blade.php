{{--
    Seller — negotiation history with the full offer timeline per deal, plus the
    specialist assigned to each.
--}}
@extends('layouts.dashboard')

@section('title', 'Negotiations · PropCid')
@section('role', 'seller')

@section('content')
<div x-data="sellerNegotiations()" class="px-4 sm:px-6 lg:px-8 py-6 max-w-[1600px] mx-auto">

    <x-page-header title="Negotiations"
                   subtitle="Every conversation on your listings, from first offer to signature."
                   :crumbs="[['Seller', route('seller.dashboard')], ['Negotiations', null]]">
        <x-slot:actions>
            <x-button variant="outline" size="md" icon="document-text" as="a" href="{{ route('negotiation.agreement') }}">
                Agreements
            </x-button>
            <x-button variant="primary" size="md" icon="chat-bubble" as="a" href="{{ route('negotiation.room') }}">
                Open room
            </x-button>
        </x-slot:actions>
    </x-page-header>

    <div class="grid grid-cols-2 lg:grid-cols-4 gap-3 mb-5">
        <x-stat-card label="Open negotiations" value="3" icon="scale" tone="brand" hint="2 awaiting you" />
        <x-stat-card label="Avg. rounds to close" value="3.4" icon="arrow-path" tone="violet" hint="platform avg 4.1" />
        <x-stat-card label="Accepted" value="1" icon="check-circle" tone="green" hint="₹47.5L closed" />
        <x-stat-card label="Walked away" value="1" icon="x-circle" tone="red" hint="gap too wide" />
    </div>

    <x-tabs model="tab" variant="underline" class="mb-4"
            :items="[['all','All',5],['active','Active',3],['closed','Closed',1],['lost','Lost',1]]" />

    <template x-if="loading"><x-skeleton type="list" :rows="4" /></template>

    <template x-if="!loading">
        <div class="space-y-3">
            <template x-for="n in filtered" :key="n.id">
                <article class="rounded-2xl bg-white ring-1 ring-slate-900/5 shadow-sm overflow-hidden animate-rise">

                    {{-- Row --}}
                    <div class="flex flex-wrap items-center gap-4 p-4 cursor-pointer hover:bg-slate-50/60 transition-colors"
                         @click="n.open = !n.open">

                        <div class="w-12 h-12 rounded-xl overflow-hidden bg-slate-100 shrink-0">
                            <img :src="n.image" alt="" loading="lazy" onerror="this.remove()" class="w-full h-full object-cover">
                        </div>

                        <div class="min-w-0 flex-1">
                            <div class="flex items-center gap-2 flex-wrap">
                                <p class="text-[14px] font-bold text-slate-900 truncate" x-text="n.property"></p>
                                <span class="inline-flex items-center h-5 px-2 rounded-full text-[10px] font-bold ring-1 ring-inset"
                                      :class="dealChip(n.status)" x-text="dealLabel(n.status)"></span>
                            </div>
                            <p class="text-[11.5px] text-slate-400 truncate mt-0.5">
                                <span x-text="n.pid"></span> · with <span class="font-medium text-slate-600" x-text="n.buyer"></span>
                                · <span x-text="n.rounds + ' rounds'"></span>
                            </p>
                        </div>

                        {{-- Specialist --}}
                        <div class="hidden sm:flex items-center gap-2 shrink-0">
                            <span class="w-8 h-8 rounded-full bg-violet-50 text-violet-600 flex items-center justify-center text-[10px] font-bold"
                                  x-text="n.specialistInitials"></span>
                            <div class="min-w-0">
                                <p class="text-[11.5px] font-semibold text-slate-700 truncate" x-text="n.specialist"></p>
                                <p class="text-[10px] text-slate-400">Specialist</p>
                            </div>
                        </div>

                        {{-- Money --}}
                        <div class="text-right shrink-0">
                            <p class="text-[15px] font-extrabold text-slate-900 tabular-nums" x-text="money(n.current)"></p>
                            <p class="text-[10.5px] text-slate-400">listed <span x-text="money(n.listed)"></span></p>
                        </div>

                        <x-icon name="chevron-down" class="w-4 h-4 text-slate-400 shrink-0 transition-transform duration-200"
                                ::class="n.open ? 'rotate-180' : ''" />
                    </div>

                    {{-- Timeline --}}
                    {{-- x-transition rather than x-collapse: the Alpine collapse plugin
                         is not loaded, only the core build. --}}
                    <div x-show="n.open" x-cloak
                         x-transition:enter="transition ease-out duration-200"
                         x-transition:enter-start="opacity-0 -translate-y-2" x-transition:enter-end="opacity-100 translate-y-0"
                         class="border-t border-slate-100 bg-slate-50/50 px-4 sm:px-6 py-5">

                        <div class="grid lg:grid-cols-3 gap-5">
                            {{-- Offer timeline --}}
                            <div class="lg:col-span-2">
                                <h3 class="text-[12px] font-bold text-slate-900 mb-4">Offer timeline</h3>
                                <ol>
                                    <template x-for="(e, i) in n.timeline" :key="i">
                                        <li class="relative pl-7 pb-4 last:pb-0">
                                            <span class="absolute left-[9px] top-5 bottom-0 w-px bg-slate-200" x-show="i < n.timeline.length - 1"></span>
                                            <span class="absolute left-0 top-1 w-[19px] h-[19px] rounded-full flex items-center justify-center ring-4 ring-slate-50"
                                                  :class="e.by === 'You' ? 'bg-emerald-100 text-emerald-600' : 'bg-brand-100 text-brand-600'">
                                                <svg class="w-2.5 h-2.5" fill="none" viewBox="0 0 24 24" stroke-width="3" stroke="currentColor">
                                                    <path stroke-linecap="round" stroke-linejoin="round"
                                                          :d="e.by === 'You' ? 'm4.5 15.75 7.5-7.5 7.5 7.5' : 'm19.5 8.25-7.5 7.5-7.5-7.5'" />
                                                </svg>
                                            </span>

                                            <div class="flex flex-wrap items-baseline gap-x-2 gap-y-0.5">
                                                <span class="text-[12px] font-semibold text-slate-800" x-text="e.by"></span>
                                                <span class="text-[13px] font-extrabold text-slate-900" x-show="e.amount" x-text="money(e.amount)"></span>
                                                <span class="text-[10.5px] text-slate-400 tabular-nums" x-text="e.at"></span>
                                            </div>
                                            <p class="text-[11.5px] text-slate-500 mt-0.5 leading-snug" x-text="e.note"></p>
                                        </li>
                                    </template>
                                </ol>
                            </div>

                            {{-- Side --}}
                            <div class="space-y-3">
                                <div class="rounded-xl bg-white ring-1 ring-slate-900/5 p-3.5">
                                    <p class="text-[10px] uppercase tracking-wide text-slate-400 font-bold mb-2.5">Gap to close</p>
                                    <p class="text-[20px] font-extrabold text-slate-900 leading-none" x-text="money(Math.abs(n.listed - n.current))"></p>
                                    <div class="h-1.5 rounded-full bg-slate-100 overflow-hidden mt-3">
                                        <div class="h-full rounded-full bg-brand-500 transition-[width] duration-700"
                                             :style="`width:${Math.max(0, Math.min(100, (n.current / n.listed) * 100))}%`"></div>
                                    </div>
                                    <p class="text-[10.5px] text-slate-400 mt-2">
                                        Buyer is at <span class="font-semibold text-slate-600"
                                                          x-text="((n.current / n.listed) * 100).toFixed(1) + '%'"></span> of your ask
                                    </p>
                                </div>

                                <div class="flex flex-col gap-2">
                                    <x-button size="sm" variant="primary" icon="chat-bubble" block as="a" href="{{ route('negotiation.room') }}">
                                        Join negotiation room
                                    </x-button>
                                    <x-button size="sm" variant="outline" icon="users" block @click.stop="assignFor(n)">
                                        Change specialist
                                    </x-button>
                                    <x-button size="sm" variant="outline" icon="document-text" block as="a" href="{{ route('negotiation.agreement') }}"
                                              x-show="n.status === 'closed'">
                                        View agreement
                                    </x-button>
                                </div>
                            </div>
                        </div>
                    </div>
                </article>
            </template>

            <div x-show="!filtered.length" x-cloak>
                <x-empty-state icon="inbox" title="No negotiations in this view"
                               message="Nothing matches this filter yet.">
                    <x-slot:actions>
                        <x-button variant="outline" size="sm" icon="arrow-path" @click="tab = 'all'">Show all</x-button>
                    </x-slot:actions>
                </x-empty-state>
            </div>
        </div>
    </template>

    {{-- Change specialist --}}
    <x-modal show="assignModal" icon="users" tone="violet" max-width="max-w-md"
             title="Change the specialist"
             subtitle="Each party may request a different mediator once per negotiation.">
        <ul class="space-y-2">
            <template x-for="s in specialists" :key="s.id">
                <li>
                    <button type="button" @click="chosen = s.id"
                            class="w-full flex items-center gap-3 px-3.5 py-3 rounded-xl border text-left transition-all"
                            :class="chosen === s.id ? 'border-brand-500 bg-brand-50 ring-4 ring-brand-500/10' : 'border-slate-200 hover:border-slate-300 hover:bg-slate-50'">
                        <span class="w-9 h-9 rounded-full bg-violet-50 text-violet-600 flex items-center justify-center text-[11px] font-bold shrink-0"
                              x-text="s.initials"></span>
                        <div class="min-w-0 flex-1">
                            <p class="text-[13px] font-bold text-slate-900 truncate" x-text="s.name"></p>
                            <p class="text-[11px] text-slate-500 truncate" x-text="s.area + ' · ' + s.success + '% success'"></p>
                        </div>
                    </button>
                </li>
            </template>
        </ul>

        <x-slot:footer>
            <x-button variant="outline" @click="assignModal = false">Cancel</x-button>
            <x-button variant="primary" icon="check" ::disabled="!chosen" @click="assign()">Confirm change</x-button>
        </x-slot:footer>
    </x-modal>
</div>
@endsection

@push('scripts')
<script>
document.addEventListener('alpine:init', () => {
    Alpine.data('sellerNegotiations', () => ({
        loading: true,
        tab: 'all',
        assignModal: false,
        chosen: null,
        pending: null,

        init() { setTimeout(() => { this.loading = false; }, 550); },

        rows: [
            { id: 1, pid: 'PRC-2291', property: '3BHK Sea-View Apartment', buyer: 'Rohan Mehta', status: 'active', listed: 56, current: 53.8, rounds: 4, open: true,
              specialist: 'Vikram Rao', specialistInitials: 'VR',
              image: 'https://images.unsplash.com/photo-1545324418-cc1a3fa10c00?auto=format&fit=crop&w=200&q=70',
              timeline: [
                { by: 'Rohan Mehta', amount: 48,   at: '09:08 AM', note: 'Opening offer based on recent resales.' },
                { by: 'You',         amount: 55.5, at: '09:21 AM', note: 'Countered — renovated kitchen, two parking slots.' },
                { by: 'Rohan Mehta', amount: 52,   at: '10:36 AM', note: 'Loan pre-approved, 45-day close.' },
                { by: 'You',         amount: 54,   at: '10:52 AM', note: 'Flexible on timeline, firm near market value.' },
                { by: 'Rohan Mehta', amount: 53,   at: '11:15 AM', note: 'Ready to sign this week.' },
                { by: 'You',         amount: 53.8, at: '11:32 AM', note: 'Split the difference — final stretch.' },
              ] },

            { id: 2, pid: 'PRC-4417', property: '2BHK Garden Residency', buyer: 'Arun Prakash', status: 'active', listed: 48, current: 45.5, rounds: 1, open: false,
              specialist: 'Neha Kulkarni', specialistInitials: 'NK',
              image: 'https://images.unsplash.com/photo-1502672260266-1c1ef2d93688?auto=format&fit=crop&w=200&q=70',
              timeline: [
                { by: 'Arun Prakash', amount: 45.5, at: 'Today 08:12 AM', note: 'Initial offer, financing in process.' },
              ] },

            { id: 3, pid: 'PRC-6620', property: '4BHK Sky Villa', buyer: 'Karan Shah', status: 'active', listed: 92, current: 86, rounds: 1, open: false,
              specialist: 'Priya Nair', specialistInitials: 'PN',
              image: 'https://images.unsplash.com/photo-1560448204-e02f11c3d0e2?auto=format&fit=crop&w=200&q=70',
              timeline: [
                { by: 'Karan Shah', amount: 86, at: 'Yesterday', note: 'Offer with 60-day closing window.' },
              ] },

            { id: 4, pid: 'PRC-8823', property: '3BHK Lakefront Home', buyer: 'Rohan Mehta', status: 'closed', listed: 50, current: 47.5, rounds: 3, open: false,
              specialist: 'Vikram Rao', specialistInitials: 'VR',
              image: 'https://images.unsplash.com/photo-1600566753190-17f0baa2a6c3?auto=format&fit=crop&w=200&q=70',
              timeline: [
                { by: 'Rohan Mehta', amount: 45,   at: 'Mon 10:00 AM', note: 'Opening offer.' },
                { by: 'You',         amount: 49,   at: 'Mon 02:30 PM', note: 'Countered near listed price.' },
                { by: 'Rohan Mehta', amount: 47.5, at: 'Tue 11:15 AM', note: 'Met in the middle.' },
                { by: 'You',         amount: 47.5, at: 'Tue 04:40 PM', note: 'Accepted — agreement generated.' },
              ] },

            { id: 5, pid: 'PRC-1180', property: '2BHK Metro Corner', buyer: 'Nisha Rane', status: 'lost', listed: 41, current: 34, rounds: 2, open: false,
              specialist: 'Sameer Gupta', specialistInitials: 'SG',
              image: 'https://images.unsplash.com/photo-1556909212-d5b604d0c90d?auto=format&fit=crop&w=200&q=70',
              timeline: [
                { by: 'Nisha Rane', amount: 34, at: 'Last week', note: 'Opening offer, 17% under listed.' },
                { by: 'You',        amount: null, at: 'Last week', note: 'Rejected — gap too wide to bridge.' },
              ] },
        ],

        specialists: [
            { id: 'sp1', name: 'Vikram Rao', initials: 'VR', area: 'Bandra West', success: 91 },
            { id: 'sp8', name: 'Priya Nair', initials: 'PN', area: 'Whitefield',  success: 96 },
            { id: 'sp3', name: 'Farhan Ali', initials: 'FA', area: 'Andheri West', success: 94 },
        ],

        get filtered() {
            if (this.tab === 'all') return this.rows;
            return this.rows.filter(r => r.status === this.tab);
        },

        assignFor(n) { this.pending = n; this.chosen = null; this.assignModal = true; },

        assign() {
            const s = this.specialists.find(x => x.id === this.chosen);
            if (this.pending) {
                this.pending.specialist = s.name;
                this.pending.specialistInitials = s.initials;
            }
            this.assignModal = false;
            this.toast('success', 'Specialist changed', `${s.name} now mediates this negotiation.`);
        },

        money(v) {
            if (v === null || v === undefined) return '—';
            const n = Number(v);
            return '₹' + (Number.isInteger(n) ? n : n.toFixed(2).replace(/0+$/, '').replace(/\.$/, '')) + 'L';
        },

        dealLabel(s) { return { active: 'Active', closed: 'Closed', lost: 'Lost' }[s] || s; },
        dealChip(s) {
            return {
                active: 'bg-brand-50 text-brand-700 ring-brand-200',
                closed: 'bg-emerald-50 text-emerald-700 ring-emerald-200',
                lost:   'bg-rose-50 text-rose-700 ring-rose-200',
            }[s] || 'bg-slate-100 text-slate-500 ring-slate-200';
        },
    }));
});
</script>
@endpush
