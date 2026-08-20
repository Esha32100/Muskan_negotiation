{{--
    Seller dashboard — listing performance, incoming offers and quick responses.
--}}
@extends('layouts.dashboard')

@section('title', 'Seller dashboard · PropCid')
@section('role', 'seller')

@section('content')
<div x-data="sellerDashboard()" class="px-4 sm:px-6 lg:px-8 py-6 max-w-[1600px] mx-auto">

    <x-page-header title="Good morning, Anita"
                   subtitle="2 offers need a response today. Your Bandra listing is drawing the strongest interest.">
        <x-slot:actions>
            <x-button variant="outline" size="md" icon="arrow-down-tray" class="hidden sm:inline-flex"
                      @click="toast('info', 'Export queued', 'Wire this to your reporting endpoint.')">
                Export
            </x-button>
            <x-button variant="primary" size="md" icon="plus-circle"
                      @click="toast('info', 'New listing', 'Point this at your listing form.')">
                Add listing
            </x-button>
        </x-slot:actions>
    </x-page-header>

    {{-- ══════════════ KPIs ══════════════ --}}
    <template x-if="loading"><x-skeleton type="stats" /></template>

    <template x-if="!loading">
        <div class="grid grid-cols-2 lg:grid-cols-4 gap-3">
            <x-stat-card label="Active listings" value="3" delta="+1" trend="up" hint="1 added this month"
                         icon="home-modern" tone="green" :spark="[1,1,2,2,2,3,3]" />
            <x-stat-card label="Offers received" value="6" delta="+4" trend="up" hint="2 need a response"
                         icon="banknotes" tone="brand" :spark="[0,1,1,3,2,5,6]" />
            <x-stat-card label="Avg. offer vs listed" value="95.8%" delta="+1.4%" trend="up" hint="stronger than last month"
                         icon="chart-bar" tone="violet" :spark="[92,93,94,93,95,95.4,95.8]" />
            <x-stat-card label="Deals closed" value="1" delta="+1" trend="up" hint="₹47.5L this quarter"
                         icon="check-circle" tone="slate" :spark="[0,0,0,0,1,1,1]" />
        </div>
    </template>

    {{-- ══════════════ Needs response ══════════════ --}}
    <section class="mt-4 rounded-2xl bg-gradient-to-br from-amber-50 to-white ring-1 ring-amber-200/70 p-4 sm:p-5"
             x-show="urgent.length" x-cloak>
        <div class="flex items-start gap-3">
            <span class="w-9 h-9 rounded-xl bg-amber-100 text-amber-600 flex items-center justify-center shrink-0">
                <x-icon name="clock" class="w-4 h-4" />
            </span>
            <div class="min-w-0 flex-1">
                <h2 class="text-[13.5px] font-bold text-slate-900">Needs your response</h2>
                <p class="text-[11.5px] text-slate-500 mt-0.5">
                    Offers expire automatically — a reply within 24 hours lifts close rates by 31%.
                </p>

                <ul class="mt-4 space-y-2">
                    <template x-for="o in urgent" :key="o.id">
                        <li class="flex flex-wrap items-center gap-3 rounded-xl bg-white ring-1 ring-slate-900/5 px-3.5 py-3">
                            <span class="w-9 h-9 rounded-full bg-brand-50 text-brand-600 flex items-center justify-center text-[11px] font-bold shrink-0"
                                  x-text="o.initials"></span>

                            <div class="min-w-0 flex-1">
                                <p class="text-[12.5px] font-semibold text-slate-800 truncate">
                                    <span x-text="o.buyer"></span>
                                    <span class="text-slate-400 font-normal"> offered </span>
                                    <span class="font-bold text-slate-900" x-text="money(o.amount)"></span>
                                </p>
                                <p class="text-[11px] text-slate-400 truncate" x-text="o.property + ' · listed ' + money(o.listed)"></p>
                            </div>

                            <span class="text-[11px] font-bold text-rose-600 tabular-nums shrink-0" x-text="o.hours + 'h left'"></span>

                            <div class="flex items-center gap-1.5 shrink-0">
                                <x-button size="xs" variant="success" icon="check" @click="confirm('accept', o)">Accept</x-button>
                                <x-button size="xs" variant="outline" icon="arrow-path" @click="confirm('counter', o)">Counter</x-button>
                                <x-button size="xs" variant="ghost" @click="confirm('reject', o)">Reject</x-button>
                            </div>
                        </li>
                    </template>
                </ul>
            </div>
        </div>
    </section>

    {{-- ══════════════ Charts ══════════════ --}}
    <div class="grid lg:grid-cols-3 gap-4 mt-4">
        <x-bar-chart class="lg:col-span-2" title="Offers received" subtitle="Across all active listings"
                     unit="offers" tone="green"
                     :series="[['Feb',1],['Mar',2],['Apr',4],['May',3],['Jun',7],['Jul',5],['Aug',6]]" />

        <section class="rounded-2xl bg-white ring-1 ring-slate-900/5 shadow-sm p-4 sm:p-5">
            <h2 class="text-[13.5px] font-bold text-slate-900">Listing performance</h2>
            <p class="text-[11.5px] text-slate-400 mt-0.5">Views to offer conversion</p>

            <ul class="space-y-4 mt-5">
                <template x-for="l in listings" :key="l.id">
                    <li>
                        <div class="flex items-center justify-between gap-2 mb-1.5">
                            <span class="text-[12px] font-semibold text-slate-700 truncate" x-text="l.title"></span>
                            <span class="text-[11px] font-bold text-slate-900 tabular-nums shrink-0"
                                  x-text="l.offers + '/' + l.views"></span>
                        </div>
                        <div class="h-1.5 rounded-full bg-slate-100 overflow-hidden">
                            <div class="h-full rounded-full bg-emerald-500 transition-[width] duration-700 ease-out"
                                 :style="`width:${Math.min((l.offers / l.views) * 100 * 8, 100)}%`"></div>
                        </div>
                        <p class="text-[10.5px] text-slate-400 mt-1" x-text="l.views + ' views · ' + l.offers + ' offers'"></p>
                    </li>
                </template>
            </ul>
        </section>
    </div>

    {{-- ══════════════ All offers ══════════════ --}}
    <div class="mt-4">
        <template x-if="loading"><x-skeleton type="table" :rows="5" /></template>

        <template x-if="!loading">
            <div>
                <x-data-table title="Recent offers" subtitle="Newest first"
                              :columns="['Buyer', 'Property', 'Offer', 'vs listed', 'Status', '']">
                    <template x-for="o in offers.slice(0, 5)" :key="o.id">
                        <tr class="hover:bg-slate-50/70 transition-colors">
                            <td class="px-4 sm:px-5 py-3.5">
                                <div class="flex items-center gap-2.5 min-w-0">
                                    <span class="w-8 h-8 rounded-full bg-brand-50 text-brand-600 flex items-center justify-center text-[10px] font-bold shrink-0"
                                          x-text="o.initials"></span>
                                    <div class="min-w-0">
                                        <p class="text-[13px] font-semibold text-slate-900 truncate" x-text="o.buyer"></p>
                                        <p class="text-[11px] text-slate-400 truncate" x-text="o.financing"></p>
                                    </div>
                                </div>
                            </td>

                            <td class="px-4 sm:px-5 py-3.5">
                                <p class="text-[12.5px] font-medium text-slate-700 truncate" x-text="o.property"></p>
                                <p class="text-[11px] text-slate-400" x-text="o.pid"></p>
                            </td>

                            <td class="px-4 sm:px-5 py-3.5 text-[13px] font-bold text-slate-900 tabular-nums" x-text="money(o.amount)"></td>

                            <td class="px-4 sm:px-5 py-3.5">
                                <span class="text-[12px] font-semibold"
                                      :class="o.amount >= o.listed ? 'text-emerald-600' : 'text-slate-500'"
                                      x-text="vsListed(o)"></span>
                            </td>

                            <td class="px-4 sm:px-5 py-3.5">
                                <span class="inline-flex items-center h-6 px-2.5 rounded-full text-[10.5px] font-bold ring-1 ring-inset"
                                      :class="dealChip(o.status)" x-text="dealLabel(o.status)"></span>
                            </td>

                            <td class="px-4 sm:px-5 py-3.5 text-right whitespace-nowrap">
                                <a href="{{ route('seller.offers') }}" class="text-[12px] font-semibold text-brand-600 hover:text-brand-700">
                                    Manage →
                                </a>
                            </td>
                        </tr>
                    </template>

                    <x-slot:footer>
                        <p class="text-[11.5px] text-slate-400">Showing 5 of <span x-text="offers.length"></span> offers</p>
                        <a href="{{ route('seller.offers') }}" class="text-[11.5px] font-semibold text-brand-600 hover:text-brand-700">All offers →</a>
                    </x-slot:footer>
                </x-data-table>
            </div>
        </template>
    </div>

    {{-- ══════════════ Listings ══════════════ --}}
    <section class="mt-8">
        <div class="flex items-end justify-between gap-3 mb-4">
            <div>
                <h2 class="text-[16px] font-bold text-slate-900">Your listings</h2>
                <p class="text-[12px] text-slate-500 mt-0.5">Live properties and the offers on each</p>
            </div>
        </div>

        <template x-if="loading"><x-skeleton type="cards" :rows="3" /></template>

        <template x-if="!loading">
            <div class="grid sm:grid-cols-2 xl:grid-cols-3 gap-4">
                <template x-for="(p, i) in listings" :key="p.id">
                    <x-listing-card property="p" index="i" cta="Manage listing" :href="route('seller.offers')" />
                </template>
            </div>
        </template>
    </section>

    {{-- ══════════════ Confirm modal ══════════════ --}}
    <x-modal show="modal" icon="scale" tone="brand" max-width="max-w-md"
             title="Confirm your response" subtitle-expr="blurbTitle()">
        <template x-if="target">
            <div>
                <div class="flex items-center gap-3 rounded-xl bg-slate-50 ring-1 ring-slate-100 px-3.5 py-3">
                    <span class="w-9 h-9 rounded-full bg-brand-50 text-brand-600 flex items-center justify-center text-[11px] font-bold shrink-0"
                          x-text="target.initials"></span>
                    <div class="min-w-0 flex-1">
                        <p class="text-[13px] font-bold text-slate-900 truncate" x-text="target.buyer"></p>
                        <p class="text-[11px] text-slate-500 truncate" x-text="target.property"></p>
                    </div>
                    <p class="text-[15px] font-extrabold text-slate-900 tabular-nums shrink-0" x-text="money(target.amount)"></p>
                </div>

                {{-- Counter amount --}}
                <div class="mt-4" x-show="action === 'counter'">
                    <x-input label="Your counter" prefix="₹" suffix="Lakh" type="number" step="0.1"
                             x-model="counterAmount" placeholder="54.0" />
                    <p class="text-[11px] text-slate-400 mt-1.5">
                        Listed at <span class="font-semibold text-slate-600" x-text="money(target.listed)"></span> ·
                        AI fair value <span class="font-semibold text-slate-600" x-text="money(target.listed - 2)"></span>
                    </p>
                </div>

                <p class="text-[12px] text-slate-500 leading-relaxed mt-4" x-text="blurb()"></p>
            </div>
        </template>

        <x-slot:footer>
            <x-button variant="outline" @click="modal = false">Cancel</x-button>
            <x-button ::class="action === 'reject' ? 'bg-rose-600 hover:bg-rose-700' : (action === 'accept' ? 'bg-emerald-600 hover:bg-emerald-700' : '')"
                      variant="primary" @click="apply()">
                <span x-text="action === 'accept' ? 'Accept offer' : (action === 'reject' ? 'Reject offer' : 'Send counter')"></span>
            </x-button>
        </x-slot:footer>
    </x-modal>
