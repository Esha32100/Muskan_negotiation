{{--
    Workspace — Meetings.

    Role-aware schedule. Specialists get a heavier week view because their day is the
    schedule; buyers and sellers get the upcoming list first, since they typically have
    one or two sessions rather than a calendar to manage.
--}}
@extends('layouts.dashboard')

@php $role = in_array(request('role'), ['buyer', 'seller', 'specialist']) ? request('role') : 'buyer'; @endphp

@section('title', ($role === 'specialist' ? 'Meeting schedule' : 'Meetings') . ' · PropCid')
@section('role', $role)

@section('content')
<div x-data="workspaceMeetings('{{ $role }}')" class="px-4 sm:px-6 lg:px-8 py-6 max-w-[1600px] mx-auto">

    <x-page-header :title="$role === 'specialist' ? 'Meeting schedule' : 'Meetings'"
                   subtitle="Negotiation sessions, site visits and calls across your live deals."
                   :crumbs="[[ucfirst($role), route($role . '.dashboard')], ['Meetings', null]]">
        <x-slot:actions>
            <x-button variant="outline" size="md" icon="link" as="a" href="{{ route('meeting.link') }}" class="hidden sm:inline-flex">
                Meeting link
            </x-button>
            <x-button variant="primary" size="md" icon="plus-circle" @click="scheduleOpen = true">
                Schedule session
            </x-button>
        </x-slot:actions>
    </x-page-header>

    {{-- ══════════════ Stats ══════════════ --}}
    <div class="grid grid-cols-2 lg:grid-cols-4 gap-3">
        <x-stat-card label="Today" value-expr="counts.today" value="0" icon="clock" tone="brand" hint="sessions scheduled" />
        <x-stat-card label="This week" value-expr="counts.week" value="0" icon="calendar-days" tone="violet" hint="across all deals" />
        <x-stat-card label="Awaiting confirmation" value-expr="counts.pending" value="0" icon="exclamation-triangle" tone="amber" hint="need a reply" />
        <x-stat-card label="Completed" value-expr="counts.done" value="0" icon="check-circle" tone="green" hint="all time" />
    </div>

    {{-- ══════════════ Next up ══════════════ --}}
    <template x-if="!loading && nextUp">
        <section class="relative overflow-hidden rounded-2xl bg-gradient-to-br from-brand-500 to-violet-600 p-4 sm:p-5 mt-4 text-white">
            <span class="pointer-events-none absolute -top-12 -right-12 w-40 h-40 rounded-full bg-white/10 blur-2xl"></span>

            <div class="relative flex flex-wrap items-center justify-between gap-4">
                <div class="min-w-0">
                    <p class="text-[10.5px] font-bold uppercase tracking-wider text-white/60">Next session</p>
                    <p class="text-[17px] sm:text-[19px] font-extrabold mt-1 truncate" x-text="nextUp.title"></p>
                    <p class="text-[12px] text-white/75 mt-1">
                        <span x-text="nextUp.when"></span>
                        <span class="mx-1.5 text-white/30">·</span>
                        with <span class="font-semibold text-white" x-text="nextUp.with"></span>
                        <span class="mx-1.5 text-white/30">·</span>
                        <span x-text="nextUp.property"></span>
                    </p>
                </div>

                <div class="flex items-center gap-3 shrink-0">
                    <div class="text-right">
                        <p class="text-[10.5px] font-bold uppercase tracking-wider text-white/60">Starts in</p>
                        <p class="text-[19px] font-extrabold tabular-nums" x-text="countdown"></p>
                    </div>
                    <x-button variant="dark" size="md" icon="video-camera" as="a" href="{{ route('meeting.video') }}"
                              class="!bg-white !text-brand-600 hover:!bg-brand-50">
                        Join now
                    </x-button>
                </div>
            </div>
        </section>
    </template>

    {{-- ══════════════ Filters ══════════════ --}}
    <div class="flex flex-wrap items-center gap-3 mt-4">
        <x-tabs model="tab" class="shrink-0"
                :items="[['upcoming','Upcoming'],['pending','Awaiting'],['past','Past'],['all','All']]" />

        <x-filter-select model="mode" align="right" class="w-full sm:w-44" label="" icon="funnel"
                         :options="[
                            ['value' => '',       'label' => 'Any type'],
                            ['value' => 'video',  'label' => 'Video call'],
                            ['value' => 'call',   'label' => 'Phone call'],
                            ['value' => 'onsite', 'label' => 'Site visit'],
                         ]" />
    </div>

    {{-- ══════════════ List ══════════════ --}}
    <template x-if="loading"><div class="mt-4"><x-skeleton type="cards" :rows="4" /></div></template>

    <template x-if="!loading">
        <div class="mt-4">
            <template x-if="filtered.length">
                <div class="grid md:grid-cols-2 xl:grid-cols-3 gap-3">
                    <template x-for="m in filtered" :key="m.id">
                        <div class="animate-rise">
                            {{-- The card is driven entirely by Alpine, so it is rendered inline
                                 rather than through <x-meeting-card>, which takes PHP props. --}}
                            <article class="group rounded-2xl bg-white ring-1 ring-slate-900/5 shadow-sm p-4 transition-all duration-200 hover:shadow-md hover:ring-slate-900/10 h-full flex flex-col">
                                <div class="flex items-start justify-between gap-3">
                                    <div class="flex items-start gap-3 min-w-0">
                                        <span class="w-10 h-10 rounded-xl flex items-center justify-center shrink-0" :class="m.past ? 'bg-slate-100 text-slate-400' : 'bg-brand-50 text-brand-600'">
                                            <svg class="w-[18px] h-[18px]" fill="none" viewBox="0 0 24 24" stroke-width="1.7" stroke="currentColor">
                                                <path stroke-linecap="round" stroke-linejoin="round" :d="m.iconPath" />
                                            </svg>
                                        </span>
                                        <div class="min-w-0">
                                            <h3 class="text-[13.5px] font-bold text-slate-900 leading-snug truncate" x-text="m.title"></h3>
                                            <p class="text-[11.5px] text-slate-500 mt-0.5">
                                                <span x-text="m.when"></span>
                                                <span class="text-slate-300 mx-1">·</span><span x-text="m.duration"></span>
                                            </p>
                                            <p class="text-[11px] text-slate-400 mt-0.5 truncate" x-text="m.property"></p>
                                        </div>
                                    </div>
                                    <span class="inline-flex items-center h-6 px-2.5 rounded-full text-[10.5px] font-bold ring-1 ring-inset shrink-0 whitespace-nowrap"
                                          :class="m.chip" x-text="m.statusLabel"></span>
                                </div>

                                <div class="flex items-center gap-2.5 mt-3.5 pt-3.5 border-t border-slate-100">
                                    <span class="w-7 h-7 rounded-full bg-slate-100 text-slate-500 flex items-center justify-center text-[10px] font-bold shrink-0"
                                          x-text="m.initials"></span>
                                    <p class="text-[12px] text-slate-600 min-w-0 truncate">
                                        with <span class="font-semibold text-slate-800" x-text="m.with"></span>
                                        <span class="text-slate-400" x-text="' · ' + m.withRole"></span>
                                    </p>
                                    <span x-show="m.countdown && !m.past" class="ml-auto flex items-center gap-1 text-[11px] font-bold text-brand-600 shrink-0">
                                        <x-icon name="clock" class="w-3 h-3" /><span x-text="m.countdown"></span>
                                    </span>
                                </div>

                                <div class="flex flex-wrap items-center gap-2 mt-3.5 pt-0 mt-auto">
                                    <template x-if="!m.past">
                                        <div class="flex gap-2 w-full pt-3.5">
                                            <x-button variant="primary" size="sm" icon="video-camera" as="a" href="{{ route('meeting.video') }}" class="flex-1">
                                                Join
                                            </x-button>
                                            <x-button variant="outline" size="sm" icon="calendar-days" @click="reschedule(m)">
                                                Move
                                            </x-button>
                                        </div>
                                    </template>
                                    <template x-if="m.past">
                                        <div class="w-full pt-3.5">
                                            <x-button variant="outline" size="sm" icon="document-text" block
                                                      @click="toast('info', 'Session notes', m.title)">
                                                View notes
                                            </x-button>
                                        </div>
                                    </template>
                                </div>
                            </article>
                        </div>
                    </template>
                </div>
            </template>

            <template x-if="!filtered.length">
                <x-empty-state icon="calendar-days" title="Nothing scheduled here"
                               message="No sessions match this filter. Schedule one, or switch tabs.">
                    <x-slot:actions>
                        <x-button variant="primary" size="md" icon="plus-circle" @click="scheduleOpen = true">Schedule session</x-button>
                        <x-button variant="outline" size="md" @click="tab = 'all'; mode = ''">Show everything</x-button>
                    </x-slot:actions>
                </x-empty-state>
            </template>
        </div>
    </template>

    {{-- ══════════════ Schedule ══════════════ --}}
    <x-modal show="scheduleOpen" title="Schedule a session" icon="calendar-days" tone="brand"
             subtitle="Propose a time — the other party confirms before it is locked in.">
        <div class="space-y-4">
            <x-input label="What is this session about?" x-model="form.title" icon="pencil-square"
                     placeholder="e.g. Counter offer review" />

            <div class="grid sm:grid-cols-2 gap-4">
                <x-input label="Date" type="date" x-model="form.date" icon="calendar-days" />
                <x-input label="Time" type="time" x-model="form.time" icon="clock" />
            </div>

            <div>
                <p class="text-xs font-semibold text-slate-700 mb-2">Session type</p>
                <div class="grid grid-cols-3 gap-2.5">
                    @foreach([
                        ['video',  'Video call', 'video-camera'],
                        ['call',   'Phone call', 'phone'],
                        ['onsite', 'Site visit', 'map-pin'],
                    ] as [$value, $label, $icon])
                        <x-choice-card model="form.mode" :value="$value" :label="$label" :icon="$icon" />
                    @endforeach
                </div>
            </div>

            <x-filter-select label="Duration" model="form.duration" icon="clock"
                             :options="[
                                ['value' => '30 min', 'label' => '30 minutes'],
                                ['value' => '45 min', 'label' => '45 minutes'],
                                ['value' => '60 min', 'label' => '1 hour'],
                             ]" />
        </div>

        <x-slot:footer>
            <x-button variant="outline" size="md" @click="scheduleOpen = false">Cancel</x-button>
            <x-button variant="primary" size="md" icon="paper-airplane" @click="commitSchedule()">Send invite</x-button>
        </x-slot:footer>
    </x-modal>
