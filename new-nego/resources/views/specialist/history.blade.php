{{--
    Specialist — completed negotiation record and earnings.
--}}
@extends('layouts.dashboard')

@section('title', 'Completed negotiations · PropCid')
@section('role', 'specialist')

@section('content')
<div x-data="specialistHistory()" class="px-4 sm:px-6 lg:px-8 py-6 max-w-[1600px] mx-auto">

    <x-page-header title="Completed negotiations"
                   subtitle="Your closed deals, outcomes and fees earned."
                   :crumbs="[['Specialist', route('specialist.dashboard')], ['Completed', null]]">
        <x-slot:actions>
            <x-button variant="outline" size="md" icon="arrow-down-tray"
                      @click="toast('info', 'Export queued', 'Wire this to your statement endpoint.')">
                Export statement
            </x-button>
        </x-slot:actions>
    </x-page-header>

    <div class="grid grid-cols-2 lg:grid-cols-4 gap-3 mb-5">
        <x-stat-card label="Deals closed" value="212" delta="+6" trend="up" hint="all time" icon="trophy" tone="violet" :spark="[190,195,199,203,206,209,212]" />
        <x-stat-card label="Success rate" value="91%" delta="+2%" trend="up" hint="closed vs assigned" icon="check-circle" tone="green" :spark="[86,88,89,90,90,91,91]" />
        <x-stat-card label="Value negotiated" value="₹94.6Cr" delta="+₹3.2Cr" trend="up" hint="lifetime" icon="banknotes" tone="brand" :spark="[80,83,85,88,90,92,94.6]" />
        <x-stat-card label="Fees earned" value="₹18.4L" delta="+₹62k" trend="up" hint="this quarter" icon="credit-card" tone="amber" :spark="[14,15,15.6,16.4,17,17.8,18.4]" />
    </div>

    {{-- Filters --}}
    <div class="flex flex-wrap items-center gap-3 mb-4">
        <x-tabs model="tab" variant="underline" class="flex-1 min-w-0"
                :items="[['all','All',6],['closed','Closed',4],['withdrawn','Withdrawn',2]]" />

        <div class="relative w-full sm:w-64 shrink-0">
            <x-icon name="magnifying-glass" class="absolute left-3 top-1/2 -translate-y-1/2 w-4 h-4 text-slate-400 pointer-events-none" />
            <input type="text" x-model="q" placeholder="Search property or party…"
                   class="w-full h-10 pl-9 pr-3 rounded-xl bg-white border border-slate-200 shadow-sm text-[13px]
                          placeholder:text-slate-400 transition
                          focus:outline-none focus:ring-4 focus:ring-brand-500/10 focus:border-brand-500">
        </div>
    </div>

    <template x-if="loading"><x-skeleton type="table" :rows="6" /></template>

    <template x-if="!loading">
        <div>
            <x-data-table :columns="['Deal', 'Parties', 'Opening → final', 'Rounds', 'Outcome', 'Fee', 'Closed']">
                <template x-for="r in filtered" :key="r.id">
                    <tr class="hover:bg-slate-50/70 transition-colors">
                        <td class="px-4 sm:px-5 py-3.5">
                            <p class="text-[13px] font-semibold text-slate-900 truncate" x-text="r.property"></p>
                            <p class="text-[11px] text-slate-400" x-text="r.pid + ' · ' + r.location"></p>
                        </td>

                        <td class="px-4 sm:px-5 py-3.5">
                            <div class="flex -space-x-2">
                                <span class="w-7 h-7 rounded-full bg-brand-50 text-brand-600 ring-2 ring-white flex items-center justify-center text-[9px] font-bold"
                                      x-text="r.buyerInitials" :title="r.buyer"></span>
                                <span class="w-7 h-7 rounded-full bg-emerald-50 text-emerald-600 ring-2 ring-white flex items-center justify-center text-[9px] font-bold"
                                      x-text="r.sellerInitials" :title="r.seller"></span>
                            </div>
                        </td>

                        <td class="px-4 sm:px-5 py-3.5">
                            <div class="flex items-center gap-1.5">
                                <span class="text-[12px] text-slate-400 tabular-nums line-through" x-text="money(r.opening)"></span>
                                <x-icon name="chevron-right" class="w-3 h-3 text-slate-300" stroke="2.5" />
                                <span class="text-[13px] font-bold text-slate-900 tabular-nums" x-text="money(r.final)"></span>
                            </div>
                            <p class="text-[10.5px] mt-0.5"
                               :class="r.outcome === 'closed' ? 'text-emerald-600 font-semibold' : 'text-slate-400'"
                               x-text="r.outcome === 'closed' ? 'moved ' + money(Math.abs(r.final - r.opening)) : 'no agreement'"></p>
                        </td>

                        <td class="px-4 sm:px-5 py-3.5 text-[12.5px] text-slate-500 tabular-nums" x-text="r.rounds"></td>

                        <td class="px-4 sm:px-5 py-3.5">
                            <span class="inline-flex items-center h-6 px-2.5 rounded-full text-[10.5px] font-bold ring-1 ring-inset"
                                  :class="r.outcome === 'closed' ? 'bg-emerald-50 text-emerald-700 ring-emerald-200' : 'bg-slate-100 text-slate-500 ring-slate-200'"
                                  x-text="r.outcome === 'closed' ? 'Closed' : 'Withdrawn'"></span>
                        </td>

                        <td class="px-4 sm:px-5 py-3.5 text-[13px] font-bold tabular-nums"
                            :class="r.fee > 0 ? 'text-slate-900' : 'text-slate-300'"
                            x-text="r.fee > 0 ? '₹' + r.fee.toLocaleString('en-IN') : '—'"></td>

                        <td class="px-4 sm:px-5 py-3.5 text-[12px] text-slate-400 whitespace-nowrap" x-text="r.closedAt"></td>
                    </tr>
                </template>
            </x-data-table>

            <div x-show="!filtered.length" x-cloak class="mt-3">
                <x-empty-state icon="trophy" title="No completed deals here"
                               message-expr="q ? `Nothing matches “${q}”.` : 'Deals appear here once you mark them complete.'">
                    <x-slot:actions>
                        <x-button variant="outline" size="sm" icon="arrow-path" @click="tab = 'all'; q = ''">Clear filters</x-button>
                        <x-button variant="primary" size="sm" icon="briefcase" as="a" href="{{ route('specialist.assignments') }}">
                            Active assignments
                        </x-button>
                    </x-slot:actions>
                </x-empty-state>
            </div>
        </div>
    </template>

    {{-- Reviews --}}
    <section class="mt-8">
        <h2 class="text-[16px] font-bold text-slate-900 mb-1">Recent client feedback</h2>
        <p class="text-[12px] text-slate-500 mb-4">What buyers and sellers said after closing</p>

        <div class="grid md:grid-cols-3 gap-3">
            <template x-for="(r, i) in reviews" :key="i">
                <article class="rounded-2xl bg-white ring-1 ring-slate-900/5 shadow-sm p-4 animate-rise"
                         :style="`animation-delay:${i * 60}ms`">
                    <x-star-rating value-expr="r.rating" size="sm" class="mb-3" />
                    <p class="text-[12.5px] text-slate-600 leading-relaxed" x-text="'“' + r.text + '”'"></p>
                    <div class="flex items-center gap-2.5 mt-4 pt-3 border-t border-slate-100">
                        <span class="w-8 h-8 rounded-full bg-slate-100 text-slate-600 flex items-center justify-center text-[10px] font-bold"
                              x-text="r.initials"></span>
                        <div class="min-w-0">
                            <p class="text-[12px] font-semibold text-slate-800 truncate" x-text="r.name"></p>
                            <p class="text-[10.5px] text-slate-400 truncate" x-text="r.role + ' · ' + r.deal"></p>
                        </div>
                    </div>
                </article>
            </template>
        </div>
    </section>
