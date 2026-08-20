@extends('layouts.dashboard')

@section('title', 'Notifications · PropCid')
@section('role', 'buyer')

@section('content')
<div x-data="notificationsPage()" class="px-4 sm:px-6 lg:px-8 py-6 max-w-[900px] mx-auto">

    <x-page-header title="Notifications" :badge="null"
                   subtitle="Everything that happened across your negotiations."
                   :crumbs="[['Account', null], ['Notifications', null]]">
        <x-slot:actions>
            <x-button variant="outline" size="md" icon="check" ::disabled="!unread" @click="markAll()">
                Mark all read
            </x-button>
            <x-button variant="outline" size="md" icon="adjustments" as="a" href="{{ route('account.settings') }}">
                Preferences
            </x-button>
        </x-slot:actions>
    </x-page-header>

    <div class="flex flex-wrap items-center gap-3 mb-4">
        <x-tabs model="tab" class="shrink-0"
                :items="[['all','All'],['unread','Unread'],['offers','Offers'],['messages','Messages'],['system','System']]" />

        <span class="text-[11.5px] text-slate-400 ml-auto">
            <span class="font-semibold text-slate-600" x-text="unread"></span> unread
        </span>
    </div>

    <template x-if="loading"><x-skeleton type="list" :rows="5" /></template>

    <template x-if="!loading">
        <div>
            <ul class="space-y-2">
                <template x-for="(n, i) in filtered" :key="n.id">
                    <li class="group relative flex gap-3 rounded-2xl bg-white ring-1 ring-slate-900/5 shadow-sm p-4 animate-rise
                               transition-all duration-200 hover:shadow-md"
                        :class="!n.read ? 'ring-brand-200 bg-brand-50/20' : ''"
                        :style="`animation-delay:${Math.min(i * 40, 300)}ms`">

                        <span class="w-9 h-9 rounded-xl flex items-center justify-center shrink-0" :class="n.chip">
                            <svg class="w-4 h-4" fill="none" viewBox="0 0 24 24" stroke-width="1.9" stroke="currentColor">
                                <path stroke-linecap="round" stroke-linejoin="round" :d="n.path" />
                            </svg>
                        </span>

                        <div class="min-w-0 flex-1">
                            <div class="flex items-start justify-between gap-3">
                                <p class="text-[13px] font-bold text-slate-900 leading-snug" x-text="n.title"></p>
                                <span class="text-[10.5px] text-slate-400 shrink-0 whitespace-nowrap" x-text="n.at"></span>
                            </div>

                            <p class="text-[12px] text-slate-500 leading-snug mt-1" x-text="n.body"></p>

                            <div class="flex items-center gap-2 mt-2.5">
                                <a :href="n.href"
                                   class="inline-flex items-center gap-1 h-7 px-2.5 rounded-lg bg-slate-100 text-slate-700 text-[11.5px] font-semibold
                                          transition hover:bg-slate-900 hover:text-white"
                                   x-text="n.action"></a>

                                <button type="button" @click="n.read = !n.read"
                                        class="text-[11px] font-semibold text-slate-400 hover:text-slate-700 transition"
                                        x-text="n.read ? 'Mark unread' : 'Mark read'"></button>

                                <button type="button" @click="remove(n)"
                                        class="ml-auto w-7 h-7 rounded-lg text-slate-300 hover:text-rose-600 hover:bg-rose-50
                                               flex items-center justify-center transition opacity-0 group-hover:opacity-100"
                                        aria-label="Dismiss">
                                    <x-icon name="trash" class="w-3.5 h-3.5" />
                                </button>
                            </div>
                        </div>

                        <span x-show="!n.read" class="absolute top-4 right-4 w-2 h-2 rounded-full bg-brand-500"></span>
                    </li>
                </template>
            </ul>

            <div x-show="!filtered.length" x-cloak>
                <x-empty-state icon="bell" title="You're all caught up"
                               message="No notifications in this view. New activity on your negotiations shows up here.">
                    <x-slot:actions>
                        <x-button variant="outline" size="sm" icon="arrow-path" @click="tab = 'all'">Show all</x-button>
                        <x-button variant="primary" size="sm" icon="squares-2x2" as="a" href="{{ route('buyer.dashboard') }}">
                            Back to dashboard
                        </x-button>
                    </x-slot:actions>
                </x-empty-state>
            </div>
        </div>
    </template>
</div>
@endsection