</div>
@endsection

@push('scripts')
<script>
document.addEventListener('alpine:init', () => {
    Alpine.data('sellerDashboard', () => ({
        loading: true,
        modal: false,
        action: 'accept',
        target: null,
        counterAmount: '',

        init() { setTimeout(() => { this.loading = false; }, 550); },

        offers: [
            { id: 1, buyer: 'Rohan Mehta',   initials: 'RM', property: '3BHK Sea-View Apartment', pid: 'PRC-2291', amount: 53.8, listed: 56, status: 'counter',  financing: 'Home loan · pre-approved', hours: 5 },
            { id: 2, buyer: 'Sneha Kapoor',  initials: 'SK', property: '3BHK Sea-View Apartment', pid: 'PRC-2291', amount: 54.5, listed: 56, status: 'pending',  financing: 'Cash purchase',            hours: 3 },
            { id: 3, buyer: 'Arun Prakash',  initials: 'AP', property: '2BHK Garden Residency',   pid: 'PRC-4417', amount: 45.5, listed: 48, status: 'pending',  financing: 'Home loan · in process',   hours: 22 },
            { id: 4, buyer: 'Divya Menon',   initials: 'DM', property: '2BHK Garden Residency',   pid: 'PRC-4417', amount: 46,   listed: 48, status: 'counter',  financing: 'Cash purchase',            hours: 30 },
            { id: 5, buyer: 'Karan Shah',    initials: 'KS', property: '4BHK Sky Villa',          pid: 'PRC-6620', amount: 86,   listed: 92, status: 'pending',  financing: 'Home loan · pre-approved', hours: 44 },
            { id: 6, buyer: 'Nisha Rane',    initials: 'NR', property: '4BHK Sky Villa',          pid: 'PRC-6620', amount: 79,   listed: 92, status: 'rejected', financing: 'Partial financing',        hours: 0 },
        ],

        listings: [
            { id: 'PRC-2291', title: '3BHK Sea-View Apartment', location: 'Bandra West, Mumbai',    price: 56, current: 54.5, beds: 3, baths: 3, area: '1,450 sq.ft', status: 'counter', offers: 2, views: 412, image: 'https://images.unsplash.com/photo-1545324418-cc1a3fa10c00?auto=format&fit=crop&w=600&q=70' },
            { id: 'PRC-4417', title: '2BHK Garden Residency',   location: 'Koregaon Park, Pune',    price: 48, current: 46,   beds: 2, baths: 2, area: '1,050 sq.ft', status: 'pending', offers: 2, views: 268, image: 'https://images.unsplash.com/photo-1502672260266-1c1ef2d93688?auto=format&fit=crop&w=600&q=70' },
            { id: 'PRC-6620', title: '4BHK Sky Villa',          location: 'Whitefield, Bengaluru',  price: 92, current: 86,   beds: 4, baths: 4, area: '2,780 sq.ft', status: 'pending', offers: 2, views: 531, image: 'https://images.unsplash.com/photo-1560448204-e02f11c3d0e2?auto=format&fit=crop&w=600&q=70' },
        ],

        get urgent() { return this.offers.filter(o => o.hours > 0 && o.hours <= 6); },

        confirm(action, offer) {
            this.action = action;
            this.target = offer;
            this.counterAmount = action === 'counter' ? String(Math.min(offer.listed - 1, offer.amount + 1)) : '';
            this.modal = true;
        },

        blurbTitle() {
            return { accept: 'Accept this offer', reject: 'Reject this offer', counter: 'Send a counter offer' }[this.action] || '';
        },

        blurb() {
            return {
                accept:  'Accepting locks the price for both parties and generates the agreement. Other open offers on this listing are withdrawn.',
                reject:  'The buyer is notified straight away and can still submit a fresh offer afterwards.',
                counter: 'Your counter replaces the buyer’s offer and restarts the response window.',
            }[this.action];
        },

        // Stands in for POST /offers/{offer}/{action}.
        apply() {
            const o = this.target;
            if (this.action === 'accept') {
                o.status = 'accepted';
                this.toast('success', 'Offer accepted', `${o.buyer} · ${this.money(o.amount)} — agreement generated.`);
            } else if (this.action === 'reject') {
                o.status = 'rejected';
                o.hours = 0;
                this.toast('warn', 'Offer rejected', `${o.buyer} has been notified.`);
            } else {
                const amt = parseFloat(this.counterAmount);
                if (!amt) { this.toast('error', 'Enter an amount', 'A counter needs a number.'); return; }
                o.amount = amt;
                o.status = 'counter';
                o.hours = 24;
                this.toast('success', 'Counter sent', `${this.money(amt)} to ${o.buyer}.`);
            }
            this.modal = false;
        },

        money(v) {
            if (v === null || v === undefined) return '—';
            const n = Number(v);
            return '₹' + (Number.isInteger(n) ? n : n.toFixed(2).replace(/0+$/, '').replace(/\.$/, '')) + 'L';
        },

        vsListed(o) {
            const pct = ((o.listed - o.amount) / o.listed) * 100;
            return Math.abs(pct).toFixed(1) + '% ' + (pct > 0 ? 'below' : 'above');
        },

        dealLabel(s) { return { pending: 'Pending', counter: 'Countered', accepted: 'Accepted', rejected: 'Rejected', expired: 'Expired', new: 'New' }[s] || s; },
        dealChip(s) {
            return {
                pending:  'bg-amber-50 text-amber-700 ring-amber-200',
                counter:  'bg-brand-50 text-brand-700 ring-brand-200',
                accepted: 'bg-emerald-50 text-emerald-700 ring-emerald-200',
                rejected: 'bg-rose-50 text-rose-700 ring-rose-200',
                expired:  'bg-slate-100 text-slate-500 ring-slate-200',
                new:      'bg-white/90 text-slate-600 ring-slate-200',
            }[s] || 'bg-slate-100 text-slate-500 ring-slate-200';
        },
    }));
});
</script>
@endpush
