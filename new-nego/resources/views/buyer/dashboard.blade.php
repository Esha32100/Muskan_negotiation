{{--
    Buyer dashboard — KPIs, negotiation activity, live negotiations and listings.
    All data is dummy Alpine state; replace `properties` / `negotiations` with the
    controller payload and the markup is unchanged.
--}}
@extends('layouts.dashboard')

@section('title', 'Buyer dashboard · PropCid')
@section('role', 'buyer')

@section('content')
<div x-data="buyerDashboard()" class="px-4 sm:px-6 lg:px-8 py-6 max-w-[1600px] mx-auto">

    <x-page-header title="Welcome back, Rohan"
                   subtitle="You have 2 offers waiting on a seller response and 1 counter that expires today.">
        <x-slot:actions>
            <x-button variant="outline" size="md" icon="funnel" class="hidden sm:inline-flex" @click="toast('info', 'Filters', 'Hook this to your listing query.')">
                Filters
            </x-button>
            <x-button variant="primary" size="md" icon="plus-circle" as="a" href="{{ route('property.show') }}">
                Browse properties
            </x-button>
        </x-slot:actions>
    </x-page-header>

    {{-- ══════════════ KPIs ══════════════ --}}
    <template x-if="loading"><x-skeleton type="stats" /></template>

    <template x-if="!loading">
        <div class="grid grid-cols-2 lg:grid-cols-4 gap-3">
            <x-stat-card label="Active negotiations" value="4" delta="+2" trend="up" hint="vs last month"
                         icon="scale" tone="brand" :spark="[2,3,2,4,3,5,4]" />
            <x-stat-card label="Offers sent" value="11" delta="+3" trend="up" hint="this quarter"
                         icon="paper-airplane" tone="violet" :spark="[1,2,4,3,5,6,8]" />
            <x-stat-card label="Avg. saving vs listed" value="4.2%" delta="+0.8%" trend="up" hint="₹2.2L on current"
                         icon="arrow-trending-down" tone="green" :spark="[2,2.4,3,2.8,3.6,4,4.2]" />
            <x-stat-card label="Deals closed" value="2" delta="0" trend="flat" hint="all time"
                         icon="check-circle" tone="slate" :spark="[0,0,1,1,1,2,2]" />
        </div>
    </template>

    {{-- ══════════════ Activity + status ══════════════ --}}
    <div class="grid lg:grid-cols-3 gap-4 mt-4">
        <x-bar-chart class="lg:col-span-2" title="Negotiation activity" subtitle="Offers and counters exchanged per month"
                     unit="exchanges" tone="brand"
                     :series="[['Feb',3],['Mar',5],['Apr',4],['May',8],['Jun',6],['Jul',11],['Aug',9]]" />

        {{-- Status breakdown --}}
        <section class="rounded-2xl bg-white ring-1 ring-slate-900/5 shadow-sm p-4 sm:p-5">
            <h2 class="text-[13.5px] font-bold text-slate-900">Deal status</h2>
            <p class="text-[11.5px] text-slate-400 mt-0.5">Across all 11 offers you have sent</p>

            <div class="space-y-3.5 mt-5">
                <template x-for="s in statusBreakdown" :key="s.key">
                    <div>
                        <div class="flex items-center justify-between mb-1.5">
                            <span class="flex items-center gap-1.5 text-[12px] font-semibold text-slate-600">
                                <span class="w-2 h-2 rounded-full" :class="s.dot"></span>
                                <span x-text="s.label"></span>
                            </span>
                            <span class="text-[12px] font-bold text-slate-900 tabular-nums" x-text="s.count"></span>
                        </div>
                        <div class="h-1.5 rounded-full bg-slate-100 overflow-hidden">
                            <div class="h-full rounded-full transition-[width] duration-700 ease-out"
                                 :class="s.bar" :style="`width:${(s.count / 11) * 100}%`"></div>
                        </div>
                    </div>
                </template>
            </div>

            <a href="{{ route('buyer.negotiations') }}"
               class="mt-5 h-9 rounded-xl bg-slate-100 text-slate-700 text-[12.5px] font-semibold flex items-center justify-center gap-1.5
                      transition hover:bg-slate-900 hover:text-white">
                Track all negotiations
                <x-icon name="chevron-right" class="w-3.5 h-3.5" stroke="2.4" />
            </a>
        </section>
    </div>

    {{-- ══════════════ Live negotiations ══════════════ --}}
    <div class="mt-4">
        <template x-if="loading"><x-skeleton type="table" :rows="4" /></template>

        <template x-if="!loading">
            <div>
                <x-data-table title="Live negotiations" subtitle="Rooms currently open with a seller"
                              :columns="['Property', 'Status', 'Latest offer', 'Expires', '']">
                    <x-slot:toolbar>
                        <x-tabs model="tab" :items="[['all','All'],['pending','Pending'],['counter','Counter'],['accepted','Accepted']]" />
                    </x-slot:toolbar>

                    <template x-for="n in filteredNegotiations" :key="n.id">
                        <tr class="hover:bg-slate-50/70 transition-colors">
                            {{-- Property --}}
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

                            {{-- Status --}}
                            <td class="px-4 sm:px-5 py-3.5">
                                <span class="inline-flex items-center h-6 px-2.5 rounded-full text-[10.5px] font-bold ring-1 ring-inset"
                                      :class="dealChip(n.status)" x-text="dealLabel(n.status)"></span>
                            </td>

                            {{-- Latest offer --}}
                            <td class="px-4 sm:px-5 py-3.5">
                                <p class="text-[13px] font-bold text-slate-900 tabular-nums" x-text="money(n.current)"></p>
                                <p class="text-[10.5px] text-slate-400">
                                    listed <span x-text="money(n.listed)"></span> ·
                                    <span :class="n.current < n.listed ? 'text-emerald-600 font-semibold' : ''"
                                          x-text="gap(n)"></span>
                                </p>
                            </td>

                            {{-- Expiry --}}
                            <td class="px-4 sm:px-5 py-3.5">
                                <span class="text-[12px] font-medium tabular-nums"
                                      :class="n.hours <= 6 ? 'text-rose-600' : 'text-slate-500'"
                                      x-text="n.hours > 0 ? n.hours + 'h left' : '—'"></span>
                            </td>

                            {{-- Action --}}
                            <td class="px-4 sm:px-5 py-3.5 text-right whitespace-nowrap">
                                <a :href="n.status === 'accepted' ? '{{ route('buyer.deal') }}' : '{{ route('negotiation.room') }}'"
                                   class="inline-flex items-center gap-1.5 h-8 px-3 rounded-lg text-[12px] font-semibold transition-all active:scale-95"
                                   :class="n.status === 'accepted'
                                        ? 'bg-emerald-50 text-emerald-700 hover:bg-emerald-100'
                                        : 'bg-brand-500 text-white hover:bg-brand-600'">
                                    <span x-text="n.status === 'accepted' ? 'View summary' : 'Open room'"></span>
                                    <x-icon name="chevron-right" class="w-3 h-3" stroke="2.5" />
                                </a>
                            </td>
                        </tr>
                    </template>

                    <x-slot:footer>
                        <p class="text-[11.5px] text-slate-400">
                            Showing <span class="font-semibold text-slate-600" x-text="filteredNegotiations.length"></span>
                            of <span x-text="negotiations.length"></span> negotiations
                        </p>
                        <a href="{{ route('buyer.negotiations') }}" class="text-[11.5px] font-semibold text-brand-600 hover:text-brand-700">
                            View history →
                        </a>
                    </x-slot:footer>
                </x-data-table>

                {{-- Empty state --}}
                <div x-show="!filteredNegotiations.length" x-cloak class="mt-3">
                    <x-empty-state icon="inbox" title="Nothing in this view"
                                   message="No negotiations match this status filter yet.">
                        <x-slot:actions>
                            <x-button variant="outline" size="sm" icon="arrow-path" @click="tab = 'all'">Show all</x-button>
                        </x-slot:actions>
                    </x-empty-state>
                </div>
            </div>
        </template>
    </div>

    {{-- ══════════════ Recommended listings ══════════════ --}}
    <section class="mt-8">
        <div class="flex items-end justify-between gap-3 mb-4">
            <div>
                <h2 class="text-[16px] font-bold text-slate-900">Recommended for you</h2>
                <p class="text-[12px] text-slate-500 mt-0.5">Matched on your budget, locality and past offers</p>
            </div>
            <a href="{{ route('property.show') }}" class="text-[12px] font-semibold text-brand-600 hover:text-brand-700 shrink-0">Browse all →</a>
        </div>

        <template x-if="loading"><x-skeleton type="cards" :rows="3" /></template>

        <template x-if="!loading">
            <div class="grid sm:grid-cols-2 xl:grid-cols-3 gap-4">
                <template x-for="(p, i) in properties" :key="p.id">
                    <x-listing-card property="p" index="i" cta="View & make an offer" />
                </template>
            </div>
        </template>
    </section>
