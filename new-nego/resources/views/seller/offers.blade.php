{{--
    Seller — full offer manager. Accept / reject / counter every buyer offer, and
    assign or approve the negotiation specialist for a deal.
--}}
@extends('layouts.dashboard')

@section('title', 'Offers received · PropCid')
@section('role', 'seller')

@section('content')
<div x-data="sellerOffers()" class="px-4 sm:px-6 lg:px-8 py-6 max-w-[1600px] mx-auto">

    <x-page-header title="Offers received"
                   subtitle="Respond to buyer offers, or hand the negotiation to a specialist."
                   :crumbs="[['Seller', route('seller.dashboard')], ['Offers', null]]">
        <x-slot:actions>
            <x-button variant="outline" size="md" icon="users" @click="assignModal = true">Assign specialist</x-button>
            <x-button variant="primary" size="md" icon="chat-bubble" as="a" href="{{ route('negotiation.room') }}">
                Open room
            </x-button>
        </x-slot:actions>
    </x-page-header>

    {{-- ══════════════ Filters ══════════════ --}}
    <div class="flex flex-wrap items-center gap-3 mb-4">
        <x-tabs model="tab" class="shrink-0"
                :items="[['all','All',6],['pending','Pending',3],['counter','Countered',2],['accepted','Accepted',0],['rejected','Rejected',1]]" />

        <div class="relative flex-1 min-w-[12rem] sm:max-w-xs">
            <x-icon name="magnifying-glass" class="absolute left-3 top-1/2 -translate-y-1/2 w-4 h-4 text-slate-400 pointer-events-none" />
            <input type="text" x-model="q" placeholder="Search buyer or property…"
                   class="w-full h-10 pl-9 pr-3 rounded-xl bg-white border border-slate-200 shadow-sm text-[13px]
                          placeholder:text-slate-400 transition
                          focus:outline-none focus:ring-4 focus:ring-brand-500/10 focus:border-brand-500">
        </div>

        <x-filter-select model="sort" align="right" class="w-full sm:w-52"
                         label="" icon="adjustments"
                         :options="[
                            ['value' => 'newest', 'label' => 'Newest first'],
                            ['value' => 'highest', 'label' => 'Highest offer'],
                            ['value' => 'expiring', 'label' => 'Expiring soonest'],
                         ]" />
    </div>

    {{-- ══════════════ Offers ══════════════ --}}
    <template x-if="loading"><x-skeleton type="table" :rows="6" /></template>

    <template x-if="!loading">
        <div>
            <x-data-table :columns="['Buyer', 'Property', 'Offer', 'vs listed', 'Expires', 'Status', 'Actions']">
                <template x-for="o in filtered" :key="o.id">
                    <tr class="hover:bg-slate-50/70 transition-colors">
                        <td class="px-4 sm:px-5 py-3.5">
                            <div class="flex items-center gap-2.5 min-w-0">
                                <span class="w-9 h-9 rounded-full bg-brand-50 text-brand-600 flex items-center justify-center text-[11px] font-bold shrink-0"
                                      x-text="o.initials"></span>
                                <div class="min-w-0">
                                    <p class="text-[13px] font-semibold text-slate-900 truncate" x-text="o.buyer"></p>
                                    <p class="text-[11px] text-slate-400 truncate" x-text="o.financing"></p>
                                </div>
                            </div>
                        </td>

                        <td class="px-4 sm:px-5 py-3.5">
                            <p class="text-[12.5px] font-medium text-slate-700 truncate" x-text="o.property"></p>
                            <p class="text-[11px] text-slate-400" x-text="o.pid + ' · listed ' + money(o.listed)"></p>
                        </td>

                        <td class="px-4 sm:px-5 py-3.5">
                            <p class="text-[14px] font-extrabold text-slate-900 tabular-nums" x-text="money(o.amount)"></p>
                            <p class="text-[10.5px] text-slate-400" x-text="o.closing + '-day close'"></p>
                        </td>

                        <td class="px-4 sm:px-5 py-3.5">
                            <span class="inline-flex items-center gap-1 text-[12px] font-bold"
                                  :class="o.amount >= o.listed ? 'text-emerald-600' : 'text-slate-600'">
                                <span x-text="vsListed(o)"></span>
                            </span>
                        </td>

                        <td class="px-4 sm:px-5 py-3.5">
                            <span class="text-[12px] font-medium tabular-nums"
                                  :class="o.hours === 0 ? 'text-slate-400' : (o.hours <= 6 ? 'text-rose-600' : 'text-slate-500')"
                                  x-text="o.hours === 0 ? '—' : o.hours + 'h'"></span>
                        </td>

                        <td class="px-4 sm:px-5 py-3.5">
                            <span class="inline-flex items-center h-6 px-2.5 rounded-full text-[10.5px] font-bold ring-1 ring-inset"
                                  :class="dealChip(o.status)" x-text="dealLabel(o.status)"></span>
                        </td>

                        <td class="px-4 sm:px-5 py-3.5">
                            <div class="flex items-center justify-end gap-1.5" x-show="o.status === 'pending' || o.status === 'counter'">
                                <x-button size="xs" variant="success" icon="check" @click="confirm('accept', o)">Accept</x-button>
                                <x-button size="xs" variant="outline" icon="arrow-path" @click="confirm('counter', o)">Counter</x-button>
                                <button type="button" @click="confirm('reject', o)"
                                        class="w-7 h-7 rounded-lg text-slate-400 hover:text-rose-600 hover:bg-rose-50 flex items-center justify-center transition"
                                        aria-label="Reject offer">
                                    <x-icon name="x-mark" class="w-3.5 h-3.5" stroke="2.4" />
                                </button>
                            </div>

                            <span class="block text-right text-[11.5px] text-slate-400" x-show="o.status !== 'pending' && o.status !== 'counter'">
                                No action needed
                            </span>
                        </td>
                    </tr>
                </template>
            </x-data-table>

            <div x-show="!filtered.length" x-cloak class="mt-3">
                <x-empty-state icon="inbox" title="No offers here"
                               message-expr="q ? `Nothing matches “${q}”.` : 'No offers with this status yet. New offers appear the moment a buyer submits one.'">
                    <x-slot:actions>
                        <x-button variant="outline" size="sm" icon="arrow-path" @click="tab = 'all'; q = ''">Clear filters</x-button>
                    </x-slot:actions>
                </x-empty-state>
            </div>
        </div>
    </template>

    {{-- ══════════════ Accept / reject / counter modal ══════════════ --}}
    <x-modal show="modal" icon="scale" tone="brand" max-width="max-w-md"
             title="Respond to this offer" subtitle-expr="blurbTitle()">
        <template x-if="target">
            <div>
                <div class="flex items-center gap-3 rounded-xl bg-slate-50 ring-1 ring-slate-100 px-3.5 py-3">
                    <span class="w-9 h-9 rounded-full bg-brand-50 text-brand-600 flex items-center justify-center text-[11px] font-bold shrink-0"
                          x-text="target.initials"></span>
                    <div class="min-w-0 flex-1">
                        <p class="text-[13px] font-bold text-slate-900 truncate" x-text="target.buyer"></p>
                        <p class="text-[11px] text-slate-500 truncate" x-text="target.property + ' · ' + target.financing"></p>
                    </div>
                    <p class="text-[15px] font-extrabold text-slate-900 tabular-nums shrink-0" x-text="money(target.amount)"></p>
                </div>

                <div class="mt-4" x-show="action === 'counter'">
                    <x-input label="Your counter" prefix="₹" suffix="Lakh" type="number" step="0.1"
                             x-model="counterAmount" placeholder="54.0" />
                    <div class="flex flex-wrap gap-1.5 mt-2">
                        <template x-for="qp in quickPicks()" :key="qp.label">
                            <button type="button" @click="counterAmount = String(qp.value)"
                                    class="px-2.5 py-1.5 rounded-lg text-[11px] font-semibold transition active:scale-95"
                                    :class="Number(counterAmount) === qp.value ? 'bg-brand-500 text-white' : 'bg-slate-100 text-slate-600 hover:bg-slate-200'">
                                <span x-text="qp.label"></span>
                                <span class="opacity-60" x-text="money(qp.value)"></span>
                            </button>
                        </template>
                    </div>
                </div>

                <div class="mt-4">
                    <x-input label="Message to the buyer" textarea rows="2" optional
                             x-model="note" placeholder="e.g. I can include the modular wardrobes at this price." />
                </div>

                <p class="text-[11.5px] text-slate-500 leading-relaxed mt-3.5" x-text="blurb()"></p>
            </div>
        </template>

        <x-slot:footer>
            <x-button variant="outline" @click="modal = false">Cancel</x-button>
            <x-button variant="primary"
                      ::class="action === 'reject' ? 'bg-rose-600 hover:bg-rose-700 shadow-rose-600/25' : (action === 'accept' ? 'bg-emerald-600 hover:bg-emerald-700 shadow-emerald-600/25' : '')"
                      @click="apply()">
                <span x-text="action === 'accept' ? 'Accept offer' : (action === 'reject' ? 'Reject offer' : 'Send counter')"></span>
            </x-button>
        </x-slot:footer>
    </x-modal>

    {{-- ══════════════ Assign / approve specialist ══════════════ --}}
    <x-modal show="assignModal" icon="users" tone="violet" max-width="max-w-lg"
             title="Assign a negotiation specialist"
             subtitle="Pick who mediates this deal, or approve the buyer's suggestion.">

        <ul class="space-y-2">
            <template x-for="s in specialists" :key="s.id">
                <li>
                    <button type="button" @click="chosen = s.id"
                            class="w-full flex items-center gap-3 px-3.5 py-3 rounded-xl border text-left transition-all duration-150"
                            :class="chosen === s.id ? 'border-brand-500 bg-brand-50 ring-4 ring-brand-500/10' : 'border-slate-200 bg-white hover:border-slate-300 hover:bg-slate-50'">
                        <span class="w-10 h-10 rounded-full bg-violet-50 text-violet-600 flex items-center justify-center text-[11px] font-bold shrink-0"
                              x-text="s.initials"></span>

                        <div class="min-w-0 flex-1">
                            <p class="text-[13px] font-bold text-slate-900 truncate">
                                <span x-text="s.name"></span>
                                <span x-show="s.suggested"
                                      class="ml-1.5 px-1.5 py-0.5 rounded bg-amber-50 text-amber-700 text-[9px] font-bold uppercase tracking-wide">
                                    Buyer's pick
                                </span>
                            </p>
                            <p class="text-[11px] text-slate-500 truncate"
                               x-text="s.area + ' · ' + s.years + 'y · ' + s.success + '% success · ' + s.rating + '★'"></p>
                        </div>

                        <span class="w-5 h-5 rounded-full border flex items-center justify-center shrink-0"
                              :class="chosen === s.id ? 'bg-brand-500 border-brand-500' : 'border-slate-300'">
                            <svg class="w-3 h-3 text-white" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="3.5" x-show="chosen === s.id">
                                <path stroke-linecap="round" stroke-linejoin="round" d="m4.5 12.75 6 6 9-13.5" />
                            </svg>
                        </span>
                    </button>
                </li>
            </template>
        </ul>

        <div class="flex items-start gap-2 mt-4 px-3 py-2.5 rounded-xl bg-violet-50 ring-1 ring-violet-100">
            <x-icon name="information-circle" class="w-3.5 h-3.5 text-violet-500 mt-0.5 shrink-0" />
            <p class="text-[11px] text-violet-700 leading-snug">
                The specialist sees both sides' positions but never their walk-away price.
                Either party can request a different mediator once.
            </p>
        </div>

        <x-slot:footer>
            <x-button variant="outline" @click="assignModal = false">Cancel</x-button>
            <x-button variant="outline" icon="users" as="a" href="{{ route('specialists.index') }}">Browse all</x-button>
            <x-button variant="primary" icon="check" ::disabled="!chosen" @click="assign()">Assign specialist</x-button>
        </x-slot:footer>
    </x-modal>
