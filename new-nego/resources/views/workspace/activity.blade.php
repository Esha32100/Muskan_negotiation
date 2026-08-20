{{--
    Workspace — Activity log.

    An audit trail rather than a notification feed: every entry names the actor, the
    object and the time, and nothing here is dismissable. Grouped by day because the
    question people bring to a log is "what happened on the day the deal moved".
--}}
@extends('layouts.dashboard')

@php $role = in_array(request('role'), ['buyer', 'seller', 'specialist']) ? request('role') : 'buyer'; @endphp

@section('title', 'Activity log · PropCid')
@section('role', $role)

@section('content')
<div x-data="workspaceActivity('{{ $role }}')" class="px-4 sm:px-6 lg:px-8 py-6 max-w-[1600px] mx-auto">

    <x-page-header title="Activity log"
                   subtitle="Every action taken on your negotiations, in order, with who did it."
                   :crumbs="[[ucfirst($role), route($role . '.dashboard')], ['Activity log', null]]">
        <x-slot:actions>
            <x-button variant="outline" size="md" icon="arrow-down-tray"
                      @click="toast('info', 'Export', 'Hook this to your CSV export.')">
                Export log
            </x-button>
        </x-slot:actions>
    </x-page-header>

    {{-- ══════════════ Filters ══════════════ --}}
    <div class="flex flex-wrap items-center gap-3">
        <x-tabs model="tab" class="shrink-0"
                :items="[['all','All'],['offer','Offers'],['meeting','Meetings'],['document','Documents'],['security','Security']]" />

        <div class="relative flex-1 min-w-[12rem] sm:max-w-xs">
            <x-icon name="magnifying-glass" class="absolute left-3 top-1/2 -translate-y-1/2 w-4 h-4 text-slate-400 pointer-events-none" />
            <input type="text" x-model="q" placeholder="Search actions or people…"
                   class="w-full h-10 pl-9 pr-3 rounded-xl bg-white border border-slate-200 shadow-sm text-[13px]
                          placeholder:text-slate-400 transition
                          focus:outline-none focus:ring-4 focus:ring-brand-500/10 focus:border-brand-500">
        </div>

        <p class="text-[11.5px] text-slate-400 ml-auto shrink-0">
            <span class="font-bold text-slate-700 tabular-nums" x-text="filtered.length"></span>
            of <span class="tabular-nums" x-text="entries.length"></span> entries
        </p>
    </div>

    {{-- ══════════════ Timeline ══════════════ --}}
    <template x-if="loading"><div class="mt-4"><x-skeleton type="list" :rows="8" /></div></template>

    <template x-if="!loading">
        <div class="mt-4">
            <template x-if="filtered.length">
                <div class="space-y-5">
                    <template x-for="group in grouped" :key="group.day">
                        <section>
                            <div class="flex items-center gap-3 mb-2.5">
                                <h2 class="text-[11px] font-bold uppercase tracking-wider text-slate-400" x-text="group.day"></h2>
                                <span class="flex-1 h-px bg-slate-200"></span>
                                <span class="text-[10.5px] font-semibold text-slate-400 tabular-nums"
                                      x-text="group.items.length + ' ' + (group.items.length === 1 ? 'entry' : 'entries')"></span>
                            </div>

                            <div class="rounded-2xl bg-white ring-1 ring-slate-900/5 shadow-sm overflow-hidden">
                                <ul class="divide-y divide-slate-50">
                                    <template x-for="e in group.items" :key="e.id">
                                        <li class="flex gap-3 px-4 py-3.5 hover:bg-slate-50/60 transition-colors">
                                            <span class="w-8 h-8 rounded-xl flex items-center justify-center shrink-0" :class="e.chip">
                                                <svg class="w-3.5 h-3.5" fill="none" viewBox="0 0 24 24" stroke-width="1.9" stroke="currentColor">
                                                    <path stroke-linecap="round" stroke-linejoin="round" :d="e.path" />
                                                </svg>
                                            </span>

                                            <div class="min-w-0 flex-1">
                                                <p class="text-[12.5px] text-slate-800 leading-snug">
                                                    <span class="font-bold" x-text="e.actor"></span>
                                                    <span x-text="' ' + e.action"></span>
                                                    <span class="font-semibold text-slate-900" x-text="e.object"></span>
                                                </p>
                                                <p class="text-[11px] text-slate-400 mt-0.5 truncate">
                                                    <span x-text="e.deal"></span>
                                                    <template x-if="e.detail">
                                                        <span><span class="mx-1 text-slate-300">·</span><span x-text="e.detail"></span></span>
                                                    </template>
                                                </p>
                                            </div>

                                            <div class="text-right shrink-0">
                                                <p class="text-[11px] text-slate-400 tabular-nums" x-text="e.at"></p>
                                                <p class="text-[10px] text-slate-300 mt-0.5" x-text="e.ip"></p>
                                            </div>
                                        </li>
                                    </template>
                                </ul>
                            </div>
                        </section>
                    </template>
                </div>
            </template>

            <template x-if="!filtered.length">
                <x-empty-state icon="clock" title="Nothing logged here"
                               message="No activity matches this filter. Try another category or clear the search.">
                    <x-slot:actions>
                        <x-button variant="outline" size="md" @click="tab = 'all'; q = ''">Show all activity</x-button>
                    </x-slot:actions>
                </x-empty-state>
            </template>
        </div>
    </template>
