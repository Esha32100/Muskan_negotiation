{{--
    Buyer ↔ Seller Negotiation Room
    ───────────────────────────────
    Frontend only. Every value below lives in the Alpine store defined at the bottom
    of this file (`negotiationRoom`), so wiring the backend later means replacing the
    seed objects with server data and pointing the mutating methods at your endpoints:

        sendMessage()    → POST /negotiations/{id}/messages
        submitCounter()  → POST /negotiations/{id}/offers
        confirmAccept()  → POST /negotiations/{id}/offers/{offer}/accept
        confirmReject()  → POST /negotiations/{id}/offers/{offer}/reject
        startCall()      → POST /negotiations/{id}/calls

    Layout: 3 columns on xl, 2 on lg (timeline → drawer), single column below that
    (both side panels → drawers, chat fills the viewport).
--}}
@extends('layouts.app')

@php
    /*
    | Keep the listing in scope for the rest of the flow. These steps receive no
    | $property from the controller, so the id travels in the query string and is
    | resolved against the shared catalogue here.
    */
    $catalogue  = require resource_path('views/partials/catalogue.php');
    $property   = $catalogue[request('property')] ?? ($property ?? reset($catalogue));
    $propertyId = $property['id'] ?? null;

    /*
    | Derive the whole negotiation from this listing instead of hardcoding the
    | original Bandra scenario. Previously the room showed a ₹53.8L "current offer"
    | on a ₹52L listing — 3.5% ABOVE asking, with negative savings — because the
    | ladder, the AI panel and the coaching tips were all fixed numbers.
    |
    | Everything below is a function of the listed price, the AI fair value and the
    | buyer's current offer, so any of the 16 listings produces a coherent deal.
    */
    $r1 = fn (float $v) => round($v, 1);

    $listed = (float) $property['price_lakh'];
    $market = (float) $property['fair_value_lakh'];

    /*
    | Clamp a stray ?offer= into a plausible band.
    |
    | The controller defaults to a flat 52, which is fine on a ₹56L flat but absurd on
    | a ₹115L villa — a 55% lowball that makes every derived figure look broken. So an
    | offer above asking, or more than 20% under it, falls back to 94% of listed.
    */
    $buyerNow = (float) ($offer ?? 0);
    if ($buyerNow <= 0 || $buyerNow >= $listed || $buyerNow < $listed * 0.80) {
        $buyerNow = $r1($listed * 0.94);
    }

    // The seller's standing counter: above the buyer, never above asking.
    $sellerNow = $r1(min($listed, $buyerNow + ($listed - $buyerNow) * 0.38));

    // Opening positions, then two converging rounds toward the current pair.
    $buyerOpen  = $r1($buyerNow * 0.90);
    $sellerOpen = $r1(max($listed, $market) * 1.01);

    $lerp = fn (float $a, float $b, float $t) => $r1($a + ($b - $a) * $t);

    $ladder = [
        ['buyer',  $buyerOpen,                              '09:08 AM', 'rejected',  1, 'Opening offer', 'Based on 3 recent resales nearby.'],
        ['seller', $sellerOpen,                             '09:21 AM', 'countered', 1, 'Counter offer', 'Holding near the guidance price.'],
        ['buyer',  $lerp($buyerOpen, $buyerNow, 0.45),      '09:44 AM', 'rejected',  2, 'Counter offer', 'Moving up after the second viewing.'],
        ['seller', $lerp($sellerOpen, $sellerNow, 0.45),    '10:02 AM', 'countered', 2, 'Counter offer', 'Can include the fittings at this level.'],
        ['buyer',  $lerp($buyerOpen, $buyerNow, 0.80),      '10:36 AM', 'countered', 3, 'Counter offer', 'Loan pre-approved — 45-day close possible.'],
        ['seller', $lerp($sellerOpen, $sellerNow, 0.80),    '10:52 AM', 'countered', 3, 'Counter offer', 'Flexible on timeline, firm on price.'],
        ['buyer',  $buyerNow,                               '11:15 AM', 'countered', 4, 'Counter offer', 'Ready to sign this week.'],
        ['seller', $sellerNow,                              '11:32 AM', 'pending',   4, 'Counter offer', 'Final stretch — split the difference and we are done.'],
    ];

    $seqs = [1, 3, 5, 6, 8, 9, 10, 11];
    $offersJs = [];
    foreach ($ladder as $i => [$who, $amt, $at, $status, $round, $label, $note]) {
        $offersJs[] = [
            'id' => 'o' . ($i + 1), 'seq' => $seqs[$i], 'sender' => $who, 'amount' => $amt,
            'at' => $at, 'status' => $status, 'round' => $round, 'label' => $label, 'note' => $note,
        ];
    }

    // Recommendation: split the standing gap, but never advise bidding over asking.
    $recommended = $r1(min($listed, ($buyerNow + $sellerNow) / 2));
    $rangeLow    = $r1(max($buyerNow, $recommended - 0.6));
    $rangeHigh   = $r1(min($listed, $recommended + 0.5));

    $lastMove    = $r1(abs($buyerNow - $lerp($buyerOpen, $buyerNow, 0.80)));
    $vsMarketPct = $market > 0 ? round((($market - $buyerNow) / $market) * 100, 1) : 0;

    /*
    | The three people on this deal, from the shared cast. Without this the room and
    | the contract named a fixed specialist (Vikram Rao) even when the listing was
    | assigned to someone else — the last place the cast was still disconnected.
    */
    $dealCast   = require resource_path('views/partials/cast.php');
    $trio       = $dealCast['deal']($property);
    $specialist = $trio['specialist'];
    $buyer      = $trio['buyer'];

    /*
    | The notification fixture bakes a specialist name and a fixed amount into its
    | strings. Rewrite them here rather than reaching into the support class, so the
    | drawer names the same person and figure as the rest of the room.
    */
    $notifications = collect($notifications ?? [])->map(function ($n) use ($specialist, $buyerNow) {
        $n['text'] = str_replace(
            ['Vikram Rao', '₹54L'],
            [$specialist['name'], '₹' . $buyerNow . 'L'],
            $n['text']
        );
        return $n;
    })->all();
@endphp


@section('title', 'Negotiation Room · PropCid')
@section('fullscreen', 'yes')

