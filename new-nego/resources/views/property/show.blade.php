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


@section('title', $property['title'] . ' · PropCid')

@section('content')
@php
    // Dummy gallery — frontend only. Swap for $property['images'] when the backend
    // supplies them; the component takes the same src/thumb/label shape.
    // Built from the listing's own photos rather than a fixed set.
    $labels = ['Building exterior', 'Living room', 'Living & dining', 'Master bedroom'];
    $shots = [];
    foreach (($property['images'] ?? []) as $i => $src) {
        $shots[] = ['url' => $src, 'label' => $labels[$i] ?? 'Photo ' . ($i + 1)];
    }

    // The catalogue already stores fully-formed URLs, so no id-to-URL step is needed.
    $gallery = collect($shots)->map(fn ($s) => [
        'src'   => $s['url'],
        'thumb' => str_replace('w=900', 'w=600', $s['url']),
        'label' => $s['label'],
    ])->all();
@endphp

<div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-8" x-data="{ negotiateOpen: false }">

    <nav class="text-sm text-slate-500 mb-4">
        <a href="{{ route('buyer.discover') }}" class="hover:text-brand-700">Discover</a>
        <span class="mx-1">/</span>
        <span class="text-slate-700">{{ $property['title'] }}</span>
    </nav>

    <div class="grid grid-cols-1 lg:grid-cols-3 gap-8">
        <div class="lg:col-span-2 space-y-6">
            <x-property-gallery :images="$gallery" :title="$property['title']" class="shadow-sm" />

            <div>
                {{-- "Verified" now rides on the gallery itself, so it is not repeated here. --}}
                <div class="flex items-center gap-2 mb-2">
                    <span class="px-2.5 py-1 rounded-full bg-slate-100 text-slate-600 text-xs font-semibold">{{ $property['days_on_market'] }} days on market</span>
                    <span class="px-2.5 py-1 rounded-full bg-brand-50 text-brand-700 text-xs font-semibold">{{ count($gallery) }} photos</span>
                </div>
                <h1 class="text-2xl font-extrabold text-slate-900">{{ $property['title'] }}</h1>
                <p class="text-slate-500 mt-1">{{ $property['location'] }} · Property ID {{ $property['id'] }}</p>
            </div>

            <div class="grid grid-cols-2 sm:grid-cols-4 gap-3">
                <div class="bg-white rounded-xl border border-slate-200 p-4 text-center">
                    <p class="text-lg font-bold text-slate-900">{{ $property['bedrooms'] }}</p>
                    <p class="text-xs text-slate-500">Bedrooms</p>
                </div>
                <div class="bg-white rounded-xl border border-slate-200 p-4 text-center">
                    <p class="text-lg font-bold text-slate-900">{{ $property['bathrooms'] }}</p>
                    <p class="text-xs text-slate-500">Bathrooms</p>
                </div>
                <div class="bg-white rounded-xl border border-slate-200 p-4 text-center">
                    <p class="text-lg font-bold text-slate-900">{{ number_format($property['area_sqft']) }}</p>
                    <p class="text-xs text-slate-500">Sq. ft.</p>
                </div>
                <div class="bg-white rounded-xl border border-slate-200 p-4 text-center">
                    <p class="text-lg font-bold text-slate-900">₹{{ $property['fair_value_lakh'] }}L</p>
                    <p class="text-xs text-slate-500">AI Fair Value</p>
                </div>
            </div>

            <div class="bg-white rounded-2xl border border-slate-200 p-6">
                <h2 class="font-semibold text-slate-900 mb-2">About this property</h2>
                <p class="text-sm text-slate-600 leading-relaxed">
                    A well-maintained 3BHK in a prime Bandra West location, close to schools, transit and the seafront promenade.
                    Instead of negotiating directly over WhatsApp or calls, use PropCid's AI-assisted Negotiation Room below —
                    a Human Specialist plus AI insights help both sides land on a fair price faster.
                </p>
            </div>
        </div>

        <div class="lg:col-span-1">
            <div class="bg-white rounded-2xl border border-slate-200 p-6 sticky top-24 space-y-5">
                <div>
                    <p class="text-sm text-slate-500">Listed Price</p>
                    <p class="text-3xl font-extrabold text-slate-900">₹{{ $property['price_lakh'] }},00,000</p>
                    <p class="text-xs text-emerald-600 font-medium mt-1">AI estimates fair value around ₹{{ $property['fair_value_lakh'] }}L</p>
                </div>

                <div class="border-t border-slate-100 pt-4 flex items-center gap-3">
                    <span class="w-10 h-10 rounded-full bg-brand-100 text-brand-700 font-semibold flex items-center justify-center text-sm">
                        {{ collect(explode(' ', $property['seller']['name']))->map(fn($p) => $p[0])->implode('') }}
                    </span>
                    <div>
                        <p class="text-sm font-medium text-slate-800">{{ $property['seller']['name'] }}</p>
                        <p class="text-xs text-slate-500">Property Owner</p>
                    </div>
                </div>

                <button @click="negotiateOpen = true" class="w-full py-3 rounded-xl bg-brand-600 hover:bg-brand-700 text-white font-semibold shadow-sm transition">
                    Start Negotiation
                </button>
                <p class="text-xs text-slate-400 text-center">No commitment yet — you'll pick a time slot with the seller next.</p>
            </div>
        </div>
    </div>

    {{-- Start Negotiation modal (Step 1 of the negotiation flow) --}}
    <div x-show="negotiateOpen" x-cloak x-transition.opacity class="fixed inset-0 z-50 flex items-center justify-center p-4 bg-slate-900/50" @keydown.escape.window="negotiateOpen = false">
        <div x-show="negotiateOpen" x-transition @click.outside="negotiateOpen = false" class="bg-white w-full max-w-lg rounded-2xl shadow-xl p-6 max-h-[90vh] overflow-y-auto">
            <div class="flex items-center justify-between mb-4">
                <h3 class="text-lg font-bold text-slate-900">Start Negotiation</h3>
                <button @click="negotiateOpen = false" class="text-slate-400 hover:text-slate-600">✕</button>
            </div>

            <form action="{{ route('negotiation.offer-sent') }}" method="get" x-data="{ terms: false }" class="space-y-5">
                <input type="hidden" name="property" value="{{ $propertyId }}">
                @php
                    /*
                    | Seed the offer from THIS listing instead of a fixed 52.
                    |
                    | The old default sent ₹52L whatever the property — the full asking
                    | price on a ₹52L flat, and double the asking price on the ₹26L plot.
                    | Opening just under fair value is where deals actually settle.
                    */
                    $listedL = (float) $property['price_lakh'];
                    $fairL   = (float) $property['fair_value_lakh'];
                    $suggest = round(min($fairL, $listedL * 0.96), 1);
                @endphp

                <div x-data="{ amount: {{ $suggest }} }">
                    <label class="block text-sm font-medium text-slate-700 mb-1">Offer Price (₹ in Lakhs)</label>
                    <input type="number" step="0.1" name="offer" x-model.number="amount" required
                        min="1" max="{{ $listedL }}"
                        class="w-full rounded-lg border border-slate-300 px-3 py-2 focus:ring-2 focus:ring-brand-500 focus:border-brand-500">

                    <p class="text-xs text-slate-400 mt-1">
                        Listed price is ₹{{ $listedL }}L · AI fair value ₹{{ $fairL }}L
                    </p>

                    {{-- Live read on the number, so the buyer knows where they stand --}}
                    <p class="text-xs mt-1" x-cloak
                       x-show="amount > 0"
                       :class="amount > {{ $listedL }} ? 'text-rose-600 font-medium'
                             : (((({{ $listedL }} - amount) / {{ $listedL }}) * 100) > 12 ? 'text-amber-600' : 'text-emerald-600')">
                        <span x-show="amount > {{ $listedL }}">
                            Above the asking price — you can simply accept the listing instead.
                        </span>
                        <span x-show="amount <= {{ $listedL }}">
                            <span x-text="((({{ $listedL }} - amount) / {{ $listedL }}) * 100).toFixed(1) + '% below asking'"></span>
                            <span class="text-slate-400"
                                  x-text="((({{ $listedL }} - amount) / {{ $listedL }}) * 100) > 12
                                    ? ' — aggressive, expect a firm counter'
                                    : ' — inside the range most deals settle in'"></span>
                        </span>
                    </p>

                    {{-- One-tap anchors --}}
                    <div class="flex flex-wrap gap-1.5 mt-2">
                        @foreach ([['At fair value', min($fairL, $listedL)], ['−4%', round($listedL * 0.96, 1)], ['−8%', round($listedL * 0.92, 1)], ['−12%', round($listedL * 0.88, 1)]] as [$label, $value])
                            <button type="button" @click="amount = {{ $value }}"
                                    class="h-7 px-2.5 rounded-lg text-[11px] font-semibold transition-colors"
                                    :class="amount === {{ $value }} ? 'bg-brand-500 text-white' : 'bg-slate-100 text-slate-600 hover:bg-slate-200'">
                                {{ $label }} <span class="font-normal opacity-70">₹{{ $value }}L</span>
                            </button>
                        @endforeach
                    </div>
                </div>

                <div>
                    <label class="block text-sm font-medium text-slate-700 mb-1">Reason <span class="text-slate-400">(optional)</span></label>
                    <textarea name="reason" rows="2" placeholder="e.g. Property needs minor repairs, budget constraints..."
                        class="w-full rounded-lg border border-slate-300 px-3 py-2 focus:ring-2 focus:ring-brand-500 focus:border-brand-500"></textarea>
                </div>

                <div>
                    <label class="block text-sm font-medium text-slate-700 mb-2">Financing Type</label>
                    <div class="grid grid-cols-3 gap-2 text-sm">
                        @foreach (['cash' => 'Cash', 'loan' => 'Loan', 'partial' => 'Partial'] as $val => $label)
                            <label class="flex items-center justify-center gap-2 border border-slate-300 rounded-lg py-2 cursor-pointer has-[:checked]:border-brand-500 has-[:checked]:bg-brand-50 has-[:checked]:text-brand-700">
                                <input type="radio" name="financing" value="{{ $val }}" class="hidden" {{ $val === 'loan' ? 'checked' : '' }}>
                                {{ $label }}
                            </label>
                        @endforeach
                    </div>
                </div>

                <div>
                    <label class="block text-sm font-medium text-slate-700 mb-2">Expected Closing Time</label>
                    <div class="grid grid-cols-3 gap-2 text-sm">
                        @foreach (['7' => '7 days', '30' => '30 days', '60' => '60 days'] as $val => $label)
                            <label class="flex items-center justify-center gap-2 border border-slate-300 rounded-lg py-2 cursor-pointer has-[:checked]:border-brand-500 has-[:checked]:bg-brand-50 has-[:checked]:text-brand-700">
                                <input type="radio" name="closing" value="{{ $val }}" class="hidden" {{ $val === '30' ? 'checked' : '' }}>
                                {{ $label }}
                            </label>
                        @endforeach
                    </div>
                </div>

                <label class="flex items-start gap-2 text-sm text-slate-600">
                    <input type="checkbox" x-model="terms" class="mt-0.5 rounded border-slate-300 text-brand-600 focus:ring-brand-500">
                    I agree to PropCid's Negotiation Terms & Conditions.
                </label>

                <button type="submit" :disabled="!terms"
                    :class="terms ? 'bg-brand-600 hover:bg-brand-700' : 'bg-slate-300 cursor-not-allowed'"
                    class="w-full py-3 rounded-xl text-white font-semibold transition">
                    Submit Offer to Seller
                </button>
            </form>
        </div>
    </div>
</div>
@endsection
