{{--
    FilterBar — the search + select row that sits above every list and table.

        <x-pc.filter-bar search-placeholder="Search properties" :filters="[
            ['label' => 'Status', 'options' => ['All', 'Pending', 'Verified', 'Rejected']],
            ['label' => 'City',   'options' => ['All cities', 'Mumbai', 'Pune']],
        ]">
            <x-slot:trailing><button class="btn btn-outline-secondary btn-sm">Reset</button></x-slot:trailing>
        </x-pc.filter-bar>
--}}
@props([
    'filters' => [],
    'searchPlaceholder' => 'Search…',
    'searchTarget' => null,     // CSS selector of a table to filter client-side
])

<div {{ $attributes->class(['pc-card p-2 d-flex flex-wrap align-items-center gap-2 mb-3']) }}>
    <div class="pc-search flex-grow-1" style="min-width:12rem">
        <i class="bi bi-search"></i>
        <input type="search" class="form-control form-control-sm" placeholder="{{ $searchPlaceholder }}"
               aria-label="{{ $searchPlaceholder }}"
               @if($searchTarget) data-pc-filter="{{ $searchTarget }}" @endif>
    </div>

    @foreach($filters as $filter)
        <select class="form-select form-select-sm w-auto" aria-label="{{ $filter['label'] }}">
            @foreach($filter['options'] as $option)
                <option>{{ $option }}</option>
            @endforeach
        </select>
    @endforeach

    {{ $trailing ?? '' }}
</div>
