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


@section('title', 'Offer Sent · PropCid')

@section('content')
<div class="max-w-3xl mx-auto px-4 sm:px-6 lg:px-8 py-10 space-y-6">

    {{-- Always say which listing this is about. --}}
    <div class="no-print">
        @include('negotiation.partials.property-strip', ['property' => $property])
    </div>

    <div class="bg-emerald-50 border border-emerald-200 rounded-2xl p-5 flex items-start gap-3">
        <span class="w-9 h-9 rounded-full bg-emerald-500 text-white flex items-center justify-center flex-shrink-0">✓</span>
        <div>
            <p class="font-semibold text-emerald-800">Your offer has been sent to the seller</p>
            <p class="text-sm text-emerald-700 mt-0.5">You'll be notified as soon as {{ $property['seller']['name'] }} responds with available time slots.</p>
        </div>
    </div>

    <div class="bg-white rounded-2xl border border-slate-200 p-6">
        <h2 class="font-semibold text-slate-900 mb-4">Your Offer Summary</h2>
        <dl class="grid grid-cols-2 sm:grid-cols-4 gap-4 text-sm">
            <div><dt class="text-slate-500">Offer Price</dt><dd class="font-semibold text-slate-900">₹{{ $offer }}L</dd></div>
            <div><dt class="text-slate-500">Listed Price</dt><dd class="font-semibold text-slate-900">₹{{ $property['price_lakh'] }}L</dd></div>
            <div><dt class="text-slate-500">Financing</dt><dd class="font-semibold text-slate-900 capitalize">{{ $financing }}</dd></div>
            <div><dt class="text-slate-500">Closing Time</dt><dd class="font-semibold text-slate-900">{{ $closing }} days</dd></div>
        </dl>
        @if ($reason)
            <p class="text-sm text-slate-600 mt-4"><span class="text-slate-500">Reason:</span> {{ $reason }}</p>
        @endif
    </div>

    <div class="bg-white rounded-2xl border-2 border-dashed border-brand-200 p-6">
        <p class="text-xs font-semibold uppercase tracking-wide text-brand-600 mb-3">Demo mode — what the seller sees now</p>
        <div class="flex items-center gap-3 mb-3">
            <span class="w-10 h-10 rounded-full bg-slate-100 text-slate-600 font-semibold flex items-center justify-center text-sm">RM</span>
            <div>
                <p class="text-sm font-medium text-slate-800">Offer from Rohan Mehta</p>
                <p class="text-xs text-slate-500">Buyer · Verified profile</p>
            </div>
        </div>
        <p class="text-sm text-slate-600">Offered budget: <span class="font-semibold text-slate-900">₹{{ $offer }}L</span> ({{ $financing }}, {{ $closing }}-day close)</p>

        <a href="{{ route('negotiation.seller-slots', ['property' => $propertyId, 'offer' => $offer, 'reason' => $reason, 'financing' => $financing, 'closing' => $closing]) }}"
           class="mt-4 inline-flex items-center gap-2 px-5 py-2.5 rounded-xl bg-brand-600 hover:bg-brand-700 text-white text-sm font-semibold">
            Continue as Seller → Review Offer & Select Time Slots
        </a>
    </div>
</div>
@endsection
