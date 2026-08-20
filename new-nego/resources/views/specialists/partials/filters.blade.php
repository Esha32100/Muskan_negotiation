{{--
    The seven filter controls, plus Apply / Reset.

    Included twice — in the sticky desktop bar and inside the mobile drawer — and both
    copies write to the same `draft` object on the page state. Nothing filters until
    Apply is pressed; the button carries a live preview of how many specialists the
    draft would return.

    $layout: 'bar' (desktop grid) | 'stack' (mobile drawer)
--}}
@php
    $layout = $layout ?? 'bar';

    $locations = [
        ['value' => '',           'label' => 'All locations'],
        ['value' => 'Mumbai',     'label' => 'Mumbai',     'hint' => 'Bandra West · Andheri · Powai', 'keywords' => 'bombay maharashtra bandra andheri powai'],
        ['value' => 'Pune',       'label' => 'Pune',       'hint' => 'Koregaon Park · Baner',         'keywords' => 'maharashtra koregaon baner'],
        ['value' => 'Bengaluru',  'label' => 'Bengaluru',  'hint' => 'Indiranagar · Whitefield',      'keywords' => 'bangalore karnataka indiranagar whitefield'],
        ['value' => 'Delhi NCR',  'label' => 'Delhi NCR',  'hint' => 'Gurugram · Noida',              'keywords' => 'new delhi gurgaon noida ncr'],
        ['value' => 'Hyderabad',  'label' => 'Hyderabad',  'hint' => 'Gachibowli',                    'keywords' => 'telangana gachibowli'],
        ['value' => 'Chennai',    'label' => 'Chennai',    'hint' => 'Adyar',                         'keywords' => 'tamil nadu madras adyar'],
    ];

    // Each field carries its own <label>, so the "no choice yet" option is just "Any".
    $experience = [
        ['value' => '',      'label' => 'Any'],
        ['value' => '0-2',   'label' => '0 – 2 years'],
        ['value' => '3-5',   'label' => '3 – 5 years'],
        ['value' => '6-10',  'label' => '6 – 10 years'],
        ['value' => '10+',   'label' => '10+ years'],
    ];

    $ratings = [
        ['value' => '',    'label' => 'Any'],
        ['value' => '4',   'label' => '4.0★ and above'],
        ['value' => '4.5', 'label' => '4.5★ and above'],
        ['value' => '5',   'label' => '5.0★ only'],
    ];

    $success = [
        ['value' => '',   'label' => 'Any'],
        ['value' => '70', 'label' => '70% and above'],
        ['value' => '80', 'label' => '80% and above'],
        ['value' => '90', 'label' => '90% and above'],
    ];

    $availability = [
        ['value' => '',      'label' => 'Any'],
        ['value' => 'now',   'label' => 'Available now',   'hint' => 'Can start within minutes'],
        ['value' => 'today', 'label' => 'Today',           'hint' => 'Free later today'],
        ['value' => 'week',  'label' => 'This week',       'hint' => 'Within the next 7 days'],
    ];

    $sorts = [
        ['value' => 'recommended', 'label' => 'Recommended',          'hint' => 'Best overall match'],
        ['value' => 'rating',      'label' => 'Highest rating'],
        ['value' => 'experience',  'label' => 'Most experienced'],
        ['value' => 'success',     'label' => 'Highest success rate'],
    ];

    $languages = ['English', 'Hindi', 'Marathi', 'Gujarati', 'Kannada', 'Tamil', 'Telugu', 'Malayalam', 'Urdu', 'Punjabi'];

    $grid = $layout === 'bar'
        ? 'grid grid-cols-2 md:grid-cols-3 xl:grid-cols-7 gap-3'
        : 'grid grid-cols-1 sm:grid-cols-2 gap-4';

    // The seven-across desktop bar is tight; hide the trigger icons there.
    $bar = $layout === 'bar';
@endphp

<div class="{{ $grid }}">
    <x-filter-select label="Location" icon="map-pin" model="draft.location" :hide-icon="$bar"
                     :options="$locations" searchable search-placeholder="Search city or area…" />

    <x-filter-select label="Experience" icon="briefcase" model="draft.experience" :options="$experience" :hide-icon="$bar" />

    <x-filter-select label="Rating" icon="star" model="draft.rating" :options="$ratings" :hide-icon="$bar" />

    <x-filter-multiselect label="Languages" icon="globe-alt" model="draft.languages" :hide-icon="$bar"
                          :options="$languages" placeholder="Any" />

    <x-filter-select label="Success rate" icon="chart-bar" model="draft.success" :options="$success" :hide-icon="$bar" />

    <x-filter-select label="Availability" icon="clock" model="draft.availability" :options="$availability" :hide-icon="$bar" />

    <x-filter-select label="Sort by" icon="adjustments" model="draft.sort" :options="$sorts" :hide-icon="$bar"
                     align="{{ $layout === 'bar' ? 'right' : 'left' }}" />
</div>

{{-- ── Apply / Reset ────────────────────────────────────────────────────── --}}
<div class="flex items-center gap-2.5 {{ $layout === 'bar' ? 'mt-3.5 pt-3.5 border-t border-slate-100' : 'mt-5' }}">

    <x-button variant="primary" size="md" icon="funnel" @click="applyFilters()"
              class="{{ $layout === 'stack' ? 'flex-1' : '' }}">
        Apply filters
        {{-- Live preview of the draft, so Apply is never a leap of faith --}}
        <span class="ml-1.5 px-1.5 py-0.5 rounded-md bg-white/20 text-[10.5px] font-bold tabular-nums"
              x-text="previewCount"></span>
    </x-button>

    <x-button variant="outline" size="md" icon="arrow-path" @click="resetFilters()"
              ::disabled="!hasFilters() && !dirty()"
              class="{{ $layout === 'stack' ? 'flex-1' : '' }}">
        Reset filters
    </x-button>

    {{-- Unapplied-changes hint --}}
    <span class="hidden sm:flex items-center gap-1.5 text-[11px] font-medium text-amber-600"
          x-show="dirty()" x-cloak x-transition.opacity>
        <span class="w-1.5 h-1.5 rounded-full bg-amber-500 animate-pulse"></span>
        Unapplied changes
    </span>
</div>
