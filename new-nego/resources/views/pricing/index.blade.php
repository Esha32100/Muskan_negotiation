@extends('layouts.app')

@section('title', 'Pricing · PropCid')

@section('content')
<div class="max-w-6xl mx-auto px-4 sm:px-6 lg:px-8 py-10 space-y-12">

    <div class="text-center max-w-2xl mx-auto">
        <h1 class="text-2xl font-extrabold text-slate-900">Negotiation as a Service</h1>
        <p class="text-sm text-slate-500 mt-2">Choose how much human expertise you want backing your next deal.</p>
    </div>

    <div class="grid sm:grid-cols-3 gap-6">
        @foreach ($plans as $plan)
            <div class="rounded-2xl p-6 border {{ $plan['highlighted'] ? 'border-brand-500 bg-brand-50 shadow-md scale-[1.02]' : 'border-slate-200 bg-white' }}">
                @if ($plan['highlighted'])
                    <span class="inline-block mb-3 px-2.5 py-1 rounded-full bg-brand-600 text-white text-[11px] font-semibold">Most Popular</span>
                @endif
                <h3 class="text-lg font-bold text-slate-900">{{ $plan['name'] }}</h3>
                <p class="text-xs text-slate-500 mt-1">{{ $plan['tagline'] }}</p>
                <p class="mt-4"><span class="text-3xl font-extrabold text-slate-900">{{ $plan['price'] }}</span> <span class="text-sm text-slate-500">{{ $plan['period'] }}</span></p>

                <ul class="mt-5 space-y-2 text-sm text-slate-600">
                    @foreach ($plan['features'] as $feature)
                        <li class="flex items-start gap-2">
                            <span class="text-emerald-500 mt-0.5">✓</span> {{ $feature }}
                        </li>
                    @endforeach
                </ul>

                <a href="{{ route('property.show') }}"
                   class="mt-6 block text-center py-2.5 rounded-xl font-semibold text-sm {{ $plan['highlighted'] ? 'bg-brand-600 hover:bg-brand-700 text-white' : 'bg-slate-100 hover:bg-slate-200 text-slate-800' }}">
                    {{ $plan['cta'] }}
                </a>
            </div>
        @endforeach
    </div>

    <div class="bg-white rounded-2xl border border-slate-200 p-8">
        <p class="text-center text-xs font-semibold uppercase tracking-wide text-brand-600 mb-6">Our USP</p>
        <div class="flex flex-col sm:flex-row items-center justify-center gap-4 text-center">
            @foreach (['Buyer', 'AI Negotiation Assistant', 'Human Specialist', 'Seller'] as $i => $step)
                <div class="flex items-center gap-4">
                    <div class="px-4 py-3 rounded-xl bg-slate-50 border border-slate-200 text-sm font-semibold text-slate-700">{{ $step }}</div>
                    @if ($i < 3)
                        <span class="text-slate-300 text-xl hidden sm:block">→</span>
                    @endif
                </div>
            @endforeach
        </div>
        <p class="text-center text-sm text-slate-500 mt-6">Not just a Buyer ↔ Seller chat — every message is backed by AI insight and a human specialist.</p>
    </div>
</div>
@endsection
