{{--
    StarRating — five stars with a fractional fill (4.7 fills 94% of the row).

    A grey row of stars sits underneath; an amber copy is clipped to the score width.

      <x-star-rating value-expr="s.rating" reviews-expr="s.reviews" />
--}}
@props([
    'value' => null,        // static score out of 5
    'valueExpr' => null,    // Alpine expression returning the score
    'reviewsExpr' => null,
    'size' => 'md',
    'showValue' => true,
])

@php
    $star = ['sm' => 'w-3 h-3', 'md' => 'w-3.5 h-3.5', 'lg' => 'w-4 h-4'][$size] ?? 'w-3.5 h-3.5';
    $text = ['sm' => 'text-[10px]', 'md' => 'text-[11px]', 'lg' => 'text-xs'][$size] ?? 'text-[11px]';
    $width = $valueExpr ? null : max(0, min(100, ((float) $value / 5) * 100));
@endphp

<div {{ $attributes->merge(['class' => 'flex items-center gap-1.5']) }}>
    <div class="relative inline-flex shrink-0">
        {{-- Empty track --}}
        <div class="flex gap-0.5 text-slate-200">
            @for($i = 0; $i < 5; $i++)
                <x-icon name="star" solid class="{{ $star }}" />
            @endfor
        </div>

        {{-- Filled overlay, clipped to the score --}}
        <div class="absolute inset-0 overflow-hidden flex gap-0.5 text-amber-400"
             @if($valueExpr)
                 :style="`width:${Math.max(0, Math.min(100, ({{ $valueExpr }} / 5) * 100))}%`"
             @else
                 style="width: {{ $width }}%"
             @endif>
            @for($i = 0; $i < 5; $i++)
                <x-icon name="star" solid class="{{ $star }} shrink-0" />
            @endfor
        </div>
    </div>

    @if($showValue)
        <span class="{{ $text }} font-bold text-slate-700 tabular-nums"
              @if($valueExpr) x-text="Number({{ $valueExpr }}).toFixed(1)" @endif>
            @if(! $valueExpr){{ number_format((float) $value, 1) }}@endif
        </span>
    @endif

    @if($reviewsExpr)
        <span class="{{ $text }} text-slate-400" x-text="'(' + {{ $reviewsExpr }} + ')'"></span>
    @endif
</div>
