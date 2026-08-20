@extends('layouts.dashboard')

@section('title', 'Meeting link · PropCid')
@section('role', 'buyer')

@section('content')
<div x-data="meetingLinkPage()" class="px-4 sm:px-6 lg:px-8 py-6 max-w-[1000px] mx-auto">

    <x-page-header title="Meeting link" badge="Scheduled" badge-color="brand"
                   subtitle="Share this link with the seller and your specialist. It opens the negotiation room at the scheduled time."
                   :crumbs="[['Negotiation', null], ['Meeting link', null]]" />

    <div class="grid lg:grid-cols-3 gap-4">

        {{-- ══════════════ The link ══════════════ --}}
        <div class="lg:col-span-2 min-w-0 space-y-4">
            <section class="rounded-2xl bg-white ring-1 ring-slate-900/5 shadow-sm p-5">
                <div class="flex items-center gap-2.5 mb-4">
                    <span class="w-9 h-9 rounded-xl bg-brand-50 text-brand-600 flex items-center justify-center">
                        <x-icon name="link" class="w-4 h-4" />
                    </span>
                    <div>
                        <h2 class="text-[14px] font-bold text-slate-900">Your room link</h2>
                        <p class="text-[11.5px] text-slate-400">Valid until 24 hours after the slot</p>
                    </div>
                </div>

                <div class="flex flex-col sm:flex-row gap-2">
                    <div class="flex-1 min-w-0 flex items-center gap-2 h-12 px-3.5 rounded-xl bg-slate-50 ring-1 ring-slate-200">
                        <x-icon name="link" class="w-4 h-4 text-slate-400 shrink-0" />
                        <input type="text" readonly :value="link" x-ref="linkField" @focus="$event.target.select()"
                               class="flex-1 min-w-0 bg-transparent text-[13px] font-medium text-slate-700 focus:outline-none">
                    </div>

                    <div class="flex gap-2 shrink-0">
                        <x-button variant="dark" size="lg" @click="copy()" class="flex-1 sm:flex-none">
                            <x-icon name="check" class="w-4 h-4" stroke="2.5" x-show="copied" x-cloak />
                            <x-icon name="clipboard" class="w-4 h-4" x-show="!copied" />
                            <span x-text="copied ? 'Copied' : 'Copy'"></span>
                        </x-button>
                        <x-button variant="primary" size="lg" icon="video-camera" as="a" href="{{ route('meeting.video') }}" class="flex-1 sm:flex-none">
                            Join now
                        </x-button>
                    </div>
                </div>

                {{-- Share --}}
                <div class="flex flex-wrap items-center gap-2 mt-4 pt-4 border-t border-slate-100">
                    <span class="text-[11.5px] font-semibold text-slate-500 mr-1">Share via</span>
                    @foreach([['Email', 'envelope'], ['WhatsApp', 'chat-bubble'], ['SMS', 'device-phone'], ['Calendar', 'calendar-days']] as [$label, $icon])
                        <button type="button" @click="share('{{ $label }}')"
                                class="inline-flex items-center gap-1.5 h-8 px-3 rounded-lg bg-slate-100 text-slate-600 text-[11.5px] font-semibold
                                       transition hover:bg-slate-900 hover:text-white active:scale-95">
                            <x-icon name="{{ $icon }}" class="w-3.5 h-3.5" />
                            {{ $label }}
                        </button>
                    @endforeach
                </div>
            </section>

            {{-- Schedule --}}
            <section class="rounded-2xl bg-white ring-1 ring-slate-900/5 shadow-sm p-5">
                <h2 class="text-[14px] font-bold text-slate-900 mb-1">Scheduled slot</h2>
                <p class="text-[11.5px] text-slate-400 mb-4">Both parties confirmed this time.</p>

                <div class="flex flex-wrap items-center gap-4 rounded-xl bg-gradient-to-br from-brand-50 to-white ring-1 ring-brand-100 p-4">
                    <div class="w-14 h-14 rounded-xl bg-white ring-1 ring-brand-200 flex flex-col items-center justify-center shrink-0">
                        <span class="text-[9px] font-bold uppercase tracking-wide text-brand-500">Aug</span>
                        <span class="text-[20px] font-extrabold text-slate-900 leading-none">14</span>
                    </div>

                    <div class="min-w-0 flex-1">
                        <p class="text-[14px] font-bold text-slate-900">Today, 5:00 PM – 5:30 PM</p>
                        <p class="text-[12px] text-slate-500 mt-0.5">Asia/Kolkata (IST) · 30 minutes</p>
                    </div>

                    <div class="text-right shrink-0">
                        <p class="text-[10px] uppercase tracking-wide text-slate-400 font-bold">Starts in</p>
                        <p class="text-[17px] font-extrabold text-brand-600 tabular-nums" x-text="countdown()"></p>
                    </div>
                </div>

                <div class="flex flex-wrap gap-2 mt-4">
                    <x-button variant="outline" size="sm" icon="calendar-days" @click="share('Calendar')">Add to calendar</x-button>
                    <x-button variant="outline" size="sm" icon="arrow-path" @click="toast('info', 'Reschedule', 'Wire this to your scheduling flow.')">
                        Request a new time
                    </x-button>
                </div>
            </section>

            {{-- Property context --}}
            <section class="rounded-2xl bg-white ring-1 ring-slate-900/5 shadow-sm overflow-hidden">
                <div class="flex flex-col sm:flex-row">
                    <div class="sm:w-44 h-32 sm:h-auto bg-slate-100 shrink-0">
                        <img src="https://images.unsplash.com/photo-1545324418-cc1a3fa10c00?auto=format&fit=crop&w=400&q=70"
                             alt="" onerror="this.remove()" class="w-full h-full object-cover">
                    </div>
                    <div class="flex-1 p-4 min-w-0">
                        <p class="text-[14px] font-bold text-slate-900">3BHK Sea-View Apartment</p>
                        <p class="text-[11.5px] text-slate-500 mt-0.5">Bandra West, Mumbai · PRC-2291</p>

                        <div class="flex flex-wrap items-center gap-4 mt-3.5 pt-3.5 border-t border-slate-100">
                            <div>
                                <p class="text-[10px] uppercase tracking-wide text-slate-400 font-bold">Listed</p>
                                <p class="text-[14px] font-extrabold text-slate-900 mt-0.5">₹56L</p>
                            </div>
                            <div>
                                <p class="text-[10px] uppercase tracking-wide text-slate-400 font-bold">Current offer</p>
                                <p class="text-[14px] font-extrabold text-brand-600 mt-0.5">₹53.8L</p>
                            </div>
                            <a href="{{ route('property.show') }}" class="ml-auto text-[12px] font-semibold text-brand-600 hover:text-brand-700">
                                View property →
                            </a>
                        </div>
                    </div>
                </div>
            </section>
        </div>

        {{-- ══════════════ Side ══════════════ --}}
        <div class="space-y-4">
            <section class="rounded-2xl bg-white ring-1 ring-slate-900/5 shadow-sm p-5">
                <h2 class="text-[13.5px] font-bold text-slate-900 mb-3.5">Participants</h2>
                <ul class="space-y-1">
                    <template x-for="p in participants" :key="p.name">
                        <li class="flex items-center gap-3 px-1 py-2 rounded-xl hover:bg-slate-50 transition">
                            <span class="relative shrink-0">
                                <span class="w-9 h-9 rounded-full flex items-center justify-center text-[11px] font-bold"
                                      :class="p.tone" x-text="p.initials"></span>
                                <span class="absolute -bottom-0.5 -right-0.5 w-2.5 h-2.5 rounded-full ring-2 ring-white"
                                      :class="p.online ? 'bg-emerald-500' : 'bg-slate-300'"></span>
                            </span>
                            <div class="min-w-0 flex-1">
                                <p class="text-[12.5px] font-semibold text-slate-800 truncate" x-text="p.name"></p>
                                <p class="text-[10.5px] text-slate-400 capitalize truncate" x-text="p.role + ' · ' + p.status"></p>
                            </div>
                            <x-icon name="check-circle" class="w-4 h-4 text-emerald-500 shrink-0" x-show="p.confirmed" />
                        </li>
                    </template>
                </ul>

                <x-button variant="outline" size="sm" icon="plus-circle" block class="mt-3.5"
                          @click="toast('info', 'Invite sent', 'Wire this to your invite endpoint.')">
                    Invite someone
                </x-button>
            </section>

            <section class="rounded-2xl bg-white ring-1 ring-slate-900/5 shadow-sm p-5">
                <h2 class="text-[13.5px] font-bold text-slate-900 mb-3.5">Before you join</h2>
                <ul class="space-y-2.5">
                    @foreach([
                        ['Test your camera and mic', 'video-camera'],
                        ['Have your budget ceiling ready', 'banknotes'],
                        ['Review the AI valuation report', 'sparkles'],
                        ['Keep loan approval handy', 'document-text'],
                    ] as [$label, $icon])
                        <li class="flex items-start gap-2.5">
                            <span class="w-6 h-6 rounded-lg bg-slate-100 text-slate-500 flex items-center justify-center shrink-0">
                                <x-icon :name="$icon" class="w-3 h-3" />
                            </span>
                            <span class="text-[11.5px] text-slate-600 leading-snug">{{ $label }}</span>
                        </li>
                    @endforeach
                </ul>
            </section>

            <div class="rounded-2xl bg-slate-900 text-white p-4">
                <div class="flex items-start gap-2.5">
                    <x-icon name="shield-check" class="w-4 h-4 text-emerald-400 shrink-0 mt-0.5" />
                    <p class="text-[11px] text-white/70 leading-snug">
                        Only invited participants can join. Every offer made in the room is recorded
                        and attached to the final agreement.
                    </p>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection

@push('scripts')
<script>
document.addEventListener('alpine:init', () => {
    Alpine.data('meetingLinkPage', () => ({
        link: 'https://meet.propcid.com/n/PRC-2291-8F3K2X',
        copied: false,
        remaining: 3 * 3600 + 42 * 60,
        timer: null,

        participants: [
            { name: 'Rohan Mehta',  role: 'buyer',      initials: 'RM', tone: 'bg-brand-50 text-brand-600',     online: true,  confirmed: true,  status: 'confirmed' },
            { name: 'Anita Sharma', role: 'seller',     initials: 'AS', tone: 'bg-emerald-50 text-emerald-600', online: true,  confirmed: true,  status: 'confirmed' },
            { name: 'Vikram Rao',   role: 'specialist', initials: 'VR', tone: 'bg-violet-50 text-violet-600',   online: false, confirmed: false, status: 'invited' },
        ],

        init() { this.timer = setInterval(() => { if (this.remaining > 0) this.remaining--; }, 1000); },
        destroy() { clearInterval(this.timer); },

        countdown() {
            const s = Math.max(this.remaining, 0);
            const h = String(Math.floor(s / 3600)).padStart(2, '0');
            const m = String(Math.floor((s % 3600) / 60)).padStart(2, '0');
            return `${h}h ${m}m`;
        },

        async copy() {
            try {
                await navigator.clipboard.writeText(this.link);
            } catch (e) {
                // Clipboard API needs a secure context — fall back to selecting the field.
                this.$refs.linkField?.select();
                this.toast('warn', 'Copy blocked', 'Select the link and copy it manually.');
                return;
            }
            this.copied = true;
            this.toast('success', 'Link copied', 'Paste it into your email or WhatsApp.');
            setTimeout(() => { this.copied = false; }, 2200);
        },

        share(channel) { this.toast('info', 'Share via ' + channel, 'Wire this to your sharing integration.'); },
    }));
});
</script>
@endpush