</div>
@endsection

@push('scripts')
<script>
document.addEventListener('alpine:init', () => {
    Alpine.data('workspaceActivity', (role = 'buyer') => ({
        loading: true,
        tab: 'all',
        q: '',

        init() { setTimeout(() => { this.loading = false; }, 400); },

        kinds: {
            offer:    { chip: 'bg-brand-50 text-brand-600',     path: 'M2.25 18.75a60.07 60.07 0 0 1 15.797 2.101c.727.198 1.453-.342 1.453-1.096V18.75M15 12a3 3 0 1 1-6 0 3 3 0 0 1 6 0Z' },
            meeting:  { chip: 'bg-violet-50 text-violet-600',   path: 'M6.75 3v2.25M17.25 3v2.25M3 18.75V7.5a2.25 2.25 0 0 1 2.25-2.25h13.5A2.25 2.25 0 0 1 21 7.5v11.25m-18 0A2.25 2.25 0 0 0 5.25 21h13.5A2.25 2.25 0 0 0 21 18.75' },
            document: { chip: 'bg-emerald-50 text-emerald-600', path: 'M19.5 14.25v-2.625a3.375 3.375 0 0 0-3.375-3.375h-1.5A1.125 1.125 0 0 1 13.5 7.125v-1.5a3.375 3.375 0 0 0-3.375-3.375H8.25M9 16.5v.75m3-3v3M15 12v5.25' },
            security: { chip: 'bg-amber-50 text-amber-600',     path: 'M16.5 10.5V6.75a4.5 4.5 0 1 0-9 0v3.75m-.75 11.25h10.5a2.25 2.25 0 0 0 2.25-2.25v-6.75a2.25 2.25 0 0 0-2.25-2.25H6.75a2.25 2.25 0 0 0-2.25 2.25v6.75a2.25 2.25 0 0 0 2.25 2.25Z' },
        },

        get entries() {
            const shared = [
                { id: 1, kind: 'security', day: 'Today',     at: '08:41', actor: 'You', action: 'signed in from', object: 'Chrome on Windows', deal: 'Account', detail: 'New device', ip: '103.21.58.4' },
                { id: 2, kind: 'document', day: 'Today',     at: '09:14', actor: 'Vikram Rao', action: 'shared', object: 'Draft agreement v2.pdf', deal: 'NEG-2291', detail: 'Visible to both parties', ip: '—' },
                { id: 3, kind: 'meeting',  day: 'Today',     at: '09:30', actor: 'Anita Sharma', action: 'confirmed', object: 'today at 5:00 PM', deal: 'NEG-2291', detail: 'Video call · 30 min', ip: '—' },
                { id: 7, kind: 'security', day: 'Yesterday', at: '22:10', actor: 'You', action: 'changed', object: 'your password', deal: 'Account', detail: 'Sessions kept', ip: '103.21.58.4' },
                { id: 8, kind: 'document', day: 'Yesterday', at: '16:22', actor: 'Anita Sharma', action: 'uploaded', object: 'Property tax receipt 2025.pdf', deal: 'NEG-2291', detail: '320 KB', ip: '—' },
                { id: 11, kind: 'meeting', day: '8 March',   at: '16:00', actor: 'Both parties', action: 'attended', object: 'opening negotiation', deal: 'NEG-2291', detail: 'Ran 34 min', ip: '—' },
            ];

            const buyerOnly = [
                { id: 4, kind: 'offer', day: 'Today',     at: '11:02', actor: 'You', action: 'opened at', object: '₹53.0L', deal: 'NEG-2291', detail: '5.4% below listed', ip: '103.21.58.4' },
                { id: 5, kind: 'offer', day: 'Today',     at: '11:32', actor: 'Anita Sharma', action: 'countered at', object: '₹53.8L', deal: 'NEG-2291', detail: '+₹0.8L on her last', ip: '—' },
                { id: 9, kind: 'offer', day: 'Yesterday', at: '14:05', actor: 'You', action: 'paid', object: 'the ₹500 entry fee', deal: 'NEG-2291', detail: 'Room opened early', ip: '103.21.58.4' },
                { id: 10, kind: 'offer', day: '8 March',  at: '10:15', actor: 'You', action: 'submitted', object: 'an offer of ₹48.0L', deal: 'NEG-2291', detail: 'Rejected by seller', ip: '103.21.58.4' },
            ];

            const sellerOnly = [
                { id: 4, kind: 'offer', day: 'Today',     at: '11:02', actor: 'Rohan Mehta', action: 'opened at', object: '₹53.0L', deal: 'NEG-2291', detail: '5.4% below your ask', ip: '—' },
                { id: 5, kind: 'offer', day: 'Today',     at: '11:32', actor: 'You', action: 'countered at', object: '₹53.8L', deal: 'NEG-2291', detail: 'Awaiting his reply', ip: '103.21.58.4' },
                { id: 9, kind: 'offer', day: 'Yesterday', at: '14:05', actor: 'Sneha Kapoor', action: 'requested', object: 'a negotiation', deal: 'NEG-6620', detail: 'Pending your response', ip: '—' },
                { id: 10, kind: 'offer', day: '8 March',  at: '10:15', actor: 'You', action: 'rejected', object: 'an offer of ₹48.0L', deal: 'NEG-2291', detail: 'Below your floor', ip: '103.21.58.4' },
            ];

            const specialistOnly = [
                { id: 4, kind: 'offer', day: 'Today',     at: '09:02', actor: 'You', action: 'were assigned to', object: 'NEG-2291', deal: 'Bandra West · 3BHK', detail: 'Auto-assigned · score 81', ip: '103.21.58.4' },
                { id: 5, kind: 'offer', day: 'Today',     at: '10:30', actor: 'You', action: 'proposed a midpoint of', object: '₹53.4L', deal: 'NEG-2291', detail: 'Sent to both parties', ip: '103.21.58.4' },
                { id: 9, kind: 'offer', day: 'Yesterday', at: '18:40', actor: 'You', action: 'closed', object: 'NEG-8823 at ₹47.5L', deal: 'Gachibowli · 3BHK', detail: 'Fee released', ip: '103.21.58.4' },
                { id: 10, kind: 'document', day: '8 March', at: '11:00', actor: 'You', action: 'filed', object: 'a mediation report', deal: 'NEG-8823', detail: '4 pages', ip: '103.21.58.4' },
            ];

            const own = { buyer: buyerOnly, seller: sellerOnly, specialist: specialistOnly }[role] ?? buyerOnly;

            /* Day order is fixed so grouping never depends on parsing the labels. */
            const dayRank = { 'Today': 0, 'Yesterday': 1, '8 March': 2 };

            return [...shared, ...own]
                .map(e => ({ ...e, ...this.kinds[e.kind] }))
                .sort((a, b) => (dayRank[a.day] - dayRank[b.day]) || b.at.localeCompare(a.at));
        },

        get filtered() {
            const q = this.q.trim().toLowerCase();
            return this.entries
                .filter(e => this.tab === 'all' || e.kind === this.tab)
                .filter(e => ! q || (e.actor + ' ' + e.action + ' ' + e.object + ' ' + e.deal).toLowerCase().includes(q));
        },

        get grouped() {
            const out = [];
            this.filtered.forEach(e => {
                let g = out.find(x => x.day === e.day);
                if (! g) { g = { day: e.day, items: [] }; out.push(g); }
                g.items.push(e);
            });
            return out;
        },
    }));
});
</script>
@endpush
