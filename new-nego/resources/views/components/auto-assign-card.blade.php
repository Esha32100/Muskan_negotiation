{{--
    AutoAssignCard — "let PropCid pick" tile that sits first in the results grid.

    Shows the specialist the scoring engine currently favours out of the *filtered*
    set, so the recommendation always reflects the active filters. Scoring weights
    mirror the ones published on the pricing/how-it-works copy:
    location 40 · workload 20 · experience 20 · rating 10 · language 10.
--}}
<article
    @click="autoAssign()"
    class="group relative flex flex-col rounded-2xl p-5 cursor-pointer overflow-hidden animate-card-in
           bg-gradient-to-br from-brand-500 via-brand-500 to-violet-600 text-white
           shadow-lg shadow-brand-500/20 ring-1 ring-brand-600/20
           transition-all duration-200 ease-out hover:-translate-y-1 hover:shadow-2xl hover:shadow-brand-500/30"
    :class="autoAssigned ? 'ring-4 ring-brand-300 -translate-y-0.5' : ''"
    role="button"
    :aria-pressed="autoAssigned">

    {{-- Ambient glow --}}
    <span class="pointer-events-none absolute -top-16 -right-16 w-48 h-48 rounded-full bg-white/10 blur-2xl
                 transition-transform duration-500 group-hover:scale-125"></span>

    {{-- Selected tick --}}
    <span x-show="autoAssigned" x-cloak
          x-transition:enter="transition ease-out duration-200"
          x-transition:enter-start="opacity-0 scale-50" x-transition:enter-end="opacity-100 scale-100"
          class="absolute -top-2 -right-2 w-7 h-7 rounded-full bg-white text-brand-600
                 flex items-center justify-center shadow-lg ring-4 ring-brand-100 z-10">
        <x-icon name="check" class="w-3.5 h-3.5" stroke="3" />
    </span>

    <div class="relative flex items-center gap-2 mb-3">
        <span class="w-9 h-9 rounded-xl bg-white/15 backdrop-blur flex items-center justify-center shrink-0">
            <x-icon name="sparkles" class="w-4 h-4" />
        </span>
        <div class="min-w-0">
            <h3 class="text-[15px] font-bold leading-tight">Auto-assign best match</h3>
            <p class="text-[11px] text-white/70">Scored against your filters</p>
        </div>
    </div>

    {{-- ── The current best match ───────────────────────────────────────── --}}
    <template x-if="bestMatch()">
        <div class="relative flex-1 flex flex-col">
            <div class="rounded-xl bg-white/10 backdrop-blur p-3 mb-3">
                <div class="flex items-center gap-2.5">
                    <x-avatar size="sm" initials-expr="bestMatch().initials" src-expr="bestMatch().photo"
                              color="glass" class="shrink-0" />
                    <div class="min-w-0 flex-1">
                        <p class="text-[13px] font-bold truncate" x-text="bestMatch().name"></p>
                        <p class="text-[10.5px] text-white/70 truncate"
                           x-text="bestMatch().area + ' · ' + bestMatch().experience + 'y · ' + bestMatch().successRate + '% success'"></p>
                    </div>
                    <span class="shrink-0 text-right">
                        <span class="block text-[15px] font-extrabold leading-none" x-text="scoreOf(bestMatch())"></span>
                        <span class="block text-[9px] uppercase tracking-wide text-white/60 font-bold mt-0.5">score</span>
                    </span>
                </div>
            </div>

            {{-- Why this one --}}
            <ul class="relative space-y-1.5 mb-4">
                <template x-for="reason in matchReasons()" :key="reason">
                    <li class="flex items-start gap-1.5 text-[11px] text-white/85">
                        <x-icon name="check" class="w-3 h-3 mt-0.5 shrink-0 text-emerald-300" stroke="3" />
                        <span x-text="reason"></span>
                    </li>
                </template>
            </ul>

            <button type="button" @click.stop="autoAssign()"
                    class="mt-auto w-full h-10 rounded-xl text-[13px] font-bold transition-all duration-150 active:scale-[.97]
                           flex items-center justify-center gap-1.5
                           focus-visible:outline focus-visible:outline-2 focus-visible:outline-offset-2 focus-visible:outline-white"
                    :class="autoAssigned ? 'bg-white/20 text-white ring-1 ring-white/40' : 'bg-white text-brand-600 hover:bg-brand-50'">
                <x-icon name="check" class="w-4 h-4" stroke="2.5" x-show="autoAssigned" />
                <x-icon name="bolt" class="w-4 h-4" x-show="!autoAssigned" />
                <span x-text="autoAssigned ? 'Auto-assigned' : 'Auto-assign for me'"></span>
            </button>
        </div>
    </template>

    {{-- No candidate survives the filters --}}
    <template x-if="!bestMatch()">
        <div class="relative flex-1 flex flex-col items-center justify-center text-center py-6">
            <x-icon name="no-symbol" class="w-8 h-8 text-white/40 mb-2" />
            <p class="text-[12px] text-white/80 leading-snug">
                No specialist matches these filters,<br>so there is nothing to auto-assign.
            </p>
            <button type="button" @click.stop="resetFilters()"
                    class="mt-3 h-9 px-3.5 rounded-xl bg-white/15 hover:bg-white/25 text-[12px] font-semibold transition">
                Reset filters
            </button>
        </div>
    </template>
</article>
