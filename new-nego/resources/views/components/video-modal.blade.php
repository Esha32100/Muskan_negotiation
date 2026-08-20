{{--
    VideoModal — UI-only call surface. No WebRTC, no getUserMedia: the tiles are
    styled placeholders so the flow can be demoed and later swapped for real
    <video> elements (attach streams to x-ref="remoteVideo" / x-ref="localVideo").

    Controls: mic, camera, screen share, chat toggle, leave — plus call timer,
    connection quality and the participant strip.
--}}
<div x-show="call.open" x-cloak
     x-transition:enter="transition ease-out duration-300"
     x-transition:enter-start="opacity-0" x-transition:enter-end="opacity-100"
     x-transition:leave="transition ease-in duration-200"
     x-transition:leave-start="opacity-100" x-transition:leave-end="opacity-0"
     @keydown.escape.window="endCall()"
     class="fixed inset-0 z-[80] bg-slate-950/95 backdrop-blur-sm flex flex-col"
     role="dialog" aria-modal="true" aria-label="Video call">

    {{-- ── Top bar ─────────────────────────────────────────────────────────── --}}
    <div class="shrink-0 flex items-center justify-between gap-3 px-4 sm:px-6 py-3.5">
        <div class="flex items-center gap-3 min-w-0">
            <span class="w-9 h-9 rounded-xl bg-white/10 flex items-center justify-center shrink-0">
                <x-icon name="video-camera" class="w-4 h-4 text-white" />
            </span>
            <div class="min-w-0">
                <p class="text-sm font-bold text-white truncate">Negotiation call</p>
                <p class="text-[11px] text-white/50 truncate" x-text="property.name"></p>
            </div>
        </div>

        <div class="flex items-center gap-2 sm:gap-3">
            {{-- Connection quality --}}
            <span class="hidden sm:flex items-center gap-1.5 px-2.5 py-1.5 rounded-lg bg-white/10 text-[11px] font-semibold text-emerald-300">
                <x-icon name="signal" class="w-3.5 h-3.5" />
                <span x-text="call.connection"></span>
            </span>

            {{-- Live timer --}}
            <span class="flex items-center gap-1.5 px-2.5 py-1.5 rounded-lg bg-rose-500/15 text-[11px] font-bold text-rose-300 tabular-nums">
                <span class="w-1.5 h-1.5 rounded-full bg-rose-400 animate-pulse"></span>
                <span x-text="callTimer()"></span>
            </span>

            <button type="button" @click="endCall()"
                    class="w-9 h-9 rounded-xl text-white/60 hover:text-white hover:bg-white/10 flex items-center justify-center transition"
                    aria-label="Minimise call">
                <x-icon name="x-mark" class="w-5 h-5" />
            </button>
        </div>
    </div>

    {{-- ── Stage ───────────────────────────────────────────────────────────── --}}
    <div class="flex-1 min-h-0 flex flex-col lg:flex-row gap-3 px-3 sm:px-6 pb-3">

        {{-- Remote (the other party) --}}
        <div class="relative flex-1 min-h-0 rounded-2xl overflow-hidden bg-gradient-to-br from-slate-800 via-slate-800 to-slate-900 ring-1 ring-white/10">
            {{-- Ambient light so an empty tile still feels alive --}}
            <div class="absolute inset-0 opacity-40 bg-[radial-gradient(circle_at_30%_20%,rgba(79,70,229,.45),transparent_55%),radial-gradient(circle_at_75%_75%,rgba(139,92,246,.35),transparent_50%)]"></div>

            <div class="relative h-full flex flex-col items-center justify-center gap-3">
                <span class="w-20 h-20 sm:w-24 sm:h-24 rounded-full bg-white/10 ring-2 ring-white/15 flex items-center justify-center text-2xl font-bold text-white"
                      x-text="participant(otherRole()).initials"></span>
                <div class="text-center">
                    <p class="text-white font-semibold" x-text="participant(otherRole()).name"></p>
                    <p class="text-[11px] text-white/50 capitalize" x-text="otherRole()"></p>
                </div>
                <span class="mt-1 px-2.5 py-1 rounded-full bg-white/10 text-[10px] font-semibold text-white/70">
                    Camera placeholder — no WebRTC in this prototype
                </span>
            </div>

            {{-- Speaking indicator --}}
            <div class="absolute top-3 left-3 flex items-center gap-1.5 px-2.5 py-1.5 rounded-lg bg-black/40 backdrop-blur text-[11px] font-medium text-white">
                <span class="flex items-end gap-0.5 h-3">
                    <span class="w-0.5 bg-emerald-400 rounded-full speak-bar" style="height:40%"></span>
                    <span class="w-0.5 bg-emerald-400 rounded-full speak-bar" style="height:100%;animation-delay:.2s"></span>
                    <span class="w-0.5 bg-emerald-400 rounded-full speak-bar" style="height:60%;animation-delay:.4s"></span>
                </span>
                <span x-text="participant(otherRole()).name.split(' ')[0]"></span>
            </div>

            {{-- Local picture-in-picture --}}
            <div class="absolute bottom-3 right-3 w-28 h-20 sm:w-40 sm:h-28 rounded-xl overflow-hidden
                        bg-slate-900 ring-1 ring-white/20 shadow-xl transition-transform hover:scale-[1.03]">
                <div class="absolute inset-0 bg-gradient-to-br from-brand-600/40 to-slate-900"></div>
                <div class="relative h-full flex flex-col items-center justify-center gap-1.5">
                    <template x-if="call.camera">
                        <span class="w-9 h-9 rounded-full bg-white/15 flex items-center justify-center text-[11px] font-bold text-white"
                              x-text="participant(role).initials"></span>
                    </template>
                    <template x-if="!call.camera">
                        <x-icon name="video-camera-slash" class="w-6 h-6 text-white/50" />
                    </template>
                    <span class="text-[9px] font-semibold text-white/70">You</span>
                </div>
                <span class="absolute top-1.5 left-1.5 w-5 h-5 rounded-md bg-black/50 flex items-center justify-center"
                      x-show="!call.mic" x-cloak>
                    <x-icon name="microphone-slash" class="w-3 h-3 text-rose-400" />
                </span>
            </div>
        </div>

        {{-- Side rail: participants + optional in-call chat --}}
        <aside class="shrink-0 lg:w-64 flex lg:flex-col gap-2 overflow-x-auto lg:overflow-y-auto chat-scroll">
            <template x-for="p in participants" :key="'call-' + p.id">
                <div class="shrink-0 lg:shrink flex items-center gap-2.5 px-3 py-2.5 rounded-xl bg-white/5 ring-1 ring-white/10 min-w-[10rem]">
                    <span class="w-8 h-8 rounded-full bg-white/10 flex items-center justify-center text-[10px] font-bold text-white shrink-0"
                          x-text="p.initials"></span>
                    <div class="min-w-0">
                        <p class="text-[11px] font-semibold text-white truncate" x-text="p.name"></p>
                        <p class="text-[10px] capitalize" :class="p.online ? 'text-emerald-400' : 'text-white/40'"
                           x-text="p.online ? p.role + ' · in call' : p.role + ' · invited'"></p>
                    </div>
                </div>
            </template>

            {{-- In-call chat panel (toggled by the chat button) --}}
            <div x-show="call.chat" x-cloak x-transition
                 class="hidden lg:flex flex-col flex-1 min-h-0 rounded-xl bg-white/5 ring-1 ring-white/10 p-3">
                <p class="text-[11px] font-bold text-white/70 mb-2">In-call messages</p>
                <div class="flex-1 overflow-y-auto chat-scroll space-y-2">
                    <template x-for="m in messages.filter(x => x.type === 'buyer' || x.type === 'seller').slice(-6)" :key="'cc-' + m.id">
                        <div class="text-[11px] leading-snug">
                            <span class="font-semibold text-white/80" x-text="participant(m.sender).name.split(' ')[0] + ': '"></span>
                            <span class="text-white/60" x-text="m.text"></span>
                        </div>
                    </template>
                </div>
            </div>
        </aside>
    </div>

    {{-- ── Floating controls ───────────────────────────────────────────────── --}}
    <div class="shrink-0 flex justify-center pb-5 sm:pb-7 px-4">
        <div class="flex items-center gap-2 sm:gap-3 px-3 sm:px-4 py-2.5 rounded-2xl
                    bg-white/10 backdrop-blur-xl ring-1 ring-white/15 shadow-2xl">

            {{-- Mic --}}
            <button type="button" @click="call.mic = !call.mic"
                    class="w-11 h-11 sm:w-12 sm:h-12 rounded-xl flex items-center justify-center transition-all active:scale-90"
                    :class="call.mic ? 'bg-white/10 text-white hover:bg-white/20' : 'bg-rose-500 text-white hover:bg-rose-600'"
                    :aria-label="call.mic ? 'Mute microphone' : 'Unmute microphone'">
                <x-icon name="microphone" class="w-5 h-5" x-show="call.mic" />
                <x-icon name="microphone-slash" class="w-5 h-5" x-show="!call.mic" x-cloak />
            </button>

            {{-- Camera --}}
            <button type="button" @click="call.camera = !call.camera"
                    class="w-11 h-11 sm:w-12 sm:h-12 rounded-xl flex items-center justify-center transition-all active:scale-90"
                    :class="call.camera ? 'bg-white/10 text-white hover:bg-white/20' : 'bg-rose-500 text-white hover:bg-rose-600'"
                    :aria-label="call.camera ? 'Turn camera off' : 'Turn camera on'">
                <x-icon name="video-camera" class="w-5 h-5" x-show="call.camera" />
                <x-icon name="video-camera-slash" class="w-5 h-5" x-show="!call.camera" x-cloak />
            </button>

            {{-- Screen share --}}
            <button type="button" @click="call.screen = !call.screen"
                    class="w-11 h-11 sm:w-12 sm:h-12 rounded-xl flex items-center justify-center transition-all active:scale-90"
                    :class="call.screen ? 'bg-brand-500 text-white' : 'bg-white/10 text-white hover:bg-white/20'"
                    aria-label="Share screen">
                <x-icon name="computer-desktop" class="w-5 h-5" />
            </button>

            {{-- Chat toggle --}}
            <button type="button" @click="call.chat = !call.chat"
                    class="w-11 h-11 sm:w-12 sm:h-12 rounded-xl flex items-center justify-center transition-all active:scale-90"
                    :class="call.chat ? 'bg-brand-500 text-white' : 'bg-white/10 text-white hover:bg-white/20'"
                    aria-label="Toggle in-call chat">
                <x-icon name="chat-bubble" class="w-5 h-5" />
            </button>

            <span class="w-px h-7 bg-white/15 mx-0.5"></span>

            {{-- Leave --}}
            <button type="button" @click="endCall()"
                    class="h-11 sm:h-12 px-4 sm:px-5 rounded-xl bg-rose-600 hover:bg-rose-700 text-white font-semibold text-xs
                           flex items-center gap-2 transition-all active:scale-95 shadow-lg shadow-rose-600/30"
                    aria-label="Leave call">
                <x-icon name="phone-x-mark" class="w-5 h-5" />
                <span class="hidden sm:inline">Leave</span>
            </button>
        </div>
    </div>
</div>
