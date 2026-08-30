{{--
    PageHeader — title, supporting line, status pill and the page-level actions.

        <x-pc.page-header title="My properties" subtitle="8 listings · 2 pending verification">
            <x-slot:actions><a class="btn btn-primary btn-sm" href="#">Add property</a></x-slot:actions>
        </x-pc.page-header>
--}}
@props([
    'title',
    'subtitle' => null,
    'status' => null,
])

<div {{ $attributes->class(['d-flex flex-wrap align-items-start justify-content-between gap-3 mb-3']) }}>
    <div class="min-w-0">
        <div class="d-flex align-items-center gap-2 flex-wrap">
            <h1 class="h4 pc-fw-800 pc-text-ink mb-0" style="letter-spacing:-.02em">{{ $title }}</h1>
            @if($status)<x-pc.status-badge :status="$status" />@endif
        </div>
        @if($subtitle)<p class="pc-text-sm pc-text-muted mb-0 mt-1">{{ $subtitle }}</p>@endif
    </div>

    @isset($actions)
        <div class="d-flex flex-wrap align-items-center gap-2">{{ $actions }}</div>
    @endisset
</div>