</div>
@endsection

@push('scripts')
<script>
document.addEventListener('alpine:init', () => {
    Alpine.data('specialistHistory', () => ({
        loading: true,
        tab: 'all',
        q: '',

        init() { setTimeout(() => { this.loading = false; }, 550); },

        rows: [
            { id: 1, pid: 'PRC-8823', property: '3BHK Lakefront Home',  location: 'Gachibowli, Hyderabad', buyer: 'Rohan Mehta',  buyerInitials: 'RM', seller: 'Anita Sharma', sellerInitials: 'AS', opening: 45, final: 47.5, rounds: 3, outcome: 'closed',    fee: 47500, closedAt: '12 Aug 2026' },
            { id: 2, pid: 'PRC-7714', property: '3BHK Corner Unit',     location: 'Baner, Pune',           buyer: 'Sneha Kapoor', buyerInitials: 'SK', seller: 'Meera Joshi',  sellerInitials: 'MJ', opening: 52, final: 55,   rounds: 2, outcome: 'closed',    fee: 55000, closedAt: '28 Jul 2026' },
            { id: 3, pid: 'PRC-5540', property: '2BHK Park Residency',  location: 'Indiranagar, Bengaluru', buyer: 'Arun Prakash', buyerInitials: 'AP', seller: 'Karan Shah',   sellerInitials: 'KS', opening: 38, final: 40.5, rounds: 4, outcome: 'closed',    fee: 40500, closedAt: '19 Jul 2026' },
            { id: 4, pid: 'PRC-4102', property: '4BHK Garden Villa',    location: 'Whitefield, Bengaluru',  buyer: 'Divya Menon',  buyerInitials: 'DM', seller: 'Nisha Rane',   sellerInitials: 'NR', opening: 78, final: 84,   rounds: 5, outcome: 'closed',    fee: 84000, closedAt: '02 Jul 2026' },
            { id: 5, pid: 'PRC-3311', property: '1BHK Studio Loft',     location: 'Andheri West, Mumbai',   buyer: 'Imran Shaikh', buyerInitials: 'IS', seller: 'Sameer Gupta', sellerInitials: 'SG', opening: 28, final: 28,   rounds: 2, outcome: 'withdrawn', fee: 0,     closedAt: '21 Jun 2026' },
            { id: 6, pid: 'PRC-2900', property: '3BHK Hilltop Terrace', location: 'Baner, Pune',            buyer: 'Kavya Reddy',  buyerInitials: 'KR', seller: 'Priya Nair',   sellerInitials: 'PN', opening: 58, final: 58,   rounds: 1, outcome: 'withdrawn', fee: 0,     closedAt: '09 Jun 2026' },
        ],

        reviews: [
            { rating: 5,   initials: 'RM', name: 'Rohan Mehta',  role: 'Buyer',  deal: 'PRC-8823', text: 'Vikram kept both sides talking when the gap looked impossible. Closed ₹2.5L under listed.' },
            { rating: 5,   initials: 'MJ', name: 'Meera Joshi',  role: 'Seller', deal: 'PRC-7714', text: 'Straight-talking and quick to respond. Never felt like he was working only for the buyer.' },
            { rating: 4.5, initials: 'AP', name: 'Arun Prakash', role: 'Buyer',  deal: 'PRC-5540', text: 'The market comparables he shared made the final counter feel obvious to both of us.' },
        ],

        get filtered() {
            const q = this.q.trim().toLowerCase();
            return this.rows.filter(r => {
                if (this.tab !== 'all' && r.outcome !== this.tab) return false;
                if (!q) return true;
                return (r.property + ' ' + r.pid + ' ' + r.buyer + ' ' + r.seller + ' ' + r.location).toLowerCase().includes(q);
            });
        },

        money(v) {
            if (v === null || v === undefined) return '—';
            const n = Number(v);
            return '₹' + (Number.isInteger(n) ? n : n.toFixed(2).replace(/0+$/, '').replace(/\.$/, '')) + 'L';
        },
    }));
});
</script>
@endpush