</div>
@endsection

@push('scripts')
<script>
document.addEventListener('alpine:init', () => {
    Alpine.data('sellerOffers', () => ({
        loading: true,
        tab: 'all',
        q: '',
        sort: 'newest',
        modal: false,
        assignModal: false,
        action: 'accept',
        target: null,
        counterAmount: '',
        note: '',
        chosen: null,

        init() { setTimeout(() => { this.loading = false; }, 550); },

        offers: [
            { id: 1, buyer: 'Rohan Mehta',  initials: 'RM', property: '3BHK Sea-View Apartment', pid: 'PRC-2291', amount: 53.8, listed: 56, status: 'counter',  financing: 'Home loan · pre-approved', closing: 45, hours: 5,  added: 6 },
            { id: 2, buyer: 'Sneha Kapoor', initials: 'SK', property: '3BHK Sea-View Apartment', pid: 'PRC-2291', amount: 54.5, listed: 56, status: 'pending',  financing: 'Cash purchase',            closing: 30, hours: 3,  added: 7 },
            { id: 3, buyer: 'Arun Prakash', initials: 'AP', property: '2BHK Garden Residency',   pid: 'PRC-4417', amount: 45.5, listed: 48, status: 'pending',  financing: 'Home loan · in process',   closing: 60, hours: 22, added: 5 },
            { id: 4, buyer: 'Divya Menon',  initials: 'DM', property: '2BHK Garden Residency',   pid: 'PRC-4417', amount: 46,   listed: 48, status: 'counter',  financing: 'Cash purchase',            closing: 30, hours: 30, added: 4 },
            { id: 5, buyer: 'Karan Shah',   initials: 'KS', property: '4BHK Sky Villa',          pid: 'PRC-6620', amount: 86,   listed: 92, status: 'pending',  financing: 'Home loan · pre-approved', closing: 60, hours: 44, added: 3 },
            { id: 6, buyer: 'Nisha Rane',   initials: 'NR', property: '4BHK Sky Villa',          pid: 'PRC-6620', amount: 79,   listed: 92, status: 'rejected', financing: 'Partial financing',        closing: 90, hours: 0,  added: 1 },
        ],

        specialists: [
            { id: 'sp1', name: 'Vikram Rao',  initials: 'VR', area: 'Bandra West', years: 8,  success: 91, rating: 4.9, suggested: true },
            { id: 'sp8', name: 'Priya Nair',  initials: 'PN', area: 'Whitefield',  years: 9,  success: 96, rating: 5.0, suggested: false },
            { id: 'sp3', name: 'Farhan Ali',  initials: 'FA', area: 'Andheri West', years: 11, success: 94, rating: 4.8, suggested: false },
        ],

        get filtered() {
            const q = this.q.trim().toLowerCase();
            let list = this.offers.filter(o => {
                if (this.tab !== 'all' && o.status !== this.tab) return false;
                if (!q) return true;
                return (o.buyer + ' ' + o.property + ' ' + o.pid).toLowerCase().includes(q);
            });

            const by = {
                newest:   (a, b) => b.added - a.added,
                highest:  (a, b) => b.amount - a.amount,
                expiring: (a, b) => (a.hours || 999) - (b.hours || 999),
            }[this.sort];

            return [...list].sort(by);
        },

        confirm(action, offer) {
            this.action = action;
            this.target = offer;
            this.note = '';
            this.counterAmount = action === 'counter' ? String(Math.min(offer.listed - 1, offer.amount + 1)) : '';
            this.modal = true;
        },

        quickPicks() {
            const o = this.target;
            if (!o) return [];
            return [
                { label: 'Split', value: Number(((o.amount + o.listed) / 2).toFixed(1)) },
                { label: 'Market', value: Number((o.listed - 2).toFixed(1)) },
                { label: 'Listed', value: o.listed },
            ];
        },

        blurbTitle() {
            return { accept: 'Accept this offer', reject: 'Reject this offer', counter: 'Send a counter offer' }[this.action] || '';
        },

        blurb() {
            return {
                accept:  'Accepting locks the price for both parties and generates the agreement. Other open offers on this listing are withdrawn.',
                reject:  'The buyer is notified straight away and can still submit a fresh offer afterwards.',
                counter: 'Your counter replaces the buyer’s offer and restarts their 24-hour response window.',
            }[this.action];
        },

        // Stands in for POST /offers/{offer}/{action}.
        apply() {
            const o = this.target;
            if (this.action === 'accept') {
                o.status = 'accepted'; o.hours = 0;
                this.toast('success', 'Offer accepted', `${o.buyer} · ${this.money(o.amount)} — agreement generated.`);
            } else if (this.action === 'reject') {
                o.status = 'rejected'; o.hours = 0;
                this.toast('warn', 'Offer rejected', `${o.buyer} has been notified.`);
            } else {
                const amt = parseFloat(this.counterAmount);
                if (!amt) { this.toast('error', 'Enter an amount', 'A counter needs a number.'); return; }
                o.amount = amt; o.status = 'counter'; o.hours = 24;
                this.toast('success', 'Counter sent', `${this.money(amt)} to ${o.buyer}.`);
            }
            this.modal = false;
        },

        // Stands in for POST /negotiations/{id}/specialist.
        assign() {
            const s = this.specialists.find(x => x.id === this.chosen);
            this.assignModal = false;
            this.toast('success', 'Specialist assigned', `${s.name} will mediate this negotiation.`);
        },

        money(v) {
            if (v === null || v === undefined) return '—';
            const n = Number(v);
            return '₹' + (Number.isInteger(n) ? n : n.toFixed(2).replace(/0+$/, '').replace(/\.$/, '')) + 'L';
        },

        vsListed(o) {
            const pct = ((o.listed - o.amount) / o.listed) * 100;
            if (Math.abs(pct) < 0.05) return 'at listed';
            return Math.abs(pct).toFixed(1) + '% ' + (pct > 0 ? 'below' : 'above');
        },

        dealLabel(s) { return { pending: 'Pending', counter: 'Countered', accepted: 'Accepted', rejected: 'Rejected', expired: 'Expired' }[s] || s; },
        dealChip(s) {
            return {
                pending:  'bg-amber-50 text-amber-700 ring-amber-200',
                counter:  'bg-brand-50 text-brand-700 ring-brand-200',
                accepted: 'bg-emerald-50 text-emerald-700 ring-emerald-200',
                rejected: 'bg-rose-50 text-rose-700 ring-rose-200',
                expired:  'bg-slate-100 text-slate-500 ring-slate-200',
            }[s] || 'bg-slate-100 text-slate-500 ring-slate-200';
        },
    }));
});
</script>
@endpush