</div>
@endsection

@push('scripts')
<script>
document.addEventListener('alpine:init', () => {
    Alpine.data('buyerDashboard', () => ({
        loading: true,
        tab: 'all',

        init() { setTimeout(() => { this.loading = false; }, 550); },

        /* ── Dummy data ── */
        negotiations: [
            { id: 'PRC-2291', title: '3BHK Sea-View Apartment', location: 'Bandra West, Mumbai', status: 'counter',  listed: 56, current: 53.8, hours: 5,  image: 'https://images.unsplash.com/photo-1545324418-cc1a3fa10c00?auto=format&fit=crop&w=200&q=70' },
            { id: 'PRC-4417', title: '2BHK Garden Residency',   location: 'Koregaon Park, Pune',  status: 'pending',  listed: 48, current: 45.5, hours: 2,  image: 'https://images.unsplash.com/photo-1502672260266-1c1ef2d93688?auto=format&fit=crop&w=200&q=70' },
            { id: 'PRC-6620', title: '4BHK Sky Villa',          location: 'Whitefield, Bengaluru', status: 'pending', listed: 92, current: 86,   hours: 26, image: 'https://images.unsplash.com/photo-1560448204-e02f11c3d0e2?auto=format&fit=crop&w=200&q=70' },
            { id: 'PRC-8823', title: '3BHK Lakefront Home',     location: 'Gachibowli, Hyderabad', status: 'accepted', listed: 50, current: 47.5, hours: 0, image: 'https://images.unsplash.com/photo-1600566753190-17f0baa2a6c3?auto=format&fit=crop&w=200&q=70' },
            { id: 'PRC-1180', title: '2BHK Metro Corner',       location: 'Noida, Delhi NCR',      status: 'rejected', listed: 41, current: 34,   hours: 0, image: 'https://images.unsplash.com/photo-1556909212-d5b604d0c90d?auto=format&fit=crop&w=200&q=70' },
        ],

        properties: [
            { id: 'PRC-7731', title: '3BHK Hilltop Terrace', location: 'Baner, Pune',           price: 61, current: null, beds: 3, baths: 3, area: '1,610 sq.ft', status: 'new',     offers: 0, image: 'https://images.unsplash.com/photo-1502672260266-1c1ef2d93688?auto=format&fit=crop&w=600&q=70' },
            { id: 'PRC-9042', title: '2BHK Riverside Flat',  location: 'Adyar, Chennai',        price: 44, current: 42,   beds: 2, baths: 2, area: '1,120 sq.ft', status: 'pending', offers: 2, image: 'https://images.unsplash.com/photo-1560448204-e02f11c3d0e2?auto=format&fit=crop&w=600&q=70' },
            { id: 'PRC-3355', title: '4BHK Park Facing',     location: 'Indiranagar, Bengaluru', price: 88, current: null, beds: 4, baths: 4, area: '2,240 sq.ft', status: 'new',    offers: 0, image: 'https://images.unsplash.com/photo-1616594039964-ae9021a400a0?auto=format&fit=crop&w=600&q=70' },
        ],

        statusBreakdown: [
            { key: 'pending',  label: 'Pending',     count: 4, dot: 'bg-amber-500',   bar: 'bg-amber-500' },
            { key: 'counter',  label: 'Negotiating', count: 3, dot: 'bg-brand-500',   bar: 'bg-brand-500' },
            { key: 'accepted', label: 'Accepted',    count: 2, dot: 'bg-emerald-500', bar: 'bg-emerald-500' },
            { key: 'rejected', label: 'Rejected',    count: 1, dot: 'bg-rose-500',    bar: 'bg-rose-500' },
            { key: 'expired',  label: 'Expired',     count: 1, dot: 'bg-slate-400',   bar: 'bg-slate-400' },
        ],

        get filteredNegotiations() {
            if (this.tab === 'all') return this.negotiations;
            return this.negotiations.filter(n => n.status === this.tab);
        },

        /* ── Formatting helpers (shared shape with the other dashboards) ── */
        money(v) {
            if (v === null || v === undefined) return '—';
            const n = Number(v);
            return '₹' + (Number.isInteger(n) ? n : n.toFixed(2).replace(/0+$/, '').replace(/\.$/, '')) + 'L';
        },

        gap(n) {
            const d = Number((n.listed - n.current).toFixed(2));
            return d === 0 ? 'at listed' : '₹' + Math.abs(d).toFixed(1) + 'L ' + (d > 0 ? 'below' : 'above');
        },

        dealLabel(s) {
            return { pending: 'Pending', counter: 'Counter pending', accepted: 'Accepted', rejected: 'Rejected', expired: 'Expired', new: 'New listing' }[s] || s;
        },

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
