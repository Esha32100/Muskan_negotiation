{{--
    MeetingCard — one scheduled negotiation session.

    Used by the Meetings page for all three roles, and by the dashboards' "upcoming"
    lists. Everything is a prop so the same card renders a buyer's view of a seller
    and a specialist's view of both.

      <x-meeting-card title="Counter offer review" when="Today · 5:00 PM"
                      with="Anita Sharma" with-role="Seller" property="PRC-2291"
                      status="confirmed" mode="video" :href="route('meeting.link')" />
--}}
@props([
    'title',
    'when',
    'with' => null,
    'withRole' => null,
    'withInitials' => null,
    'property' => null,
    'status' => 'confirmed',   // confirmed | pending | done | cancelled
    'mode' => 'video',         // video | call | onsite
    'duration' => '30 min',
    'href' => null,
    'countdown' => null,       // e.g. "in 3 hrs" — omit for past meetings
])

@php
    $statuses = [
        'confirmed' => ['Confirmed', 'bg-emerald-50 text-emerald-700 ring-emerald-200'],
        'pending'   => ['Awaiting confirmation', 'bg-amber-50 text-amber-700 ring-amber-200'],
        'done'      => ['Completed', 'bg-slate-100 text-slate-600 ring-slate-200'],
        'cancelled' => ['Cancelled', 'bg-rose-50 text-rose-700 ring-rose-200'],
    ];
    [$statusLabel, $statusChip] = $statuses[$status] ?? $statuses['confirmed'];

    $modes = [
        'video'  => ['video-camera', 'Video call'],
        'call'   => ['phone', 'Phone call'],
        'onsite' => ['map-pin', 'Site visit'],
    ];
    [$modeIcon, $modeLabel] = $modes[$mode] ?? $modes['video'];

    $past = in_array($status, ['done', 'cancelled'], true);
@endphp

<article {{ $attributes->merge(['class' => 'group rounded-2xl bg-white ring-1 ring-slate-900/5 shadow-sm p-4 transition-all duration-200 hover:shadow-md hover:ring-slate-900/10']) }}>

    <div class="flex items-start justify-between gap-3">
        <div class="flex items-start gap-3 min-w-0">
            {{-- Mode chip --}}
            <span class="w-10 h-10 rounded-xl flex items-center justify-center shrink-0
                         {{ $past ? 'bg-slate-100 text-slate-400' : 'bg-brand-50 text-brand-600' }}">
                <x-icon :name="$modeIcon" class="w-[18px] h-[18px]" />
            </span>

            <div class="min-w-0">
                <h3 class="text-[13.5px] font-bold text-slate-900 leading-snug truncate">{{ $title }}</h3>
                <p class="text-[11.5px] text-slate-500 mt-0.5">
                    {{ $when }}
                    <span class="text-slate-300 mx-1">·</span>{{ $duration }}
                    <span class="text-slate-300 mx-1">·</span>{{ $modeLabel }}
                </p>
                @if($property)
                    <p class="text-[11px] text-slate-400 mt-0.5 truncate">{{ $property }}</p>
                @endif
            </div>
        </div>

        <span class="inline-flex items-center h-6 px-2.5 rounded-full text-[10.5px] font-bold ring-1 ring-inset shrink-0 {{ $statusChip }}">
            {{ $statusLabel }}
        </span>
    </div>

    {{-- Counterparty --}}
    @if($with)
        <div class="flex items-center gap-2.5 mt-3.5 pt-3.5 border-t border-slate-100">
            <span class="w-7 h-7 rounded-full bg-slate-100 text-slate-500 flex items-center justify-center text-[10px] font-bold shrink-0">
                {{ $withInitials ?? \Illuminate\Support\Str::of($with)->explode(' ')->map(fn ($w) => mb_substr($w, 0, 1))->take(2)->implode('') }}
            </span>
            <p class="text-[12px] text-slate-600 min-w-0 truncate">
                with <span class="font-semibold text-slate-800">{{ $with }}</span>
                @if($withRole)<span class="text-slate-400"> · {{ $withRole }}</span>@endif
            </p>

            @if($countdown && ! $past)
                <span class="ml-auto flex items-center gap-1 text-[11px] font-bold text-brand-600 shrink-0">
                    <x-icon name="clock" class="w-3 h-3" />{{ $countdown }}
                </span>
            @endif
        </div>
    @endif

    {{-- Actions --}}
    @if($href || isset($actions))
        <div class="flex flex-wrap items-center gap-2 mt-3.5">
            @isset($actions)
                {{ $actions }}
            @else
                @if($past)
                    <x-button variant="outline" size="sm" icon="document-text" as="a" href="{{ $href }}" class="flex-1">
                        View notes
                    </x-button>
                @else
                    <x-button variant="primary" size="sm" icon="video-camera" as="a" href="{{ $href }}" class="flex-1">
                        Join session
                    </x-button>
                    <x-button variant="outline" size="sm" icon="calendar-days" as="a" href="{{ $href }}">
                        Reschedule
                    </x-button>
                @endif
            @endisset
        </div>
    @endif
</article>
