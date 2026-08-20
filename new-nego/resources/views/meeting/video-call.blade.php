{{--
    Video call — UI only. No WebRTC and no getUserMedia: the tiles are styled
    placeholders. To make it real, attach streams to x-ref="localVideo" /
    x-ref="remoteVideo" and swap the placeholder divs for <video> elements.
--}}
@extends('layouts.app')

@section('title', 'Negotiation call · PropCid')
@section('fullscreen', 'yes')

@section('content')
<div x-data="videoCallPage()"
     class="fixed inset-0 z-50 bg-slate-950 text-white flex flex-col"
     @keydown.escape.window="leave()">

    {{-- ══════════════ Top bar ══════════════ --}}
    <header class="shrink-0 flex items-center justify-between gap-3 px-4 sm:px-6 py-3.5">
        <div class="flex items-center gap-3 min-w-0">
            <span class="w-9 h-9 rounded-xl bg-white/10 flex items-center justify-center shrink-0">
                <x-icon name="video-camera" class="w-4 h-4" />
            </span>
            <div class="min-w-0">
                <p class="text-sm font-bold truncate">Negotiation call</p>
                <p class="text-[11px] text-white/50 truncate">3BHK Sea-View Apartment · PRC-2291</p>
            </div>
        </div>

        <div class="flex items-center gap-2 sm:gap-3">
            <span class="hidden sm:flex items-center gap-1.5 px-2.5 py-1.5 rounded-lg bg-white/10 text-[11px] font-semibold text-emerald-300">
                <x-icon name="signal" class="w-3.5 h-3.5" />
                <span x-text="connection"></span>
            </span>

            <span class="flex items-center gap-1.5 px-2.5 py-1.5 rounded-lg bg-rose-500/15 text-[11px] font-bold text-rose-300 tabular-nums">
                <span class="w-1.5 h-1.5 rounded-full bg-rose-400 animate-pulse"></span>
                <span x-text="timer()"></span>
            </span>

            <a href="{{ route('negotiation.room') }}"
               class="w-9 h-9 rounded-xl text-white/60 hover:text-white hover:bg-white/10 flex items-center justify-center transition"
               aria-label="Back to room">
                <x-icon name="x-mark" class="w-5 h-5" />
            </a>
        </div>
    </header>

    {{-- ══════════════ Stage ══════════════ --}}
    <div class="flex-1 min-h-0 flex flex-col lg:flex-row gap-3 px-3 sm:px-6 pb-3">

        {{-- Main speaker --}}
        <div class="relative flex-1 min-h-0 rounded-2xl overflow-hidden bg-gradient-to-br from-slate-800 via-slate-800 to-slate-900 ring-1 ring-white/10">
            <div class="absolute inset-0 opacity-40 bg-[radial-gradient(circle_at_30%_20%,rgba(79,70,229,.45),transparent_55%),radial-gradient(circle_at_75%_75%,rgba(139,92,246,.35),transparent_50%)]"></div>

            <div class="relative h-full flex flex-col items-center justify-center gap-3">
                <span class="w-20 h-20 sm:w-28 sm:h-28 rounded-full bg-white/10 ring-2 ring-white/15 flex items-center justify-center text-2xl sm:text-3xl font-bold"
                      x-text="speaker.initials"></span>
                <div class="text-center">
                    <p class="font-semibold text-lg" x-text="speaker.name"></p>
                    <p class="text-[12px] text-white/50 capitalize" x-text="speaker.role"></p>
                </div>
                <span class="mt-1 px-3 py-1 rounded-full bg-white/10 text-[10.5px] font-semibold text-white/70">
                    Camera placeholder — no WebRTC in this prototype
                </span>
            </div>

            {{-- Speaking meter --}}
            <div class="absolute top-3 left-3 flex items-center gap-1.5 px-2.5 py-1.5 rounded-lg bg-black/40 backdrop-blur text-[11px] font-medium">
                <span class="flex items-end gap-0.5 h-3">
                    <span class="w-0.5 bg-emerald-400 rounded-full speak-bar" style="height:40%"></span>
                    <span class="w-0.5 bg-emerald-400 rounded-full speak-bar" style="height:100%;animation-delay:.2s"></span>
                    <span class="w-0.5 bg-emerald-400 rounded-full speak-bar" style="height:60%;animation-delay:.4s"></span>
                </span>
                <span x-text="speaker.name.split(' ')[0] + ' is speaking'"></span>
            </div>

            {{-- Screen share notice --}}
            <div x-show="screen" x-cloak
                 class="absolute bottom-3 left-3 flex items-center gap-2 px-3 py-2 rounded-xl bg-brand-500/90 backdrop-blur text-[11.5px] font-semibold">
                <x-icon name="computer-desktop" class="w-4 h-4" />
                You are sharing your screen
            </div>

            {{-- Local PiP --}}
            <div class="absolute bottom-3 right-3 w-28 h-20 sm:w-44 sm:h-32 rounded-xl overflow-hidden bg-slate-900 ring-1 ring-white/20 shadow-xl
                        transition-transform hover:scale-[1.03]">
                <div class="absolute inset-0 bg-gradient-to-br from-brand-600/40 to-slate-900"></div>
                <div class="relative h-full flex flex-col items-center justify-center gap-1.5">
                    <template x-if="camera">
                        <span class="w-10 h-10 rounded-full bg-white/15 flex items-center justify-center text-[12px] font-bold">RM</span>
                    </template>
                    <template x-if="!camera">
                        <x-icon name="video-camera-slash" class="w-6 h-6 text-white/50" />
                    </template>
                    <span class="text-[9.5px] font-semibold text-white/70">You</span>
                </div>
                <span class="absolute top-1.5 left-1.5 w-5 h-5 rounded-md bg-black/50 flex items-center justify-center" x-show="!mic" x-cloak>
                    <x-icon name="microphone-slash" class="w-3 h-3 text-rose-400" />
                </span>
            </div>
        </div>

        {{-- Side rail --}}
        <aside class="shrink-0 lg:w-72 flex lg:flex-col gap-2 overflow-x-auto lg:overflow-y-auto chat-scroll">
            {{-- Participants --}}
            <template x-for="p in participants" :key="p.name">
                <button type="button" @click="speaker = p"
                        class="shrink-0 lg:shrink flex items-center gap-2.5 px-3 py-2.5 rounded-xl ring-1 transition-all min-w-[11rem] text-left"
                        :class="speaker.name === p.name ? 'bg-white/15 ring-white/25' : 'bg-white/5 ring-white/10 hover:bg-white/10'">
                    <span class="w-9 h-9 rounded-full bg-white/10 flex items-center justify-center text-[10.5px] font-bold shrink-0"
                          x-text="p.initials"></span>
                    <div class="min-w-0 flex-1">
                        <p class="text-[12px] font-semibold truncate" x-text="p.name"></p>
                        <p class="text-[10px] capitalize" :class="p.online ? 'text-emerald-400' : 'text-white/40'"
                           x-text="p.online ? p.role + ' · in call' : p.role + ' · invited'"></p>
                    </div>
                    <x-icon name="microphone-slash" class="w-3.5 h-3.5 text-rose-400 shrink-0" x-show="p.muted" />
                </button>
            </template>

            {{-- In-call chat --}}
            <div x-show="chat" x-cloak x-transition
                 class="hidden lg:flex flex-col flex-1 min-h-0 rounded-xl bg-white/5 ring-1 ring-white/10 p-3">
                <p class="text-[11px] font-bold text-white/70 mb-2 shrink-0">In-call messages</p>

                <div class="flex-1 min-h-0 overflow-y-auto chat-scroll space-y-2.5">
                    <template x-for="(m, i) in messages" :key="i">
                        <div class="text-[11.5px] leading-snug">
                            <span class="font-semibold text-white/80" x-text="m.who + ': '"></span>
                            <span class="text-white/60" x-text="m.text"></span>
                        </div>
                    </template>
                </div>

                <div class="flex items-center gap-1.5 mt-2.5 shrink-0">
                    <input type="text" x-model="draft" @keydown.enter="send()" placeholder="Message everyone…"
                           class="flex-1 min-w-0 h-8 px-2.5 rounded-lg bg-white/10 text-[11.5px] text-white placeholder:text-white/40
                                  border border-transparent focus:outline-none focus:border-white/30">
                    <button type="button" @click="send()" :disabled="!draft.trim()"
                            class="w-8 h-8 rounded-lg bg-brand-500 flex items-center justify-center shrink-0 transition
                                   hover:bg-brand-600 disabled:opacity-30 disabled:pointer-events-none">
                        <x-icon name="paper-airplane" class="w-3.5 h-3.5" />
                    </button>
                </div>
            </div>
        </aside>
    </div>

    {{-- ══════════════ Controls ══════════════ --}}
    <div class="shrink-0 flex justify-center pb-5 sm:pb-7 px-4">
        <div class="flex items-center gap-2 sm:gap-3 px-3 sm:px-4 py-2.5 rounded-2xl bg-white/10 backdrop-blur-xl ring-1 ring-white/15 shadow-2xl">

            <button type="button" @click="mic = !mic"
                    class="w-11 h-11 sm:w-12 sm:h-12 rounded-xl flex items-center justify-center transition-all active:scale-90"
                    :class="mic ? 'bg-white/10 hover:bg-white/20' : 'bg-rose-500 hover:bg-rose-600'"
                    :aria-label="mic ? 'Mute microphone' : 'Unmute microphone'">
                <x-icon name="microphone" class="w-5 h-5" x-show="mic" />
                <x-icon name="microphone-slash" class="w-5 h-5" x-show="!mic" x-cloak />
            </button>

            <button type="button" @click="camera = !camera"
                    class="w-11 h-11 sm:w-12 sm:h-12 rounded-xl flex items-center justify-center transition-all active:scale-90"
                    :class="camera ? 'bg-white/10 hover:bg-white/20' : 'bg-rose-500 hover:bg-rose-600'"
                    :aria-label="camera ? 'Turn camera off' : 'Turn camera on'">
                <x-icon name="video-camera" class="w-5 h-5" x-show="camera" />
                <x-icon name="video-camera-slash" class="w-5 h-5" x-show="!camera" x-cloak />
            </button>

            <button type="button" @click="screen = !screen"
                    class="w-11 h-11 sm:w-12 sm:h-12 rounded-xl flex items-center justify-center transition-all active:scale-90"
                    :class="screen ? 'bg-brand-500' : 'bg-white/10 hover:bg-white/20'"
                    aria-label="Share screen">
                <x-icon name="computer-desktop" class="w-5 h-5" />
            </button>

            <button type="button" @click="chat = !chat"
                    class="relative w-11 h-11 sm:w-12 sm:h-12 rounded-xl flex items-center justify-center transition-all active:scale-90"
                    :class="chat ? 'bg-brand-500' : 'bg-white/10 hover:bg-white/20'"
                    aria-label="Toggle chat">
                <x-icon name="chat-bubble" class="w-5 h-5" />
                <span x-show="!chat && messages.length" class="absolute top-2 right-2 w-1.5 h-1.5 rounded-full bg-emerald-400"></span>
            </button>

            <span class="w-px h-7 bg-white/15 mx-0.5"></span>

            <button type="button" @click="leave()"
                    class="h-11 sm:h-12 px-4 sm:px-5 rounded-xl bg-rose-600 hover:bg-rose-700 font-semibold text-xs
                           flex items-center gap-2 transition-all active:scale-95 shadow-lg shadow-rose-600/30">
                <x-icon name="phone-x-mark" class="w-5 h-5" />
                <span class="hidden sm:inline">Leave call</span>
            </button>
        </div>
    </div>
