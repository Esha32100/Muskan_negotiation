{{--
    Workspace — Messages.

    One inbox, rendered for whichever role asked for it (?role=buyer|seller|specialist).
    The thread list and the conversation share one Alpine component so selecting a
    thread never round-trips, and the composer stays focused on the open thread.
--}}
@extends('layouts.dashboard')

@php
    $role = in_array(request('role'), ['buyer', 'seller', 'specialist']) ? request('role') : 'buyer';

    /*
    | The inbox is built from the trio on the deal in scope, not its own name list.
    | Whoever you are, the other two sides of the negotiation are your threads —
    | so the seller you message here is the same seller the room and the contract name.
    */
    $msgCatalogue = require resource_path('views/partials/catalogue.php');
    $msgCast      = require resource_path('views/partials/cast.php');
    $msgProperty  = $msgCatalogue[request('property')] ?? reset($msgCatalogue);
    $msgTrio      = $msgCast['deal']($msgProperty);
@endphp

@section('title', 'Messages · PropCid')
@section('role', $role)

@section('content')
<div x-data="workspaceMessages('{{ $role }}', {{ \Illuminate\Support\Js::from($msgTrio) }}, {{ \Illuminate\Support\Js::from(['id' => $msgProperty['id'], 'title' => $msgProperty['title'], 'location' => $msgProperty['location']]) }})"
     class="px-4 sm:px-6 lg:px-8 py-6 max-w-[1600px] mx-auto">

    <x-page-header title="Messages"
                   subtitle="Every conversation attached to a live negotiation, in one place."
                   :crumbs="[[ucfirst($role), route($role . '.dashboard')], ['Messages', null]]">
        <x-slot:actions>
            <x-button variant="outline" size="md" icon="funnel" @click="onlyUnread = !onlyUnread"
                      ::class="onlyUnread ? 'ring-2 ring-brand-500/20 border-brand-400' : ''">
                <span x-text="onlyUnread ? 'Showing unread' : 'All threads'">All threads</span>
            </x-button>
            <x-button variant="primary" size="md" icon="plus-circle" @click="toast('info', 'New message', 'Pick a negotiation to start a thread.')">
                New message
            </x-button>
        </x-slot:actions>
    </x-page-header>

    {{-- ══════════════ Loading ══════════════ --}}
    <template x-if="loading"><x-skeleton type="table" :rows="6" /></template>

    <template x-if="!loading">
        <div class="grid lg:grid-cols-[20rem_minmax(0,1fr)] xl:grid-cols-[22rem_minmax(0,1fr)] gap-4 items-start">

            {{-- ══════════════ Thread list ══════════════ --}}
            <section class="rounded-2xl bg-white ring-1 ring-slate-900/5 shadow-sm overflow-hidden">
                <div class="p-3 border-b border-slate-100">
                    <div class="relative">
                        <x-icon name="magnifying-glass" class="absolute left-3 top-1/2 -translate-y-1/2 w-4 h-4 text-slate-400 pointer-events-none" />
                        <input type="text" x-model="q" placeholder="Search people or property…"
                               class="w-full h-10 pl-9 pr-3 rounded-xl bg-slate-100/70 border border-transparent text-[13px]
                                      placeholder:text-slate-400 transition
                                      focus:outline-none focus:bg-white focus:border-brand-500 focus:ring-4 focus:ring-brand-500/10">
                    </div>
                </div>

                <ul class="divide-y divide-slate-50 max-h-[32rem] overflow-y-auto chat-scroll">
                    <template x-for="t in filteredThreads" :key="t.id">
                        <li>
                            <button type="button" @click="open(t.id)"
                                    class="w-full text-left px-3.5 py-3 flex gap-3 transition-colors"
                                    :class="t.id === activeId ? 'bg-brand-50/70' : 'hover:bg-slate-50/70'">
                                <span class="w-9 h-9 rounded-full flex items-center justify-center text-[11px] font-bold shrink-0"
                                      :class="t.chip" x-text="t.initials"></span>

                                <span class="min-w-0 flex-1">
                                    <span class="flex items-center justify-between gap-2">
                                        <span class="text-[12.5px] font-semibold text-slate-900 truncate" x-text="t.name"></span>
                                        <span class="text-[10px] text-slate-400 shrink-0" x-text="t.at"></span>
                                    </span>
                                    <span class="block text-[11px] text-slate-400 truncate mt-0.5" x-text="t.property"></span>
                                    <span class="block text-[11.5px] truncate mt-1"
                                          :class="t.unread ? 'text-slate-800 font-semibold' : 'text-slate-500'"
                                          x-text="t.preview"></span>
                                </span>

                                <span x-show="t.unread" class="w-1.5 h-1.5 rounded-full bg-brand-500 mt-2 shrink-0"></span>
                            </button>
                        </li>
                    </template>

                    <template x-if="!filteredThreads.length">
                        <li class="px-4 py-10 text-center">
                            <p class="text-[12.5px] font-semibold text-slate-700">No threads match</p>
                            <p class="text-[11.5px] text-slate-400 mt-1">Try a different name or clear the filter.</p>
                        </li>
                    </template>
                </ul>
            </section>

            {{-- ══════════════ Conversation ══════════════ --}}
            <section class="rounded-2xl bg-white ring-1 ring-slate-900/5 shadow-sm flex flex-col min-h-[32rem]">

                <template x-if="active">
                    <div class="flex flex-col h-full">
                        {{-- Header --}}
                        <div class="flex items-center gap-3 px-4 sm:px-5 py-3.5 border-b border-slate-100">
                            <span class="w-9 h-9 rounded-full flex items-center justify-center text-[11px] font-bold shrink-0"
                                  :class="active.chip" x-text="active.initials"></span>
                            <div class="min-w-0 flex-1">
                                <p class="text-[13px] font-bold text-slate-900 truncate" x-text="active.name"></p>
                                <p class="text-[11px] text-slate-400 truncate">
                                    <span x-text="active.roleLabel"></span>
                                    <span class="text-slate-300 mx-1">·</span>
                                    <span x-text="active.property"></span>
                                </p>
                            </div>
                            <x-button variant="outline" size="sm" icon="chat-bubble" as="a" href="{{ route('negotiation.room', ['property' => $msgProperty['id']]) }}"
                                      class="hidden sm:inline-flex">
                                Open room
                            </x-button>
                        </div>

                        {{-- Messages --}}
                        <div class="flex-1 overflow-y-auto chat-scroll px-4 sm:px-5 py-4 space-y-3" x-ref="stream">
                            <template x-for="m in active.messages" :key="m.id">
                                <div class="flex" :class="m.mine ? 'justify-end' : 'justify-start'">
                                    <div class="max-w-[80%] sm:max-w-[70%]">
                                        <div class="px-3.5 py-2.5 rounded-2xl text-[12.5px] leading-relaxed"
                                             :class="m.mine
                                                ? 'bg-brand-500 text-white rounded-br-md'
                                                : 'bg-slate-100 text-slate-800 rounded-bl-md'"
                                             x-text="m.body"></div>
                                        <p class="text-[10px] text-slate-400 mt-1" :class="m.mine ? 'text-right' : ''" x-text="m.at"></p>
                                    </div>
                                </div>
                            </template>
                        </div>

                        {{-- Suggested replies --}}
                        <div class="px-4 sm:px-5 pb-2 flex flex-wrap gap-1.5">
                            <template x-for="s in suggestions" :key="s">
                                <button type="button" @click="draft = s"
                                        class="h-7 px-2.5 rounded-lg bg-slate-100 text-slate-600 text-[11px] font-semibold
                                               transition hover:bg-brand-50 hover:text-brand-600">
                                    <span x-text="s"></span>
                                </button>
                            </template>
                        </div>

                        {{-- Composer --}}
                        <div class="px-4 sm:px-5 py-3 border-t border-slate-100 flex items-end gap-2">
                            <button type="button" @click="toast('info', 'Attachment', 'Hook this to your upload endpoint.')"
                                    class="w-9 h-9 rounded-xl text-slate-400 hover:bg-slate-100 hover:text-slate-700 flex items-center justify-center transition shrink-0">
                                <x-icon name="paper-clip" class="w-4 h-4" />
                            </button>

                            <textarea x-model="draft" rows="1" @keydown.enter.prevent="send()"
                                      placeholder="Write a message…"
                                      class="flex-1 min-h-[40px] max-h-28 px-3.5 py-2.5 rounded-xl bg-slate-100/70 border border-transparent
                                             text-[13px] resize-none placeholder:text-slate-400 transition
                                             focus:outline-none focus:bg-white focus:border-brand-500 focus:ring-4 focus:ring-brand-500/10"></textarea>

                            <button type="button" @click="send()" :disabled="!draft.trim()"
                                    class="w-9 h-9 rounded-xl bg-brand-500 text-white flex items-center justify-center shrink-0
                                           transition hover:bg-brand-600 disabled:opacity-40 disabled:cursor-not-allowed">
                                <x-icon name="paper-airplane" class="w-4 h-4" />
                            </button>
                        </div>
                    </div>
                </template>

                <template x-if="!active">
                    <div class="flex-1 flex items-center justify-center p-8">
                        <div class="text-center">
                            <span class="w-14 h-14 rounded-2xl bg-slate-50 ring-1 ring-slate-100 flex items-center justify-center mx-auto mb-3">
                                <x-icon name="envelope" class="w-6 h-6 text-slate-300" />
                            </span>
                            <p class="text-[14px] font-bold text-slate-900">Pick a conversation</p>
                            <p class="text-[12.5px] text-slate-500 mt-1 max-w-xs">
                                Select a thread on the left to read it and reply.
                            </p>
                        </div>
                    </div>
                </template>
            </section>
        </div>
    </template>
