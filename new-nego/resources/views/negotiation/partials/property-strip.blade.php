{{--
    Which listing this negotiation is about.

    Included at the top of every step. Before it existed the middle steps showed only
    times and fees, so a buyer part-way through had no confirmation they were still on
    the property they picked in Discover — the exact thing that made a wrong redirect
    hard to notice.

    Expects the resolved $property. Pass :compact for the narrow steps.
--}}
@php
    $money = fn ($v) => '₹' . rtrim(rtrim(number_format((float) $v, 1), '0'), '.') . 'L';
    $compact = $compact ?? false;
@endphp

<a href="{{ route('property.show', ['property' => $property['id']]) }}"
   class="group flex items-center gap-3 rounded-2xl bg-white border border-slate-200 p-3 transition-all duration-200
          hover:border-slate-300 hover:shadow-sm">

    <span class="relative w-14 h-14 rounded-xl overflow-hidden bg-gradient-to-br from-brand-100 to-slate-200 shrink-0">
        <span class="absolute inset-0 flex items-center justify-center text-brand-400/70" aria-hidden="true">
            <x-icon name="home-modern" class="w-5 h-5" />
        </span>
        <img src="{{ $property['image'] ?? ($property['images'][0] ?? '') }}" alt=""
             loading="lazy" onerror="this.remove()"
             class="relative w-full h-full object-cover transition-transform duration-500 group-hover:scale-105">
    </span>

    <span class="min-w-0 flex-1">
        <span class="block text-[13.5px] font-bold text-slate-900 truncate">{{ $property['title'] }}</span>
        <span class="flex items-center gap-1 text-[11.5px] text-slate-500 mt-0.5">
            <x-icon name="map-pin" class="w-3 h-3 shrink-0 text-slate-400" />
            <span class="truncate">{{ $property['location'] }}</span>
        </span>

        @unless($compact)
            <span class="flex items-center gap-2.5 text-[11px] text-slate-400 mt-1">
                <span>{{ $property['id'] }}</span>
                @if(($property['bedrooms'] ?? 0) > 0)
                    <span class="text-slate-300">·</span>
                    <span>{{ $property['bedrooms'] }} bed</span>
                @endif
                <span class="text-slate-300">·</span>
                <span>{{ number_format($property['area_sqft']) }} sq.ft</span>
                <span class="text-slate-300">·</span>
                <span>{{ $property['seller']['name'] }}</span>
            </span>
        @endunless
    </span>

    <span class="text-right shrink-0">
        <span class="block text-[10px] font-bold uppercase tracking-wide text-slate-400">Listed</span>
        <span class="block text-[15px] font-extrabold text-slate-900 tabular-nums">{{ $money($property['price_lakh']) }}</span>
        @if(! empty($property['fair_value_lakh']))
            <span class="block text-[10.5px] text-slate-400">fair {{ $money($property['fair_value_lakh']) }}</span>
        @endif
    </span>

    <x-icon name="chevron-right" class="w-4 h-4 text-slate-300 shrink-0 group-hover:text-slate-500 transition-colors" stroke="2.4" />
</a>
