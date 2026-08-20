@extends('layouts.dashboard')

@section('title', 'Settings · PropCid')
@section('role', 'buyer')

@section('content')
<div x-data="settingsPage()" class="px-4 sm:px-6 lg:px-8 py-6 max-w-[1100px] mx-auto">

    <x-page-header title="Settings" subtitle="Notifications, security and billing for your PropCid account."
                   :crumbs="[['Account', null], ['Settings', null]]" />

    <div class="grid lg:grid-cols-[13rem_minmax(0,1fr)] gap-5">

        {{-- ══════════════ Section nav ══════════════ --}}
        <nav class="lg:sticky lg:top-20 self-start w-full overflow-x-auto chat-scroll">
            <ul class="flex lg:flex-col gap-1 min-w-max lg:min-w-0">
                @foreach([
                    ['notifications', 'Notifications', 'bell'],
                    ['security', 'Security', 'lock-closed'],
                    ['billing', 'Billing', 'credit-card'],
                    ['preferences', 'Preferences', 'adjustments'],
                    ['danger', 'Danger zone', 'exclamation-triangle'],
                ] as [$key, $label, $icon])
                    <li>
                        <button type="button" @click="section = '{{ $key }}'"
                                class="w-full flex items-center gap-2.5 h-9 px-3 rounded-xl text-[13px] font-medium transition-all whitespace-nowrap"
                                :class="section === '{{ $key }}'
                                    ? '{{ $key === 'danger' ? 'bg-rose-50 text-rose-700 font-semibold' : 'bg-brand-50 text-brand-700 font-semibold' }}'
                                    : 'text-slate-600 hover:bg-slate-100/70'">
                            <x-icon name="{{ $icon }}" class="w-4 h-4 shrink-0"
                                    ::class="section === '{{ $key }}' ? '{{ $key === 'danger' ? 'text-rose-600' : 'text-brand-600' }}' : 'text-slate-400'" />
                            {{ $label }}
                        </button>
                    </li>
                @endforeach
            </ul>
        </nav>

        {{-- ══════════════ Panels ══════════════ --}}
        <div class="min-w-0 space-y-4">

            {{-- Notifications --}}
            <section x-show="section === 'notifications'" x-cloak class="rounded-2xl bg-white ring-1 ring-slate-900/5 shadow-sm p-5 animate-rise">
                <h2 class="text-[14px] font-bold text-slate-900">Notification preferences</h2>
                <p class="text-[12px] text-slate-500 mt-1 mb-5">Choose how PropCid reaches you for each event.</p>

                <div class="overflow-x-auto chat-scroll">
                    <table class="w-full min-w-[30rem]">
                        <thead>
                            <tr class="border-b border-slate-100">
                                <th class="text-left text-[10.5px] font-bold uppercase tracking-wider text-slate-400 pb-2.5">Event</th>
                                @foreach(['Email', 'Push', 'SMS'] as $channel)
                                    <th class="text-center text-[10.5px] font-bold uppercase tracking-wider text-slate-400 pb-2.5 w-20">{{ $channel }}</th>
                                @endforeach
                            </tr>
                        </thead>
                        <tbody class="divide-y divide-slate-50">
                            <template x-for="row in prefs" :key="row.key">
                                <tr>
                                    <td class="py-3 pr-4">
                                        <p class="text-[12.5px] font-semibold text-slate-800" x-text="row.label"></p>
                                        <p class="text-[11px] text-slate-400 mt-0.5" x-text="row.hint"></p>
                                    </td>
                                    <template x-for="ch in ['email', 'push', 'sms']" :key="ch">
                                        <td class="py-3 text-center">
                                            <button type="button" @click="row[ch] = !row[ch]"
                                                    class="relative w-9 h-5 rounded-full transition-colors duration-200 align-middle"
                                                    :class="row[ch] ? 'bg-brand-500' : 'bg-slate-200'"
                                                    :aria-pressed="row[ch]">
                                                <span class="absolute top-0.5 left-0.5 w-4 h-4 rounded-full bg-white shadow transition-transform duration-200"
                                                      :class="row[ch] ? 'translate-x-4' : ''"></span>
                                            </button>
                                        </td>
                                    </template>
                                </tr>
                            </template>
                        </tbody>
                    </table>
                </div>

                <div class="flex justify-end gap-2 mt-5 pt-4 border-t border-slate-100">
                    <x-button variant="outline" size="md" @click="reset()">Reset</x-button>
                    <x-button variant="primary" size="md" icon="check" @click="save('Notification preferences')">Save</x-button>
                </div>
            </section>

            {{-- Security --}}
            <section x-show="section === 'security'" x-cloak class="space-y-4 animate-rise">
                <div class="rounded-2xl bg-white ring-1 ring-slate-900/5 shadow-sm p-5">
                    <h2 class="text-[14px] font-bold text-slate-900">Password</h2>
                    <p class="text-[12px] text-slate-500 mt-1 mb-5">Use at least 8 characters with a mix of letters and numbers.</p>

                    <div class="grid sm:grid-cols-2 gap-4">
                        <x-input label="Current password" type="password" icon="lock-closed" placeholder="••••••••" />
                        <x-input label="New password" type="password" icon="lock-closed" placeholder="••••••••" />
                    </div>

                    <div class="flex justify-end mt-5">
                        <x-button variant="primary" size="md" icon="check" @click="save('Password')">Update password</x-button>
                    </div>
                </div>

                <div class="rounded-2xl bg-white ring-1 ring-slate-900/5 shadow-sm p-5">
                    <div class="flex items-start justify-between gap-4">
                        <div class="min-w-0">
                            <h2 class="text-[14px] font-bold text-slate-900">Two-factor authentication</h2>
                            <p class="text-[12px] text-slate-500 mt-1">
                                Require a one-time code when signing in from a new device.
                            </p>
                        </div>
                        <button type="button" @click="twoFactor = !twoFactor"
                                class="relative w-11 h-6 rounded-full shrink-0 transition-colors duration-200"
                                :class="twoFactor ? 'bg-emerald-500' : 'bg-slate-200'">
                            <span class="absolute top-0.5 left-0.5 w-5 h-5 rounded-full bg-white shadow transition-transform duration-200"
                                  :class="twoFactor ? 'translate-x-5' : ''"></span>
                        </button>
                    </div>

                    <div x-show="twoFactor" x-cloak x-transition class="mt-4 flex items-start gap-2 px-3 py-2.5 rounded-xl bg-emerald-50 ring-1 ring-emerald-100">
                        <x-icon name="shield-check" class="w-3.5 h-3.5 text-emerald-500 mt-0.5 shrink-0" />
                        <p class="text-[11px] text-emerald-700 leading-snug">
                            Two-factor is on. Recovery codes were emailed when you enabled it.
                        </p>
                    </div>
                </div>

                <div class="rounded-2xl bg-white ring-1 ring-slate-900/5 shadow-sm p-5">
                    <h2 class="text-[14px] font-bold text-slate-900 mb-4">Active sessions</h2>
                    <ul class="space-y-2">
                        <template x-for="s in sessions" :key="s.id">
                            <li class="flex items-center gap-3 rounded-xl bg-slate-50 ring-1 ring-slate-100 px-3.5 py-3">
                                <span class="w-9 h-9 rounded-lg bg-white ring-1 ring-slate-200 text-slate-500 flex items-center justify-center shrink-0">
                                    <x-icon name="device-phone" class="w-4 h-4" x-show="s.mobile" />
                                    <x-icon name="computer-desktop" class="w-4 h-4" x-show="!s.mobile" />
                                </span>
                                <div class="min-w-0 flex-1">
                                    <p class="text-[12.5px] font-semibold text-slate-800 truncate">
                                        <span x-text="s.device"></span>
                                        <span x-show="s.current" class="ml-1.5 px-1.5 py-0.5 rounded bg-emerald-50 text-emerald-700 text-[9px] font-bold uppercase">This device</span>
                                    </p>
                                    <p class="text-[11px] text-slate-400 truncate" x-text="s.location + ' · ' + s.at"></p>
                                </div>
                                <button type="button" x-show="!s.current" @click="revoke(s)"
                                        class="text-[11.5px] font-bold text-rose-600 hover:text-rose-700 shrink-0">Revoke</button>
                            </li>
                        </template>
                    </ul>
                </div>
            </section>

            {{-- Billing --}}
            <section x-show="section === 'billing'" x-cloak class="space-y-4 animate-rise">
                <div class="rounded-2xl bg-gradient-to-br from-brand-500 to-violet-600 text-white p-5 relative overflow-hidden">
                    <span class="pointer-events-none absolute -top-12 -right-8 w-44 h-44 rounded-full bg-white/10 blur-2xl"></span>
                    <div class="relative flex flex-wrap items-end justify-between gap-4">
                        <div>
                            <span class="inline-flex items-center h-6 px-2.5 rounded-full bg-white/15 text-[10.5px] font-bold">Current plan</span>
                            <p class="text-[26px] font-extrabold mt-3 leading-none">Premium</p>
                            <p class="text-[12px] text-white/70 mt-2">₹999 per deal · specialist included</p>
                        </div>
                        <x-button variant="soft" size="md" class="bg-white text-brand-600 hover:bg-brand-50" as="a" href="{{ route('pricing.index') }}">
                            Change plan
                        </x-button>
                    </div>
                </div>

                <x-data-table title="Billing history" :columns="['Invoice', 'Deal', 'Amount', 'Date', '']">
                    <template x-for="inv in invoices" :key="inv.id">
                        <tr class="hover:bg-slate-50/70 transition-colors">
                            <td class="px-4 sm:px-5 py-3.5 text-[12.5px] font-semibold text-slate-800" x-text="inv.id"></td>
                            <td class="px-4 sm:px-5 py-3.5 text-[12.5px] text-slate-500" x-text="inv.deal"></td>
                            <td class="px-4 sm:px-5 py-3.5 text-[13px] font-bold text-slate-900 tabular-nums" x-text="inv.amount"></td>
                            <td class="px-4 sm:px-5 py-3.5 text-[12px] text-slate-400 whitespace-nowrap" x-text="inv.date"></td>
                            <td class="px-4 sm:px-5 py-3.5 text-right">
                                <button type="button" @click="toast('info', 'Download', inv.id + ' — wire to your invoice storage.')"
                                        class="text-[12px] font-semibold text-brand-600 hover:text-brand-700">Download</button>
                            </td>
                        </tr>
                    </template>
                </x-data-table>
            </section>

            {{-- Preferences --}}
            <section x-show="section === 'preferences'" x-cloak class="rounded-2xl bg-white ring-1 ring-slate-900/5 shadow-sm p-5 animate-rise">
                <h2 class="text-[14px] font-bold text-slate-900">Preferences</h2>
                <p class="text-[12px] text-slate-500 mt-1 mb-5">Language, currency and display options.</p>

                <div class="grid sm:grid-cols-2 gap-4">
                    <x-filter-select label="Language" model="prefsUi.language" icon="globe-alt"
                                     :options="[['value'=>'en','label'=>'English'],['value'=>'hi','label'=>'हिन्दी'],['value'=>'mr','label'=>'मराठी']]" />
                    <x-filter-select label="Currency display" model="prefsUi.currency" icon="currency-rupee"
                                     :options="[['value'=>'lakh','label'=>'Lakhs (₹53.8L)'],['value'=>'full','label'=>'Full (₹53,80,000)']]" />
                </div>

                <div class="space-y-3 mt-5 pt-4 border-t border-slate-100">
                    <template x-for="t in toggles" :key="t.key">
                        <div class="flex items-start justify-between gap-4">
                            <div class="min-w-0">
                                <p class="text-[12.5px] font-semibold text-slate-800" x-text="t.label"></p>
                                <p class="text-[11px] text-slate-400 mt-0.5" x-text="t.hint"></p>
                            </div>
                            <button type="button" @click="t.on = !t.on"
                                    class="relative w-11 h-6 rounded-full shrink-0 transition-colors duration-200"
                                    :class="t.on ? 'bg-brand-500' : 'bg-slate-200'">
                                <span class="absolute top-0.5 left-0.5 w-5 h-5 rounded-full bg-white shadow transition-transform duration-200"
                                      :class="t.on ? 'translate-x-5' : ''"></span>
                            </button>
                        </div>
                    </template>
                </div>

                <div class="flex justify-end mt-5 pt-4 border-t border-slate-100">
                    <x-button variant="primary" size="md" icon="check" @click="save('Preferences')">Save preferences</x-button>
                </div>
            </section>

            {{-- Danger --}}
            <section x-show="section === 'danger'" x-cloak class="rounded-2xl bg-white ring-1 ring-rose-200 shadow-sm p-5 animate-rise">
                <h2 class="text-[14px] font-bold text-rose-700">Danger zone</h2>
                <p class="text-[12px] text-slate-500 mt-1 mb-5">These actions cannot be undone.</p>

                <div class="space-y-3">
                    <div class="flex flex-wrap items-center justify-between gap-3 rounded-xl bg-rose-50/60 ring-1 ring-rose-100 px-4 py-3.5">
                        <div class="min-w-0">
                            <p class="text-[12.5px] font-bold text-slate-800">Pause my account</p>
                            <p class="text-[11px] text-slate-500 mt-0.5">Hide your profile and stop new offers. Reversible any time.</p>
                        </div>
                        <x-button variant="outline" size="sm" @click="toast('warn', 'Account paused', 'Reversible from this page.')">Pause</x-button>
                    </div>

                    <div class="flex flex-wrap items-center justify-between gap-3 rounded-xl bg-rose-50/60 ring-1 ring-rose-100 px-4 py-3.5">
                        <div class="min-w-0">
                            <p class="text-[12.5px] font-bold text-slate-800">Delete my account</p>
                            <p class="text-[11px] text-slate-500 mt-0.5">Permanently removes your profile, offers and history.</p>
                        </div>
                        <x-button variant="danger" size="sm" icon="trash" @click="deleteModal = true">Delete</x-button>
                    </div>
                </div>
            </section>
        </div>
    </div>

    {{-- Delete confirmation --}}
    <x-modal show="deleteModal" icon="exclamation-triangle" tone="red" max-width="max-w-md"
             title="Delete your account?"
             subtitle="This removes your profile, offers and negotiation history permanently.">
        <div class="rounded-xl bg-rose-50 ring-1 ring-rose-100 px-3.5 py-3">
            <p class="text-[11.5px] text-rose-700 leading-snug">
                You have <span class="font-bold">2 active negotiations</span>. Deleting withdraws
                those offers and notifies the sellers.
            </p>
        </div>

        <div class="mt-4">
            <x-input label="Type DELETE to confirm" x-model="deleteConfirm" placeholder="DELETE" />
        </div>

        <x-slot:footer>
            <x-button variant="outline" @click="deleteModal = false; deleteConfirm = ''">Cancel</x-button>
            <x-button variant="danger" icon="trash" ::disabled="deleteConfirm !== 'DELETE'"
                      @click="deleteModal = false; deleteConfirm = ''; toast('error', 'Account deletion', 'Wire this to your account service.')">
                Delete permanently
            </x-button>
        </x-slot:footer>
    </x-modal>
