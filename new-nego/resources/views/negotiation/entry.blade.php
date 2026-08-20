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


@section('title', 'Negotiation Entry · PropCid')

@section('content')
<div class="max-w-4xl mx-auto px-4 sm:px-6 lg:px-8 py-10 space-y-8"
     x-data="{
        entryOpen: false,
        paid: false,
        h: 3, m: 45, s: 0,
        tick() {
            if (this.s === 0) { if (this.m === 0) { if (this.h === 0) return; this.h--; this.m = 59; } else { this.m--; } this.s = 59; } else { this.s--; }
        }
     }" x-init="setInterval(() => tick(), 1000)">

    {{-- Always say which listing this is about. --}}
    @include('negotiation.partials.property-strip', ['property' => $property])


    <div class="bg-white rounded-2xl border border-slate-200 p-6 flex flex-wrap items-center justify-between gap-4">
        <div>
            <p class="text-xs font-semibold uppercase tracking-wide text-slate-400 mb-1">Scheduled Session</p>
            <p class="text-lg font-bold text-slate-900">{{ $slot['label'] }}</p>
        </div>
        <div class="text-right">
            <p class="text-xs text-slate-400">Session starts in</p>
            <p class="text-2xl font-extrabold text-brand-700 tabular-nums" x-text="`${String(h).padStart(2,'0')}:${String(m).padStart(2,'0')}:${String(s).padStart(2,'0')}`"></p>
        </div>
    </div>

    <div class="grid sm:grid-cols-2 gap-6">
        <div class="bg-white rounded-2xl border border-slate-200 p-6">
            <h3 class="font-semibold text-slate-900 mb-2">Wait for the scheduled time</h3>
            <p class="text-sm text-slate-500">Free — join automatically when the session starts. Recommended if you're not in a hurry.</p>
        </div>

        <div class="bg-white rounded-2xl border-2 border-brand-200 p-6 relative" x-show="!paid">
            <span class="absolute -top-3 left-6 px-2 py-0.5 rounded-full bg-brand-600 text-white text-xs font-semibold">Entry Fee</span>
            <h3 class="font-semibold text-slate-900 mb-2">Enter the room now — ₹500</h3>
            <ul class="text-sm text-slate-500 space-y-1 mb-4 list-disc list-inside">
                <li>Signals genuine interest to the seller</li>
                <li>Reduces low-intent or time-wasting requests</li>
            </ul>
            <button @click="entryOpen = true" class="w-full py-2.5 rounded-xl bg-brand-600 hover:bg-brand-700 text-white font-semibold text-sm">
                Pay ₹500 & Enter Now
            </button>
        </div>

        <div class="bg-emerald-50 border-2 border-emerald-200 rounded-2xl p-6 flex items-center gap-3" x-show="paid" x-cloak>
            <span class="w-9 h-9 rounded-full bg-emerald-500 text-white flex items-center justify-center">✓</span>
            <p class="text-sm font-medium text-emerald-800">Entry fee paid — you can join the negotiation room immediately.</p>
        </div>
    </div>

    {{-- Entry fee payment modal --}}
    <div x-show="entryOpen" x-cloak x-transition.opacity class="fixed inset-0 z-50 flex items-center justify-center p-4 bg-slate-900/50">
        <div x-show="entryOpen" x-transition @click.outside="entryOpen = false" class="bg-white w-full max-w-sm rounded-2xl shadow-xl p-6">
            <h3 class="text-lg font-bold text-slate-900 mb-1">Commitment Fee</h3>
            <p class="text-sm text-slate-500 mb-4">₹500 to unlock early entry into the negotiation room.</p>
            <div class="flex gap-2 mb-4">
                <span class="px-3 py-1.5 rounded-lg border border-slate-200 text-xs font-medium text-slate-500">UPI</span>
                <span class="px-3 py-1.5 rounded-lg border border-slate-200 text-xs font-medium text-slate-500">Card</span>
                <span class="px-3 py-1.5 rounded-lg border border-slate-200 text-xs font-medium text-slate-500">Netbanking</span>
            </div>
            <button @click="paid = true; entryOpen = false" class="w-full py-2.5 rounded-xl bg-brand-600 hover:bg-brand-700 text-white font-semibold text-sm">
                Pay ₹500
            </button>
            <button @click="entryOpen = false" class="w-full py-2 mt-2 text-sm text-slate-500">Cancel</button>
        </div>
    </div>

    {{-- Specialist selection (optional) --}}
    <div class="bg-white rounded-2xl border border-slate-200 p-6">
        <div class="flex items-center justify-between mb-1">
            <h3 class="font-semibold text-slate-900">Choose a Negotiation Specialist</h3>
            <span class="text-xs px-2 py-1 rounded-full bg-slate-100 text-slate-500 font-medium">Optional</span>
        </div>
        <p class="text-sm text-slate-500 mb-5">Skip this and we'll auto-assign the best-matched specialist using our priority scoring (location 40%, workload 20%, experience 20%, rating 10%, language 10%).</p>

        <form action="{{ route('negotiation.meeting') }}" method="get" class="space-y-4">
            <input type="hidden" name="property" value="{{ $propertyId }}">
            <input type="hidden" name="offer" value="{{ $offer }}">
            <input type="hidden" name="entry" :value="paid ? '1' : '0'">

            <div class="grid sm:grid-cols-2 lg:grid-cols-3 gap-3">
                <label class="border-2 border-brand-500 bg-brand-50 rounded-xl p-4 cursor-pointer">
                    <input type="radio" name="specialist" value="auto" class="hidden" checked>
                    <p class="text-sm font-semibold text-brand-700 mb-1">Auto-Assign for Me</p>
                    <p class="text-xs text-brand-600">Recommended — highest priority score</p>
                </label>

                @foreach ($specialists as $s)
                    <label class="border border-slate-200 rounded-xl p-4 cursor-pointer has-[:checked]:border-brand-500 has-[:checked]:bg-brand-50">
                        <input type="radio" name="specialist" value="{{ $s['id'] }}" class="hidden">
                        <div class="flex items-center gap-2 mb-2">
                            <span class="w-8 h-8 rounded-full bg-slate-100 text-slate-600 text-xs font-semibold flex items-center justify-center">{{ $s['initials'] }}</span>
                            <p class="text-sm font-semibold text-slate-800">{{ $s['name'] }}</p>
                        </div>
                        <p class="text-xs text-slate-500">★ {{ $s['rating'] }} · {{ $s['experience_years'] }} yrs · {{ $s['success_rate'] }}% success</p>
                    </label>
                @endforeach
            </div>

            <button type="submit" class="w-full py-3 rounded-xl bg-brand-600 hover:bg-brand-700 text-white font-semibold">
                Generate Meeting Link
            </button>
        </form>
    </div>
</div>
@endsection
