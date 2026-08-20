{{--
    Input — labelled field with optional prefix/suffix affordances.

    <x-input label="Your counter" prefix="₹" suffix="Lakh" type="number"
             x-model.number="counter.amount" hint="Between ₹52.8L and ₹53.9L" />

    Set textarea="true" for the multi-line variant (used by the counter-offer reason).
--}}
@props([
    'label' => null,
    'hint' => null,
    'hintExpr' => null,   // Alpine expression for a live hint
    'error' => null,
    'prefix' => null,
    'suffix' => null,
    'icon' => null,
    'textarea' => false,
    'rows' => 3,
    'optional' => false,
    'id' => null,
])

@php
    $id = $id ?? 'f-' . \Illuminate\Support\Str::random(6);

    $field = implode(' ', [
        'w-full bg-white text-slate-900 placeholder:text-slate-400',
        'border border-slate-200 rounded-xl shadow-sm',
        'transition duration-150 focus:outline-none focus:ring-4 focus:ring-brand-500/15 focus:border-brand-500',
        'disabled:bg-slate-50 disabled:text-slate-400',
        $textarea ? 'px-3.5 py-2.5 text-sm resize-none' : 'h-11 text-sm',
        $textarea ? '' : ($prefix ? 'pl-9' : ($icon ? 'pl-10' : 'pl-3.5')),
        $textarea ? '' : ($suffix ? 'pr-14' : 'pr-3.5'),
    ]);
@endphp

<div class="space-y-1.5">
    @if($label)
        <label for="{{ $id }}" class="flex items-center justify-between text-xs font-semibold text-slate-700">
            <span>{{ $label }}</span>
            @if($optional)<span class="text-[10px] font-medium text-slate-400">Optional</span>@endif
        </label>
    @endif

    <div class="relative">
        @if($icon && ! $textarea)
            <x-icon :name="$icon" class="absolute left-3 top-1/2 -translate-y-1/2 w-4 h-4 text-slate-400 pointer-events-none" />
        @endif

        @if($prefix && ! $textarea)
            <span class="absolute left-3.5 top-1/2 -translate-y-1/2 text-sm font-semibold text-slate-400 pointer-events-none">{{ $prefix }}</span>
        @endif

        @if($textarea)
            <textarea id="{{ $id }}" rows="{{ $rows }}" {{ $attributes->merge(['class' => $field]) }}>{{ $slot }}</textarea>
        @else
            <input id="{{ $id }}" {{ $attributes->merge(['class' => $field, 'type' => 'text']) }}>
        @endif

        @if($suffix && ! $textarea)
            <span class="absolute right-3.5 top-1/2 -translate-y-1/2 text-xs font-medium text-slate-400 pointer-events-none">{{ $suffix }}</span>
        @endif
    </div>

    @if($hintExpr)
        <p class="text-[11px] leading-relaxed" x-html="{{ $hintExpr }}"></p>
    @elseif($hint)
        <p class="text-[11px] text-slate-400">{{ $hint }}</p>
    @endif

    @if($error)
        <p class="text-[11px] text-rose-600 flex items-center gap-1">
            <x-icon name="exclamation-triangle" class="w-3 h-3" />{{ $error }}
        </p>
    @endif
</div>
