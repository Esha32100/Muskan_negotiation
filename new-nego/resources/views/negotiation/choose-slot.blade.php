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


@section('title', 'Choose a Time Slot · PropCid')

@section('content')
<div class="max-w-3xl mx-auto px-4 sm:px-6 lg:px-8 py-10 space-y-6">

    {{-- Always say which listing this is about. --}}
    <div class="no-print">
        @include('negotiation.partials.property-strip', ['property' => $property])
    </div>

    <div class="flex items-center gap-2 text-xs font-semibold uppercase tracking-wide text-brand-600">
        <span class="w-2 h-2 rounded-full bg-brand-500"></span> Continuing as Buyer
    </div>

    <div class="bg-white rounded-2xl border border-slate-200 p-6">
        <h2 class="font-semibold text-slate-900 mb-1">The seller shared these time slots</h2>
        <p class="text-sm text-slate-500 mb-5">Pick the one that works best for your negotiation session.</p>

        <form action="{{ route('negotiation.entry') }}" method="get" class="space-y-4">
            <input type="hidden" name="property" value="{{ $propertyId }}">
            <input type="hidden" name="offer" value="{{ $offer }}">
            <input type="hidden" name="reason" value="{{ $reason }}">
            <input type="hidden" name="financing" value="{{ $financing }}">
            <input type="hidden" name="closing" value="{{ $closing }}">

            <div class="space-y-2">
                @foreach ($shared as $index => $slot)
                    <label class="flex items-center gap-3 border border-slate-200 rounded-xl px-4 py-3 cursor-pointer has-[:checked]:border-brand-500 has-[:checked]:bg-brand-50">
                        <input type="radio" name="slot" value="{{ $slot['id'] }}" class="text-brand-600 focus:ring-brand-500" {{ $index === 0 ? 'checked' : '' }}>
                        <span class="text-sm font-medium text-slate-700">{{ $slot['label'] }}</span>
                    </label>
                @endforeach
            </div>

            <button type="submit" class="w-full py-3 rounded-xl bg-brand-600 hover:bg-brand-700 text-white font-semibold">
                Confirm Slot
            </button>
        </form>
    </div>
</div>
@endsection