@push('scripts')
<script>
document.addEventListener('alpine:init', () => {
    Alpine.data('notificationsPage', () => ({
        loading: true,
        tab: 'all',

        init() { setTimeout(() => { this.loading = false; }, 500); },

        items: [
            { id: 1, type: 'offers', read: false, title: 'Counter offer received', at: '2 min ago',
              body: 'Anita Sharma countered at ₹53.8L on PRC-2291 — ₹0.8L above your last offer.',
              action: 'Open room', href: '{{ route('negotiation.room') }}',
              chip: 'bg-amber-50 text-amber-600', path: 'M16.023 9.348h4.992V4.356m0 4.992-3.181-3.183a8.25 8.25 0 0 0-13.803 3.7M2.985 19.644v-4.992m0 0h4.992m-4.993 0 3.181 3.183a8.25 8.25 0 0 0 13.803-3.7' },

            { id: 2, type: 'system', read: false, title: 'Specialist assigned', at: '18 min ago',
              body: 'Vikram Rao accepted the assignment and joined your negotiation as mediator.',
              action: 'View specialist', href: '{{ route('specialists.index') }}',
              chip: 'bg-violet-50 text-violet-600', path: 'M15 19.128a9.38 9.38 0 0 0 2.625.372 9.337 9.337 0 0 0 4.121-.952 4.125 4.125 0 0 0-7.533-2.493M12 6.375a3.375 3.375 0 1 1-6.75 0 3.375 3.375 0 0 1 6.75 0Z' },

            { id: 3, type: 'messages', read: false, title: 'New message from Anita Sharma', at: '32 min ago',
              body: '“A quick close does help me. I can be flexible on the timeline, but not much below market value.”',
              action: 'Reply', href: '{{ route('negotiation.room') }}',
              chip: 'bg-brand-50 text-brand-600', path: 'M8.625 12a.375.375 0 1 1-.75 0 .375.375 0 0 1 .75 0Zm3.75 0a.375.375 0 1 1-.75 0 .375.375 0 0 1 .75 0Zm3.75 0a.375.375 0 1 1-.75 0 .375.375 0 0 1 .75 0Z' },

            { id: 4, type: 'system', read: false, title: 'Meeting link ready', at: '1 hr ago',
              body: 'Your negotiation room for PRC-6620 opens today at 5:00 PM.',
              action: 'View link', href: '{{ route('meeting.link') }}',
              chip: 'bg-brand-50 text-brand-600', path: 'M13.19 8.688a4.5 4.5 0 0 1 1.242 7.244l-4.5 4.5a4.5 4.5 0 0 1-6.364-6.364l1.757-1.757m13.35-.622 1.757-1.757a4.5 4.5 0 0 0-6.364-6.364l-4.5 4.5a4.5 4.5 0 0 0 1.242 7.244' },

            { id: 5, type: 'offers', read: true, title: 'Offer expiring soon', at: '3 hr ago',
              body: 'Your ₹45.5L offer on PRC-4417 expires in 2 hours without a seller response.',
              action: 'Review offer', href: '{{ route('buyer.negotiations') }}',
              chip: 'bg-rose-50 text-rose-600', path: 'M12 6v6h4.5m4.5 0a9 9 0 1 1-18 0 9 9 0 0 1 18 0Z' },

            { id: 6, type: 'offers', read: true, title: 'Offer accepted', at: 'Yesterday',
              body: 'PRC-8823 closed at ₹47.5L. Your agreement is ready to sign.',
              action: 'View summary', href: '{{ route('buyer.deal') }}',
              chip: 'bg-emerald-50 text-emerald-600', path: 'M9 12.75 11.25 15 15 9.75M21 12a9 9 0 1 1-18 0 9 9 0 0 1 18 0Z' },

            { id: 7, type: 'messages', read: true, title: 'Video call ended', at: '2 days ago',
              body: 'Your call with Anita Sharma and Vikram Rao lasted 12 min 40 sec.',
              action: 'Open room', href: '{{ route('negotiation.room') }}',
              chip: 'bg-violet-50 text-violet-600', path: 'm15.75 10.5 4.72-4.72a.75.75 0 0 1 1.28.53v11.38a.75.75 0 0 1-1.28.53l-4.72-4.72M4.5 18.75h9a2.25 2.25 0 0 0 2.25-2.25v-9a2.25 2.25 0 0 0-2.25-2.25h-9A2.25 2.25 0 0 0 2.25 7.5v9a2.25 2.25 0 0 0 2.25 2.25Z' },

            { id: 8, type: 'system', read: true, title: 'AI valuation updated', at: '3 days ago',
              body: 'Fair market value for Bandra West 3BHK moved to ₹54.0L across 12 comparables.',
              action: 'See report', href: '{{ route('negotiation.room') }}',
              chip: 'bg-slate-100 text-slate-600', path: 'M3 13.125C3 12.504 3.504 12 4.125 12h2.25c.621 0 1.125.504 1.125 1.125v6.75C7.5 20.496 6.996 21 6.375 21h-2.25A1.125 1.125 0 0 1 3 19.875v-6.75Z' },
        ],

        get unread() { return this.items.filter(n => !n.read).length; },

        get filtered() {
            if (this.tab === 'all') return this.items;
            if (this.tab === 'unread') return this.items.filter(n => !n.read);
            return this.items.filter(n => n.type === this.tab);
        },

        markAll() {
            this.items.forEach(n => { n.read = true; });
            this.toast('success', 'All caught up', 'Every notification is marked read.');
        },

        remove(n) {
            this.items = this.items.filter(x => x.id !== n.id);
            this.toast('info', 'Notification dismissed');
        },
    }));
});
</script>
@endpush
