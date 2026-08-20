{{--
    Right column — AI insights, tips, property specs and participants.

    Included twice (fixed lg column + mobile drawer); both share the Alpine scope.
--}}
<div class="space-y-3">

    {{-- ── Loading skeleton ────────────────────────────────────────────────── --}}
    <template x-if="loading">
        <div class="space-y-3">
            <div class="skeleton h-64 rounded-2xl"></div>
            <div class="skeleton h-40 rounded-2xl"></div>
            <div class="skeleton h-52 rounded-2xl"></div>
        </div>
    </template>

    <template x-if="!loading">
        <div class="space-y-3">

            {{-- ── AI recommendation ───────────────────────────────────────── --}}
            <x-ai-card title="AI recommendation" subtitle="Updated just now" icon="sparkles" tone="brand" badge="Live">
                {{-- Headline: what to counter with --}}
                <div class="rounded-xl bg-white/10 backdrop-blur px-3.5 py-3 mb-3.5">
                    <p class="text-[10px] uppercase tracking-wider font-bold text-white/60">Recommended counter</p>
                    <div class="flex items-end justify-between gap-2 mt-1">
                        <p class="text-3xl font-extrabold leading-none tracking-tight" x-text="money(ai.recommendedCounter)"></p>
                        <x-button size="xs" variant="soft" class="bg-white text-brand-600 hover:bg-white/90"
                                  @click="openCounter(ai.recommendedCounter)">Use this</x-button>
                    </div>
                    <p class="text-[11px] text-white/70 mt-2">
                        Suggested range
                        <span class="font-bold text-white" x-text="money(ai.range[0]) + ' – ' + money(ai.range[1])"></span>
                    </p>
                </div>

                {{-- Market anchors --}}
                <div class="grid grid-cols-2 gap-2 mb-4">
                    <div class="rounded-xl bg-white/10 px-3 py-2.5">
                        <p class="text-[10px] text-white/60 font-semibold">Market value</p>
                        <p class="text-sm font-extrabold mt-0.5" x-text="money(ai.marketValue)"></p>
                        <p class="text-[9px] text-white/50 mt-0.5" x-text="ai.comparables + ' comparables'"></p>
                    </div>
                    <div class="rounded-xl bg-white/10 px-3 py-2.5">
                        <p class="text-[10px] text-white/60 font-semibold">Your savings</p>
                        <p class="text-sm font-extrabold mt-0.5 text-emerald-300" x-text="money(savings())"></p>
                        <p class="text-[9px] text-white/50 mt-0.5" x-text="savingsPercent() + ' off listed'"></p>
                    </div>
                </div>

                {{-- Meters --}}
                <div class="space-y-3">
                    <x-progress label="Acceptance probability" inverse tone="white"
                                value-expr="ai.acceptance" display-expr="ai.acceptance + '%'" />
                    <x-progress label="Risk score" inverse tone="white"
                                value-expr="ai.risk" display-expr="ai.riskLabel" />
                    <x-progress label="Negotiation score" inverse tone="white"
                                value-expr="ai.score" display-expr="ai.score + ' / 100'" />
                </div>

                <div class="flex items-center gap-1.5 mt-3.5 pt-3 border-t border-white/15 text-[10px] text-white/60">
                    <x-icon name="shield-check" class="w-3.5 h-3.5" />
                    <span x-text="'Model confidence ' + ai.confidence + '% · ' + property.locality + ', last 90 days'"></span>
                </div>
            </x-ai-card>

            {{-- ── Negotiation tips ────────────────────────────────────────── --}}
            <x-ai-card title="Negotiation tips" subtitle="Live coaching for this deal" icon="light-bulb" tone="white">
                <ul class="space-y-2.5">
                    <template x-for="tip in tips" :key="tip.id">
                        <li class="flex gap-2.5 group">
                            {{-- Traffic-light indicator --}}
                            <span class="mt-0.5 w-5 h-5 rounded-md flex items-center justify-center shrink-0 transition-transform group-hover:scale-110"
                                  :class="{
                                    'bg-emerald-50 text-emerald-600': tip.level === 'good',
                                    'bg-amber-50 text-amber-600': tip.level === 'warn',
                                    'bg-rose-50 text-rose-600': tip.level === 'risk',
                                  }">
                                <svg class="w-3 h-3" fill="none" viewBox="0 0 24 24" stroke-width="2.5" stroke="currentColor">
                                    <path stroke-linecap="round" stroke-linejoin="round" :d="tipIcon(tip.level)" />
                                </svg>
                            </span>

                            <div class="min-w-0">
                                <p class="text-[11.5px] font-semibold text-slate-700 leading-snug" x-text="tip.title"></p>
                                <p class="text-[11px] text-slate-400 leading-snug mt-0.5" x-text="tip.detail"></p>
                            </div>
                        </li>
                    </template>
                </ul>
            </x-ai-card>

            {{-- ── Property specs ──────────────────────────────────────────── --}}
            <x-property-card />

            {{-- ── Participants ────────────────────────────────────────────── --}}
            <x-ai-card title="Participants" icon="users" tone="white">
                <ul class="space-y-1">
                    <template x-for="p in participants" :key="p.id">
                        <li class="flex items-center gap-3 px-1 py-2 rounded-xl transition hover:bg-slate-50">
                            <span class="relative shrink-0">
                                <span class="w-9 h-9 rounded-full flex items-center justify-center text-[11px] font-bold"
                                      :class="avatarTone(p.role)" x-text="p.initials"></span>
                                <span class="absolute -bottom-0.5 -right-0.5 w-2.5 h-2.5 rounded-full ring-2 ring-white"
                                      :class="p.online ? 'bg-emerald-500' : 'bg-slate-300'"></span>
                            </span>

                            <div class="min-w-0 flex-1">
                                <div class="flex items-center gap-1.5">
                                    <p class="text-[12px] font-semibold text-slate-800 truncate" x-text="p.name"></p>
                                    <span x-show="p.role === role" class="text-[9px] font-bold text-brand-600 bg-brand-50 px-1.5 py-0.5 rounded">YOU</span>
                                </div>
                                <p class="text-[10.5px] truncate" :class="p.online ? 'text-emerald-600' : 'text-slate-400'" x-text="p.lastSeen"></p>
                            </div>

                            <x-badge color="none" size="sm" class-expr="roleChip(p.role)" x-text="p.role" class="capitalize" />
                        </li>
                    </template>
                </ul>

                <p class="text-[10px] text-slate-400 mt-2 pt-2.5 border-t border-slate-100 flex items-center gap-1.5">
                    <x-icon name="shield-check" class="w-3.5 h-3.5 text-emerald-500" />
                    Escrow-protected · PropCid mediates every offer
                </p>
            </x-ai-card>
        </div>
    </template>
</div>
