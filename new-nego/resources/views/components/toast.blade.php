{{--
    Toast — the notification stack. Renders every entry of the `toasts` array on the
    room state; push one with  toast('offer_sent', 'Offer sent', '₹53.2L to Anita').

    Each toast auto-dismisses on a timer set by the pushing method and animates out
    with a progress bar showing the remaining time.
--}}
@props(['toasts' => 'toasts', 'dismiss' => 'dismissToast'])

<div class="fixed top-20 right-3 sm:right-5 z-[70] w-[min(92vw,23rem)] space-y-2.5 pointer-events-none"
     aria-live="polite">

    <template x-for="t in {{ $toasts }}" :key="t.id">
        <div x-show="t.visible"
             x-transition:enter="transition ease-out duration-300"
             x-transition:enter-start="opacity-0 translate-x-8 scale-95"
             x-transition:enter-end="opacity-100 translate-x-0 scale-100"
             x-transition:leave="transition ease-in duration-200"
             x-transition:leave-start="opacity-100 translate-x-0 scale-100"
             x-transition:leave-end="opacity-0 translate-x-8 scale-95"
             class="pointer-events-auto relative overflow-hidden rounded-2xl bg-white/85 backdrop-blur-xl
                    shadow-lg shadow-slate-900/10 ring-1 ring-slate-900/5">

            <div class="flex items-start gap-3 p-3.5">
                {{-- Tone-coloured glyph --}}
                <span class="w-9 h-9 rounded-xl flex items-center justify-center shrink-0"
                      :class="t.tone.chip">
                    <svg class="w-4 h-4" fill="none" viewBox="0 0 24 24" stroke-width="1.9" stroke="currentColor">
                        <path stroke-linecap="round" stroke-linejoin="round" :d="t.tone.path" />
                    </svg>
                </span>

                <div class="flex-1 min-w-0">
                    <p class="text-[13px] font-semibold text-slate-900 leading-tight" x-text="t.title"></p>
                    <p class="text-xs text-slate-500 mt-0.5 leading-snug" x-text="t.message" x-show="t.message"></p>
                </div>

                <button type="button" @click="{{ $dismiss }}(t.id)"
                        class="w-6 h-6 rounded-md text-slate-300 hover:text-slate-600 hover:bg-slate-100 flex items-center justify-center transition shrink-0"
                        aria-label="Dismiss">
                    <x-icon name="x-mark" class="w-3.5 h-3.5" stroke="2.2" />
                </button>
            </div>

            {{-- Time-remaining bar --}}
            <div class="absolute bottom-0 left-0 h-0.5 rounded-full toast-bar"
                 :class="t.tone.bar"
                 :style="`animation-duration:${t.duration}ms`"></div>
        </div>
    </template>
</div>
