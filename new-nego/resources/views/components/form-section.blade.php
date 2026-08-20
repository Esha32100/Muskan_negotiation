{{--
    FormSection — the titled card every group of form fields sits in.

    Used by the listing wizard, but deliberately generic: any future settings or
    onboarding form can reuse it so field groups never drift in padding or weight.

      <x-form-section title="Pricing" subtitle="What buyers see first" icon="currency-rupee" step="2">
          ...fields...
          <x-slot:footer>...</x-slot:footer>
      </x-form-section>

    `collapsible` turns the header into a disclosure button; pass an Alpine boolean
    path via `open-model` when the parent needs to control it (the review step
    collapses every section by default).
--}}
@props([
    'title',
    'subtitle' => null,
    'icon' => null,
    'step' => null,          // small ordinal chip, e.g. "2"
    'badge' => null,
    'badgeColor' => 'brand',
    'tone' => 'brand',
    'collapsible' => false,
    'openModel' => null,     // Alpine path; omit for locally-held state
])

@php
    $tones = [
        'brand'  => 'bg-brand-50 text-brand-600',
        'green'  => 'bg-emerald-50 text-emerald-600',
        'amber'  => 'bg-amber-50 text-amber-600',
        'violet' => 'bg-violet-50 text-violet-600',
        'slate'  => 'bg-slate-100 text-slate-500',
    ];
    $chip = $tones[$tone] ?? $tones['brand'];
    $open = $openModel ?: 'open';
@endphp

<section {{ $attributes->merge(['class' => 'rounded-2xl bg-white ring-1 ring-slate-900/5 shadow-sm']) }}
         @if($collapsible && ! $openModel) x-data="{ open: true }" @endif>

    {{--
        Header.

        The header is a plain <div>, never a <button>, even when collapsible: the
        `aside` slot carries its own controls (the review step puts an "Edit" button
        there), and a button inside a button is invalid HTML. Chrome recovers from
        that by closing the outer button early, which cascades through the closing
        </section> and </div> and ejects everything after it out of the surrounding
        x-data scope — so the whole page silently loses its Alpine bindings.

        So the disclosure affordance is its own button, a sibling of the slot.
    --}}
    <div class="w-full flex items-start gap-3 px-4 sm:px-5 pt-4 sm:pt-5 pb-4 text-left">

        @if($icon)
            <span class="w-9 h-9 rounded-xl flex items-center justify-center shrink-0 {{ $chip }}">
                <x-icon :name="$icon" class="w-[18px] h-[18px]" />
            </span>
        @endif

        {{-- Title block. Clickable only when the section collapses. --}}
        @if($collapsible)
            <button type="button" @click="{{ $open }} = ! {{ $open }}"
                    :aria-expanded="{{ $open }} ? 'true' : 'false'"
                    class="min-w-0 flex-1 text-left rounded-lg focus-visible:outline focus-visible:outline-2 focus-visible:outline-offset-2 focus-visible:outline-brand-500">
        @else
            <div class="min-w-0 flex-1">
        @endif

            <div class="flex items-center gap-2 flex-wrap">
                @if($step)
                    <span class="w-[18px] h-[18px] rounded-md bg-slate-100 text-slate-500 text-[10px] font-bold flex items-center justify-center shrink-0">{{ $step }}</span>
                @endif
                <h2 class="text-[14px] font-bold text-slate-900 leading-snug">{{ $title }}</h2>
                @if($badge)
                    <x-badge :color="$badgeColor" size="sm">{{ $badge }}</x-badge>
                @endif
            </div>
            @if($subtitle)
                <p class="text-[11.5px] text-slate-400 mt-1 leading-relaxed">{{ $subtitle }}</p>
            @endif

        @if($collapsible)
            </button>
        @else
            </div>
        @endif

        @isset($aside)
            <div class="shrink-0">{{ $aside }}</div>
        @endisset

        @if($collapsible)
            <button type="button" @click="{{ $open }} = ! {{ $open }}"
                    class="shrink-0 w-7 h-7 -mr-1 rounded-lg text-slate-400 flex items-center justify-center transition
                           hover:bg-slate-100 hover:text-slate-700
                           focus-visible:outline focus-visible:outline-2 focus-visible:outline-offset-2 focus-visible:outline-brand-500"
                    :aria-label="{{ $open }} ? 'Collapse section' : 'Expand section'">
                <x-icon name="chevron-down" class="w-4 h-4 transition-transform duration-200"
                        ::class="{{ $open }} ? 'rotate-180' : ''" />
            </button>
        @endif
    </div>

    {{-- Body --}}
    <div @if($collapsible)
             x-show="{{ $open }}" x-cloak
             x-transition:enter="transition ease-out duration-200"
             x-transition:enter-start="opacity-0 -translate-y-1"
             x-transition:enter-end="opacity-100 translate-y-0"
             x-transition:leave="transition ease-in duration-100"
             x-transition:leave-start="opacity-100" x-transition:leave-end="opacity-0"
         @endif>
        <div class="px-4 sm:px-5 pb-4 sm:pb-5 border-t border-slate-100 pt-4 sm:pt-5">
            {{ $slot }}
        </div>

        @isset($footer)
            <div class="px-4 sm:px-5 py-3.5 border-t border-slate-100 bg-slate-50/60 rounded-b-2xl flex flex-wrap items-center gap-2 justify-end">
                {{ $footer }}
            </div>
        @endisset
    </div>
</section>
