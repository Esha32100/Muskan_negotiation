{{--
    Wizard rail — the four listing steps.

    Reads `step`, `steps`, `furthest` and `stepValid()` from the page component.
    A step is clickable once it has been reached, so sellers can jump back to fix a
    field without losing the rest of the draft.
--}}

{{-- ══════════ Desktop rail ══════════ --}}
<nav class="hidden md:block" aria-label="Listing progress">
    <ol class="flex items-start">
        <template x-for="(s, i) in steps" :key="s.key">
            <li class="relative flex-1 min-w-0">

                {{-- Connector, drawn behind the bubble and filled as you advance --}}
                <span x-show="i < steps.length - 1" aria-hidden="true"
                      class="absolute top-4 left-1/2 right-0 h-0.5 -z-10">
                    <span class="block h-full w-full rounded-full transition-colors duration-300"
                          :class="i < step ? 'bg-brand-500' : 'bg-slate-200'"></span>
                </span>

                <button type="button"
                        @click="go(i)"
                        :disabled="i > furthest"
                        class="group w-full flex flex-col items-center gap-2 px-2 text-center
                               disabled:cursor-not-allowed focus-visible:outline-none">

                    {{-- Bubble --}}
                    <span class="relative w-8 h-8 rounded-full flex items-center justify-center shrink-0
                                 text-[12px] font-bold transition-all duration-300 ring-4 ring-slate-50"
                          :class="i < step
                                    ? 'bg-brand-500 text-white'
                                    : (i === step
                                        ? 'bg-white text-brand-600 ring-brand-500/20 shadow-sm border-2 border-brand-500'
                                        : 'bg-white text-slate-400 border-2 border-slate-200 group-enabled:group-hover:border-slate-300')">

                        <x-icon name="check" class="w-4 h-4" stroke="3" x-show="i < step" />
                        <span x-show="i >= step" x-text="i + 1"></span>

                        {{-- Live pulse on the active step --}}
                        <span x-show="i === step" aria-hidden="true"
                              class="absolute inset-0 rounded-full border-2 border-brand-500 animate-ping opacity-20"></span>
                    </span>

                    {{-- Label --}}
                    <span class="min-w-0">
                        <span class="block text-[12px] font-bold leading-tight truncate transition-colors duration-200"
                              :class="i === step ? 'text-slate-900' : (i < step ? 'text-slate-600' : 'text-slate-400')"
                              x-text="s.label"></span>
                        <span class="block text-[10.5px] text-slate-400 leading-tight mt-0.5 truncate"
                              x-text="s.hint"></span>
                    </span>
                </button>
            </li>
        </template>
    </ol>
</nav>

{{-- ══════════ Mobile rail ══════════ --}}
<div class="md:hidden">
    <div class="flex items-center justify-between gap-3 mb-2">
        <p class="text-[12.5px] font-bold text-slate-900">
            <span x-text="steps[step].label"></span>
        </p>
        <p class="text-[11px] font-semibold text-slate-400 tabular-nums shrink-0">
            Step <span x-text="step + 1"></span> of <span x-text="steps.length"></span>
        </p>
    </div>

    <div class="h-1.5 rounded-full bg-slate-200 overflow-hidden">
        <div class="h-full rounded-full bg-brand-500 transition-[width] duration-500 ease-out"
             :style="`width:${((step + 1) / steps.length) * 100}%`"></div>
    </div>

    <p class="text-[11px] text-slate-400 mt-1.5" x-text="steps[step].hint"></p>
</div>
