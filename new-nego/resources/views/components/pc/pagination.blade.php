{{--
    Pagination — static markup for the prototype; swap for `{{ $items->links() }}`
    once the tables are paginated server-side.

        <x-pc.pagination :pages="5" :current="2" summary="Showing 11–20 of 48" />
--}}
@props([
    'pages' => 1,
    'current' => 1,
    'summary' => null,
])

@if($summary)<span class="pc-text-xs pc-text-muted">{{ $summary }}</span>@endif

<nav aria-label="Pagination" class="ms-auto">
    <ul class="pagination pagination-sm mb-0">
        <li class="page-item @if($current <= 1) disabled @endif">
            <a class="page-link" href="#" aria-label="Previous"><i class="bi bi-chevron-left"></i></a>
        </li>

        @for($page = 1; $page <= $pages; $page++)
            <li class="page-item @if($page === $current) active @endif">
                <a class="page-link" href="#" @if($page === $current) aria-current="page" @endif>{{ $page }}</a>
            </li>
        @endfor

        <li class="page-item @if($current >= $pages) disabled @endif">
            <a class="page-link" href="#" aria-label="Next"><i class="bi bi-chevron-right"></i></a>
        </li>
    </ul>
</nav>
