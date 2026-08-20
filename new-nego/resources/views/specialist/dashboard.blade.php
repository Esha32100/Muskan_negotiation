{{--
    Specialist dashboard — pending assignment requests, active mediations and
    performance. Accept/decline happens right here.
--}}
@extends('layouts.dashboard')

@section('title', 'Specialist dashboard · PropCid')
@section('role', 'specialist')

@section('content')
<div x-data="specialistDashboard()" class="px-4 sm:px-6 lg:px-8 py-6 max-w-[1600px] mx-auto">

    <x-page-header title="Hello, Vikram"
                   subtitle="3 assignment requests are waiting, and 2 rooms are live right now.">
        <x-slot:actions>
            <x-button variant="outline" size="md" icon="clock"
                      @click="toast('info', 'Availability', 'Hook this to your calendar service.')">
                Set availability
            </x-button>
            <x-button variant="primary" size="md" icon="chat-bubble" as="a" href="{{ route('negotiation.room') }}">
                Join active room
            </x-button>
        </x-slot:actions>
    </x-page-header>

    {{-- ══════════════ KPIs ══════════════ --}}
    <template x-if="loading"><x-skeleton type="stats" /></template>

    <template x-if="!loading">
        <div class="grid grid-cols-2 lg:grid-cols-4 gap-3">
            <x-stat-card label="Active mediations" value="2" delta="+1" trend="up" hint="both live today"
                         icon="scale" tone="violet" :spark="[1,2,1,3,2,2,2]" />
            <x-stat-card label="Success rate" value="91%" delta="+2%" trend="up" hint="last 30 deals"
                         icon="trophy" tone="green" :spark="[86,87,88,90,89,91,91]" />
            <x-stat-card label="Deals closed" value="212" delta="+6" trend="up" hint="all time"
                         icon="check-circle" tone="brand" :spark="[190,195,199,203,206,209,212]" />
            <x-stat-card label="Avg. response" value="4 min" delta="-1 min" trend="up" hint="faster than target"
                         icon="bolt" tone="amber" :spark="[7,6,6,5,5,4,4]" />
        </div>
    </template>

    {{-- ══════════════ Assignment requests ══════════════ --}}
    <section class="mt-4" x-show="requests.length" x-cloak>
        <div class="flex items-center justify-between gap-3 mb-3">
            <div>
                <h2 class="text-[16px] font-bold text-slate-900">Assignment requests</h2>
                <p class="text-[12px] text-slate-500 mt-0.5">Accept to join the room, or decline to free the deal for another specialist.</p>
            </div>
            <span class="shrink-0 inline-flex items-center h-6 px-2.5 rounded-full bg-violet-50 text-violet-700 ring-1 ring-violet-200 text-[11px] font-bold"
                  x-text="requests.length + ' pending'"></span>
        </div>

        <div class="grid md:grid-cols-2 xl:grid-cols-3 gap-3">
            <template x-for="(r, i) in requests" :key="r.id">
                <article class="relative rounded-2xl bg-white ring-1 ring-slate-900/5 shadow-sm p-4 animate-rise
                                transition-all duration-200 hover:shadow-md"
                         :style="`animation-delay:${i * 60}ms`">

                    <div class="flex items-start gap-3">
                        <div class="w-11 h-11 rounded-xl overflow-hidden bg-slate-100 shrink-0">
                            <img :src="r.image" alt="" loading="lazy" onerror="this.remove()" class="w-full h-full object-cover">
                        </div>
                        <div class="min-w-0 flex-1">
                            <p class="text-[13.5px] font-bold text-slate-900 truncate" x-text="r.property"></p>
                            <p class="text-[11px] text-slate-400 truncate" x-text="r.pid + ' · ' + r.location"></p>
                        </div>
                        <span class="shrink-0 inline-flex items-center h-5 px-2 rounded-full text-[10px] font-bold"
                              :class="r.hours <= 4 ? 'bg-rose-50 text-rose-600' : 'bg-slate-100 text-slate-500'"
                              x-text="r.hours + 'h left'"></span>
                    </div>

                    {{-- Parties --}}
                    <div class="flex items-center gap-4 mt-4">
                        <div class="flex items-center gap-2 min-w-0">
                            <span class="w-7 h-7 rounded-full bg-brand-50 text-brand-600 flex items-center justify-center text-[10px] font-bold shrink-0"
                                  x-text="r.buyerInitials"></span>
                            <div class="min-w-0">
                                <p class="text-[11.5px] font-semibold text-slate-700 truncate" x-text="r.buyer"></p>
                                <p class="text-[10px] text-slate-400">Buyer</p>
                            </div>
                        </div>

                        <span class="text-slate-300 text-[11px]">↔</span>

                        <div class="flex items-center gap-2 min-w-0">
                            <span class="w-7 h-7 rounded-full bg-emerald-50 text-emerald-600 flex items-center justify-center text-[10px] font-bold shrink-0"
                                  x-text="r.sellerInitials"></span>
                            <div class="min-w-0">
                                <p class="text-[11.5px] font-semibold text-slate-700 truncate" x-text="r.seller"></p>
                                <p class="text-[10px] text-slate-400">Seller</p>
                            </div>
                        </div>
                    </div>

                    {{-- Gap --}}
                    <div class="grid grid-cols-3 gap-2 mt-4">
                        <div class="rounded-xl bg-slate-50 ring-1 ring-slate-100 px-2 py-2 text-center">
                            <p class="text-[9px] uppercase tracking-wide text-slate-400 font-bold">Listed</p>
                            <p class="text-[12px] font-extrabold text-slate-900 mt-0.5" x-text="money(r.listed)"></p>
                        </div>
                        <div class="rounded-xl bg-slate-50 ring-1 ring-slate-100 px-2 py-2 text-center">
                            <p class="text-[9px] uppercase tracking-wide text-slate-400 font-bold">Offer</p>
                            <p class="text-[12px] font-extrabold text-slate-900 mt-0.5" x-text="money(r.offer)"></p>
                        </div>
                        <div class="rounded-xl bg-amber-50 ring-1 ring-amber-100 px-2 py-2 text-center">
                            <p class="text-[9px] uppercase tracking-wide text-amber-500 font-bold">Gap</p>
                            <p class="text-[12px] font-extrabold text-amber-700 mt-0.5" x-text="money(r.listed - r.offer)"></p>
                        </div>
                    </div>

                    <p class="text-[11.5px] text-slate-500 leading-snug mt-3" x-text="r.note"></p>

                    {{-- Actions --}}
                    <div class="flex items-center gap-2 mt-4">
                        <x-button size="sm" variant="primary" icon="check" class="flex-1" @click="decide('accept', r)">Accept</x-button>
                        <x-button size="sm" variant="outline" class="flex-1" @click="decide('decline', r)">Decline</x-button>
                    </div>
                </article>
            </template>
        </div>
    </section>

    {{-- No pending requests --}}
    <div class="mt-4" x-show="!requests.length" x-cloak>
        <x-empty-state icon="inbox" title="No pending requests"
                       message="You're all caught up. New assignments appear here as soon as a buyer or seller picks you.">
            <x-slot:actions>
                <x-button variant="outline" size="sm" icon="briefcase" as="a" href="{{ route('specialist.assignments') }}">
                    View active work
                </x-button>
            </x-slot:actions>
        </x-empty-state>
    </div>

    {{-- ══════════════ Performance + active ══════════════ --}}
    <div class="grid lg:grid-cols-3 gap-4 mt-8">
        <x-bar-chart class="lg:col-span-2" title="Deals closed" subtitle="Your monthly close volume"
                     unit="deals" tone="violet"
                     :series="[['Feb',3],['Mar',5],['Apr',4],['May',6],['Jun',5],['Jul',8],['Aug',6]]" />

        <section class="rounded-2xl bg-white ring-1 ring-slate-900/5 shadow-sm p-4 sm:p-5">
            <h2 class="text-[13.5px] font-bold text-slate-900">Your standing</h2>
            <p class="text-[11.5px] text-slate-400 mt-0.5">Across 212 completed deals</p>

            <div class="space-y-4 mt-5">
                @foreach([
                    ['Success rate', '91%', 91, 'bg-emerald-500'],
                    ['Client rating', '4.9 / 5', 98, 'bg-amber-500'],
                    ['Response speed', '4 min', 88, 'bg-brand-500'],
                    ['Repeat clients', '37%', 37, 'bg-violet-500'],
                ] as [$label, $value, $pct, $bar])
                    <div>
                        <div class="flex items-center justify-between mb-1.5">
                            <span class="text-[12px] font-medium text-slate-600">{{ $label }}</span>
                            <span class="text-[12px] font-bold text-slate-900 tabular-nums">{{ $value }}</span>
                        </div>
                        <div class="h-1.5 rounded-full bg-slate-100 overflow-hidden">
                            <div class="h-full rounded-full {{ $bar }} transition-[width] duration-700 ease-out" style="width: {{ $pct }}%"></div>
                        </div>
                    </div>
                @endforeach
            </div>

            <div class="flex items-start gap-2 mt-5 pt-4 border-t border-slate-100">
                <x-icon name="trophy" class="w-4 h-4 text-amber-500 shrink-0 mt-0.5" />
                <p class="text-[11px] text-slate-500 leading-snug">
                    Top 5% of specialists in Mumbai this quarter. Keep response time under 5 minutes to hold the badge.
                </p>
            </div>
        </section>
    </div>

    {{-- ══════════════ Active mediations ══════════════ --}}
    <div class="mt-4">
        <template x-if="loading"><x-skeleton type="table" :rows="3" /></template>

        <template x-if="!loading">
            <div>
                <x-data-table title="Active mediations" subtitle="Rooms you are currently mediating"
                              :columns="['Deal', 'Parties', 'Current offer', 'Rounds', 'Status', '']">
                    <template x-for="a in active" :key="a.id">
                        <tr class="hover:bg-slate-50/70 transition-colors">
                            <td class="px-4 sm:px-5 py-3.5">
                                <p class="text-[13px] font-semibold text-slate-900 truncate" x-text="a.property"></p>
                                <p class="text-[11px] text-slate-400" x-text="a.pid"></p>
                            </td>

                            <td class="px-4 sm:px-5 py-3.5">
                                <div class="flex -space-x-2">
                                    <span class="w-7 h-7 rounded-full bg-brand-50 text-brand-600 ring-2 ring-white flex items-center justify-center text-[9px] font-bold"
                                          x-text="a.buyerInitials"></span>
                                    <span class="w-7 h-7 rounded-full bg-emerald-50 text-emerald-600 ring-2 ring-white flex items-center justify-center text-[9px] font-bold"
                                          x-text="a.sellerInitials"></span>
                                </div>
                            </td>

                            <td class="px-4 sm:px-5 py-3.5">
                                <p class="text-[13px] font-bold text-slate-900 tabular-nums" x-text="money(a.current)"></p>
                                <p class="text-[10.5px] text-slate-400" x-text="'listed ' + money(a.listed)"></p>
                            </td>

                            <td class="px-4 sm:px-5 py-3.5 text-[12.5px] text-slate-500 tabular-nums" x-text="a.rounds"></td>

                            <td class="px-4 sm:px-5 py-3.5">
                                <span class="inline-flex items-center gap-1.5 h-6 px-2.5 rounded-full bg-rose-50 text-rose-600 ring-1 ring-rose-200 ring-inset text-[10.5px] font-bold">
                                    <span class="w-1.5 h-1.5 rounded-full bg-rose-500 animate-pulse"></span>
                                    Live
                                </span>
                            </td>

                            <td class="px-4 sm:px-5 py-3.5 text-right whitespace-nowrap">
                                <a href="{{ route('negotiation.room') }}"
                                   class="inline-flex items-center gap-1.5 h-8 px-3 rounded-lg bg-brand-500 text-white text-[12px] font-semibold
                                          transition-all hover:bg-brand-600 active:scale-95">
                                    Join room
                                    <x-icon name="chevron-right" class="w-3 h-3" stroke="2.5" />
                                </a>
                            </td>
                        </tr>
                    </template>

                    <x-slot:footer>
                        <p class="text-[11.5px] text-slate-400">2 rooms live now</p>
                        <a href="{{ route('specialist.assignments') }}" class="text-[11.5px] font-semibold text-brand-600 hover:text-brand-700">
                            All assignments →
                        </a>
                    </x-slot:footer>
                </x-data-table>
            </div>
        </template>
    </div>

    {{-- ══════════════ Decision confirm ══════════════ --}}
    <x-modal show="modal" icon="briefcase" tone="violet" max-width="max-w-md"
             title="Confirm your decision" subtitle-expr="action === 'accept' ? 'Accept this assignment' : 'Decline this assignment'">
        <template x-if="target">
            <div>
                <div class="rounded-xl bg-slate-50 ring-1 ring-slate-100 px-3.5 py-3">
                    <p class="text-[13px] font-bold text-slate-900" x-text="target.property"></p>
                    <p class="text-[11.5px] text-slate-500 mt-0.5">
                        <span x-text="target.buyer"></span> ↔ <span x-text="target.seller"></span> ·
                        gap <span class="font-semibold" x-text="money(target.listed - target.offer)"></span>
                    </p>
                </div>

                <p class="text-[12px] text-slate-500 leading-relaxed mt-3.5"
                   x-text="action === 'accept'
                        ? 'You will be added to the room immediately and both parties are notified. Your response clock starts now.'
                        : 'The deal returns to the pool for another specialist. Frequent declines lower your priority score.'"></p>
            </div>
        </template>

        <x-slot:footer>
            <x-button variant="outline" @click="modal = false">Cancel</x-button>
            <x-button variant="primary"
                      ::class="action === 'decline' ? 'bg-slate-700 hover:bg-slate-800 shadow-slate-700/25' : ''"
                      @click="apply()">
                <span x-text="action === 'accept' ? 'Accept assignment' : 'Decline assignment'"></span>
            </x-button>
        </x-slot:footer>
    </x-modal>
