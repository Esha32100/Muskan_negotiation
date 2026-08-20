{{--
    PropertyCard — the specs panel in the right sidebar.

    variant="details" (default)  full spec grid + amenity chips, for the sidebar
    variant="hero"               image-led summary card, used in the mobile drawer

    Reads `property` from the room state.
--}}
@props(['variant' => 'details'])

@php
    // label => [icon, state key]
    $specs = [
        ['Type', 'building-office', 'type'],
        ['Carpet area', 'squares-2x2', 'area'],
        ['Bedrooms', 'home-modern', 'beds'],
        ['Bathrooms', 'home-modern', 'baths'],
        ['Parking', 'truck', 'parking'],
        ['Builder', 'building-office', 'builder'],
        ['Possession', 'key', 'possession'],
        ['Property age', 'calendar-days', 'age'],
    ];
@endphp

@if($variant === 'hero')
    <div {{ $attributes->merge(['class' => 'relative overflow-hidden rounded-2xl bg-slate-900 text-white']) }}>
        <div class="absolute inset-0 bg-gradient-to-br from-brand-600/90 to-slate-900"></div>
        <img :src="property.image" alt="" onerror="this.style.display='none'"
             class="absolute inset-0 w-full h-full object-cover mix-blend-overlay opacity-60">
        <div class="relative p-4">
            <p class="text-sm font-bold" x-text="property.name"></p>
            <p class="text-[11px] text-white/70 mt-0.5" x-text="property.location"></p>
            <p class="text-lg font-extrabold mt-2" x-text="money(property.listed)"></p>
        </div>
    </div>
@else
    <x-ai-card title="Property details" icon="home-modern" tone="white" {{ $attributes }}>
        {{-- Thumbnail + identity --}}
        <div class="flex gap-3 mb-4">
            <div class="relative w-16 h-16 rounded-xl overflow-hidden bg-gradient-to-br from-brand-100 to-brand-50 shrink-0 ring-1 ring-slate-900/5">
                <img :src="property.image" alt="" onerror="this.style.display='none'"
                     class="w-full h-full object-cover">
            </div>
            <div class="min-w-0 pt-0.5">
                <p class="text-xs font-bold text-slate-900 leading-snug" x-text="property.name"></p>
                <p class="text-[11px] text-slate-500 mt-1 flex items-center gap-1">
                    <x-icon name="map-pin" class="w-3 h-3 shrink-0" />
                    <span class="truncate" x-text="property.location"></span>
                </p>
                <p class="text-[10px] text-slate-400 mt-1" x-text="'ID · ' + property.id"></p>
            </div>
        </div>

        {{-- Spec grid --}}
        <dl class="grid grid-cols-2 gap-x-3 gap-y-2.5 border-t border-slate-100 pt-3.5">
            @foreach($specs as [$label, $icon, $key])
                <div class="flex items-start gap-2">
                    <x-icon :name="$icon" class="w-3.5 h-3.5 text-slate-300 mt-0.5" />
                    <div class="min-w-0">
                        <dt class="text-[10px] uppercase tracking-wide text-slate-400 font-semibold">{{ $label }}</dt>
                        <dd class="text-[11px] font-semibold text-slate-700 truncate" x-text="property.{{ $key }}"></dd>
                    </div>
                </div>
            @endforeach
        </dl>

        {{-- Amenities --}}
        <div class="border-t border-slate-100 mt-3.5 pt-3.5">
            <p class="text-[10px] uppercase tracking-wide text-slate-400 font-semibold mb-2">Amenities</p>
            <div class="flex flex-wrap gap-1.5">
                <template x-for="a in property.amenities" :key="a">
                    <span class="px-2 py-1 rounded-lg bg-slate-50 ring-1 ring-slate-100 text-[10px] font-medium text-slate-600
                                 transition hover:bg-brand-50 hover:text-brand-600 hover:ring-brand-100"
                          x-text="a"></span>
                </template>
            </div>
        </div>
    </x-ai-card>
@endif