@push('styles')
<style>
    /* ── Motion ──────────────────────────────────────────────────────────── */
    @keyframes msgIn      { from { opacity: 0; transform: translateY(10px) scale(.985); } to { opacity: 1; transform: none; } }
    @keyframes timelineIn { from { opacity: 0; transform: translateX(-12px); }           to { opacity: 1; transform: none; } }
    @keyframes typingDot  { 0%, 60%, 100% { transform: translateY(0); opacity: .45; } 30% { transform: translateY(-4px); opacity: 1; } }
    @keyframes speakBar   { 0%, 100% { transform: scaleY(.4); } 50% { transform: scaleY(1); } }
    @keyframes toastBar   { from { width: 100%; } to { width: 0%; } }
    @keyframes shimmer    { 0% { background-position: 150% 0; } 100% { background-position: -150% 0; } }

    .animate-msg-in      { animation: msgIn .35s cubic-bezier(.16, 1, .3, 1) both; }
    .animate-timeline-in { animation: timelineIn .45s cubic-bezier(.16, 1, .3, 1) both; }
    .typing-dot          { animation: typingDot 1.1s ease-in-out infinite; }
    .speak-bar           { animation: speakBar .9s ease-in-out infinite; transform-origin: bottom; }
    .toast-bar           { animation: toastBar linear forwards; }

    .skeleton {
        background: linear-gradient(90deg, #eef2f7 0%, #f8fafc 50%, #eef2f7 100%);
        background-size: 200% 100%;
        animation: shimmer 1.4s linear infinite;
    }

    /* ── Chat canvas: faint dot grid, WhatsApp-ish but quieter ───────────── */
    .chat-canvas {
        background-color: #f8fafc;
        background-image: radial-gradient(circle at 1px 1px, rgba(15, 23, 42, .05) 1px, transparent 0);
        background-size: 22px 22px;
    }

    /* Composer textarea grows with content but never runs away */
    .composer { max-height: 120px; }

    @media (prefers-reduced-motion: reduce) {
        .animate-msg-in, .animate-timeline-in, .typing-dot, .speak-bar, .skeleton { animation: none !important; }
    }
</style>
@endpush

@section('content')
{{-- Viewport minus the sticky navbar (h-16 plus its 1px bottom border) so the room
     never produces a page-level scrollbar — each column scrolls on its own. --}}
<div x-data="negotiationRoom()" class="h-[calc(100dvh-4rem-1px)] overflow-hidden bg-slate-100/60">

    <div class="h-full max-w-[1760px] mx-auto grid gap-3 p-2.5 sm:p-3 min-h-0
                grid-cols-1
                lg:grid-cols-[minmax(0,1fr)_330px]
                xl:grid-cols-[290px_minmax(0,1fr)_350px]
                2xl:grid-cols-[320px_minmax(0,1fr)_380px]">

        {{-- ══════════════ LEFT · OFFER TIMELINE (xl and up) ══════════════ --}}
        <aside class="hidden xl:block min-h-0">
            @include('negotiation.partials.offer-timeline')
        </aside>

        {{-- ══════════════ CENTRE · LIVE CHAT ══════════════ --}}
        <section class="flex flex-col min-h-0 bg-white rounded-2xl ring-1 ring-slate-900/5 shadow-sm overflow-hidden">

            <x-chat-header />

            {{-- ── Deal outcome banners ─────────────────────────────────── --}}
            <template x-if="status === 'accepted'">
                <div class="shrink-0 px-3 sm:px-4 py-3 bg-gradient-to-r from-emerald-500 to-emerald-600 text-white
                            flex flex-wrap items-center justify-between gap-3 animate-msg-in">
                    <div class="flex items-center gap-3 min-w-0">
                        <span class="w-9 h-9 rounded-xl bg-white/20 flex items-center justify-center shrink-0">
                            <x-icon name="check-circle" class="w-5 h-5" />
                        </span>
                        <div class="min-w-0">
                            <p class="text-sm font-bold leading-tight">Deal completed</p>
                            <p class="text-[11px] text-white/80 truncate">
                                Agreed at <span class="font-bold" x-text="money(currentOffer().amount)"></span>
                                · token amount <span x-text="money(tokenAmount())"></span>
                            </p>
                        </div>
                    </div>

                    <a :href="`{{ route('negotiation.agreement') }}?final=${currentOffer().amount}`"
                       class="inline-flex items-center gap-1.5 h-9 px-4 rounded-xl bg-white text-emerald-700 text-xs font-bold
                              hover:bg-emerald-50 active:scale-95 transition shrink-0">
                        Proceed to agreement
                        <x-icon name="chevron-right" class="w-3.5 h-3.5" stroke="2.4" />
                    </a>
                </div>
            </template>

            <template x-if="status === 'rejected'">
                <div class="shrink-0 px-3 sm:px-4 py-2.5 bg-rose-50 border-b border-rose-100 flex items-center gap-2.5 animate-msg-in">
                    <x-icon name="x-circle" class="w-4 h-4 text-rose-500 shrink-0" />
                    <p class="text-[11.5px] text-rose-700 flex-1">
                        Offer of <span class="font-bold" x-text="money(currentOffer().amount)"></span> was rejected —
                        you can still send a counter offer to keep the deal alive.
                    </p>
                    <x-button size="xs" variant="danger" icon="arrow-path" @click="openCounter()">Counter</x-button>
                </div>
            </template>

            <template x-if="expired && status !== 'accepted'">
                <div class="shrink-0 px-3 sm:px-4 py-2.5 bg-slate-100 border-b border-slate-200 flex items-center gap-2.5 animate-msg-in">
                    <x-icon name="clock" class="w-4 h-4 text-slate-400 shrink-0" />
                    <p class="text-[11.5px] text-slate-600 flex-1">
                        This negotiation window expired. Reopen it to continue exchanging offers.
                    </p>
                    <x-button size="xs" variant="outline" icon="arrow-path" @click="reopen()">Reopen</x-button>
                </div>
            </template>

            {{-- ── Message stream ───────────────────────────────────────── --}}
            <div class="relative flex-1 min-h-0">
                <div x-ref="stream" @scroll="onStreamScroll()"
                     class="absolute inset-0 overflow-y-auto chat-scroll chat-canvas px-3 sm:px-5 py-4 space-y-2.5">

                    {{-- Skeletons --}}
                    <template x-if="loading">
                        <div class="space-y-4">
                            @foreach([['start', 'w-48'], ['end', 'w-64'], ['start', 'w-56'], ['end', 'w-40']] as [$side, $w])
                                <div class="flex justify-{{ $side }}">
                                    <div class="flex items-end gap-2 {{ $side === 'end' ? 'flex-row-reverse' : '' }}">
                                        <div class="skeleton w-8 h-8 rounded-full"></div>
                                        <div class="skeleton h-14 {{ $w }} rounded-2xl"></div>
                                    </div>
                                </div>
                            @endforeach
                        </div>
                    </template>

                    <template x-if="!loading">
                        <div class="space-y-2.5">
                            {{-- Day divider --}}
                            <div class="flex justify-center py-1">
                                <span class="px-3 py-1 rounded-full bg-white/80 backdrop-blur ring-1 ring-slate-200 text-[10px] font-semibold text-slate-500">
                                    Today
                                </span>
                            </div>

                            <template x-for="m in messages" :key="m.id">
                                <x-message-bubble msg="m" />
                            </template>

                            {{-- Typing bubble --}}
                            <div x-show="typing" x-cloak x-transition.opacity class="flex justify-start">
                                <div class="flex items-end gap-2">
                                    <span class="w-8 h-8 rounded-full flex items-center justify-center text-[10px] font-bold hidden sm:flex"
                                          :class="avatarTone(otherRole())" x-text="participant(otherRole()).initials"></span>
                                    <div class="px-4 py-3 bg-white ring-1 ring-slate-900/5 rounded-2xl rounded-bl-md shadow-sm">
                                        <span class="flex items-end gap-1 h-3">
                                            <span class="typing-dot w-1.5 h-1.5 rounded-full bg-slate-300"></span>
                                            <span class="typing-dot w-1.5 h-1.5 rounded-full bg-slate-300" style="animation-delay:.15s"></span>
                                            <span class="typing-dot w-1.5 h-1.5 rounded-full bg-slate-300" style="animation-delay:.3s"></span>
                                        </span>
                                    </div>
                                </div>
                            </div>

                            <div class="h-1"></div>
                        </div>
                    </template>
                </div>

                {{-- Jump to latest --}}
                <button type="button" @click="scrollDown(true)" x-show="!atBottom" x-cloak
                        x-transition:enter="transition ease-out duration-200"
                        x-transition:enter-start="opacity-0 translate-y-2" x-transition:enter-end="opacity-100"
                        class="absolute bottom-4 right-4 h-9 pl-3 pr-3.5 rounded-full bg-white shadow-lg ring-1 ring-slate-900/5
                               flex items-center gap-1.5 text-[11px] font-bold text-slate-600 hover:text-slate-900 active:scale-95 transition">
                    <x-icon name="chevron-down" class="w-3.5 h-3.5" stroke="2.4" />
                    <span x-show="unread === 0">Latest</span>
                    <span x-show="unread > 0" x-cloak class="flex items-center gap-1">
                        <span class="w-4 h-4 rounded-full bg-brand-500 text-white text-[9px] flex items-center justify-center" x-text="unread"></span>
                        new
                    </span>
                </button>
            </div>

            {{-- ── Composer (sticky) ────────────────────────────────────── --}}
            <div class="shrink-0 border-t border-slate-200/80 bg-white/90 backdrop-blur-xl">

                {{-- AI nudge on what you're typing --}}
                <div x-show="draftHint" x-cloak x-transition
                     class="mx-3 mt-2.5 flex items-start gap-2 px-3 py-2 rounded-xl bg-amber-50 ring-1 ring-amber-100">
                    <x-icon name="light-bulb" class="w-3.5 h-3.5 text-amber-500 mt-0.5 shrink-0" />
                    <p class="text-[11px] text-amber-700 leading-snug" x-text="draftHint"></p>
                </div>

                <div class="flex items-end gap-1.5 sm:gap-2 px-2.5 sm:px-3 py-2.5">

                    {{-- Emoji --}}
                    <div class="relative shrink-0" x-data="{ open: false }" @click.outside="open = false">
                        <button type="button" @click="open = !open"
                                class="w-9 h-9 rounded-xl text-slate-400 hover:text-slate-700 hover:bg-slate-100 flex items-center justify-center transition"
                                aria-label="Insert emoji">
                            <x-icon name="face-smile" class="w-5 h-5" />
                        </button>

                        <div x-show="open" x-cloak
                             x-transition:enter="transition ease-out duration-150"
                             x-transition:enter-start="opacity-0 translate-y-1 scale-95" x-transition:enter-end="opacity-100 scale-100"
                             class="absolute bottom-12 left-0 w-60 p-2 rounded-2xl bg-white shadow-xl ring-1 ring-slate-900/5 grid grid-cols-8 gap-0.5">
                            <template x-for="e in emojis" :key="e">
                                <button type="button" @click="draft += e; open = false; $refs.composer.focus()"
                                        class="w-7 h-7 rounded-lg text-base hover:bg-slate-100 active:scale-90 transition"
                                        x-text="e"></button>
                            </template>
                        </div>
                    </div>

                    {{-- Attachment (UI only) --}}
                    <div class="relative shrink-0 hidden sm:block" x-data="{ open: false }" @click.outside="open = false">
                        <button type="button" @click="open = !open"
                                class="w-9 h-9 rounded-xl text-slate-400 hover:text-slate-700 hover:bg-slate-100 flex items-center justify-center transition"
                                aria-label="Attach a file">
                            <x-icon name="paper-clip" class="w-5 h-5" />
                        </button>

                        <div x-show="open" x-cloak
                             x-transition:enter="transition ease-out duration-150"
                             x-transition:enter-start="opacity-0 translate-y-1 scale-95" x-transition:enter-end="opacity-100 scale-100"
                             class="absolute bottom-12 left-0 w-52 p-1.5 rounded-2xl bg-white shadow-xl ring-1 ring-slate-900/5">
                            @foreach([['Property document', 'paper-clip'], ['Photo or floor plan', 'squares-2x2'], ['Loan pre-approval', 'banknotes']] as [$label, $icon])
                                <button type="button" @click="attach('{{ $label }}'); open = false"
                                        class="w-full flex items-center gap-2.5 px-2.5 py-2 rounded-xl text-[12px] font-medium text-slate-600 hover:bg-slate-50 transition text-left">
                                    <x-icon :name="$icon" class="w-4 h-4 text-slate-400" />
                                    {{ $label }}
                                </button>
                            @endforeach
                        </div>
                    </div>

                    {{-- Text field --}}
                    <div class="flex-1 min-w-0 relative">
                        <textarea x-ref="composer" x-model="draft" rows="1"
                                  @input="autoGrow($event.target); checkDraft()"
                                  @keydown.enter.exact.prevent="sendMessage()"
                                  :disabled="status === 'accepted'"
                                  :placeholder="status === 'accepted' ? 'This negotiation is closed' : `Message ${participant(otherRole()).name.split(' ')[0]}…`"
                                  class="composer w-full resize-none bg-slate-100/80 text-slate-800 placeholder:text-slate-400
                                         rounded-2xl px-4 py-2.5 text-[13px] leading-relaxed
                                         border border-transparent transition
                                         focus:outline-none focus:bg-white focus:border-brand-500 focus:ring-4 focus:ring-brand-500/10
                                         disabled:opacity-60 disabled:cursor-not-allowed"></textarea>
                    </div>

                    {{-- Send --}}
                    <button type="button" @click="sendMessage()"
                            :disabled="!draft.trim() || status === 'accepted'"
                            class="w-10 h-10 shrink-0 rounded-xl bg-brand-500 text-white flex items-center justify-center
                                   shadow-sm shadow-brand-500/25 transition-all duration-150
                                   hover:bg-brand-600 active:scale-90
                                   disabled:opacity-30 disabled:pointer-events-none"
                            aria-label="Send message">
                        <x-icon name="paper-airplane" class="w-4 h-4" stroke="1.9" />
                    </button>
                </div>

                {{-- ── Action bar (identical for both roles) ─────────────── --}}
                <div class="flex items-center gap-1.5 sm:gap-2 px-2.5 sm:px-3 pb-2.5 overflow-x-auto chat-scroll">
                    <x-button size="sm" variant="primary" icon="arrow-path"
                              ::disabled="!canCounter()" @click="openCounter()">
                        Counter offer
                    </x-button>

                    <x-button size="sm" variant="success" icon="check"
                              ::disabled="!canRespond()" @click="openAccept()">
                        Accept
                    </x-button>

                    <x-button size="sm" variant="outline" icon="x-mark"
                              ::disabled="!canRespond()" @click="openReject()"
                              class="text-rose-600 hover:bg-rose-50 hover:border-rose-200">
                        Reject
                    </x-button>

                    <span class="w-px h-6 bg-slate-200 shrink-0 mx-0.5"></span>

                    <x-button size="sm" variant="ghost" icon="paper-airplane" @click="$refs.composer.focus()">
                        <span class="hidden sm:inline">Send message</span>
                    </x-button>

                    <x-button size="sm" variant="ghost" icon="video-camera" @click="startCall()"
                              class="text-violet-600 hover:bg-violet-50">
                        <span class="hidden sm:inline">Join video call</span>
                    </x-button>
                </div>
            </div>
        </section>

        {{-- ══════════════ RIGHT · AI SIDEBAR (lg and up) ══════════════ --}}
        <aside class="hidden lg:block min-h-0 overflow-y-auto chat-scroll pr-0.5">
            @include('negotiation.partials.ai-sidebar')
        </aside>
    </div>

    {{-- ══════════════ MOBILE / TABLET DRAWERS ══════════════ --}}

    {{-- Timeline drawer (below xl) --}}
    <div x-show="drawer === 'timeline'" x-cloak class="fixed inset-0 z-50 xl:hidden">
        <div x-show="drawer === 'timeline'" x-transition.opacity @click="drawer = null"
             class="absolute inset-0 bg-slate-900/40 backdrop-blur-sm"></div>

        <div x-show="drawer === 'timeline'"
             x-transition:enter="transition ease-out duration-250"
             x-transition:enter-start="-translate-x-full" x-transition:enter-end="translate-x-0"
             x-transition:leave="transition ease-in duration-200"
             x-transition:leave-start="translate-x-0" x-transition:leave-end="-translate-x-full"
             class="absolute inset-y-0 left-0 w-[min(20rem,88vw)] p-2.5">
            @include('negotiation.partials.offer-timeline')
        </div>
    </div>

    {{-- AI drawer (below lg) --}}
    <div x-show="drawer === 'ai'" x-cloak class="fixed inset-0 z-50 lg:hidden">
        <div x-show="drawer === 'ai'" x-transition.opacity @click="drawer = null"
             class="absolute inset-0 bg-slate-900/40 backdrop-blur-sm"></div>

        <div x-show="drawer === 'ai'"
             x-transition:enter="transition ease-out duration-250"
             x-transition:enter-start="translate-x-full" x-transition:enter-end="translate-x-0"
             x-transition:leave="transition ease-in duration-200"
             x-transition:leave-start="translate-x-0" x-transition:leave-end="translate-x-full"
             class="absolute inset-y-0 right-0 w-[min(22rem,92vw)] bg-slate-100 shadow-2xl flex flex-col">

            <div class="shrink-0 flex items-center justify-between px-4 py-3 bg-white border-b border-slate-200">
                <div class="flex items-center gap-2">
                    <span class="w-7 h-7 rounded-lg bg-brand-50 text-brand-600 flex items-center justify-center">
                        <x-icon name="sparkles" class="w-4 h-4" />
                    </span>
                    <h2 class="text-[13px] font-bold text-slate-900">AI insights</h2>
                </div>
                <button type="button" @click="drawer = null"
                        class="w-8 h-8 rounded-lg text-slate-400 hover:bg-slate-100 hover:text-slate-700 flex items-center justify-center transition"
                        aria-label="Close AI insights">
                    <x-icon name="x-mark" class="w-4 h-4" />
                </button>
            </div>

            <div class="flex-1 overflow-y-auto chat-scroll p-3">
                @include('negotiation.partials.ai-sidebar')
            </div>
        </div>
    </div>

    {{-- ══════════════ MODALS ══════════════ --}}

    {{-- ── Counter offer ────────────────────────────────────────────────── --}}
    <x-modal show="modals.counter" title="Send a counter offer"
             subtitle-expr="`Responding to ${senderName(currentOffer().sender)}'s ${money(currentOffer().amount)}`"
             icon="arrow-path" tone="brand" max-width="max-w-md">

        {{-- Anchors --}}
        <div class="grid grid-cols-3 gap-2 mb-4">
            <div class="rounded-xl bg-slate-50 ring-1 ring-slate-100 px-2.5 py-2.5 text-center">
                <p class="text-[9.5px] uppercase tracking-wide text-slate-400 font-bold">Current</p>
                <p class="text-[13px] font-extrabold text-slate-900 mt-0.5" x-text="money(currentOffer().amount)"></p>
            </div>
            <div class="rounded-xl bg-brand-50 ring-1 ring-brand-100 px-2.5 py-2.5 text-center">
                <p class="text-[9.5px] uppercase tracking-wide text-brand-400 font-bold">Market</p>
                <p class="text-[13px] font-extrabold text-brand-700 mt-0.5" x-text="money(ai.marketValue)"></p>
            </div>
            <div class="rounded-xl bg-slate-50 ring-1 ring-slate-100 px-2.5 py-2.5 text-center">
                <p class="text-[9.5px] uppercase tracking-wide text-slate-400 font-bold">Listed</p>
                <p class="text-[13px] font-extrabold text-slate-900 mt-0.5" x-text="money(property.listed)"></p>
            </div>
        </div>

        {{-- Suggested range --}}
        <div class="rounded-xl bg-slate-50 ring-1 ring-slate-100 px-3.5 py-3 mb-4">
            <div class="flex items-center justify-between mb-2">
                <span class="text-[11px] font-semibold text-slate-500">AI suggested range</span>
                <span class="text-[11px] font-extrabold text-slate-900"
                      x-text="money(ai.range[0]) + ' – ' + money(ai.range[1])"></span>
            </div>

            {{-- Where your number sits between market and listed --}}
            <div class="relative h-1.5 rounded-full bg-slate-200">
                <div class="absolute inset-y-0 rounded-full bg-emerald-400/70"
                     :style="`left:${rangePos(ai.range[0])}%; right:${100 - rangePos(ai.range[1])}%`"></div>
                <div class="absolute -top-1 w-3.5 h-3.5 rounded-full bg-white ring-2 ring-brand-500 shadow transition-all duration-200"
                     x-show="counterAmount() > 0"
                     :style="`left:calc(${rangePos(counterAmount())}% - 7px)`"></div>
            </div>

            <div class="flex justify-between mt-1.5 text-[9.5px] font-medium text-slate-400">
                <span x-text="money(ai.range[0])"></span>
                <span x-text="money(property.listed)"></span>
            </div>
        </div>

        {{-- Amount --}}
        <x-input label="Your counter offer" prefix="₹" suffix="Lakh" type="number" step="0.1" min="0"
                 x-model="counter.amount" @input="counter.touched = true"
                 @keydown.enter.prevent="submitCounter()"
                 placeholder="53.4" />

        {{-- Quick picks --}}
        <div class="flex flex-wrap gap-1.5 mt-2.5">
            <template x-for="q in quickPicks()" :key="q.label">
                <button type="button" @click="counter.amount = q.value; counter.touched = true"
                        class="px-2.5 py-1.5 rounded-lg text-[11px] font-semibold transition active:scale-95"
                        :class="Number(counter.amount) === q.value
                            ? 'bg-brand-500 text-white'
                            : 'bg-slate-100 text-slate-600 hover:bg-slate-200'">
                    <span x-text="q.label"></span>
                    <span class="opacity-60" x-text="money(q.value)"></span>
                </button>
            </template>
        </div>

        {{-- Live AI hint --}}
        <div class="flex items-start gap-2 mt-3.5 px-3 py-2.5 rounded-xl ring-1 transition-colors duration-200"
             :class="{
                'bg-emerald-50 ring-emerald-100': counterHint().level === 'good',
                'bg-amber-50 ring-amber-100': counterHint().level === 'warn',
                'bg-rose-50 ring-rose-100': counterHint().level === 'risk',
                'bg-slate-50 ring-slate-100': counterHint().level === 'idle',
             }">
            <x-icon name="sparkles" class="w-3.5 h-3.5 mt-0.5 shrink-0"
                    ::class="{
                        'text-emerald-500': counterHint().level === 'good',
                        'text-amber-500': counterHint().level === 'warn',
                        'text-rose-500': counterHint().level === 'risk',
                        'text-slate-400': counterHint().level === 'idle',
                    }" />
            <p class="text-[11px] leading-snug"
               :class="{
                    'text-emerald-700': counterHint().level === 'good',
                    'text-amber-700': counterHint().level === 'warn',
                    'text-rose-700': counterHint().level === 'risk',
                    'text-slate-500': counterHint().level === 'idle',
               }"
               x-text="counterHint().text"></p>
        </div>

        {{-- Reason --}}
        <div class="mt-3.5">
            <x-input label="Reason for this counter" textarea rows="2" optional
                     x-model="counter.reason"
                     placeholder="e.g. Two comparable units in the tower closed at ₹{{ $recommended }}L last month." />
        </div>

        <x-slot:footer>
            <x-button variant="outline" @click="modals.counter = false">Cancel</x-button>
            <x-button variant="primary" icon="paper-airplane" ::disabled="!counterValid()" @click="submitCounter()">
                Send counter offer
            </x-button>
        </x-slot:footer>
    </x-modal>

    {{-- ── Accept confirmation ──────────────────────────────────────────── --}}
    <x-modal show="modals.accept" title="Accept this offer?"
             subtitle="Accepting closes the negotiation and locks the price for both parties."
             icon="check-circle" tone="green" max-width="max-w-md">

        <x-offer-card offer="currentOffer()" variant="inline" />

        <div class="mt-3.5 space-y-2">
            @foreach([
                ['Final agreed price', 'money(currentOffer().amount)'],
                ['Saving against listed', 'money(savings())'],
                ['Token amount (2%)', 'money(tokenAmount())'],
            ] as [$label, $expr])
                <div class="flex items-center justify-between text-[12px]">
                    <span class="text-slate-500">{{ $label }}</span>
                    <span class="font-bold text-slate-900" x-text="{{ $expr }}"></span>
                </div>
            @endforeach
        </div>

        <div class="flex items-start gap-2 mt-4 px-3 py-2.5 rounded-xl bg-emerald-50 ring-1 ring-emerald-100">
            <x-icon name="shield-check" class="w-3.5 h-3.5 text-emerald-500 mt-0.5 shrink-0" />
            <p class="text-[11px] text-emerald-700 leading-snug">
                Counter and reject are disabled once accepted. Your specialist will draft the agreement
                and both parties get a copy within 24 hours.
            </p>
        </div>

        <x-slot:footer>
            <x-button variant="outline" @click="modals.accept = false">Cancel</x-button>
            <x-button variant="success" icon="check" @click="confirmAccept()">Yes, accept offer</x-button>
        </x-slot:footer>
    </x-modal>

    {{-- ── Reject confirmation ──────────────────────────────────────────── --}}
    <x-modal show="modals.reject" title="Reject this offer?"
             subtitle="The other party is notified straight away. You can still send a counter offer afterwards."
             icon="x-circle" tone="red" max-width="max-w-md">

        <x-offer-card offer="currentOffer()" variant="inline" />

        <div class="flex items-start gap-2 mt-4 px-3 py-2.5 rounded-xl bg-amber-50 ring-1 ring-amber-100">
            <x-icon name="exclamation-triangle" class="w-3.5 h-3.5 text-amber-500 mt-0.5 shrink-0" />
            <p class="text-[11px] text-amber-700 leading-snug">
                You have already exchanged <span class="font-bold" x-text="offers.length"></span> offers.
                Long back-and-forths lower the close rate — a counter near
                <span class="font-bold" x-text="money(ai.recommendedCounter)"></span> is likelier to land.
            </p>
        </div>

        <x-slot:footer>
            <x-button variant="outline" @click="modals.reject = false">Cancel</x-button>
            <x-button variant="outline" icon="arrow-path" @click="modals.reject = false; openCounter()">Counter instead</x-button>
            <x-button variant="danger" icon="x-mark" @click="confirmReject()">Reject offer</x-button>
        </x-slot:footer>
    </x-modal>

    {{-- ── Video call (UI only) ─────────────────────────────────────────── --}}
    <x-video-modal />

    {{-- ── Toasts ──────────────────────────────────────────────────────── --}}
    <x-toast />
