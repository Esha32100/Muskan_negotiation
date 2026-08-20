{{--
    TimelineItem — one row of the left-hand offer history.

    Handles both entry kinds on the `timeline` array:
      kind: 'offer'  → amount, sender, diff from previous, status badge
      kind: 'event'  → room opened, AI valuation, video call …

    Single root element, safe inside <template x-for>. The stagger animation is
    driven by the loop index so the column slides in row by row.
--}}
@props([
    'item' => 't',
    'index' => 'i',
])

@php $t = $item; @endphp

<li class="relative pl-7 pb-4 last:pb-0 animate-timeline-in"
    :style="`animation-delay:${Math.min({{ $index }} * 45, 400)}ms`">

    {{-- Rail --}}
    <span class="absolute left-[9px] top-5 bottom-0 w-px bg-slate-200" x-show="{{ $index }} < timeline.length - 1"></span>

    {{-- Node --}}
    <span class="absolute left-0 top-1.5 w-[19px] h-[19px] rounded-full flex items-center justify-center ring-4 ring-white"
          :class="nodeClass({{ $t }})">
        <svg class="w-2.5 h-2.5" fill="none" viewBox="0 0 24 24" stroke-width="3" stroke="currentColor">
            <path stroke-linecap="round" stroke-linejoin="round" :d="nodeIcon({{ $t }})" />
        </svg>
    </span>

    {{-- ── Offer row ───────────────────────────────────────────────────────── --}}
    <template x-if="{{ $t }}.kind === 'offer'">
        <div class="group rounded-xl px-3 py-2.5 -ml-0.5 transition-all duration-200 cursor-default
                    hover:bg-white hover:shadow-sm hover:ring-1 hover:ring-slate-900/5"
             :class="{{ $t }}.id === currentOffer().id ? 'bg-white ring-1 ring-brand-200 shadow-sm' : ''">

            <div class="flex items-center justify-between gap-2">
                <span class="text-[11px] font-semibold" :class="{{ $t }}.sender === 'buyer' ? 'text-brand-600' : 'text-slate-600'"
                      x-text="senderName({{ $t }}.sender)"></span>
                <span class="text-[10px] text-slate-400 tabular-nums" x-text="{{ $t }}.at"></span>
            </div>

            <div class="flex items-center justify-between gap-2 mt-1">
                <span class="text-[15px] font-extrabold text-slate-900 tabular-nums" x-text="money({{ $t }}.amount)"></span>
                <span class="inline-flex items-center gap-0.5 text-[10px] font-bold"
                      :class="offerDiff({{ $t }}).dir === 'up' ? 'text-emerald-600' : (offerDiff({{ $t }}).dir === 'down' ? 'text-rose-600' : 'text-slate-400')"
                      x-text="offerDiff({{ $t }}).label"></span>
            </div>

            <div class="flex items-center justify-between gap-2 mt-1.5">
                <x-badge color="none" size="sm" :class-expr="'statusChip(' . $t . '.status)'" x-text="statusLabel({{ $t }}.status)" />
                <span class="text-[10px] text-slate-400 opacity-0 group-hover:opacity-100 transition-opacity"
                      x-text="'Round ' + {{ $t }}.round"></span>
            </div>
        </div>
    </template>

    {{-- ── Event row ───────────────────────────────────────────────────────── --}}
    <template x-if="{{ $t }}.kind === 'event'">
        <div class="px-3 py-1.5 -ml-0.5">
            <p class="text-[11px] text-slate-500 leading-snug" x-text="{{ $t }}.text"></p>
            <p class="text-[10px] text-slate-400 mt-0.5 tabular-nums" x-text="{{ $t }}.at"></p>
        </div>
    </template>
</li>