</div>
@endsection

@push('scripts')
<script>
document.addEventListener('alpine:init', () => {
    Alpine.data('settingsPage', () => ({
        section: 'notifications',
        twoFactor: true,
        deleteModal: false,
        deleteConfirm: '',
        prefsUi: { language: 'en', currency: 'lakh' },

        defaults: [
            { key: 'offers',   label: 'Offers and counters',   hint: 'Every time a party moves on price',      email: true,  push: true,  sms: true },
            { key: 'messages', label: 'Chat messages',         hint: 'New messages in a negotiation room',     email: false, push: true,  sms: false },
            { key: 'calls',    label: 'Video call invites',    hint: 'When someone starts a call',             email: true,  push: true,  sms: false },
            { key: 'expiry',   label: 'Expiry reminders',      hint: 'Two hours before an offer lapses',       email: true,  push: true,  sms: true },
            { key: 'digest',   label: 'Weekly summary',        hint: 'Monday round-up of your deal activity',  email: true,  push: false, sms: false },
            { key: 'product',  label: 'Product news',          hint: 'Occasional feature announcements',       email: false, push: false, sms: false },
        ],
        prefs: [],

        toggles: [
            { key: 'ai',      label: 'AI negotiation coaching', hint: 'Show live suggestions while you type an offer.', on: true },
            { key: 'compact', label: 'Compact tables',          hint: 'Fit more rows on screen in dashboards.',         on: false },
            { key: 'sound',   label: 'Sound alerts',            hint: 'Play a chime for new messages in a live room.',  on: true },
        ],

        sessions: [
            { id: 1, device: 'Chrome on Windows', location: 'Mumbai, IN',  at: 'Active now',   mobile: false, current: true },
            { id: 2, device: 'PropCid iOS app',   location: 'Mumbai, IN',  at: '2 hours ago',  mobile: true,  current: false },
            { id: 3, device: 'Safari on macOS',   location: 'Pune, IN',    at: '5 days ago',   mobile: false, current: false },
        ],

        invoices: [
            { id: 'INV-20826', deal: 'PRC-8823 · Lakefront Home', amount: '₹999', date: '12 Aug 2026' },
            { id: 'INV-19744', deal: 'PRC-7714 · Corner Unit',    amount: '₹999', date: '28 Jul 2026' },
            { id: 'INV-18902', deal: 'PRC-5540 · Park Residency', amount: '₹499', date: '19 Jul 2026' },
        ],

        init() { this.prefs = JSON.parse(JSON.stringify(this.defaults)); },

        reset() { this.prefs = JSON.parse(JSON.stringify(this.defaults)); this.toast('info', 'Reset', 'Preferences restored to defaults.'); },

        // Stands in for PATCH /settings.
        save(what) { this.toast('success', what + ' saved', 'Your changes are live.'); },

        revoke(s) {
            this.sessions = this.sessions.filter(x => x.id !== s.id);
            this.toast('warn', 'Session revoked', s.device + ' has been signed out.');
        },
    }));
});
</script>
@endpush
