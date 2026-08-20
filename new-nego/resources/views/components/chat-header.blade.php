{{--
    ChatHeader — sticky top bar of the centre column.

    Property thumbnail + identity, live negotiation status, expiry countdown,
    participant stack, video-call CTA, the buyer/seller role switch and the two
    drawer toggles that appear once the side columns collapse.
--}}
<header {{ $attributes->merge(['class' => 'relative z-20 shrink-0 bg-white/80 backdrop-blur-xl border-b border-slate-200/80 rounded-t-2xl']) }}>

    <div class="flex items-center gap-3 px-3 sm:px-4 py-3">

        {{-- Timeline drawer toggle (below xl) --}}
        <button type="button" @click="drawer = 'timeline'"
                class="xl:hidden w-9 h-9 shrink-0 rounded-xl text-slate-500 hover:bg-slate-100 hover:text-slate-900 flex items-center justify-center transition"
                aria-label="Open offer timeline">
            <x-icon name="bars-3" class="w-5 h-5" />
        </button>

        {{-- Property identity --}}
        <div class="flex items-center gap-3 min-w-0 flex-1">
            <div class="relative w-11 h-11 sm:w-12 sm:h-12 rounded-xl overflow-hidden shrink-0 ring-1 ring-slate-900/5
                        bg-gradient-to-br from-brand-100 to-brand-50">
                <img :src="property.image" alt="" onerror="this.style.display='none'"
                     class="w-full h-full object-cover">
            </div>

            <div class="min-w-0">
                <div class="flex items-center gap-2">
                    <h1 class="text-[13px] sm:text-sm font-bold text-slate-900 truncate" x-text="property.name"></h1>
                    <x-badge color="none" size="sm" class="hidden sm:inline-flex"
                             class-expr="statusChip(status)" x-text="statusLabel(status)" />
                </div>

                <div class="flex items-center gap-2 sm:gap-3 mt-0.5 text-[11px] text-slate-500">
                    <span class="hidden sm:flex items-center gap-1 min-w-0">
                        <x-icon name="map-pin" class="w-3 h-3 shrink-0" />
                        <span class="truncate" x-text="property.location"></span>
                    </span>
                    <span class="flex items-center gap-1">
                        <span class="text-slate-400">Listed</span>
                        <span class="font-bold text-slate-700" x-text="money(property.listed)"></span>
                    </span>
                    <span class="hidden md:flex items-center gap-1">
                        <span class="text-slate-400">Current</span>
                        <span class="font-bold text-brand-600" x-text="money(currentOffer().amount)"></span>
                    </span>
                </div>
            </div>
        </div>

        {{-- Expiry countdown --}}
        <div class="hidden md:flex flex-col items-end px-3 border-l border-slate-200"
             x-show="status !== 'accepted'">
            <span class="text-[10px] uppercase tracking-wide text-slate-400 font-semibold">
                <span x-show="!expired">Offer expires in</span>
                <span x-show="expired" x-cloak>Window</span>
            </span>
            <span class="text-sm font-bold tabular-nums flex items-center gap-1"
                  :class="expired ? 'text-slate-400' : (remaining < 3600 ? 'text-rose-600' : 'text-slate-900')">
                <x-icon name="clock" class="w-3.5 h-3.5" ::class="remaining < 3600 && !expired ? 'animate-pulse' : ''" />
                <span x-text="expired ? 'Expired' : countdown()"></span>
            </span>
        </div>

        {{-- Participants --}}
        <div class="hidden lg:flex items-center -space-x-2 px-1">
            <template x-for="p in participants" :key="p.id">
                <span class="relative" :title="p.name + ' · ' + p.lastSeen">
                    <span class="w-8 h-8 rounded-full ring-2 ring-white flex items-center justify-center text-[10px] font-bold transition-transform hover:-translate-y-0.5"
                          :class="avatarTone(p.role)" x-text="p.initials"></span>
                    <span class="absolute -bottom-0.5 -right-0.5 w-2.5 h-2.5 rounded-full ring-2 ring-white"
                          :class="p.online ? 'bg-emerald-500' : 'bg-slate-300'"></span>
                </span>
            </template>
        </div>

        {{-- Video call --}}
        <x-button variant="dark" size="sm" icon="video-camera" class="hidden sm:inline-flex" @click="startCall()">
            <span class="hidden lg:inline">Video call</span>
        </x-button>

        <button type="button" @click="startCall()"
                class="sm:hidden w-9 h-9 shrink-0 rounded-xl bg-slate-900 text-white flex items-center justify-center active:scale-95 transition"
                aria-label="Start video call">
            <x-icon name="video-camera" class="w-4 h-4" />
        </button>

        {{-- AI drawer toggle (below lg) --}}
        <button type="button" @click="drawer = 'ai'"
                class="lg:hidden w-9 h-9 shrink-0 rounded-xl bg-brand-50 text-brand-600 hover:bg-brand-100 flex items-center justify-center transition"
                aria-label="Open AI insights">
            <x-icon name="sparkles" class="w-5 h-5" />
        </button>
    </div>

    {{-- Second row: role switch + live presence --}}
    <div class="flex items-center justify-between gap-3 px-3 sm:px-4 pb-2.5">

        {{-- Role toggle — flips alignment, actions and offer framing instantly --}}
        <div class="inline-flex items-center p-0.5 rounded-xl bg-slate-100 ring-1 ring-slate-200/70">
            <template x-for="r in ['buyer', 'seller']" :key="r">
                <button type="button" @click="switchRole(r)"
                        class="relative px-3 py-1.5 rounded-[10px] text-[11px] font-bold capitalize transition-all duration-200"
                        :class="role === r ? 'bg-white text-slate-900 shadow-sm' : 'text-slate-500 hover:text-slate-700'">
                    <span class="flex items-center gap-1.5">
                        <span class="w-1.5 h-1.5 rounded-full transition-colors"
                              :class="role === r ? (r === 'buyer' ? 'bg-brand-500' : 'bg-slate-500') : 'bg-slate-300'"></span>
                        <span x-text="r"></span>
                        <span class="hidden sm:inline text-[10px] font-medium opacity-60" x-text="'· ' + participant(r).name.split(' ')[0]"></span>
                    </span>
                </button>
            </template>
        </div>

        {{-- Presence / typing --}}
        <div class="flex items-center gap-2 min-w-0">
            <span class="hidden sm:flex items-center gap-1.5 text-[11px] text-slate-400" x-show="!typing">
                <span class="w-1.5 h-1.5 rounded-full bg-emerald-500"></span>
                <span x-text="participant(otherRole()).name + ' · ' + participant(otherRole()).lastSeen"></span>
            </span>

            <span class="flex items-center gap-1.5 text-[11px] font-medium text-brand-600" x-show="typing" x-cloak
                  x-transition.opacity>
                <span class="flex items-end gap-0.5 h-3">
                    <span class="typing-dot w-1 h-1 rounded-full bg-brand-500"></span>
                    <span class="typing-dot w-1 h-1 rounded-full bg-brand-500" style="animation-delay:.15s"></span>
                    <span class="typing-dot w-1 h-1 rounded-full bg-brand-500" style="animation-delay:.3s"></span>
                </span>
                <span x-text="participant(otherRole()).name.split(' ')[0] + ' is typing…'"></span>
            </span>

            {{-- Compact countdown for small screens, where the full timer is hidden --}}
            <span class="md:hidden flex items-center gap-1 text-[11px] font-bold tabular-nums shrink-0"
                  :class="expired ? 'text-slate-400' : (remaining < 3600 ? 'text-rose-600' : 'text-slate-600')"
                  x-show="status !== 'accepted'">
                <x-icon name="clock" class="w-3 h-3" />
                <span x-text="expired ? 'Expired' : countdown()"></span>
            </span>

            <x-badge color="none" size="sm" class="sm:hidden" class-expr="statusChip(status)" x-text="statusLabel(status)" />
        </div>
    </div>

    {{-- Expiry progress hairline --}}
    <div class="h-0.5 bg-slate-100 overflow-hidden" x-show="status !== 'accepted' && status !== 'rejected'">
        <div class="h-full transition-[width] duration-1000 ease-linear"
             :class="remaining < 3600 ? 'bg-rose-500' : 'bg-brand-500'"
             :style="`width:${expiryPercent()}%`"></div>
    </div>
</header>
