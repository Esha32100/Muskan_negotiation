{{--
    Buyer — negotiation history and deal-status tracking.
    Row click opens a slide-over with that negotiation's full offer timeline.
--}}
@extends('layouts.dashboard')

@section('title', 'My negotiations · PropCid')
@section('role', 'buyer')

@section('content')
<div x-data="buyerNegotiations()" class="px-4 sm:px-6 lg:px-8 py-6 max-w-[1600px] mx-auto">

    <x-page-header title="My negotiations"
                   subtitle="Every offer you have sent, with its current status and full exchange history."
                   :crumbs="[['Buyer', route('buyer.dashboard')], ['Negotiations', null]]">
        <x-slot:actions>
            <x-button variant="outline" size="md" icon="arrow-down-tray"
                      @click="toast('info', 'Export queued', 'Wire this to your CSV endpoint.')">
                Export
            </x-button>
        </x-slot:actions>
    </x-page-header>

    {{-- ══════════════ Status summary ══════════════ --}}
    <div class="grid grid-cols-2 lg:grid-cols-4 gap-3 mb-5">
        <x-stat-card label="Pending" value="4" icon="clock" tone="amber" hint="awaiting seller" />
        <x-stat-card label="Accepted" value="2" icon="check-circle" tone="green" hint="ready to close" />
        <x-stat-card label="Rejected" value="1" icon="x-circle" tone="red" hint="can re-offer" />
        <x-stat-card label="Expired" value="1" icon="no-symbol" tone="slate" hint="window closed" />
    </div>

    {{-- ══════════════ Filters ══════════════ --}}
    <div class="flex flex-wrap items-center gap-3 mb-4">
        <x-tabs model="tab" variant="underline" class="flex-1 min-w-0"
                :items="[['all','All',8],['pending','Pending',4],['counter','Negotiating',0],['accepted','Accepted',2],['rejected','Rejected',1],['expired','Expired',1]]" />

        <div class="relative w-full sm:w-64 shrink-0">
            <x-icon name="magnifying-glass" class="absolute left-3 top-1/2 -translate-y-1/2 w-4 h-4 text-slate-400 pointer-events-none" />
            <input type="text" x-model="q" placeholder="Search property or ID…"
                   class="w-full h-10 pl-9 pr-3 rounded-xl bg-white border border-slate-200 shadow-sm text-[13px]
                          placeholder:text-slate-400 transition
                          focus:outline-none focus:ring-4 focus:ring-brand-500/10 focus:border-brand-500">
        </div>
    </div>

    {{-- ══════════════ Table ══════════════ --}}
    <template x-if="loading"><x-skeleton type="table" :rows="6" /></template>

    <template x-if="!loading">
        <div>
            <x-data-table :columns="['Property', 'Status', 'My offer', 'Latest', 'Rounds', 'Updated', '']">
                <template x-for="n in filtered" :key="n.id">
                    <tr class="hover:bg-slate-50/70 transition-colors cursor-pointer" @click="open(n)">
                        <td class="px-4 sm:px-5 py-3.5">
                            <div class="flex items-center gap-3 min-w-0">
                                <div class="w-10 h-10 rounded-xl overflow-hidden bg-slate-100 shrink-0">
                                    <img :src="n.image" alt="" loading="lazy" onerror="this.remove()" class="w-full h-full object-cover">
                                </div>
                                <div class="min-w-0">
                                    <p class="text-[13px] font-semibold text-slate-900 truncate" x-text="n.title"></p>
                                    <p class="text-[11px] text-slate-400 truncate" x-text="n.id + ' · ' + n.location"></p>
                                </div>
                            </div>
                        </td>

                        <td class="px-4 sm:px-5 py-3.5">
                            <span class="inline-flex items-center h-6 px-2.5 rounded-full text-[10.5px] font-bold ring-1 ring-inset"
                                  :class="dealChip(n.status)" x-text="dealLabel(n.status)"></span>
                        </td>

                        <td class="px-4 sm:px-5 py-3.5 text-[13px] font-semibold text-slate-700 tabular-nums" x-text="money(n.myOffer)"></td>

                        <td class="px-4 sm:px-5 py-3.5">
                            <span class="text-[13px] font-bold text-slate-900 tabular-nums" x-text="money(n.current)"></span>
                            <span class="block text-[10.5px] text-slate-400" x-text="'listed ' + money(n.listed)"></span>
                        </td>

                        <td class="px-4 sm:px-5 py-3.5 text-[12.5px] text-slate-500 tabular-nums" x-text="n.rounds"></td>
                        <td class="px-4 sm:px-5 py-3.5 text-[12px] text-slate-400 whitespace-nowrap" x-text="n.updated"></td>

                        <td class="px-4 sm:px-5 py-3.5 text-right">
                            <span class="inline-flex items-center gap-1 text-[12px] font-semibold text-brand-600">
                                Timeline
                                <x-icon name="chevron-right" class="w-3 h-3" stroke="2.5" />
                            </span>
                        </td>
                    </tr>
                </template>
            </x-data-table>

            <div x-show="!filtered.length" x-cloak class="mt-3">
                <x-empty-state icon="inbox" title="No negotiations found"
                               message-expr="q ? `Nothing matches “${q}”.` : 'No negotiations with this status yet.'">
                    <x-slot:actions>
                        <x-button variant="outline" size="sm" icon="arrow-path" @click="tab = 'all'; q = ''">Clear filters</x-button>
                        <x-button variant="primary" size="sm" icon="home-modern" as="a" href="{{ route('property.show') }}">Browse properties</x-button>
                    </x-slot:actions>
                </x-empty-state>
            </div>
        </div>
    </template>

    {{-- ══════════════ Slide-over: offer timeline ══════════════ --}}
    <div x-show="panel" x-cloak class="fixed inset-0 z-[60]" @keydown.escape.window="panel = false">
        <div x-show="panel" x-transition.opacity @click="panel = false" class="absolute inset-0 bg-slate-900/40 backdrop-blur-sm"></div>

        <div x-show="panel"
             x-transition:enter="transition ease-out duration-250"
             x-transition:enter-start="translate-x-full" x-transition:enter-end="translate-x-0"
             x-transition:leave="transition ease-in duration-200"
             x-transition:leave-start="translate-x-0" x-transition:leave-end="translate-x-full"
             class="absolute inset-y-0 right-0 w-[min(30rem,94vw)] bg-white shadow-2xl flex flex-col">

            <template x-if="active">
                <div class="flex flex-col h-full min-h-0">
                    {{-- Header --}}
                    <header class="shrink-0 flex items-start gap-3 px-5 py-4 border-b border-slate-100">
                        <div class="w-12 h-12 rounded-xl overflow-hidden bg-slate-100 shrink-0">
                            <img :src="active.image" alt="" onerror="this.remove()" class="w-full h-full object-cover">
                        </div>
                        <div class="min-w-0 flex-1">
                            <p class="text-[14px] font-bold text-slate-900 truncate" x-text="active.title"></p>
                            <p class="text-[11.5px] text-slate-400 truncate" x-text="active.id + ' · ' + active.location"></p>
                            <span class="inline-flex items-center h-5 px-2 mt-1.5 rounded-full text-[10px] font-bold ring-1 ring-inset"
                                  :class="dealChip(active.status)" x-text="dealLabel(active.status)"></span>
                        </div>
                        <button type="button" @click="panel = false"
                                class="w-8 h-8 rounded-lg text-slate-400 hover:bg-slate-100 hover:text-slate-700 flex items-center justify-center transition">
                            <x-icon name="x-mark" class="w-4 h-4" />
                        </button>
                    </header>

                    {{-- Summary --}}
                    <div class="shrink-0 grid grid-cols-3 gap-2 px-5 py-4 border-b border-slate-100">
                        <div class="rounded-xl bg-slate-50 ring-1 ring-slate-100 px-3 py-2.5 text-center">
                            <p class="text-[9.5px] uppercase tracking-wide text-slate-400 font-bold">Listed</p>
                            <p class="text-[13px] font-extrabold text-slate-900 mt-0.5" x-text="money(active.listed)"></p>
                        </div>
                        <div class="rounded-xl bg-brand-50 ring-1 ring-brand-100 px-3 py-2.5 text-center">
                            <p class="text-[9.5px] uppercase tracking-wide text-brand-400 font-bold">Latest</p>
                            <p class="text-[13px] font-extrabold text-brand-700 mt-0.5" x-text="money(active.current)"></p>
                        </div>
                        <div class="rounded-xl bg-slate-50 ring-1 ring-slate-100 px-3 py-2.5 text-center">
                            <p class="text-[9.5px] uppercase tracking-wide text-slate-400 font-bold">Rounds</p>
                            <p class="text-[13px] font-extrabold text-slate-900 mt-0.5" x-text="active.rounds"></p>
                        </div>
                    </div>

                    {{-- Timeline --}}
                    <div class="flex-1 min-h-0 overflow-y-auto chat-scroll px-5 py-5">
                        <h3 class="text-[12px] font-bold text-slate-900 mb-4">Offer timeline</h3>

                        <ol>
                            <template x-for="(e, i) in active.timeline" :key="i">
                                <li class="relative pl-7 pb-5 last:pb-0">
                                    <span class="absolute left-[9px] top-5 bottom-0 w-px bg-slate-200"
                                          x-show="i < active.timeline.length - 1"></span>

                                    <span class="absolute left-0 top-1 w-[19px] h-[19px] rounded-full flex items-center justify-center ring-4 ring-white"
                                          :class="eventChip(e.type)">
                                        <svg class="w-2.5 h-2.5" fill="none" viewBox="0 0 24 24" stroke-width="3" stroke="currentColor">
                                            <path stroke-linecap="round" stroke-linejoin="round" :d="eventIcon(e.type)" />
                                        </svg>
                                    </span>

                                    <div class="rounded-xl bg-slate-50 ring-1 ring-slate-100 px-3 py-2.5">
                                        <div class="flex items-center justify-between gap-2">
                                            <p class="text-[12px] font-semibold text-slate-800" x-text="e.by"></p>
                                            <p class="text-[10.5px] text-slate-400 tabular-nums" x-text="e.at"></p>
                                        </div>
                                        <p class="text-[13px] font-extrabold text-slate-900 mt-1" x-show="e.amount" x-text="money(e.amount)"></p>
                                        <p class="text-[11.5px] text-slate-500 mt-1 leading-snug" x-text="e.note"></p>
                                    </div>
                                </li>
                            </template>
                        </ol>
                    </div>

                    {{-- Footer --}}
                    <footer class="shrink-0 flex items-center gap-2 px-5 py-4 border-t border-slate-100 bg-slate-50/60">
                        <x-button variant="outline" size="md" class="flex-1" @click="panel = false">Close</x-button>
                        <x-button variant="primary" size="md" icon="chat-bubble" class="flex-1" as="a" href="{{ route('negotiation.room') }}">
                            Open room
                        </x-button>
                    </footer>
                </div>
            </template>
        </div>
    </div>