</div>
@endsection

@push('scripts')
<script>
document.addEventListener('alpine:init', () => {
    Alpine.data('workspaceMessages', (role = 'buyer', trio = {}, deal = {}) => ({
        trio,
        deal,
        loading: true,
        q: '',
        onlyUnread: false,
        activeId: null,
        draft: '',
        seq: 100,

        init() {
            setTimeout(() => {
                this.loading = false;
                this.activeId = this.threads[0]?.id ?? null;
            }, 450);
        },

        /*
         * Your threads are the other two sides of this negotiation. Generated from the
         * trio, so no page can name a different seller than the room does.
         */
        get threads() {
            const chip = {
                buyer:      'bg-brand-50 text-brand-600',
                seller:     'bg-emerald-50 text-emerald-600',
                specialist: 'bg-violet-50 text-violet-600',
            };

            const label = {
                buyer:      { seller: 'Seller', specialist: 'Specialist' },
                seller:     { buyer: 'Buyer',   specialist: 'Specialist' },
                specialist: { buyer: 'Buyer · client', seller: 'Seller · counterparty' },
            }[this.role] ?? {};

            /* One scripted exchange per pairing, written from `role`'s point of view. */
            const script = {
                'buyer:seller': [
                    { mine: true,  at: '11:02 AM', body: 'Opening at my number — two comparable flats closed near this figure.' },
                    { mine: false, at: '11:15 AM', body: 'That is under fair value. I can move a little today.' },
                    { mine: true,  at: '11:20 AM', body: 'My loan is pre-approved, so we can close quickly.' },
                    { mine: false, at: '11:32 AM', body: 'Final stretch — split the difference and we are done.' },
                ],
                'buyer:specialist': [
                    { mine: false, at: '09:02 AM', body: 'I have pulled 12 comparables for this locality.' },
                    { mine: false, at: '09:08 AM', body: 'Hold near my recommended counter — it has been listed a while.' },
                    { mine: true,  at: '09:14 AM', body: 'Understood. Let us treat that as the ceiling.' },
                ],
                'seller:buyer': [
                    { mine: false, at: '11:02 AM', body: 'Opening at my number — two comparable flats closed near this figure.' },
                    { mine: true,  at: '11:15 AM', body: 'That is under fair value. I can move a little today.' },
                    { mine: false, at: '11:20 AM', body: 'My loan is pre-approved, so we can close quickly.' },
                ],
                'seller:specialist': [
                    { mine: false, at: '09:20 AM', body: 'The buyer is credible — pre-approved and flexible on date.' },
                    { mine: true,  at: '09:26 AM', body: 'Good. I will hold one more round before moving.' },
                ],
                'specialist:buyer': [
                    { mine: true,  at: '09:02 AM', body: 'I have pulled 12 comparables for this locality.' },
                    { mine: true,  at: '09:08 AM', body: 'Hold near my recommended counter — it has been listed a while.' },
                    { mine: false, at: '09:14 AM', body: 'Understood. Let us treat that as the ceiling.' },
                ],
                'specialist:seller': [
                    { mine: true,  at: '10:30 AM', body: 'Both sides are close. Shall I propose a midpoint?' },
                    { mine: false, at: '10:40 AM', body: 'I will consider it, but not below my floor.' },
                ],
            };

            return Object.keys(label).map((other, i) => {
                const person = this.trio[other];
                if (! person) return null;

                const messages = (script[`${this.role}:${other}`] ?? [])
                    .map((m, j) => ({ id: j + 1, ...m }));
                const last = messages[messages.length - 1];

                return {
                    id: i + 1,
                    name: person.name,
                    initials: person.initials,
                    roleLabel: label[other],
                    chip: chip[other],
                    property: this.deal.id + ' · ' + this.deal.title,
                    at: last ? last.at.replace(/:\d\d /, ':00 ').slice(0, 5) : '',
                    unread: i === 0,
                    preview: last ? last.body : 'No messages yet.',
                    messages,
                };
            }).filter(Boolean);
        },

        get filteredThreads() {
            const q = this.q.trim().toLowerCase();
            return this.threads
                .filter(t => !this.onlyUnread || t.unread)
                .filter(t => !q || (t.name + ' ' + t.property + ' ' + t.preview).toLowerCase().includes(q));
        },

        get active() {
            return this.threads.find(t => t.id === this.activeId) ?? null;
        },

        get suggestions() {
            return {
                buyer:      ['Can you do ₹53.4L?', 'My financing is approved.', 'When can we meet?'],
                seller:     ['I can move to ₹54.2L.', 'Let us meet this week.', 'That is below my floor.'],
                specialist: ['Shall I propose a midpoint?', 'Sharing comparables now.', 'Let us schedule a call.'],
            }[this.role] ?? [];
        },

        role,

        open(id) {
            this.activeId = id;
            const t = this.threads.find(x => x.id === id);
            if (t) t.unread = false;
            this.$nextTick(() => this.scrollToEnd());
        },

        send() {
            const body = this.draft.trim();
            if (! body || ! this.active) return;

            this.active.messages.push({
                id: ++this.seq,
                mine: true,
                at: new Date().toLocaleTimeString('en-IN', { hour: 'numeric', minute: '2-digit' }),
                body,
            });
            this.active.preview = body;
            this.draft = '';

            this.$nextTick(() => this.scrollToEnd());
            this.toast('success', 'Sent', 'Wire this to your message endpoint.');
        },

        scrollToEnd() {
            const el = this.$refs.stream;
            if (el) el.scrollTop = el.scrollHeight;
        },
    }));
});
</script>
@endpush
