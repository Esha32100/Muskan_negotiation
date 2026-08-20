{{--
    SpecialistCard — one specialist in the results grid.

    Single root element so it can live inside <template x-for="s in results">.
    `s` is the specialist object; selection state comes from the page:
    isSelected(), select(), availabilityChip(), availabilityLabel().
--}}
@props(['specialist' => 's', 'index' => 'i'])

@php $s = $specialist; @endphp

<article
    @click="select({{ $s }}.id)"
    class="group relative flex flex-col rounded-2xl bg-white p-5 cursor-pointer animate-card-in
           ring-1 ring-slate-900/5 shadow-sm
           transition-all duration-200 ease-out
           hover:-translate-y-1 hover:shadow-xl hover:shadow-slate-900/[.07] hover:ring-slate-900/10"
    :class="isSelected({{ $s }}.id) ? 'ring-2 ring-brand-500 shadow-lg shadow-brand-500/10 -translate-y-0.5' : ''"
    :style="`animation-delay:${Math.min({{ $index }} * 40, 320)}ms`"
    role="button"
    :aria-pressed="isSelected({{ $s }}.id)">

    {{-- Selected tick --}}
    <span x-show="isSelected({{ $s }}.id)" x-cloak
          x-transition:enter="transition ease-out duration-200"
          x-transition:enter-start="opacity-0 scale-50" x-transition:enter-end="opacity-100 scale-100"
          class="absolute -top-2 -right-2 w-7 h-7 rounded-full bg-brand-500 text-white
                 flex items-center justify-center shadow-lg shadow-brand-500/30 ring-4 ring-white z-10">
        <x-icon name="check" class="w-3.5 h-3.5" stroke="3" />
    </span>

    {{-- Recommended ribbon --}}
    <div class="absolute top-4 right-4" x-show="{{ $s }}.recommended && !isSelected({{ $s }}.id)">
        <x-badge color="amber" size="sm" icon="sparkles">Recommended</x-badge>
    </div>

    {{-- ── Identity ─────────────────────────────────────────────────────── --}}
    <div class="flex items-start gap-3 mb-4">
        <x-avatar size="lg" :initials-expr="$s . '.initials'" :src-expr="$s . '.photo'"
                  :status-expr="$s . '.online'" color="brand" class="shrink-0" />

        <div class="min-w-0 flex-1 pt-0.5">
            <h3 class="text-[15px] font-bold text-slate-900 leading-tight truncate pr-16"
                x-text="{{ $s }}.name"></h3>

            <p class="flex items-center gap-1 text-[11.5px] text-slate-500 mt-1">
                <x-icon name="map-pin" class="w-3 h-3 shrink-0 text-slate-400" />
                <span class="truncate" x-text="{{ $s }}.area + ', ' + {{ $s }}.city"></span>
            </p>

            <div class="mt-1.5">
                <x-star-rating :value-expr="$s . '.rating'" :reviews-expr="$s . '.reviews'" size="sm" />
            </div>
        </div>
    </div>

    {{-- ── Metrics ──────────────────────────────────────────────────────── --}}
    <div class="grid grid-cols-3 gap-2 mb-3.5">
        <x-stat-tile label="Experience" :value-expr="$s . '.experience + \'y\''" tone="slate" />
        <x-stat-tile label="Success" :value-expr="$s . '.successRate + \'%\''" tone="green" />
        <x-stat-tile label="Deals" :value-expr="$s . '.deals'" tone="brand" />
    </div>

    {{-- ── Languages ────────────────────────────────────────────────────── --}}
    <div class="flex flex-wrap items-center gap-1 mb-3.5">
        <x-icon name="globe-alt" class="w-3.5 h-3.5 text-slate-300 mr-0.5" />
        <template x-for="lang in {{ $s }}.languages.slice(0, 3)" :key="lang">
            <span class="px-2 py-0.5 rounded-md bg-slate-50 ring-1 ring-slate-100 text-[10.5px] font-medium text-slate-600
                         transition-colors group-hover:bg-brand-50 group-hover:text-brand-600 group-hover:ring-brand-100"
                  x-text="lang"></span>
        </template>
        <span class="text-[10.5px] font-medium text-slate-400"
              x-show="{{ $s }}.languages.length > 3"
              x-text="'+' + ({{ $s }}.languages.length - 3)"></span>
    </div>

    {{-- ── Availability + response time ─────────────────────────────────── --}}
    <div class="flex items-center justify-between gap-2 pb-4 mt-auto">
        <span class="inline-flex items-center gap-1.5 text-[11px] font-semibold"
              :class="{{ $s }}.online ? 'text-emerald-600' : 'text-slate-400'">
            <span class="relative flex w-1.5 h-1.5">
                <span class="absolute inline-flex w-full h-full rounded-full opacity-75"
                      :class="{{ $s }}.online ? 'bg-emerald-500 animate-ping' : 'bg-slate-300'"></span>
                <span class="relative inline-flex w-1.5 h-1.5 rounded-full"
                      :class="{{ $s }}.online ? 'bg-emerald-500' : 'bg-slate-300'"></span>
            </span>
            <span x-text="{{ $s }}.online ? 'Online' : 'Offline'"></span>
        </span>

        <x-badge color="none" size="sm" :class-expr="'availabilityChip(' . $s . '.availability)'"
                 x-text="availabilityLabel({{ $s }}.availability)" />
    </div>

    {{-- ── Select ───────────────────────────────────────────────────────── --}}
    <button type="button" @click.stop="select({{ $s }}.id)"
            class="w-full h-10 rounded-xl text-[13px] font-semibold transition-all duration-150 active:scale-[.97]
                   flex items-center justify-center gap-1.5
                   focus-visible:outline focus-visible:outline-2 focus-visible:outline-offset-2 focus-visible:outline-brand-500"
            :class="isSelected({{ $s }}.id)
                ? 'bg-brand-500 text-white shadow-sm shadow-brand-500/25'
                : 'bg-slate-100 text-slate-700 hover:bg-slate-900 hover:text-white'">
        <x-icon name="check" class="w-4 h-4" stroke="2.5" x-show="isSelected({{ $s }}.id)" />
        <span x-text="isSelected({{ $s }}.id) ? 'Selected' : 'Select specialist'"></span>
    </button>
</article>