</div>
@endsection

@push('scripts')
<script>
/**
 * Negotiation room state.
 *
 * Everything here is seed data for the prototype — swap the objects for props
 * echoed from the controller (or a fetch) and point the mutating methods at the
 * API. Nothing in this file touches the network today.
 */
document.addEventListener('alpine:init', () => {
    Alpine.data('negotiationRoom', () => ({

        /* ────────── Viewer & UI ────────── */
        role: 'buyer',              // 'buyer' | 'seller' — flipped by the header toggle
        loading: true,              // drives the skeleton screens
        drawer: null,               // null | 'timeline' | 'ai'
        typing: false,              // the *other* party is typing
        atBottom: true,
        unread: 0,
        draft: '',
        draftHint: '',
        modals: { counter: false, accept: false, reject: false },
        counter: { amount: '', reason: '', touched: false },
        emojis: ['👍','🙏','😊','🎉','🔥','💰','🏠','✅','🤝','👌','😅','🙌','📄','⏰','💡','❤️'],

        /* ────────── Deal status ────────── */
        // waiting | counter_pending | accepted | rejected | expired
        status: 'counter_pending',
        expired: false,
        remaining: 5 * 3600 + 42 * 60,   // seconds left on the current offer
        window: 24 * 3600,               // full offer window, for the progress hairline
        timer: null,

        /* ────────── Video call ────────── */
        call: { open: false, seconds: 0, mic: true, camera: true, screen: false, chat: false, connection: 'Excellent', timer: null },

        /* ────────── Toasts ────────── */
        toasts: [],
        toastSeq: 0,

        /* ══════════════════ DUMMY DATA ══════════════════ */

        /*
         | Seeded from the listing the buyer actually opened, so the room header,
         | the price maths and the AI panel all describe the same property as the
         | Discover card that got them here.
         */
        property: {
            id: @json($property['id']),
            name: @json($property['title']),
            location: @json($property['location']),
            locality: @json($property['locality'] ?? $property['location']),
            listed: {{ (float) $property['price_lakh'] }},
            image: @json($property['image'] ?? ($property['images'][0] ?? '')),
            type: @json(ucfirst($property['type'] ?? 'Apartment') . ($property['bedrooms'] ? ' · ' . $property['bedrooms'] . ' BHK' : '')),
            area: @json(number_format($property['area_sqft']) . ' sq.ft'),
            beds: @json($property['bedrooms'] . ' bedrooms'),
            baths: @json($property['bathrooms'] . ' bathrooms'),
            parking: '2 covered',
            builder: 'Oberoi Realty',
            possession: 'Ready to move',
            age: '4 years',
            amenities: ['Clubhouse', 'Gym', 'Swimming pool', '24×7 security', 'Power backup', "Kids' play area", 'EV charging', 'Sea-facing balcony'],
        },

        participants: [
            { id: 'B-104', role: 'buyer',      name: 'Rohan Mehta',  initials: 'RM', online: true,  lastSeen: 'Active now' },
            @php
                $roomSeller = $property['seller']['name'] ?? 'Seller';
                $roomSellerInitials = collect(explode(' ', $roomSeller))->map(fn ($w) => mb_substr($w, 0, 1))->take(2)->implode('');
            @endphp
            { id: @json($property['seller']['id'] ?? 'S-77'), role: 'seller', name: @json($roomSeller),
              initials: @json($roomSellerInitials), online: true, lastSeen: 'Active now' },
            { id: @json($specialist['id']), role: 'specialist', name: @json($specialist['name']),
              initials: @json($specialist['initials']), online: false, lastSeen: 'Last seen 12 min ago' },
        ],

        ai: {
            marketValue: {{ $market }},
            recommendedCounter: {{ $recommended }},
            range: [{{ $rangeLow }}, {{ $rangeHigh }}],
            acceptance: 78,
            risk: 34,
            riskLabel: 'Moderate',
            score: 82,
            confidence: 91,
            comparables: 12,
        },

        tips: [
            { id: 1, level: 'good', title: @json($vsMarketPct >= 0 ? 'You are anchored below market value' : 'You are anchored above market value'),
              detail: @json('Your ₹' . $buyerNow . 'L sits ' . abs($vsMarketPct) . '% ' . ($vsMarketPct >= 0 ? 'under' : 'over') . ' the ₹' . $market . 'L fair value — ' . ($vsMarketPct >= 0 && $vsMarketPct <= 8 ? 'a credible position.' : 'expect a firm counter.')) },
            { id: 2, level: 'good', title: 'Loan approval mentioned',
              detail: 'Pre-approved financing signals a fast close and typically buys 1–2% on price.' },
            { id: 3, level: 'warn', title: 'Increments are shrinking',
              detail: @json('Your last move was ₹' . $lastMove . 'L. Larger, fewer steps close faster than many small ones.') },
            { id: 4, level: 'warn', title: 'Avoid emotional or round-number offers',
              detail: @json('Precise figures like ₹' . $recommended . 'L read as calculated and get countered less often.') },
            { id: 5, level: 'risk', title: '4 rounds exchanged already',
              detail: 'Deals past 5 rounds close 34% less often. Aim to settle within the next exchange.' },
        ],

        // 8 offers, alternating sides, converging from ₹48L / ₹55.5L toward ₹53.8L
        offers: @json($offersJs),

        // Non-offer entries woven into the timeline
        events: [
            { id: 'e1', kind: 'event', seq: 0, at: '09:02 AM', type: 'opened', text: @json('Room opened · ' . $specialist['name'] . ' assigned as specialist') },
            { id: 'e2', kind: 'event', seq: 4, at: '09:30 AM', type: 'ai',     text: @json('AI valuation ₹' . $market . 'L from 12 comparables') },
            { id: 'e3', kind: 'event', seq: 7, at: '10:12 AM', type: 'call',   text: 'Video call · 12 min 40 sec' },
        ],

        // 20 seeded chat messages
        messages: [
            { id: 'm1',  type: 'system', at: '09:02 AM', text: @json('Negotiation room opened · ' . $specialist['name'] . ' joined as your specialist') },
            { id: 'm2',  type: 'seller', sender: 'seller', at: '09:05 AM', state: 'seen', text: 'Good morning Rohan! Happy to negotiate. The flat was fully renovated last year and the sea view is unobstructed.' },
            { id: 'm3',  type: 'buyer',  sender: 'buyer',  at: '09:07 AM', state: 'seen', text: "Morning {{ explode(' ', $property['seller']['name'] ?? 'Anita')[0] }}. I've visited twice and I do like it — but ₹56L is above what this tower has been closing at." },
            { id: 'm4',  type: 'offer',  sender: 'buyer',  at: '09:08 AM', state: 'seen', offerId: 'o1' },
            { id: 'm5',  type: 'rejected', at: '09:19 AM', text: @json(($property['seller']['name'] ?? 'The seller') . ' rejected the offer of ₹' . $buyerOpen . 'L') },
            { id: 'm6',  type: 'seller', sender: 'seller', at: '09:20 AM', state: 'seen', text: "₹{{ $buyerOpen }}L is well below my expectation. I've had two enquiries at ₹{{ $sellerOpen }}L this month." },
            { id: 'm7',  type: 'offer',  sender: 'seller', at: '09:21 AM', state: 'seen', offerId: 'o2' },
            { id: 'm8',  type: 'system', at: '09:30 AM', text: @json('AI valuation updated — fair market value ₹' . $market . 'L across 12 comparable sales') },
            { id: 'm9',  type: 'buyer',  sender: 'buyer',  at: '09:42 AM', state: 'seen', text: "The comparables point to ₹{{ $market }}L. I'll move up meaningfully if you come closer to that." },
            { id: 'm10', type: 'offer',  sender: 'buyer',  at: '09:44 AM', state: 'seen', offerId: 'o3' },
            { id: 'm11', type: 'rejected', at: '09:55 AM', text: @json(($property['seller']['name'] ?? 'The seller') . ' rejected the offer of ₹' . $lerp($buyerOpen, $buyerNow, 0.45) . 'L') },
            { id: 'm12', type: 'offer',  sender: 'seller', at: '10:02 AM', state: 'seen', offerId: 'o4' },
            { id: 'm13', type: 'video-call-started', at: '10:12 AM', text: 'Video call started · Rohan, ' + @json(explode(' ', $property['seller']['name'] ?? 'Anita')[0]) + ' and Vikram joined' },
            { id: 'm14', type: 'system', at: '10:25 AM', text: 'Call ended · 12 min 40 sec' },
            { id: 'm15', type: 'buyer',  sender: 'buyer',  at: '10:34 AM', state: 'seen', text: 'Good talking just now. My home loan is pre-approved for ₹{{ $r1($listed * 1.05) }}L, so we can close in 45 days without any funding risk.' },
            { id: 'm16', type: 'offer',  sender: 'buyer',  at: '10:36 AM', state: 'seen', offerId: 'o5' },
            { id: 'm17', type: 'seller', sender: 'seller', at: '10:50 AM', state: 'seen', text: 'A quick close does help me. I can be flexible on the timeline, but not much below market value.' },
            { id: 'm18', type: 'offer',  sender: 'seller', at: '10:52 AM', state: 'seen', offerId: 'o6' },
            { id: 'm19', type: 'offer',  sender: 'buyer',  at: '11:15 AM', state: 'seen', offerId: 'o7' },
            { id: 'm20', type: 'offer',  sender: 'seller', at: '11:32 AM', state: 'delivered', offerId: 'o8' },
        ],

        /* ══════════════════ LIFECYCLE ══════════════════ */

        init() {
            // Skeletons for a beat so the loading state is visible in the prototype.
            setTimeout(() => {
                this.loading = false;
                this.$nextTick(() => this.scrollDown());
            }, 650);

            this.timer = setInterval(() => this.tick(), 1000);

            // Keep the composer aligned with whoever you are.
            this.$watch('role', () => this.$nextTick(() => this.scrollDown()));

            // Rotating a phone or opening a drawer changes the stream height —
            // stay pinned to the newest message if that is where the user was.
            this.onResize = () => { if (this.atBottom) this.scrollDown(); };
            window.addEventListener('resize', this.onResize);
        },

        destroy() {
            clearInterval(this.timer);
            clearInterval(this.call.timer);
            window.removeEventListener('resize', this.onResize);
        },

        tick() {
            if (this.expired || this.status === 'accepted') return;

            this.remaining--;
            if (this.remaining <= 0) {
                this.remaining = 0;
                this.expire();
            }
        },

        /* ══════════════════ IDENTITY HELPERS ══════════════════ */

        otherRole()  { return this.role === 'buyer' ? 'seller' : 'buyer'; },
        participant(role) { return this.participants.find(p => p.role === role) || this.participants[0]; },
        senderName(role)  { return this.participant(role).name; },

        avatarTone(role) {
            return {
                buyer: 'bg-brand-50 text-brand-600',
                seller: 'bg-slate-100 text-slate-600',
                specialist: 'bg-violet-50 text-violet-600',
            }[role] || 'bg-slate-100 text-slate-600';
        },

        roleChip(role) {
            return {
                buyer: 'bg-brand-50 text-brand-600 ring-brand-200',
                seller: 'bg-slate-100 text-slate-600 ring-slate-200',
                specialist: 'bg-violet-50 text-violet-600 ring-violet-200',
            }[role] || 'bg-slate-100 text-slate-600 ring-slate-200';
        },

        switchRole(next) {
            if (this.role === next) return;
            this.role = next;
            this.unread = 0;
            this.toast('new_message', 'Viewing as ' + next, this.participant(next).name);
        },

        /* ══════════════════ FORMATTING ══════════════════ */

        money(v) {
            const n = Number(v) || 0;
            const s = Number.isInteger(n) ? String(n) : n.toFixed(2).replace(/0+$/, '').replace(/\.$/, '');
            return '₹' + s + 'L';
        },

        now() {
            return new Date().toLocaleTimeString('en-US', { hour: '2-digit', minute: '2-digit' });
        },

        countdown() {
            const s = Math.max(this.remaining, 0);
            const h = String(Math.floor(s / 3600)).padStart(2, '0');
            const m = String(Math.floor((s % 3600) / 60)).padStart(2, '0');
            const sec = String(s % 60).padStart(2, '0');
            return `${h}:${m}:${sec}`;
        },

        expiryPercent() { return Math.max(0, Math.min(100, (this.remaining / this.window) * 100)); },

        /* ══════════════════ OFFER MATHS ══════════════════ */

        currentOffer() { return this.offers[this.offers.length - 1]; },

        offerById(id) { return this.offers.find(o => o.id === id); },
        offerOf(m)    { return this.offerById(m.offerId) || this.currentOffer(); },
        isLiveOffer(m){ return m.offerId === this.currentOffer().id; },

        lastOfferBy(role) {
            return [...this.offers].reverse().find(o => o.sender === role) || this.offers[0];
        },

        // Timeline = offers + events, ordered by sequence.
        get timeline() {
            return [...this.offers.map(o => ({ ...o, kind: 'offer' })), ...this.events]
                .sort((a, b) => a.seq - b.seq);
        },

        offerDiff(o) {
            const i = this.offers.findIndex(x => x.id === o.id);
            if (i <= 0) return { dir: 'flat', value: 0, label: 'Opening' };

            const d = Number((o.amount - this.offers[i - 1].amount).toFixed(2));
            if (d === 0) return { dir: 'flat', value: 0, label: 'No change' };

            return {
                dir: d > 0 ? 'up' : 'down',
                value: d,
                label: (d > 0 ? '+' : '−') + '₹' + Math.abs(d).toFixed(1) + 'L',
            };
        },

        vsListed(o) {
            const pct = ((this.property.listed - o.amount) / this.property.listed) * 100;
            if (Math.abs(pct) < 0.05) return 'at listed';
            return Math.abs(pct).toFixed(1) + '% ' + (pct > 0 ? 'below' : 'above');
        },

        vsMarket(o) {
            const d = Number((o.amount - this.ai.marketValue).toFixed(2));
            if (d === 0) return 'at market';
            return '₹' + Math.abs(d).toFixed(1) + 'L ' + (d > 0 ? 'above' : 'below');
        },

        gapToListed()  { return Number((this.property.listed - this.currentOffer().amount).toFixed(2)); },
        openGap()      { return Number(Math.abs(this.lastOfferBy('seller').amount - this.lastOfferBy('buyer').amount).toFixed(2)); },
        savings()      { return Number((this.property.listed - this.currentOffer().amount).toFixed(2)); },
        savingsPercent(){ return (((this.property.listed - this.currentOffer().amount) / this.property.listed) * 100).toFixed(1) + '%'; },
        tokenAmount()  { return Number((this.currentOffer().amount * 0.02).toFixed(2)); },

        totalMovement() {
            // How far the two sides have travelled from their opening positions.
            const firstBuyer = this.offers.find(o => o.sender === 'buyer');
            const firstSeller = this.offers.find(o => o.sender === 'seller');
            const moved = (this.lastOfferBy('buyer').amount - firstBuyer.amount)
                        + (firstSeller.amount - this.lastOfferBy('seller').amount);
            return Number(moved.toFixed(2));
        },

        convergence() {
            const firstBuyer = this.offers.find(o => o.sender === 'buyer');
            const firstSeller = this.offers.find(o => o.sender === 'seller');
            const original = firstSeller.amount - firstBuyer.amount;
            if (original <= 0) return 100;
            return Math.round(Math.max(0, Math.min(100, (1 - this.openGap() / original) * 100)));
        },

        /* ══════════════════ STATUS ══════════════════ */

        statusMeta: {
            waiting:         { label: 'Waiting for response', chip: 'bg-slate-100 text-slate-600 ring-slate-200' },
            counter_pending: { label: 'Counter pending',      chip: 'bg-amber-50 text-amber-700 ring-amber-200' },
            pending:         { label: 'Awaiting response',    chip: 'bg-amber-50 text-amber-700 ring-amber-200' },
            countered:       { label: 'Countered',            chip: 'bg-sky-50 text-sky-700 ring-sky-200' },
            accepted:        { label: 'Accepted',             chip: 'bg-emerald-50 text-emerald-700 ring-emerald-200' },
            rejected:        { label: 'Rejected',             chip: 'bg-rose-50 text-rose-700 ring-rose-200' },
            expired:         { label: 'Expired',              chip: 'bg-slate-100 text-slate-400 ring-slate-200' },
        },

        statusLabel(s) { return (this.statusMeta[s] || this.statusMeta.waiting).label; },
        statusChip(s)  { return (this.statusMeta[s] || this.statusMeta.waiting).chip; },

        // Accept / reject are only offered while an offer is genuinely live.
        canRespond() { return !this.expired && this.status !== 'accepted' && this.status !== 'rejected'; },
        canCounter() { return !this.expired && this.status !== 'accepted'; },
        isOpen()     { return this.canRespond(); },

        isSystem(m) { return ['system', 'accepted', 'rejected', 'video-call-started'].includes(m.type); },
        isMine(m)   { return !this.isSystem(m) && m.sender === this.role; },

        systemIcon(type) {
            return {
                'system':             'M12 6v6h4.5m4.5 0a9 9 0 1 1-18 0 9 9 0 0 1 18 0Z',
                'accepted':           'm4.5 12.75 6 6 9-13.5',
                'rejected':           'M6 18 18 6M6 6l12 12',
                'video-call-started': 'm15.75 10.5 4.72-4.72a.75.75 0 0 1 1.28.53v11.38a.75.75 0 0 1-1.28.53l-4.72-4.72M4.5 18.75h9a2.25 2.25 0 0 0 2.25-2.25v-9a2.25 2.25 0 0 0-2.25-2.25h-9A2.25 2.25 0 0 0 2.25 7.5v9a2.25 2.25 0 0 0 2.25 2.25Z',
            }[type] || 'M12 6v6h4.5m4.5 0a9 9 0 1 1-18 0 9 9 0 0 1 18 0Z';
        },

        nodeClass(t) {
            if (t.kind === 'event') return 'bg-slate-200 text-slate-500';
            return {
                accepted:  'bg-emerald-500 text-white',
                rejected:  'bg-rose-500 text-white',
                pending:   'bg-brand-500 text-white',
                countered: t.sender === 'buyer' ? 'bg-brand-100 text-brand-600' : 'bg-slate-200 text-slate-600',
            }[t.status] || 'bg-slate-200 text-slate-600';
        },

        nodeIcon(t) {
            if (t.kind === 'event') return 'M12 6v6h4.5m4.5 0a9 9 0 1 1-18 0 9 9 0 0 1 18 0Z';
            if (t.status === 'accepted') return 'm4.5 12.75 6 6 9-13.5';
            if (t.status === 'rejected') return 'M6 18 18 6M6 6l12 12';
            return t.sender === 'buyer' ? 'm4.5 15.75 7.5-7.5 7.5 7.5' : 'm19.5 8.25-7.5 7.5-7.5-7.5';
        },

        tipIcon(level) {
            return {
                good: 'm4.5 12.75 6 6 9-13.5',
                warn: 'M12 9v3.75m0 3.75h.008M12 3 2.7 19.5h18.6L12 3Z',
                risk: 'M6 18 18 6M6 6l12 12',
            }[level];
        },

        /* ══════════════════ CHAT ══════════════════ */

        nextId(prefix) { return prefix + '-' + Math.random().toString(36).slice(2, 8); },

        autoGrow(el) {
            el.style.height = 'auto';
            el.style.height = Math.min(el.scrollHeight, 120) + 'px';
        },

        // Light-touch coaching while the user types a number into the chat.
        checkDraft() {
            const match = this.draft.match(/(\d+(\.\d+)?)/);
            if (!match) { this.draftHint = ''; return; }

            const v = parseFloat(match[1]);
            if (v < 20 || v > 200) { this.draftHint = ''; return; }

            if (v < this.ai.range[0] - 1) {
                this.draftHint = `₹${v}L is well under the ₹${this.ai.marketValue}L market value — expect a counter rather than an acceptance.`;
            } else if (v > this.property.listed) {
                this.draftHint = `₹${v}L is above the listed price. You are unlikely to need to go this high.`;
            } else if (v >= this.ai.range[0] && v <= this.ai.range[1]) {
                this.draftHint = `₹${v}L sits inside the AI suggested range — a strong, credible number.`;
            } else {
                this.draftHint = '';
            }
        },

        sendMessage() {
            const text = this.draft.trim();
            if (!text || this.status === 'accepted') return;

            const sender = this.role;
            this.messages.push({
                id: this.nextId('m'), type: sender, sender, text,
                at: this.now(), state: 'sent',
            });

            this.draft = '';
            this.draftHint = '';
            this.$nextTick(() => {
                this.autoGrow(this.$refs.composer);
                this.scrollDown(true);
            });

            this.markDelivered();
            this.replyTo('message', sender);
        },

        attach(label) {
            this.toast('new_message', 'Attachment ready', label + ' — file pickers are not wired up in this prototype.');
        },

        // Walks your last message from sent → delivered → seen.
        markDelivered() {
            const mine = [...this.messages].reverse().find(m => this.isMine(m));
            if (!mine) return;

            setTimeout(() => { mine.state = 'delivered'; }, 700);
            setTimeout(() => { mine.state = 'seen'; }, 2200);
        },

        /**
         * Scripted counterparty. Purely a demo device so the room feels live:
         * the other side types, then answers with a message or a counter offer.
         */
        replyTo(kind, youWere) {
            const responder = youWere === 'buyer' ? 'seller' : 'buyer';
            if (this.status === 'accepted' || this.expired) return;

            setTimeout(() => { this.typing = true; }, 900);

            setTimeout(() => {
                this.typing = false;
                if (this.status === 'accepted' || this.expired) return;

                if (kind === 'counter') {
                    this.counterBack(responder);
                } else {
                    const lines = [
                        'Understood — let me look at that and come back to you shortly.',
                        'That works for me in principle. The number is the only open point now.',
                        'Noted. If we can settle today I am willing to be a little flexible.',
                    ];
                    this.messages.push({
                        id: this.nextId('m'), type: responder, sender: responder,
                        text: lines[this.messages.length % lines.length],
                        at: this.now(), state: 'delivered',
                    });
                    this.bumpUnread();
                    this.toast('new_message', 'New message', this.participant(responder).name);
                }

                this.scrollDown();
            }, 3000);
        },

        // The counterparty meets you in the middle — or accepts when the gap is thin.
        counterBack(responder) {
            const yours = this.currentOffer();
            const theirLast = this.lastOfferBy(responder);
            const gap = Math.abs(theirLast.amount - yours.amount);

            // Close enough to be worth signing.
            if (gap <= 0.4) {
                yours.status = 'accepted';
                this.status = 'accepted';
                this.messages.push({
                    id: this.nextId('m'), type: 'accepted', at: this.now(),
                    text: `${this.participant(responder).name} accepted the offer of ${this.money(yours.amount)}`,
                });
                this.events.push({
                    id: this.nextId('e'), kind: 'event', seq: this.nextSeq(), at: this.now(),
                    type: 'accepted', text: 'Deal agreed at ' + this.money(yours.amount),
                });
                this.toast('offer_accepted', 'Offer accepted', `${this.participant(responder).name} agreed to ${this.money(yours.amount)}`);
                return;
            }

            const midpoint = Number(((theirLast.amount + yours.amount) / 2).toFixed(1));
            yours.status = 'countered';

            const offer = {
                id: this.nextId('o'), seq: this.nextSeq(), sender: responder,
                amount: midpoint, at: this.now(), status: 'pending',
                round: yours.round + (responder === 'seller' ? 0 : 1),
                label: 'Counter offer',
                note: 'Meeting you in the middle — this is close to my limit.',
            };

            this.offers.push(offer);
            this.messages.push({
                id: this.nextId('m'), type: 'offer', sender: responder,
                at: offer.at, offerId: offer.id, state: 'delivered',
            });

            this.status = 'counter_pending';
            this.bumpUnread();
            this.toast('counter_received', 'Counter offer received', `${this.participant(responder).name} countered at ${this.money(midpoint)}`);
        },

        nextSeq() {
            return Math.max(...this.offers.map(o => o.seq), ...this.events.map(e => e.seq)) + 1;
        },

        bumpUnread() { if (!this.atBottom) this.unread++; },

        onStreamScroll() {
            const el = this.$refs.stream;
            if (!el) return;

            this.atBottom = el.scrollHeight - el.scrollTop - el.clientHeight < 80;
            if (this.atBottom) this.unread = 0;
        },

        scrollDown(smooth = false) {
            this.$nextTick(() => {
                const el = this.$refs.stream;
                if (!el) return;

                el.scrollTo({ top: el.scrollHeight, behavior: smooth ? 'smooth' : 'auto' });
                this.atBottom = true;
                this.unread = 0;
            });
        },

        /* ══════════════════ OFFER ACTIONS ══════════════════ */

        openCounter(prefill = null) {
            this.drawer = null;
            this.counter = {
                amount: prefill !== null ? prefill : '',
                reason: '',
                touched: false,
            };
            this.modals.counter = true;
        },

        counterAmount() { return parseFloat(this.counter.amount) || 0; },

        counterValid() {
            const v = this.counterAmount();
            return v > 0 && v <= this.property.listed * 1.5;
        },

        // Three sensible one-tap amounts around the AI recommendation.
        quickPicks() {
            const mid = Number(((this.currentOffer().amount + this.lastOfferBy(this.role).amount) / 2).toFixed(1));
            return [
                { label: 'AI', value: this.ai.recommendedCounter },
                { label: 'Split', value: mid },
                { label: 'Market', value: this.ai.marketValue },
            ];
        },

        // Position of a value on the market → listed scale, as a percentage.
        rangePos(v) {
            const min = this.ai.marketValue - 2;
            const max = this.property.listed;
            return Math.max(0, Math.min(100, ((v - min) / (max - min)) * 100));
        },

        counterHint() {
            const v = this.counterAmount();
            if (!v) return { level: 'idle', text: 'Enter an amount to see how likely it is to be accepted.' };

            if (v > this.property.listed) {
                return { level: 'risk', text: `${this.money(v)} is above the listed price — there is no reason to bid this high.` };
            }
            if (v < this.ai.range[0] - 1) {
                return { level: 'risk', text: `${this.money(v)} is far below the ${this.money(this.ai.marketValue)} market value. Acceptance probability drops to roughly 12%.` };
            }
            if (v >= this.ai.range[0] && v <= this.ai.range[1]) {
                return { level: 'good', text: `${this.money(v)} is inside the AI suggested range — around ${this.ai.acceptance}% acceptance probability.` };
            }
            if (v > this.ai.range[1]) {
                return { level: 'warn', text: `${this.money(v)} is above the suggested range. You may be overpaying by ${this.money(Number((v - this.ai.range[1]).toFixed(2)))}.` };
            }
            return { level: 'warn', text: `${this.money(v)} is slightly under the suggested range — expect one more counter.` };
        },

        submitCounter() {
            if (!this.counterValid()) return;

            const amount = this.counterAmount();
            const sender = this.role;
            const previous = this.currentOffer();
            previous.status = 'countered';

            const offer = {
                id: this.nextId('o'), seq: this.nextSeq(), sender,
                amount, at: this.now(), status: 'pending',
                round: previous.round + (sender === 'buyer' ? 1 : 0),
                label: 'Counter offer',
                note: this.counter.reason || null,
            };

            this.offers.push(offer);
            this.messages.push({
                id: this.nextId('m'), type: 'offer', sender,
                at: offer.at, offerId: offer.id, state: 'sent',
            });

            this.status = 'counter_pending';
            this.expired = false;
            this.remaining = 5 * 3600;      // a fresh counter restarts the window
            this.modals.counter = false;
            this.counter = { amount: '', reason: '', touched: false };

            this.toast('offer_sent', 'Counter offer sent', `${this.money(amount)} to ${this.participant(this.otherRole()).name}`);
            this.scrollDown(true);
            this.replyTo('counter', sender);
        },

        openAccept() { this.drawer = null; this.modals.accept = true; },
        openReject() { this.drawer = null; this.modals.reject = true; },

        confirmAccept() {
            const offer = this.currentOffer();
            offer.status = 'accepted';
            this.status = 'accepted';
            this.modals.accept = false;
            this.typing = false;

            this.messages.push({
                id: this.nextId('m'), type: 'accepted', at: this.now(),
                text: `${this.participant(this.role).name} accepted the offer of ${this.money(offer.amount)} — deal closed`,
            });

            this.events.push({
                id: this.nextId('e'), kind: 'event', seq: this.nextSeq(), at: this.now(),
                type: 'accepted', text: 'Deal agreed at ' + this.money(offer.amount),
            });

            this.toast('offer_accepted', 'Offer accepted', `Deal closed at ${this.money(offer.amount)}`, 6000);
            this.scrollDown(true);
        },

        confirmReject() {
            const offer = this.currentOffer();
            offer.status = 'rejected';
            this.status = 'rejected';
            this.modals.reject = false;

            this.messages.push({
                id: this.nextId('m'), type: 'rejected', at: this.now(),
                text: `${this.participant(this.role).name} rejected the offer of ${this.money(offer.amount)}`,
            });

            this.toast('offer_rejected', 'Offer rejected', 'You can still send a counter offer.');
            this.scrollDown(true);
        },

        expire() {
            this.expired = true;
            if (this.status === 'accepted') return;

            this.status = 'expired';
            // Keep the timeline badge in step with the room status.
            if (this.currentOffer().status === 'pending') this.currentOffer().status = 'expired';

            this.messages.push({
                id: this.nextId('m'), type: 'system', at: this.now(),
                text: 'The offer window expired — reopen the room to keep negotiating',
            });

            this.toast('offer_rejected', 'Offer expired', 'The response window has closed.');
        },

        reopen() {
            this.expired = false;
            this.status = 'counter_pending';
            this.remaining = 5 * 3600;
            if (this.currentOffer().status === 'expired') this.currentOffer().status = 'pending';

            this.messages.push({
                id: this.nextId('m'), type: 'system', at: this.now(),
                text: 'Negotiation window reopened for another 5 hours',
            });

            this.scrollDown(true);
        },

        // Prototype-only: lets a reviewer jump straight to any state.
        onPreviewState() {
            this.expired = this.status === 'expired';
            const current = this.currentOffer();

            current.status = {
                accepted: 'accepted',
                rejected: 'rejected',
                expired: 'expired',
                waiting: 'pending',
                counter_pending: 'pending',
            }[this.status] || 'pending';
        },

        /* ══════════════════ VIDEO CALL ══════════════════ */

        startCall() {
            if (this.call.open) return;

            this.drawer = null;
            this.call.open = true;
            this.call.seconds = 0;
            this.call.mic = true;
            this.call.camera = true;
            this.call.timer = setInterval(() => this.call.seconds++, 1000);

            this.messages.push({
                id: this.nextId('m'), type: 'video-call-started', at: this.now(),
                text: `${this.participant(this.role).name} started a video call`,
            });

            this.toast('video_started', 'Video call started', 'Waiting for the other party to join…');
            this.scrollDown();
        },

        endCall() {
            if (!this.call.open) return;

            clearInterval(this.call.timer);
            const duration = this.callTimer();
            this.call.open = false;
            this.call.screen = false;
            this.call.chat = false;

            this.messages.push({
                id: this.nextId('m'), type: 'system', at: this.now(),
                text: 'Call ended · ' + duration,
            });

            this.scrollDown();
        },

        callTimer() {
            const s = this.call.seconds;
            const m = String(Math.floor(s / 60)).padStart(2, '0');
            return `${m}:${String(s % 60).padStart(2, '0')}`;
        },

        /* ══════════════════ TOASTS ══════════════════ */

        toastTones: {
            offer_sent:       { chip: 'bg-brand-50 text-brand-600',     bar: 'bg-brand-500',   path: 'M6 12 3.269 3.125A59.769 59.769 0 0 1 21.485 12 59.768 59.768 0 0 1 3.27 20.875L5.999 12Zm0 0h7.5' },
            offer_accepted:   { chip: 'bg-emerald-50 text-emerald-600', bar: 'bg-emerald-500', path: 'M9 12.75 11.25 15 15 9.75M21 12a9 9 0 1 1-18 0 9 9 0 0 1 18 0Z' },
            offer_rejected:   { chip: 'bg-rose-50 text-rose-600',       bar: 'bg-rose-500',    path: 'm9.75 9.75 4.5 4.5m0-4.5-4.5 4.5M21 12a9 9 0 1 1-18 0 9 9 0 0 1 18 0Z' },
            counter_received: { chip: 'bg-amber-50 text-amber-600',     bar: 'bg-amber-500',   path: 'M16.023 9.348h4.992V4.356m0 4.992-3.181-3.183a8.25 8.25 0 0 0-13.803 3.7M2.985 19.644v-4.992m0 0h4.992m-4.993 0 3.181 3.183a8.25 8.25 0 0 0 13.803-3.7' },
            video_started:    { chip: 'bg-violet-50 text-violet-600',   bar: 'bg-violet-500',  path: 'm15.75 10.5 4.72-4.72a.75.75 0 0 1 1.28.53v11.38a.75.75 0 0 1-1.28.53l-4.72-4.72M4.5 18.75h9a2.25 2.25 0 0 0 2.25-2.25v-9a2.25 2.25 0 0 0-2.25-2.25h-9A2.25 2.25 0 0 0 2.25 7.5v9a2.25 2.25 0 0 0 2.25 2.25Z' },
            new_message:      { chip: 'bg-slate-100 text-slate-600',    bar: 'bg-slate-400',   path: 'M8.625 12a.375.375 0 1 1-.75 0 .375.375 0 0 1 .75 0Zm3.75 0a.375.375 0 1 1-.75 0 .375.375 0 0 1 .75 0Zm3.75 0a.375.375 0 1 1-.75 0 .375.375 0 0 1 .75 0ZM21 12c0 4.556-4.03 8.25-9 8.25a9.764 9.764 0 0 1-2.555-.337A5.972 5.972 0 0 1 5.41 20.97a5.969 5.969 0 0 1-.474-.065 4.48 4.48 0 0 0 .978-2.025c.09-.457-.133-.901-.467-1.226C3.93 16.178 3 14.189 3 12c0-4.556 4.03-8.25 9-8.25s9 3.694 9 8.25Z' },
        },

        toast(type, title, message = '', duration = 4200) {
            const id = ++this.toastSeq;

            this.toasts.push({
                id, title, message, duration,
                visible: false,
                tone: this.toastTones[type] || this.toastTones.new_message,
            });

            // Keep the stack readable.
            if (this.toasts.length > 4) this.toasts.shift();

            this.$nextTick(() => {
                const t = this.toasts.find(x => x.id === id);
                if (t) t.visible = true;
            });

            setTimeout(() => this.dismissToast(id), duration);
        },

        dismissToast(id) {
            const t = this.toasts.find(x => x.id === id);
            if (!t) return;

            t.visible = false;
            setTimeout(() => { this.toasts = this.toasts.filter(x => x.id !== id); }, 250);
        },
    }));
});
</script>
@endpush
