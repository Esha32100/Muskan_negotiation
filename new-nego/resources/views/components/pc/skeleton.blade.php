{{--
    Skeleton — loading placeholder.

        <x-pc.skeleton type="card" />
        <x-pc.skeleton type="rows" :count="5" />
        <x-pc.skeleton type="text" width="60%" />

    Pair it with the shell's swap helper to preview the loading state:

        <div data-pc-skeleton-for="#offers" data-pc-delay="1200"> <x-pc.skeleton type="rows" /> </div>
        <div id="offers" hidden> ...real content... </div>
--}}
@props([
    'type' => 'text',     // text | title | rows | card | avatar
    'count' => 3,
    'width' => '100%',
    'height' => null,
])

@switch($type)
    @case('avatar')
        <span {{ $attributes->class(['pc-skeleton pc-skeleton--circle d-inline-block']) }}
              style="width:{{ $height ?? '38px' }};height:{{ $height ?? '38px' }}"></span>
        @break

    @case('title')
        <div {{ $attributes->class(['pc-skeleton']) }} style="width:{{ $width }};height:18px"></div>
        @break

    @case('rows')
        <div {{ $attributes->class(['d-flex flex-column gap-3']) }}>
            @for($i = 0; $i < $count; $i++)
                <div class="d-flex align-items-center gap-3">
                    <span class="pc-skeleton pc-skeleton--circle" style="width:34px;height:34px;flex:0 0 auto"></span>
                    <div class="flex-grow-1">
                        <div class="pc-skeleton pc-skeleton--text" style="width:{{ [70, 55, 62, 48][$i % 4] }}%"></div>
                        <div class="pc-skeleton pc-skeleton--text mb-0" style="width:32%;height:9px"></div>
                    </div>
                    <span class="pc-skeleton" style="width:64px;height:22px;border-radius:999px"></span>
                </div>
            @endfor
        </div>
        @break

    @case('card')
        <div {{ $attributes->class(['pc-card p-3']) }}>
            <div class="d-flex justify-content-between gap-2">
                <div class="flex-grow-1">
                    <div class="pc-skeleton pc-skeleton--text" style="width:42%"></div>
                    <div class="pc-skeleton" style="width:56%;height:26px"></div>
                </div>
                <span class="pc-skeleton" style="width:38px;height:38px;border-radius:11px"></span>
            </div>
            <div class="pc-skeleton mt-3" style="height:26px"></div>
        </div>
        @break

    @default
        <div {{ $attributes->class(['pc-skeleton pc-skeleton--text']) }}
             style="width:{{ $width }};@if($height) height:{{ $height }} @endif"></div>
@endswitch
