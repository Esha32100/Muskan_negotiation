{{--
    DataTable — card-wrapped table that scrolls horizontally on small screens
    instead of breaking the page layout.

      <x-data-table title="Open offers" :columns="['Property', 'Buyer', 'Amount', '']">
          <tr>…</tr>
      </x-data-table>

    Use <x-slot:toolbar> for filters/search that belong in the card header.
--}}
@props([
    'title' => null,
    'subtitle' => null,
    'columns' => [],
    'compact' => false,
])

<section {{ $attributes->merge(['class' => 'rounded-2xl bg-white ring-1 ring-slate-900/5 shadow-sm overflow-hidden']) }}>

    @if($title || isset($toolbar))
        <header class="flex flex-wrap items-center justify-between gap-3 px-4 sm:px-5 py-3.5 border-b border-slate-100">
            <div class="min-w-0">
                @if($title)<h2 class="text-[13.5px] font-bold text-slate-900 truncate">{{ $title }}</h2>@endif
                @if($subtitle)<p class="text-[11.5px] text-slate-400 mt-0.5 truncate">{{ $subtitle }}</p>@endif
            </div>

            @isset($toolbar)
                <div class="flex items-center gap-2 shrink-0">{{ $toolbar }}</div>
            @endisset
        </header>
    @endif

    <div class="overflow-x-auto chat-scroll">
        <table class="w-full min-w-[42rem] text-left">
            @if(count($columns))
                <thead>
                    <tr class="border-b border-slate-100 bg-slate-50/60">
                        @foreach($columns as $column)
                            <th scope="col"
                                class="px-4 sm:px-5 {{ $compact ? 'py-2.5' : 'py-3' }} text-[10.5px] font-bold uppercase tracking-wider text-slate-400 whitespace-nowrap">
                                {{ $column }}
                            </th>
                        @endforeach
                    </tr>
                </thead>
            @endif

            <tbody class="divide-y divide-slate-50">
                {{ $slot }}
            </tbody>
        </table>
    </div>

    @isset($footer)
        <footer class="px-4 sm:px-5 py-3 border-t border-slate-100 bg-slate-50/50 flex flex-wrap items-center justify-between gap-2">
            {{ $footer }}
        </footer>
    @endisset
</section>
