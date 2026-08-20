{{--
    PageHeader — title block every dashboard page opens with.

      <x-page-header title="Offers received" subtitle="6 open offers across 3 listings"
                     :crumbs="[['Seller', '#'], ['Offers', null]]">
          <x-slot:actions> <x-button>…</x-button> </x-slot:actions>
      </x-page-header>
--}}
@props([
    'title',
    'subtitle' => null,
    'crumbs' => [],
    'badge' => null,
    'badgeColor' => 'brand',
])

<header {{ $attributes->merge(['class' => 'flex flex-wrap items-start justify-between gap-4 mb-6']) }}>
    <div class="min-w-0">
        @if(count($crumbs))
            <nav class="flex items-center gap-1.5 text-[11.5px] text-slate-400 mb-2" aria-label="Breadcrumb">
                @foreach($crumbs as $i => [$label, $href])
                    @if($i > 0)
                        <x-icon name="chevron-right" class="w-3 h-3 shrink-0" stroke="2.4" />
                    @endif
                    @if($href)
                        <a href="{{ $href }}" class="hover:text-slate-600 transition-colors truncate">{{ $label }}</a>
                    @else
                        <span class="text-slate-600 font-medium truncate">{{ $label }}</span>
                    @endif
                @endforeach
            </nav>
        @endif

        <div class="flex items-center gap-2.5 flex-wrap">
            <h1 class="text-[22px] sm:text-[26px] font-extrabold text-slate-900 tracking-tight leading-tight">{{ $title }}</h1>
            @if($badge)
                <x-badge :color="$badgeColor" size="lg">{{ $badge }}</x-badge>
            @endif
        </div>

        @if($subtitle)
            <p class="text-[13px] text-slate-500 mt-1.5 leading-relaxed max-w-2xl">{{ $subtitle }}</p>
        @endif
    </div>

    @isset($actions)
        <div class="flex items-center gap-2 shrink-0">
            {{ $actions }}
        </div>
    @endisset
</header>