</div>
@endsection

@push('scripts')
<script>
document.addEventListener('alpine:init', () => {
    Alpine.data('videoCallPage', () => ({
        seconds: 0,
        interval: null,
        mic: true,
        camera: true,
        screen: false,
        chat: true,
        connection: 'Excellent',
        draft: '',

        participants: [
            { name: 'Anita Sharma', role: 'seller',     initials: 'AS', online: true,  muted: false },
            { name: 'Vikram Rao',   role: 'specialist', initials: 'VR', online: true,  muted: true },
            { name: 'Rohan Mehta',  role: 'buyer',      initials: 'RM', online: true,  muted: false },
        ],

        speaker: { name: 'Anita Sharma', role: 'seller', initials: 'AS', online: true, muted: false },

        messages: [
            { who: 'Vikram', text: 'Sharing the comparable set now — 12 sales in the last 90 days.' },
            { who: 'Anita',  text: 'I can move on timeline, less so on price.' },
            { who: 'You',    text: 'Understood. Let me put a number on the table.' },
        ],

        init() { this.interval = setInterval(() => this.seconds++, 1000); },
        destroy() { clearInterval(this.interval); },

        timer() {
            const m = String(Math.floor(this.seconds / 60)).padStart(2, '0');
            return `${m}:${String(this.seconds % 60).padStart(2, '0')}`;
        },

        send() {
            if (!this.draft.trim()) return;
            this.messages.push({ who: 'You', text: this.draft.trim() });
            this.draft = '';
        },

        leave() { window.location.href = '{{ route('negotiation.room') }}'; },
    }));
});
</script>
@endpush

@push('styles')
<style>
    @keyframes speakBar { 0%, 100% { transform: scaleY(.4); } 50% { transform: scaleY(1); } }
    .speak-bar { animation: speakBar .9s ease-in-out infinite; transform-origin: bottom; }
    @media (prefers-reduced-motion: reduce) { .speak-bar { animation: none !important; } }
</style>
@endpush
