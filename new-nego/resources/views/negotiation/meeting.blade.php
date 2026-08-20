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
@endphp


@section('title', 'Meeting Link Ready · PropCid')

@section('content')
<div class="max-w-2xl mx-auto px-4 sm:px-6 lg:px-8 py-14 text-center space-y-6">

    {{-- Always say which listing this is about. --}}
    <div class="text-left no-print">
        @include('negotiation.partials.property-strip', ['property' => $property, 'compact' => true])
    </div>

    <span class="w-16 h-16 mx-auto rounded-full bg-brand-100 text-brand-700 flex items-center justify-center">
        <svg class="w-8 h-8" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="1.6">
            <path stroke-linecap="round" stroke-linejoin="round" d="M15.75 10.5l4.72-2.36a.75.75 0 011.03.67v7.38a.75.75 0 01-1.03.67L15.75 15v-4.5z" />
            <rect x="2.25" y="6.75" width="13.5" height="10.5" rx="2" stroke-linecap="round" stroke-linejoin="round" fill="none" />
        </svg>
    </span>

    <div>
        <h1 class="text-xl font-bold text-slate-900">Meeting link generated</h1>
        <p class="text-sm text-slate-500 mt-1">Buyer, Seller and Specialist can now join the negotiation session.</p>
    </div>

    <div class="bg-white rounded-2xl border border-slate-200 p-5 text-left space-y-4">
        <div class="flex items-center justify-between gap-3">
            <div class="flex items-center gap-2 text-sm text-slate-700 truncate">
                <svg class="w-4 h-4 text-slate-400 flex-shrink-0" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="1.8"><path stroke-linecap="round" stroke-linejoin="round" d="M13.5 6H5.25A2.25 2.25 0 003 8.25v10.5A2.25 2.25 0 005.25 21h10.5A2.25 2.25 0 0018 18.75V10.5m-10.5 6L21 3m0 0h-5.25M21 3v5.25" /></svg>
                <span class="truncate">meet.google.com/prc-{{ substr(md5($offer . $specialist['id']), 0, 3) }}-{{ substr(md5($specialist['id']), 0, 4) }}</span>
            </div>
            <button onclick="navigator.clipboard && navigator.clipboard.writeText('meet.google.com/prc-demo-link')" class="text-xs font-semibold text-brand-600 flex-shrink-0">Copy</button>
        </div>

        <div class="flex gap-3">
            <a href="https://wa.me/?text=Join%20our%20PropCid%20negotiation%20session%3A%20meet.google.com%2Fprc-demo-link" target="_blank"
               class="flex-1 text-center py-2.5 rounded-xl bg-emerald-50 text-emerald-700 text-sm font-semibold border border-emerald-200">
                Share via WhatsApp
            </a>
            <a href="mailto:?subject=PropCid%20Negotiation%20Session&body=Join%20the%20negotiation%20session%3A%20meet.google.com%2Fprc-demo-link"
               class="flex-1 text-center py-2.5 rounded-xl bg-slate-50 text-slate-700 text-sm font-semibold border border-slate-200">
                Share via Email
            </a>
        </div>
    </div>

    <div class="bg-white rounded-2xl border border-slate-200 p-5 flex items-center gap-3 text-left">
        <span class="w-10 h-10 rounded-full bg-slate-100 text-slate-600 font-semibold flex items-center justify-center text-sm">{{ $specialist['initials'] }}</span>
        <div>
            <p class="text-sm font-semibold text-slate-800">{{ $specialist['name'] }} will assist your negotiation</p>
            <p class="text-xs text-slate-500">★ {{ $specialist['rating'] }} · {{ $specialist['success_rate'] }}% success rate · responds in ~{{ $specialist['avg_response_min'] }} min</p>
        </div>
    </div>

    @if ($entryPaid)
        <p class="text-xs text-emerald-600 font-medium">Entry fee confirmed — you can join immediately.</p>
    @endif

    <a href="{{ route('negotiation.room', ['property' => $propertyId, 'offer' => $offer, 'specialist' => $specialist['id']]) }}"
       class="inline-flex items-center gap-2 px-8 py-3.5 rounded-xl bg-brand-600 hover:bg-brand-700 text-white font-semibold shadow-sm">
        Join Negotiation Room
    </a>
</div>
@endsection
