{{--
    ListingCard — property tile for the buyer/seller dashboards.

    Alpine-bound so it can sit inside <template x-for="p in filtered">. Expects a
    property object with: image, title, location, price, beds, baths, area, status,
    offers, id. Page helpers used: money(), dealChip(), dealLabel().

    Two optional slots, both used by the buyer's Discover page:
      <x-slot:corner>  overlay on the photo, e.g. a save-to-shortlist button
      <x-slot:actions> replaces the single CTA link with your own buttons

    Omit them and the card behaves exactly as the dashboards already expect.
--}}
@props([
    'property' => 'p',
    'index' => 'i',
    'href' => null,
    'cta' => 'View details',
])

@php $p = $property; @endphp

<article class="group relative flex flex-col rounded-2xl bg-white ring-1 ring-slate-900/5 shadow-sm overflow-hidden animate-rise
                transition-all duration-200 hover:-translate-y-1 hover:shadow-xl hover:shadow-slate-900/[.07]"
         :style="`animation-delay:${Math.min({{ $index }} * 45, 320)}ms`">

    {{-- Photo --}}
    <div class="relative h-40 bg-gradient-to-br from-brand-100 to-slate-200 overflow-hidden shrink-0">
        {{-- Placeholder sits behind the photo, so a dead image URL degrades to a
             deliberate-looking tile instead of an empty grey box. --}}
        <span class="absolute inset-0 flex flex-col items-center justify-center gap-1 text-brand-400/70" aria-hidden="true">
            <x-icon name="home-modern" class="w-7 h-7" />
            <span class="text-[10px] font-semibold uppercase tracking-wide">Photo coming soon</span>
        </span>

        <img :src="{{ $p }}.image" :alt="{{ $p }}.title" loading="lazy" onerror="this.remove()"
             class="relative w-full h-full object-cover transition-transform duration-500 ease-out group-hover:scale-105">

        {{-- Deal status --}}
        <span class="absolute top-2.5 left-2.5 inline-flex items-center h-6 px-2.5 rounded-full text-[10.5px] font-bold ring-1 ring-inset backdrop-blur"
              :class="dealChip({{ $p }}.status)" x-text="dealLabel({{ $p }}.status)"></span>

        @isset($corner)
            <div class="absolute top-2.5 right-2.5 z-10">{{ $corner }}</div>
        @endisset

        {{-- Offer count --}}
        <span class="absolute inline-flex items-center gap-1 h-6 px-2 rounded-full bg-slate-900/70 backdrop-blur text-white text-[10.5px] font-bold {{ isset($corner) ? 'bottom-2.5 right-2.5' : 'top-2.5 right-2.5' }}"
              x-show="{{ $p }}.offers > 0">
            <x-icon name="banknotes" class="w-3 h-3" />
            <span x-text="{{ $p }}.offers"></span>
        </span>
    </div>

    {{-- Body --}}
    <div class="flex flex-col flex-1 p-4">
        <h3 class="text-[14px] font-bold text-slate-900 leading-snug truncate" x-text="{{ $p }}.title"></h3>

        <p class="flex items-center gap-1 text-[11.5px] text-slate-500 mt-1">
            <x-icon name="map-pin" class="w-3 h-3 shrink-0 text-slate-400" />
            <span class="truncate" x-text="{{ $p }}.location"></span>
        </p>

        {{-- Specs --}}
        <div class="flex items-center gap-3 mt-3 text-[11px] text-slate-500">
            {{-- Land has no rooms to count, so the specs collapse to area alone. --}}
            <span class="flex items-center gap-1" x-show="{{ $p }}.beds > 0"><x-icon name="home-modern" class="w-3.5 h-3.5 text-slate-300" /><span x-text="{{ $p }}.beds + ' bed'"></span></span>
            <span class="flex items-center gap-1" x-show="{{ $p }}.baths > 0"><x-icon name="squares-2x2" class="w-3.5 h-3.5 text-slate-300" /><span x-text="{{ $p }}.baths + ' bath'"></span></span>
            <span class="flex items-center gap-1 truncate"><x-icon name="chart-bar" class="w-3.5 h-3.5 text-slate-300" /><span x-text="{{ $p }}.area"></span></span>
        </div>

        {{-- Price --}}
        <div class="flex items-end justify-between gap-2 mt-4 pt-3.5 border-t border-slate-100">
            <div class="min-w-0">
                <p class="text-[10px] uppercase tracking-wide text-slate-400 font-bold">Listed</p>
                <p class="text-[17px] font-extrabold text-slate-900 leading-none mt-1" x-text="money({{ $p }}.price)"></p>
            </div>

            <div class="text-right min-w-0" x-show="{{ $p }}.current">
                <p class="text-[10px] uppercase tracking-wide text-slate-400 font-bold">Current offer</p>
                <p class="text-[15px] font-extrabold text-brand-600 leading-none mt-1" x-text="money({{ $p }}.current)"></p>
            </div>
        </div>

        @isset($actions)
            <div class="mt-4 flex items-center gap-2">{{ $actions }}</div>
        @else
            <a href="{{ $href ?? route('property.show') }}"
               class="mt-4 h-9 rounded-xl bg-slate-100 text-slate-700 text-[12.5px] font-semibold flex items-center justify-center gap-1.5
                      transition-all duration-150 hover:bg-slate-900 hover:text-white active:scale-[.97]">
                {{ $cta }}
                <x-icon name="chevron-right" class="w-3.5 h-3.5" stroke="2.4" />
            </a>
        @endisset
    </div>
</article>
