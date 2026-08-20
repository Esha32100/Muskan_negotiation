{{--
    ChoiceCard — a selectable tile, the alternative to a <select> when the options
    deserve an icon and a line of explanation (property type, furnishing, buyer
    financing, plan tiers…).

    Single choice — writes the value straight onto the model:
      <x-choice-card model="form.type" value="apartment" label="Apartment"
                     hint="Flat in a society or tower" icon="building-office" />

    Multi choice — `multiple` makes the model an array and the tile toggles in and out:
      <x-choice-card model="form.amenities" value="lift" label="Lift" icon="bolt" multiple />

    `layout="row"` renders a wide row (icon · text · check) instead of a stacked tile.
--}}
@props([
    'model',
    'value',
    'label',
    'hint' => null,
    'icon' => null,
    'multiple' => false,
    'layout' => 'tile',     // tile | row
    'tone' => 'brand',
])

@php
    // Js::from keeps string / numeric / boolean values correctly typed in the
    // emitted Alpine expression instead of coercing everything to a string.
    $v = \Illuminate\Support\Js::from($value);

    $selected = $multiple ? "($model ?? []).includes($v)" : "$model === $v";

    $onClick = $multiple
        ? "$model = ($model ?? []).includes($v) ? $model.filter(x => x !== $v) : [...($model ?? []), $v]"
        : "$model = $v";

    $tones = [
        'brand'  => ['border-brand-500 bg-brand-50/60 ring-brand-500/15', 'bg-brand-500 text-white',     'text-brand-700'],
        'green'  => ['border-emerald-500 bg-emerald-50/60 ring-emerald-500/15', 'bg-emerald-600 text-white', 'text-emerald-700'],
        'violet' => ['border-violet-500 bg-violet-50/60 ring-violet-500/15', 'bg-violet-600 text-white',  'text-violet-700'],
    ];
    [$onCard, $onChip, $onText] = $tones[$tone] ?? $tones['brand'];
@endphp

@if($layout === 'row')
    <button type="button" @click="{{ $onClick }}"
            role="{{ $multiple ? 'checkbox' : 'radio' }}" :aria-checked="{{ $selected }} ? 'true' : 'false'"
            {{ $attributes->merge(['class' => 'group w-full flex items-center gap-3 p-3 rounded-xl border bg-white text-left
                                               transition-all duration-150 ring-0 hover:border-slate-300
                                               focus-visible:outline focus-visible:outline-2 focus-visible:outline-offset-2 focus-visible:outline-brand-500']) }}
            :class="{{ $selected }} ? '{{ $onCard }} ring-4' : 'border-slate-200'">

        @if($icon)
            <span class="w-8 h-8 rounded-lg flex items-center justify-center shrink-0 transition-colors duration-150"
                  :class="{{ $selected }} ? '{{ $onChip }}' : 'bg-slate-100 text-slate-400 group-hover:text-slate-600'">
                <x-icon :name="$icon" class="w-4 h-4" />
            </span>
        @endif

        <span class="min-w-0 flex-1">
            <span class="block text-[12.5px] font-semibold leading-snug transition-colors duration-150"
                  :class="{{ $selected }} ? '{{ $onText }}' : 'text-slate-800'">{{ $label }}</span>
            @if($hint)
                <span class="block text-[11px] text-slate-400 leading-snug mt-0.5 line-clamp-2">{{ $hint }}</span>
            @endif
        </span>

        {{-- Selection indicator: a check for multi, a filled dot for single --}}
        @if($multiple)
            <span class="w-[18px] h-[18px] rounded-md shrink-0 flex items-center justify-center transition-all duration-150 ring-1 ring-inset"
                  :class="{{ $selected }} ? '{{ $onChip }} ring-transparent' : 'bg-white ring-slate-300'">
                <x-icon name="check" class="w-3 h-3 transition-opacity duration-150" stroke="3"
                        ::class="{{ $selected }} ? 'opacity-100' : 'opacity-0'" />
            </span>
        @else
            <span class="w-[18px] h-[18px] rounded-full shrink-0 flex items-center justify-center transition-all duration-150 ring-1 ring-inset"
                  :class="{{ $selected }} ? 'ring-transparent {{ $onChip }}' : 'bg-white ring-slate-300'">
                <span class="w-1.5 h-1.5 rounded-full bg-white transition-opacity duration-150"
                      :class="{{ $selected }} ? 'opacity-100' : 'opacity-0'"></span>
            </span>
        @endif
    </button>
@else
    <button type="button" @click="{{ $onClick }}"
            role="{{ $multiple ? 'checkbox' : 'radio' }}" :aria-checked="{{ $selected }} ? 'true' : 'false'"
            {{ $attributes->merge(['class' => 'group relative flex flex-col items-start gap-2 p-3 rounded-xl border bg-white text-left
                                               transition-all duration-150 ring-0 hover:border-slate-300 hover:-translate-y-px
                                               focus-visible:outline focus-visible:outline-2 focus-visible:outline-offset-2 focus-visible:outline-brand-500']) }}
            :class="{{ $selected }} ? '{{ $onCard }} ring-4' : 'border-slate-200'">

        {{-- Corner check, only once chosen --}}
        <span class="absolute top-2 right-2 w-4 h-4 rounded-full flex items-center justify-center transition-all duration-150 {{ $onChip }}"
              :class="{{ $selected }} ? 'opacity-100 scale-100' : 'opacity-0 scale-75'">
            <x-icon name="check" class="w-2.5 h-2.5" stroke="3.2" />
        </span>

        @if($icon)
            <span class="w-8 h-8 rounded-lg flex items-center justify-center transition-colors duration-150"
                  :class="{{ $selected }} ? '{{ $onChip }}' : 'bg-slate-100 text-slate-400 group-hover:text-slate-600'">
                <x-icon :name="$icon" class="w-4 h-4" />
            </span>
        @endif

        <span class="block w-full min-w-0">
            <span class="block text-[12.5px] font-semibold leading-snug pr-5 [text-wrap:balance] transition-colors duration-150"
                  :class="{{ $selected }} ? '{{ $onText }}' : 'text-slate-800'">{{ $label }}</span>
            @if($hint)
                <span class="block text-[11px] text-slate-400 leading-snug mt-0.5 line-clamp-2">{{ $hint }}</span>
            @endif
        </span>
    </button>
@endif
