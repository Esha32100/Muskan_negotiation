{{--
    OfferCard — one offer, rendered three ways.

    variant:
      chat    inside a chat bubble (an "offer" message)
      active  the highlighted current offer at the top of the timeline column
      inline  compact, used inside modals

    `offer` is an Alpine expression pointing at an offer object:
      { id, sender, amount, at, status, note }

    Relies on these helpers from the room state: money(), offerDiff(), statusChip(),
    statusLabel(), vsListed(), vsMarket(), senderName().
--}}
@props([
    'offer' => 'o',
    'variant' => 'chat',
    'showNote' => true,
])

@php $o = $offer; @endphp

@if($variant === 'active')
    {{-- ─── Highlighted current offer ─────────────────────────────────────── --}}
    <div class="relative overflow-hidden rounded-2xl p-[1.5px] bg-gradient-to-br from-brand-500 via-brand-400 to-violet-400 shadow-lg shadow-brand-500/20">
        <div class="rounded-[14px] bg-white p-4">
            <div class="flex items-center justify-between gap-2 mb-3">
                <span class="inline-flex items-center gap-1.5 text-[10px] font-bold uppercase tracking-wider text-brand-600">
                    <span class="relative flex w-1.5 h-1.5">
                        <span class="absolute inline-flex w-full h-full rounded-full bg-brand-500 opacity-75 animate-ping"></span>
                        <span class="relative inline-flex w-1.5 h-1.5 rounded-full bg-brand-500"></span>
                    </span>
                    Current offer
                </span>
                <x-badge color="none" size="sm" :class-expr="'statusChip(' . $o . '.status)'" x-text="statusLabel({{ $o }}.status)" />
            </div>

            <div class="flex items-end justify-between gap-3">
                <div>
                    <p class="text-[28px] leading-none font-extrabold text-slate-900 tracking-tight" x-text="money({{ $o }}.amount)"></p>
                    <p class="text-[11px] text-slate-500 mt-1.5">
                        from <span class="font-semibold text-slate-700" x-text="senderName({{ $o }}.sender)"></span>
                        · <span x-text="{{ $o }}.at"></span>
                    </p>
                </div>

                <span class="inline-flex items-center gap-1 px-2 py-1 rounded-lg text-[11px] font-bold whitespace-nowrap shrink-0"
                      :class="offerDiff({{ $o }}).dir === 'up' ? 'bg-emerald-50 text-emerald-600' : (offerDiff({{ $o }}).dir === 'down' ? 'bg-rose-50 text-rose-600' : 'bg-slate-100 text-slate-500')">
                    <x-icon name="arrow-trending-up" class="w-3.5 h-3.5" x-show="offerDiff({{ $o }}).dir === 'up'" />
                    <x-icon name="arrow-trending-down" class="w-3.5 h-3.5" x-show="offerDiff({{ $o }}).dir === 'down'" />
                    <span x-text="offerDiff({{ $o }}).label"></span>
                </span>
            </div>

            {{-- Position of this offer between market value and listed price --}}
            <div class="mt-4 pt-3.5 border-t border-dashed border-slate-200 grid grid-cols-2 gap-2">
                <div>
                    <p class="text-[10px] uppercase tracking-wide text-slate-400 font-semibold">vs listed</p>
                    <p class="text-xs font-bold text-slate-700 mt-0.5" x-text="vsListed({{ $o }})"></p>
                </div>
                <div>
                    <p class="text-[10px] uppercase tracking-wide text-slate-400 font-semibold">vs market</p>
                    <p class="text-xs font-bold mt-0.5"
                       :class="{{ $o }}.amount > ai.marketValue ? 'text-amber-600' : 'text-emerald-600'"
                       x-text="vsMarket({{ $o }})"></p>
                </div>
            </div>
        </div>
    </div>

@elseif($variant === 'inline')
    {{-- ─── Compact, for modals ──────────────────────────────────────────── --}}
    <div class="flex items-center justify-between gap-3 rounded-xl bg-slate-50 ring-1 ring-slate-100 px-3.5 py-3">
        <div class="flex items-center gap-2.5 min-w-0">
            <span class="w-8 h-8 rounded-lg bg-white ring-1 ring-slate-200 flex items-center justify-center shrink-0">
                <x-icon name="currency-rupee" class="w-4 h-4 text-slate-400" />
            </span>
            <div class="min-w-0">
                <p class="text-sm font-bold text-slate-900 leading-tight" x-text="money({{ $o }}.amount)"></p>
                <p class="text-[11px] text-slate-500 truncate">
                    <span x-text="senderName({{ $o }}.sender)"></span> · <span x-text="{{ $o }}.at"></span>
                </p>
            </div>
        </div>
        <x-badge color="none" size="sm" :class-expr="'statusChip(' . $o . '.status)'" x-text="statusLabel({{ $o }}.status)" />
    </div>

@else
    {{-- ─── Chat variant ─────────────────────────────────────────────────── --}}
    <div class="w-[min(19rem,78vw)] rounded-2xl bg-white ring-1 ring-slate-900/5 shadow-sm overflow-hidden">
        {{-- Sender-tinted accent strip --}}
        <div class="h-1" :class="{{ $o }}.sender === 'buyer' ? 'bg-brand-500' : 'bg-slate-400'"></div>

        <div class="p-3.5">
            <div class="flex items-center justify-between gap-2 mb-2.5">
                <span class="inline-flex items-center gap-1.5 text-[10px] font-bold uppercase tracking-wider text-slate-400">
                    <x-icon name="scale" class="w-3.5 h-3.5" />
                    <span x-text="{{ $o }}.label"></span>
                </span>
                <x-badge color="none" size="sm" :class-expr="'statusChip(' . $o . '.status)'" x-text="statusLabel({{ $o }}.status)" />
            </div>

            <div class="flex items-baseline gap-2">
                <p class="text-2xl font-extrabold text-slate-900 tracking-tight" x-text="money({{ $o }}.amount)"></p>
                <span class="inline-flex items-center gap-0.5 text-[11px] font-bold"
                      :class="offerDiff({{ $o }}).dir === 'up' ? 'text-emerald-600' : (offerDiff({{ $o }}).dir === 'down' ? 'text-rose-600' : 'text-slate-400')"
                      x-text="offerDiff({{ $o }}).label"></span>
            </div>

            @if($showNote)
                <p class="text-[11px] text-slate-500 mt-2 leading-relaxed" x-show="{{ $o }}.note" x-text="{{ $o }}.note"></p>
            @endif

            <div class="mt-3 pt-2.5 border-t border-slate-100 flex items-center justify-between text-[10px] text-slate-400 font-medium">
                <span x-text="vsListed({{ $o }}) + ' of listed'"></span>
                <span x-text="vsMarket({{ $o }}) + ' market'"></span>
            </div>
        </div>
    </div>
@endif
