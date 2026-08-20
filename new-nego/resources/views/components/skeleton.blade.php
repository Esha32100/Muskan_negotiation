{{--
    Skeleton — loading placeholders in the shapes the real content will take.

      <x-skeleton type="stats" />      four KPI tiles
      <x-skeleton type="table" :rows="5" />
      <x-skeleton type="cards" :rows="6" />
      <x-skeleton type="list" :rows="4" />
--}}
@props(['type' => 'list', 'rows' => 4])

@if($type === 'stats')
    <div {{ $attributes->merge(['class' => 'grid grid-cols-2 lg:grid-cols-4 gap-3']) }}>
        @for($i = 0; $i < 4; $i++)
            <div class="rounded-2xl bg-white ring-1 ring-slate-900/5 p-4 space-y-3">
                <div class="flex justify-between"><div class="skeleton h-2.5 w-20 rounded"></div><div class="skeleton w-9 h-9 rounded-xl"></div></div>
                <div class="skeleton h-6 w-16 rounded"></div>
                <div class="skeleton h-2 w-24 rounded"></div>
            </div>
        @endfor
    </div>

@elseif($type === 'table')
    <div {{ $attributes->merge(['class' => 'rounded-2xl bg-white ring-1 ring-slate-900/5 overflow-hidden']) }}>
        <div class="px-5 py-3.5 border-b border-slate-100"><div class="skeleton h-3 w-32 rounded"></div></div>
        @for($i = 0; $i < $rows; $i++)
            <div class="flex items-center gap-4 px-5 py-4 border-b border-slate-50 last:border-0">
                <div class="skeleton w-9 h-9 rounded-xl shrink-0"></div>
                <div class="flex-1 space-y-2"><div class="skeleton h-2.5 w-1/3 rounded"></div><div class="skeleton h-2 w-1/4 rounded"></div></div>
                <div class="skeleton h-2.5 w-16 rounded hidden sm:block"></div>
                <div class="skeleton h-7 w-20 rounded-lg shrink-0"></div>
            </div>
        @endfor
    </div>

@elseif($type === 'cards')
    <div {{ $attributes->merge(['class' => 'grid sm:grid-cols-2 xl:grid-cols-3 gap-4']) }}>
        @for($i = 0; $i < $rows; $i++)
            <div class="rounded-2xl bg-white ring-1 ring-slate-900/5 overflow-hidden">
                <div class="skeleton h-40"></div>
                <div class="p-4 space-y-3">
                    <div class="skeleton h-3 w-2/3 rounded"></div>
                    <div class="skeleton h-2 w-1/2 rounded"></div>
                    <div class="skeleton h-9 w-full rounded-xl mt-4"></div>
                </div>
            </div>
        @endfor
    </div>

@else
    <div {{ $attributes->merge(['class' => 'space-y-3']) }}>
        @for($i = 0; $i < $rows; $i++)
            <div class="flex items-center gap-3 rounded-2xl bg-white ring-1 ring-slate-900/5 p-4">
                <div class="skeleton w-10 h-10 rounded-full shrink-0"></div>
                <div class="flex-1 space-y-2"><div class="skeleton h-2.5 w-1/3 rounded"></div><div class="skeleton h-2 w-1/2 rounded"></div></div>
            </div>
        @endfor
    </div>
@endif
