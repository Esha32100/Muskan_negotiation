{{--
    ProgressCard — deal progress, verification completeness, profile strength.

        <x-pc.progress-card title="Deal progress" :value="60" caption="Step 3 of 5 · Meeting scheduled"
                            :steps="['Offer', 'Accepted', 'Slot', 'Fee', 'Room']" :current="3" />
--}}
@props([
    'title' => null,
    'value' => 0,
    'caption' => null,
    'tone' => 'brand',          // brand | green | amber | red
    'steps' => [],
    'current' => 0,             // 1-based index of the step in progress
    'bare' => false,
])

@php $value = max(0, min(100, (int) $value)); @endphp

<div {{ $attributes->class(['pc-card p-3' => ! $bare]) }}>
    @if($title)
        <div class="d-flex align-items-center justify-content-between gap-2 mb-2">
            <p class="pc-text-sm fw-bold pc-text-ink mb-0">{{ $title }}</p>
            <span class="pc-text-sm fw-bold pc-text-ink">{{ $value }}%</span>
        </div>
    @endif

    <div class="pc-progress" role="progressbar" aria-valuenow="{{ $value }}" aria-valuemin="0" aria-valuemax="100">
        <div class="pc-progress__bar @if($tone !== 'brand') pc-progress__bar--{{ $tone }} @endif" style="width:{{ $value }}%"></div>
    </div>

    @if($caption)<p class="pc-text-xs pc-text-muted mb-0 mt-2">{{ $caption }}</p>@endif

    @if($steps)
        <ol class="list-unstyled d-flex flex-wrap gap-2 mb-0 mt-3">
            @foreach($steps as $i => $step)
                @php $state = $i + 1 < $current ? 'done' : ($i + 1 === $current ? 'now' : 'todo'); @endphp
                <li class="d-flex align-items-center gap-1 pc-text-xs fw-semibold
                           @if($state === 'todo') pc-text-muted @else pc-text-ink @endif">
                    <i class="bi bi-{{ $state === 'done' ? 'check-circle-fill text-success' : ($state === 'now' ? 'record-circle text-primary' : 'circle') }}"></i>
                    {{ $step }}
                    @if(! $loop->last)<i class="bi bi-chevron-right pc-text-muted ms-1" style="font-size:.625rem"></i>@endif
                </li>
            @endforeach
        </ol>
    @endif
</div>
