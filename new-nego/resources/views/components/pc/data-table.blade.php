{{--
    DataTable — the responsive table shell: header row, horizontal scroll on
    narrow screens, a built-in empty row and an optional footer for pagination.

        <x-pc.data-table id="offers" :columns="['Buyer', 'Property', 'Offer', 'Status', '']"
                         searchable empty-title="No offers match that search">
            <tr data-pc-row> <td>…</td> </tr>
            <x-slot:footer><x-pc.pagination :pages="4" /></x-slot:footer>
        </x-pc.data-table>

    `searchable` renders a filter input wired to propcid.js, which hides
    non-matching `tr[data-pc-row]` rows client-side.
--}}
@props([
    'id' => 'pc-table',
    'columns' => [],
    'title' => null,
    'subtitle' => null,
    'searchable' => false,
    'emptyTitle' => 'No matching rows',
    'emptyIcon' => 'search',
])

<div {{ $attributes->class(['pc-card']) }}>
    @if($title || $searchable || isset($filters))
        <div class="pc-card__head flex-wrap">
            <div class="min-w-0">
                @if($title)<h2 class="pc-card__title">{{ $title }}</h2>@endif
                @if($subtitle)<p class="pc-card__sub">{{ $subtitle }}</p>@endif
            </div>

            <div class="d-flex flex-wrap align-items-center gap-2 ms-auto">
                {{ $filters ?? '' }}

                @if($searchable)
                    <div class="pc-search" style="width:min(15rem,60vw)">
                        <i class="bi bi-search"></i>
                        <input type="search" class="form-control form-control-sm" placeholder="Filter…"
                               data-pc-filter="#{{ $id }}" aria-label="Filter table rows">
                    </div>
                @endif
            </div>
        </div>
    @endif

    <div class="pc-table__scroll">
        <table class="pc-table" id="{{ $id }}">
            @if($columns)
                <thead>
                    <tr>@foreach($columns as $column)<th scope="col">{{ $column }}</th>@endforeach</tr>
                </thead>
            @endif
            <tbody>{{ $slot }}</tbody>
        </table>
    </div>

    <div data-pc-empty hidden>
        <x-pc.empty-state bare :icon="$emptyIcon" :title="$emptyTitle" message="Try a different search or clear the filters." />
    </div>

    @if(isset($footer) && $footer->isNotEmpty())
        <div class="d-flex flex-wrap align-items-center justify-content-between gap-2 px-3 py-2 border-top">{{ $footer }}</div>
    @endif
</div>