</div>
@endsection

@push('scripts')
<script>
document.addEventListener('alpine:init', () => {
    Alpine.data('specialistDashboard', () => ({
        loading: true,
        modal: false,
        action: 'accept',
        target: null,

        init() { setTimeout(() => { this.loading = false; }, 550); },

        requests: [
            { id: 1, pid: 'PRC-6620', property: '4BHK Sky Villa', location: 'Whitefield, Bengaluru', buyer: 'Karan Shah', buyerInitials: 'KS', seller: 'Meera Joshi', sellerInitials: 'MJ',
              listed: 92, offer: 86, hours: 3, note: 'Buyer is financed and wants a 60-day close. Seller has held firm for three weeks.',
              image: 'https://images.unsplash.com/photo-1560448204-e02f11c3d0e2?auto=format&fit=crop&w=200&q=70' },

            { id: 2, pid: 'PRC-4417', property: '2BHK Garden Residency', location: 'Koregaon Park, Pune', buyer: 'Arun Prakash', buyerInitials: 'AP', seller: 'Anita Sharma', sellerInitials: 'AS',
              listed: 48, offer: 45.5, hours: 9, note: 'Small gap, both sides motivated. Should close within two rounds.',
              image: 'https://images.unsplash.com/photo-1502672260266-1c1ef2d93688?auto=format&fit=crop&w=200&q=70' },

            { id: 3, pid: 'PRC-3390', property: '2BHK Skyline View', location: 'Gurugram, Delhi NCR', buyer: 'Divya Menon', buyerInitials: 'DM', seller: 'Sameer Gupta', sellerInitials: 'SG',
              listed: 52, offer: 49, hours: 18, note: 'First-time buyer, needs guidance on the counter structure.',
              image: 'https://images.unsplash.com/photo-1616594039964-ae9021a400a0?auto=format&fit=crop&w=200&q=70' },
        ],

        active: [
            { id: 11, pid: 'PRC-2291', property: '3BHK Sea-View Apartment', buyerInitials: 'RM', sellerInitials: 'AS', listed: 56, current: 53.8, rounds: 4 },
            { id: 12, pid: 'PRC-9042', property: '2BHK Riverside Flat',     buyerInitials: 'SK', sellerInitials: 'RN', listed: 44, current: 42,   rounds: 2 },
        ],

        decide(action, request) { this.action = action; this.target = request; this.modal = true; },

        // Stands in for POST /assignments/{id}/accept|decline.
        apply() {
            const r = this.target;
            this.requests = this.requests.filter(x => x.id !== r.id);
            this.modal = false;

            if (this.action === 'accept') {
                this.active.push({
                    id: r.id, pid: r.pid, property: r.property,
                    buyerInitials: r.buyerInitials, sellerInitials: r.sellerInitials,
                    listed: r.listed, current: r.offer, rounds: 1,
                });
                this.toast('success', 'Assignment accepted', `${r.property} — you are now in the room.`);
            } else {
                this.toast('warn', 'Assignment declined', `${r.property} returned to the pool.`);
            }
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