</div>
@endsection

@push('scripts')
<script>
document.addEventListener('alpine:init', () => {
    Alpine.data('workspaceMeetings', (role = 'buyer') => ({
        loading: true,
        tab: 'upcoming',
        mode: '',
        scheduleOpen: false,
        seq: 100,
        form: { title: '', date: '', time: '17:00', mode: 'video', duration: '30 min' },

        init() {
            this.meetings = this.seed(role);
            setTimeout(() => { this.loading = false; }, 450);
        },

        paths: {
            video:  'm15.75 10.5 4.72-4.72a.75.75 0 0 1 1.28.53v11.38a.75.75 0 0 1-1.28.53l-4.72-4.72M4.5 18.75h9a2.25 2.25 0 0 0 2.25-2.25v-9a2.25 2.25 0 0 0-2.25-2.25h-9A2.25 2.25 0 0 0 2.25 7.5v9a2.25 2.25 0 0 0 2.25 2.25Z',
            call:   'M2.25 6.75c0 8.284 6.716 15 15 15h2.25a2.25 2.25 0 0 0 2.25-2.25v-1.372c0-.516-.351-.966-.852-1.091l-4.423-1.106c-.44-.11-.902.055-1.173.417l-.97 1.293c-.282.376-.769.542-1.21.38a12.035 12.035 0 0 1-7.143-7.143c-.162-.441.004-.928.38-1.21l1.293-.97c.363-.271.527-.734.417-1.173L6.963 3.102a1.125 1.125 0 0 0-1.091-.852H4.5A2.25 2.25 0 0 0 2.25 4.5v2.25Z',
            onsite: 'M15 10.5a3 3 0 1 1-6 0 3 3 0 0 1 6 0Z M19.5 10.5c0 7.142-7.5 11.25-7.5 11.25S4.5 17.642 4.5 10.5a7.5 7.5 0 1 1 15 0Z',
        },

        statuses: {
            confirmed: ['Confirmed', 'bg-emerald-50 text-emerald-700 ring-emerald-200'],
            pending:   ['Awaiting confirmation', 'bg-amber-50 text-amber-700 ring-amber-200'],
            done:      ['Completed', 'bg-slate-100 text-slate-600 ring-slate-200'],
            cancelled: ['Cancelled', 'bg-rose-50 text-rose-700 ring-rose-200'],
        },

        /* Counterparties differ per role — a specialist meets both sides. */
        meetings: [],

        seed(role) {
            const buyer = [
                { title: 'Counter offer review', when: 'Today · 5:00 PM', with: 'Anita Sharma', withRole: 'Seller', initials: 'AS', property: 'PRC-2291 · 3BHK Sea-View', status: 'confirmed', mode: 'video', duration: '30 min', countdown: 'in 3 hrs', bucket: 'today' },
                { title: 'Specialist briefing', when: 'Tomorrow · 11:00 AM', with: 'Vikram Rao', withRole: 'Specialist', initials: 'VR', property: 'PRC-2291 · 3BHK Sea-View', status: 'confirmed', mode: 'call', duration: '30 min', countdown: 'in 1 day', bucket: 'week' },
                { title: 'Site visit', when: 'Sat 14 Mar · 10:30 AM', with: 'Rajesh Kumar', withRole: 'Seller', initials: 'RK', property: 'PRC-4417 · 2BHK Garden', status: 'pending', mode: 'onsite', duration: '45 min', countdown: null, bucket: 'week' },
                { title: 'Opening negotiation', when: '8 Mar · 4:00 PM', with: 'Anita Sharma', withRole: 'Seller', initials: 'AS', property: 'PRC-2291 · 3BHK Sea-View', status: 'done', mode: 'video', duration: '30 min', countdown: null, bucket: 'past' },
                { title: 'Budget discussion', when: '2 Mar · 6:00 PM', with: 'Vikram Rao', withRole: 'Specialist', initials: 'VR', property: 'PRC-6620 · 4BHK Sky Villa', status: 'cancelled', mode: 'call', duration: '30 min', countdown: null, bucket: 'past' },
            ];

            const seller = [
                { title: 'Counter offer review', when: 'Today · 5:00 PM', with: 'Rohan Mehta', withRole: 'Buyer', initials: 'RM', property: 'PRC-2291 · 3BHK Sea-View', status: 'confirmed', mode: 'video', duration: '30 min', countdown: 'in 3 hrs', bucket: 'today' },
                { title: 'Buyer site visit', when: 'Tomorrow · 6:00 PM', with: 'Sneha Kapoor', withRole: 'Buyer', initials: 'SK', property: 'PRC-6620 · 4BHK Sky Villa', status: 'pending', mode: 'onsite', duration: '45 min', countdown: null, bucket: 'week' },
                { title: 'Specialist sync', when: 'Fri 13 Mar · 3:00 PM', with: 'Vikram Rao', withRole: 'Specialist', initials: 'VR', property: 'PRC-2291 · 3BHK Sea-View', status: 'confirmed', mode: 'call', duration: '30 min', countdown: 'in 2 days', bucket: 'week' },
                { title: 'Opening negotiation', when: '8 Mar · 4:00 PM', with: 'Rohan Mehta', withRole: 'Buyer', initials: 'RM', property: 'PRC-2291 · 3BHK Sea-View', status: 'done', mode: 'video', duration: '30 min', countdown: null, bucket: 'past' },
            ];

            const specialist = [
                { title: 'Mediation — round 4', when: 'Today · 5:00 PM', with: 'Rohan & Anita', withRole: 'Both parties', initials: 'RA', property: 'PRC-2291 · 3BHK Sea-View', status: 'confirmed', mode: 'video', duration: '45 min', countdown: 'in 3 hrs', bucket: 'today' },
                { title: 'Buyer briefing', when: 'Today · 7:00 PM', with: 'Sneha Kapoor', withRole: 'Buyer', initials: 'SK', property: 'PRC-6620 · 4BHK Sky Villa', status: 'confirmed', mode: 'call', duration: '30 min', countdown: 'in 5 hrs', bucket: 'today' },
                { title: 'Seller expectations call', when: 'Tomorrow · 11:00 AM', with: 'Rajesh Kumar', withRole: 'Seller', initials: 'RK', property: 'PRC-4417 · 2BHK Garden', status: 'pending', mode: 'call', duration: '30 min', countdown: null, bucket: 'week' },
                { title: 'Joint site walkthrough', when: 'Sat 14 Mar · 10:30 AM', with: 'Both parties', withRole: 'Buyer + seller', initials: 'BP', property: 'PRC-1180 · 2BHK Metro Corner', status: 'confirmed', mode: 'onsite', duration: '60 min', countdown: 'in 3 days', bucket: 'week' },
                { title: 'Closing review', when: '9 Mar · 2:00 PM', with: 'Rohan & Anita', withRole: 'Both parties', initials: 'RA', property: 'PRC-8823 · 3BHK Lakefront', status: 'done', mode: 'video', duration: '45 min', countdown: null, bucket: 'past' },
                { title: 'Deal debrief', when: '5 Mar · 12:00 PM', with: 'PropCid Ops', withRole: 'Platform', initials: 'PC', property: 'PRC-8823 · 3BHK Lakefront', status: 'done', mode: 'call', duration: '30 min', countdown: null, bucket: 'past' },
            ];

            return ({ buyer, seller, specialist }[role] ?? buyer)
                .map((m, i) => ({ ...m, id: i + 1 }));
        },

        get decorated() {
            return this.meetings.map(m => {
                const [statusLabel, chip] = this.statuses[m.status] ?? this.statuses.confirmed;
                return {
                    ...m,
                    statusLabel,
                    chip,
                    iconPath: this.paths[m.mode] ?? this.paths.video,
                    past: m.status === 'done' || m.status === 'cancelled',
                };
            });
        },

        get filtered() {
            return this.decorated
                .filter(m => {
                    if (this.tab === 'all') return true;
                    if (this.tab === 'past') return m.past;
                    if (this.tab === 'pending') return m.status === 'pending';
                    return ! m.past;                      // upcoming
                })
                .filter(m => ! this.mode || m.mode === this.mode);
        },

        get nextUp() {
            return this.decorated.find(m => ! m.past && m.status === 'confirmed') ?? null;
        },

        get countdown() {
            return this.nextUp?.countdown?.replace('in ', '') ?? '—';
        },

        get counts() {
            return {
                today:   this.decorated.filter(m => m.bucket === 'today' && ! m.past).length,
                week:    this.decorated.filter(m => ! m.past).length,
                pending: this.decorated.filter(m => m.status === 'pending').length,
                done:    this.decorated.filter(m => m.status === 'done').length,
            };
        },

        reschedule(m) {
            this.form.title = m.title;
            this.form.mode = m.mode;
            this.form.duration = m.duration;
            this.scheduleOpen = true;
        },

        commitSchedule() {
            if (! this.form.title.trim()) {
                this.toast('warn', 'Add a subject', 'Say what the session is about.');
                return;
            }
            if (! this.form.date) {
                this.toast('warn', 'Pick a date', 'A session needs a date and time.');
                return;
            }

            this.meetings.unshift({
                id: ++this.seq,
                title: this.form.title.trim(),
                when: this.form.date + ' · ' + this.form.time,
                with: 'Pending invitee',
                withRole: 'Awaiting reply',
                initials: '··',
                property: 'PRC-2291 · 3BHK Sea-View',
                status: 'pending',
                mode: this.form.mode,
                duration: this.form.duration,
                countdown: null,
                bucket: 'week',
            });

            this.toast('success', 'Invite sent', 'They will confirm or propose another time.');
            this.scheduleOpen = false;
            this.form.title = '';
            this.form.date = '';
        },
    }));
});
</script>
@endpush
