{{--
    FilterSelect — single-choice dropdown for the filter bar.

    Options are rendered server-side, so this stays a plain Blade component; only the
    open/search state is Alpine. Pass `searchable` for a type-to-filter box (used by
    the Location filter).

      <x-filter-select
          label="Experience" icon="briefcase" model="draft.experience"
          :options="[['value' => '', 'label' => 'Any experience'], ['value' => '0-2', 'label' => '0–2 years']]" />

    `model` is an Alpine path on the page state — the component reads and writes it.
--}}
@props([
    'label' => null,
    'icon' => null,
    'model',
    'options' => [],
    'searchable' => false,
    'searchPlaceholder' => 'Search…',
    'align' => 'left',
    'hideIcon' => false,   // the dense desktop bar drops the trigger icon so the
                           // chosen value never has to truncate
])

@php
    // value => label, so the trigger can show the current choice without a lookup loop.
    $labels = collect($options)->pluck('label', 'value')->all();
@endphp

@php
    // Haystack per option, so the "no match" message can be driven reactively
    // instead of inspecting the DOM.
    $needles = collect($options)
        ->map(fn ($o) => mb_strtolower($o['label'] . ' ' . ($o['keywords'] ?? '')))
        ->values()->all();
@endphp

<div {{ $attributes->merge(['class' => 'relative']) }}
     x-data="{
        open: false,
        q: '',
        needles: {{ \Illuminate\Support\Js::from($needles) }},
        get hits() {
            const q = this.q.trim().toLowerCase();
            return q ? this.needles.filter(n => n.includes(q)).length : this.needles.length;
        },
     }"
     @click.outside="open = false"
     @keydown.escape.window="open = false">

    @if($label)
        <label class="block text-[11px] font-semibold text-slate-500 mb-1.5">{{ $label }}</label>
    @endif

    {{-- Trigger --}}
    <button type="button" @click="open = !open; q = ''"
            class="w-full h-11 {{ $hideIcon ? 'pl-3.5' : 'pl-3' }} pr-8 rounded-xl bg-white border border-slate-200 shadow-sm
                   flex items-center gap-2 text-left transition-all duration-150
                   hover:border-slate-300 focus:outline-none focus:ring-4 focus:ring-brand-500/10 focus:border-brand-500"
            :class="open ? 'border-brand-500 ring-4 ring-brand-500/10' : ''"
            :aria-expanded="open">

        @if($icon && ! $hideIcon)
            <x-icon :name="$icon" class="w-4 h-4 text-slate-400 shrink-0" />
        @endif

        <span class="flex-1 min-w-0 truncate text-[13px] font-medium"
              :class="{{ $model }} ? 'text-slate-900' : 'text-slate-400'"
              x-text="{{ \Illuminate\Support\Js::from($labels) }}[{{ $model }}] ?? '—'"></span>

        <x-icon name="chevron-down" class="absolute right-3 w-4 h-4 text-slate-400 transition-transform duration-200"
                ::class="open ? 'rotate-180' : ''" />
    </button>

    {{-- Menu --}}
    <div x-show="open" x-cloak
         x-transition:enter="transition ease-out duration-150"
         x-transition:enter-start="opacity-0 -translate-y-1 scale-[.98]"
         x-transition:enter-end="opacity-100 translate-y-0 scale-100"
         x-transition:leave="transition ease-in duration-100"
         x-transition:leave-start="opacity-100" x-transition:leave-end="opacity-0"
         class="absolute z-30 mt-1.5 w-full min-w-[13rem] max-h-72 overflow-y-auto chat-scroll
                rounded-xl bg-white shadow-xl ring-1 ring-slate-900/5 p-1.5
                {{ $align === 'right' ? 'right-0' : 'left-0' }}">

        @if($searchable)
            <div class="relative mb-1.5">
                <x-icon name="magnifying-glass" class="absolute left-2.5 top-1/2 -translate-y-1/2 w-3.5 h-3.5 text-slate-400" />
                <input type="text" x-model="q" placeholder="{{ $searchPlaceholder }}"
                       @click.stop
                       class="w-full h-9 pl-8 pr-3 rounded-lg bg-slate-50 border border-transparent text-[12px]
                              placeholder:text-slate-400 focus:outline-none focus:bg-white focus:border-brand-500">
            </div>
        @endif

        @foreach($options as $option)
            @php $needle = \Illuminate\Support\Js::from(mb_strtolower($option['label'] . ' ' . ($option['keywords'] ?? ''))); @endphp

            <button type="button"
                    @click="{{ $model }} = {{ \Illuminate\Support\Js::from($option['value']) }}; open = false"
                    @if($searchable) x-show="!q || {{ $needle }}.includes(q.toLowerCase())" @endif
                    class="w-full flex items-center gap-2 px-2.5 py-2 rounded-lg text-[12.5px] font-medium text-left transition-colors"
                    :class="{{ $model }} === {{ \Illuminate\Support\Js::from($option['value']) }}
                        ? 'bg-brand-50 text-brand-700'
                        : 'text-slate-600 hover:bg-slate-50'">

                <span class="flex-1 min-w-0">
                    <span class="block truncate">{{ $option['label'] }}</span>
                    @isset($option['hint'])
                        <span class="block text-[10.5px] text-slate-400 truncate">{{ $option['hint'] }}</span>
                    @endisset
                </span>

                <x-icon name="check" class="w-3.5 h-3.5 shrink-0 text-brand-600" stroke="2.5"
                        x-show="{{ $model }} === {{ \Illuminate\Support\Js::from($option['value']) }}" />
            </button>
        @endforeach

        {{-- Nothing matched the search box --}}
        @if($searchable)
            <p class="px-2.5 py-3 text-[12px] text-slate-400 text-center" x-show="hits === 0" x-cloak>
                No match for “<span class="font-medium text-slate-500" x-text="q"></span>”
            </p>
        @endif
    </div>
</div>
