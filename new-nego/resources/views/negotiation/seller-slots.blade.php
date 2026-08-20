@extends('layouts.app')

@php
    /*
    | Resolve which listing this page is about.
    |
    | The controller hands over a single fixture, so every card in Discover used to
    | land on the same Bandra apartment. ?property=<id> now selects the real row from
    | the shared catalogue, and falls back to the controller's value when absent.
    */
    $catalogue = require resource_path('views/partials/catalogue.php');
    $property  = $catalogue[request('property')] ?? $property;
    $propertyId = $property['id'] ?? null;
@endphp


@section('title', 'Seller — Select Time Slots · PropCid')

@section('content')
<div class="max-w-3xl mx-auto px-4 sm:px-6 lg:px-8 py-10 space-y-6">

    {{-- Always say which listing this is about. --}}
    <div class="no-print">
        @include('negotiation.partials.property-strip', ['property' => $property])
    </div>

    <div class="flex items-center gap-2 text-xs font-semibold uppercase tracking-wide text-amber-600">
        <span class="w-2 h-2 rounded-full bg-amber-500"></span> Demo mode — viewing as Seller
    </div>

    <div class="bg-white rounded-2xl border border-slate-200 p-6">
        <h2 class="font-semibold text-slate-900 mb-4">Incoming Offer</h2>
        <div class="flex items-center gap-3 mb-4">
            <span class="w-10 h-10 rounded-full bg-slate-100 text-slate-600 font-semibold flex items-center justify-center text-sm">RM</span>
            <div>
                <p class="text-sm font-medium text-slate-800">Rohan Mehta</p>
                <p class="text-xs text-slate-500">Buyer</p>
            </div>
        </div>
        @php
            /*
            | Everything here is derived from what the buyer actually submitted plus
            | this listing's own figures — no placeholders. The seller's first question
            | is "how far off asking is this?", so answer it rather than making them
            | do the arithmetic.
            */
            $listedL = (float) $property['price_lakh'];
            $fairL   = (float) $property['fair_value_lakh'];
            $offerL  = (float) $offer;

            $gapPct   = $listedL > 0 ? round((($listedL - $offerL) / $listedL) * 100, 1) : 0;
            $gapAbs   = round($listedL - $offerL, 2);
            $vsFair   = round($offerL - $fairL, 2);
            $fastClose = (int) $closing <= 30;
        @endphp

        <dl class="grid grid-cols-2 sm:grid-cols-4 gap-4 text-sm">
            <div>
                <dt class="text-slate-500">Offered</dt>
                <dd class="font-semibold text-slate-900 tabular-nums">₹{{ $offerL }}L</dd>
                <dd class="text-xs {{ $gapPct >= 0 ? 'text-slate-400' : 'text-emerald-600 font-medium' }}">
                    @if($gapPct > 0)
                        {{ $gapPct }}% below asking
                    @elseif($gapPct < 0)
                        {{ abs($gapPct) }}% above asking
                    @else
                        at your asking price
                    @endif
                </dd>
            </div>
            <div>
                <dt class="text-slate-500">Against fair value</dt>
                <dd class="font-semibold tabular-nums {{ $vsFair >= 0 ? 'text-emerald-700' : 'text-slate-900' }}">
                    {{ $vsFair >= 0 ? '+' : '−' }}₹{{ number_format(abs($vsFair), 1) }}L
                </dd>
                <dd class="text-xs text-slate-400">fair ₹{{ $fairL }}L</dd>
            </div>
            <div>
                <dt class="text-slate-500">Financing</dt>
                <dd class="font-semibold text-slate-900 capitalize">{{ $financing }}</dd>
                <dd class="text-xs text-slate-400">{{ $financing === 'cash' ? 'no funding risk' : 'lender involved' }}</dd>
            </div>
            <div>
                <dt class="text-slate-500">Closing time</dt>
                <dd class="font-semibold text-slate-900">{{ $closing }} days</dd>
                <dd class="text-xs {{ $fastClose ? 'text-emerald-600 font-medium' : 'text-slate-400' }}">
                    {{ $fastClose ? 'quick close' : 'relaxed timeline' }}
                </dd>
            </div>
        </dl>

        {{-- A read on whether this is worth a meeting --}}
        <div class="mt-4 rounded-xl p-3.5 {{ $gapPct <= 6 ? 'bg-emerald-50 border border-emerald-200' : ($gapPct <= 12 ? 'bg-amber-50 border border-amber-200' : 'bg-rose-50 border border-rose-200') }}">
            <p class="text-sm {{ $gapPct <= 6 ? 'text-emerald-800' : ($gapPct <= 12 ? 'text-amber-800' : 'text-rose-800') }}">
                @if($gapPct <= 6)
                    <strong>This is a serious opening.</strong>
                    {{ $gapPct }}% below asking sits inside the range most deals settle in{{ $fastClose ? ', and a ' . $closing . '-day close is worth real money' : '' }} — worth a meeting.
                @elseif($gapPct <= 12)
                    <strong>Workable, but there is a gap.</strong>
                    ₹{{ number_format($gapAbs, 1) }}L apart. Meet and counter{{ $financing === 'cash' ? ' — a cash buyer is worth a round or two' : '' }}.
                @else
                    <strong>This one is a stretch.</strong>
                    {{ $gapPct }}% below asking is deeper than most deals close. Counter firmly, or decline and hold your price.
                @endif
            </p>
        </div>

        @if ($reason)
            <div class="mt-3 rounded-xl bg-slate-50 border border-slate-200 p-3.5">
                <p class="text-xs font-semibold uppercase tracking-wide text-slate-400 mb-1">What the buyer told you</p>
                <p class="text-sm text-slate-700">{{ $reason }}</p>
            </div>
        @else
            <p class="mt-3 text-xs text-slate-400">The buyer did not add a note with this offer.</p>
        @endif
    </div>

    <form action="{{ route('negotiation.choose-slot') }}" method="get" class="bg-white rounded-2xl border border-slate-200 p-6 space-y-4">
        <input type="hidden" name="property" value="{{ $propertyId }}">
        <input type="hidden" name="offer" value="{{ $offer }}">
        <input type="hidden" name="reason" value="{{ $reason }}">
        <input type="hidden" name="financing" value="{{ $financing }}">
        <input type="hidden" name="closing" value="{{ $closing }}">

        <h2 class="font-semibold text-slate-900">Select your available time slots</h2>
        <p class="text-sm text-slate-500">Choose one or more slots to share with the buyer for the negotiation session.</p>

        <div class="space-y-2">
            @foreach ($slots as $slot)
                <label class="flex items-center gap-3 border border-slate-200 rounded-xl px-4 py-3 cursor-pointer has-[:checked]:border-brand-500 has-[:checked]:bg-brand-50">
                    <input type="checkbox" name="seller_slots[]" value="{{ $slot['id'] }}" class="rounded border-slate-300 text-brand-600 focus:ring-brand-500" checked>
                    <span class="text-sm font-medium text-slate-700">{{ $slot['label'] }}</span>
                </label>
            @endforeach
        </div>

        <button type="submit" class="w-full py-3 rounded-xl bg-brand-600 hover:bg-brand-700 text-white font-semibold">
            Share Selected Slots with Buyer
        </button>
    </form>
</div>
@endsection
