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

    // The contract must name this listing's seller, not the default fixture.
    $seller = $property['seller'] ?? $seller;

    /*
    | The three people on this deal, from the shared cast. Without this the room and
    | the contract named a fixed specialist (Vikram Rao) even when the listing was
    | assigned to someone else — the last place the cast was still disconnected.
    */
    $dealCast   = require resource_path('views/partials/cast.php');
    $trio       = $dealCast['deal']($property);
    $specialist = $trio['specialist'];
    $buyer      = $trio['buyer'];
@endphp


@section('title', 'Digital Agreement · PropCid')

@section('content')
<div x-data="{ buyerSigned: false, sellerSigned: false, signedAt: '' }" class="max-w-3xl mx-auto px-4 sm:px-6 lg:px-8 py-10 space-y-6">

    <div class="no-print flex items-center justify-between">
        <div>
            <h1 class="text-xl font-bold text-slate-900">Deal Agreement</h1>
            <p class="text-sm text-slate-500">Review the terms below, then sign and download.</p>
        </div>
        <button onclick="window.print()" class="px-4 py-2 rounded-xl bg-brand-600 hover:bg-brand-700 text-white text-sm font-semibold">
            Download PDF
        </button>
    </div>

    <div class="bg-white rounded-2xl border border-slate-200 p-8 space-y-8">
        <div class="flex items-center justify-between border-b border-slate-100 pb-4">
            <div class="flex items-center gap-2 font-extrabold text-brand-700">
                <span class="w-8 h-8 rounded-lg bg-brand-600 text-white flex items-center justify-center text-sm">PC</span>
                PropCid
            </div>
            <div class="text-right text-xs text-slate-400">
                Agreement ID: AGR-{{ strtoupper(substr(md5($finalPrice . $buyer['id']), 0, 8)) }}<br>
                Generated: {{ now()->format('d M Y, h:i A') }}
            </div>
        </div>

        <h2 class="text-lg font-bold text-slate-900 text-center">Property Sale Agreement</h2>

        <div class="grid sm:grid-cols-3 gap-4">
            <div>
                <p class="text-xs font-semibold uppercase text-slate-400 mb-1">Buyer</p>
                <p class="text-sm font-medium text-slate-800">{{ $buyer['name'] }}</p>
                <p class="text-xs text-slate-500">ID: {{ $buyer['id'] }}</p>
            </div>
            <div>
                <p class="text-xs font-semibold uppercase text-slate-400 mb-1">Seller</p>
                <p class="text-sm font-medium text-slate-800">{{ $seller['name'] }}</p>
                <p class="text-xs text-slate-500">ID: {{ $seller['id'] }}</p>
            </div>
            <div>
                <p class="text-xs font-semibold uppercase text-slate-400 mb-1">Negotiation Specialist</p>
                <p class="text-sm font-medium text-slate-800">{{ $specialist['name'] }}</p>
                <p class="text-xs text-slate-500">ID: {{ $specialist['id'] }}</p>
            </div>
        </div>

        <div>
            <p class="text-xs font-semibold uppercase text-slate-400 mb-1">Property Details</p>
            <p class="text-sm font-medium text-slate-800">{{ $property['title'] }} — {{ $property['location'] }}</p>
            <p class="text-xs text-slate-500">{{ $property['bedrooms'] }} BHK · {{ $property['bathrooms'] }} Bath · {{ number_format($property['area_sqft']) }} sq. ft. · ID {{ $property['id'] }}</p>
        </div>

        <div class="grid sm:grid-cols-3 gap-4 bg-slate-50 rounded-xl p-5">
            <div>
                <p class="text-xs text-slate-500">Final Agreed Price</p>
                <p class="text-xl font-extrabold text-slate-900">₹{{ $finalPrice }}L</p>
            </div>
            <div>
                <p class="text-xs text-slate-500">Token Amount (2%)</p>
                <p class="text-xl font-extrabold text-slate-900">₹{{ $tokenAmount }}L</p>
            </div>
            <div>
                <p class="text-xs text-slate-500">Balance Due</p>
                <p class="text-xl font-extrabold text-slate-900">₹{{ round($finalPrice - $tokenAmount, 2) }}L</p>
            </div>
        </div>

        <div>
            <p class="text-xs font-semibold uppercase text-slate-400 mb-2">Payment Schedule</p>
            <ol class="text-sm text-slate-600 space-y-1 list-decimal list-inside">
                <li>Token amount of ₹{{ $tokenAmount }}L payable within 3 days of signing.</li>
                <li>40% of balance payable within 15 days, subject to loan sanction (if applicable).</li>
                <li>Remaining 60% payable at the time of registration.</li>
            </ol>
        </div>

        <div>
            <p class="text-xs font-semibold uppercase text-slate-400 mb-2">Conditions</p>
            <ul class="text-sm text-slate-600 space-y-1 list-disc list-inside">
                <li>Sale is subject to clear property title verification.</li>
                <li>Property to be handed over vacant and in the condition inspected.</li>
                <li>Either party may withdraw before token payment without penalty.</li>
            </ul>
        </div>

        <div class="grid sm:grid-cols-2 gap-6 pt-4 border-t border-slate-100">
            <div>
                <p class="text-xs text-slate-500 mb-2">Buyer Signature</p>
                <button @click="buyerSigned = true; signedAt = signedAt || new Date().toLocaleString()" x-show="!buyerSigned"
                        class="no-print text-sm px-3 py-1.5 rounded-lg border border-dashed border-slate-300 text-slate-500">
                    Click to Sign
                </button>
                <p x-show="buyerSigned" x-cloak class="text-2xl italic" style="font-family: 'Segoe Script', cursive;">{{ $buyer['name'] }}</p>
            </div>
            <div>
                <p class="text-xs text-slate-500 mb-2">Seller Signature</p>
                <button @click="sellerSigned = true; signedAt = signedAt || new Date().toLocaleString()" x-show="!sellerSigned"
                        class="no-print text-sm px-3 py-1.5 rounded-lg border border-dashed border-slate-300 text-slate-500">
                    Click to Sign
                </button>
                <p x-show="sellerSigned" x-cloak class="text-2xl italic" style="font-family: 'Segoe Script', cursive;">{{ $seller['name'] }}</p>
            </div>
        </div>

        <p class="text-xs text-slate-400 text-center" x-show="buyerSigned || sellerSigned" x-cloak>
            Signed on <span x-text="signedAt"></span>
        </p>
    </div>
</div>
@endsection