</div>
@endsection

@push('scripts')
<script>
document.addEventListener('alpine:init', () => {
    Alpine.data('buyerNegotiations', () => ({
        loading: true,
        tab: 'all',
        q: '',
        panel: false,
        active: null,

        init() { setTimeout(() => { this.loading = false; }, 550); },

        rows: [
            { id: 'PRC-2291', title: '3BHK Sea-View Apartment', location: 'Bandra West, Mumbai',   status: 'pending',  listed: 56, myOffer: 53,   current: 53.8, rounds: 4, updated: '2 min ago',  image: 'https://images.unsplash.com/photo-1545324418-cc1a3fa10c00?auto=format&fit=crop&w=200&q=70',
              timeline: [
                { type: 'offer',    by: 'You',          amount: 48,   at: '09:08 AM', note: 'Opening offer based on 3 recent resales in the tower.' },
                { type: 'rejected', by: 'Anita Sharma', amount: null, at: '09:19 AM', note: 'Rejected — well below expectation.' },
                { type: 'counter',  by: 'Anita Sharma', amount: 55.5, at: '09:21 AM', note: 'Renovated kitchen and two covered parking slots.' },
                { type: 'offer',    by: 'You',          amount: 52,   at: '10:36 AM', note: 'Loan pre-approved, 45-day close possible.' },
                { type: 'counter',  by: 'Anita Sharma', amount: 54,   at: '10:52 AM', note: 'Flexible on timeline, firm around market value.' },
                { type: 'offer',    by: 'You',          amount: 53,   at: '11:15 AM', note: 'Slightly under fair value, ready to sign this week.' },
                { type: 'counter',  by: 'Anita Sharma', amount: 53.8, at: '11:32 AM', note: 'Final stretch — split the difference and we are done.' },
              ] },

            { id: 'PRC-4417', title: '2BHK Garden Residency', location: 'Koregaon Park, Pune', status: 'pending', listed: 48, myOffer: 45.5, current: 45.5, rounds: 1, updated: '3 hr ago', image: 'https://images.unsplash.com/photo-1502672260266-1c1ef2d93688?auto=format&fit=crop&w=200&q=70',
              timeline: [
                { type: 'offer',  by: 'You', amount: 45.5, at: '08:12 AM', note: 'Initial offer — 5% under listed, cash purchase.' },
                { type: 'system', by: 'PropCid', amount: null, at: '08:13 AM', note: 'Offer delivered. Seller has 24 hours to respond.' },
              ] },

            { id: 'PRC-6620', title: '4BHK Sky Villa', location: 'Whitefield, Bengaluru', status: 'pending', listed: 92, myOffer: 86, current: 86, rounds: 1, updated: '1 day ago', image: 'https://images.unsplash.com/photo-1560448204-e02f11c3d0e2?auto=format&fit=crop&w=200&q=70',
              timeline: [
                { type: 'offer',  by: 'You', amount: 86, at: 'Yesterday', note: 'Offer submitted with 60-day closing window.' },
                { type: 'system', by: 'PropCid', amount: null, at: 'Yesterday', note: 'Specialist Priya Nair assigned as mediator.' },
              ] },

            { id: 'PRC-8823', title: '3BHK Lakefront Home', location: 'Gachibowli, Hyderabad', status: 'accepted', listed: 50, myOffer: 47.5, current: 47.5, rounds: 3, updated: '2 days ago', image: 'https://images.unsplash.com/photo-1600566753190-17f0baa2a6c3?auto=format&fit=crop&w=200&q=70',
              timeline: [
                { type: 'offer',    by: 'You',          amount: 45,   at: 'Mon 10:00 AM', note: 'Opening offer.' },
                { type: 'counter',  by: 'Seller',       amount: 49,   at: 'Mon 02:30 PM', note: 'Countered near listed price.' },
                { type: 'offer',    by: 'You',          amount: 47.5, at: 'Tue 11:15 AM', note: 'Met in the middle.' },
                { type: 'accepted', by: 'Seller',       amount: 47.5, at: 'Tue 04:40 PM', note: 'Accepted — agreement generated.' },
              ] },

            { id: 'PRC-1180', title: '2BHK Metro Corner', location: 'Noida, Delhi NCR', status: 'rejected', listed: 41, myOffer: 34, current: 34, rounds: 2, updated: '5 days ago', image: 'https://images.unsplash.com/photo-1556909212-d5b604d0c90d?auto=format&fit=crop&w=200&q=70',
              timeline: [
                { type: 'offer',    by: 'You',    amount: 34, at: 'Last week', note: 'Aggressive opening offer.' },
                { type: 'rejected', by: 'Seller', amount: null, at: 'Last week', note: 'Rejected — more than 15% under listed.' },
              ] },

            { id: 'PRC-5502', title: '1BHK Studio Loft', location: 'Andheri West, Mumbai', status: 'expired', listed: 33, myOffer: 30, current: 30, rounds: 1, updated: '2 weeks ago', image: 'https://images.unsplash.com/photo-1502672260266-1c1ef2d93688?auto=format&fit=crop&w=200&q=70',
              timeline: [
                { type: 'offer',   by: 'You',     amount: 30, at: '2 weeks ago', note: 'Offer submitted.' },
                { type: 'expired', by: 'PropCid', amount: null, at: '2 weeks ago', note: 'Seller did not respond within 48 hours.' },
              ] },

            { id: 'PRC-7714', title: '3BHK Corner Unit', location: 'Baner, Pune', status: 'accepted', listed: 58, myOffer: 55, current: 55, rounds: 2, updated: '1 month ago', image: 'https://images.unsplash.com/photo-1616594039964-ae9021a400a0?auto=format&fit=crop&w=200&q=70',
              timeline: [
                { type: 'offer',    by: 'You',    amount: 55, at: 'Last month', note: 'Offer submitted after site visit.' },
                { type: 'accepted', by: 'Seller', amount: 55, at: 'Last month', note: 'Accepted without a counter.' },
              ] },

            { id: 'PRC-3390', title: '2BHK Skyline View', location: 'Gurugram, Delhi NCR', status: 'pending', listed: 52, myOffer: 49, current: 49, rounds: 1, updated: '6 hr ago', image: 'https://images.unsplash.com/photo-1560448204-e02f11c3d0e2?auto=format&fit=crop&w=200&q=70',
              timeline: [
                { type: 'offer', by: 'You', amount: 49, at: 'Today', note: 'Offer submitted with loan pre-approval attached.' },
              ] },
        ],

        get filtered() {
            const q = this.q.trim().toLowerCase();
            return this.rows.filter(r => {
                if (this.tab !== 'all' && r.status !== this.tab) return false;
                if (!q) return true;
                return (r.title + ' ' + r.id + ' ' + r.location).toLowerCase().includes(q);
            });
        },

        open(n) { this.active = n; this.panel = true; },

        money(v) {
            if (v === null || v === undefined) return '—';
            const n = Number(v);
            return '₹' + (Number.isInteger(n) ? n : n.toFixed(2).replace(/0+$/, '').replace(/\.$/, '')) + 'L';
        },

        dealLabel(s) { return { pending: 'Pending', counter: 'Negotiating', accepted: 'Accepted', rejected: 'Rejected', expired: 'Expired' }[s] || s; },
        dealChip(s) {
            return {
                pending:  'bg-amber-50 text-amber-700 ring-amber-200',
                counter:  'bg-brand-50 text-brand-700 ring-brand-200',
                accepted: 'bg-emerald-50 text-emerald-700 ring-emerald-200',
                rejected: 'bg-rose-50 text-rose-700 ring-rose-200',
                expired:  'bg-slate-100 text-slate-500 ring-slate-200',
            }[s] || 'bg-slate-100 text-slate-500 ring-slate-200';
        },

        eventChip(t) {
            return {
                offer:    'bg-brand-100 text-brand-600',
                counter:  'bg-slate-200 text-slate-600',
                accepted: 'bg-emerald-500 text-white',
                rejected: 'bg-rose-500 text-white',
                expired:  'bg-slate-300 text-white',
                system:   'bg-slate-200 text-slate-500',
            }[t] || 'bg-slate-200 text-slate-500';
        },

        eventIcon(t) {
            return {
                offer:    'm4.5 15.75 7.5-7.5 7.5 7.5',
                counter:  'm19.5 8.25-7.5 7.5-7.5-7.5',
                accepted: 'm4.5 12.75 6 6 9-13.5',
                rejected: 'M6 18 18 6M6 6l12 12',
                expired:  'M12 6v6h4.5',
                system:   'M12 6v6h4.5',
            }[t] || 'M12 6v6h4.5';
        },
    }));
});
</script>
@endpush
