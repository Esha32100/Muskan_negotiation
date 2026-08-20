{{--
    FilterMultiSelect — checkbox dropdown bound to an array on the page state.
    Used for Languages.

      <x-filter-multiselect label="Languages" icon="globe-alt"
                            model="draft.languages" :options="$languages" />
--}}
@props([
    'label' => null,
    'icon' => null,
    'model',
    'options' => [],
    'placeholder' => 'Any',
    'searchable' => false,
    'hideIcon' => false,
])

<div {{ $attributes->merge(['class' => 'relative']) }}
     x-data="{
        open: false,
        q: '',
        toggle(v) {
            const i = {{ $model }}.indexOf(v);
            i === -1 ? {{ $model }}.push(v) : {{ $model }}.splice(i, 1);
        },
        summary() {
            const sel = {{ $model }};
            if (!sel.length) return @js($placeholder);
            if (sel.length <= 2) return sel.join(', ');
            return sel.slice(0, 2).join(', ') + ' +' + (sel.length - 2);
        },
     }"
     @click.outside="open = false"
     @keydown.escape.window="open = false">

    @if($label)
        <label class="block text-[11px] font-semibold text-slate-500 mb-1.5">{{ $label }}</label>
    @endif

    {{-- Trigger --}}
    <button type="button" @click="open = !open"
            class="w-full h-11 {{ $hideIcon ? 'pl-3.5' : 'pl-3' }} pr-9 rounded-xl bg-white border border-slate-200 shadow-sm
                   flex items-center gap-2 text-left transition-all duration-150
                   hover:border-slate-300 focus:outline-none focus:ring-4 focus:ring-brand-500/10 focus:border-brand-500"
            :class="open ? 'border-brand-500 ring-4 ring-brand-500/10' : ''"
            :aria-expanded="open">

        @if($icon && ! $hideIcon)
            <x-icon :name="$icon" class="w-4 h-4 text-slate-400 shrink-0" />
        @endif

        <span class="flex-1 min-w-0 truncate text-[13px] font-medium"
              :class="{{ $model }}.length ? 'text-slate-900' : 'text-slate-400'"
              x-text="summary()"></span>

        {{-- Count pill --}}
        <span class="absolute right-8 w-4 h-4 rounded-full bg-brand-500 text-white text-[9px] font-bold
                     flex items-center justify-center"
              x-show="{{ $model }}.length" x-cloak x-text="{{ $model }}.length"></span>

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
         class="absolute z-30 left-0 mt-1.5 w-full min-w-[13rem] max-h-72 overflow-y-auto chat-scroll
                rounded-xl bg-white shadow-xl ring-1 ring-slate-900/5 p-1.5">

        @foreach($options as $option)
            <label class="flex items-center gap-2.5 px-2.5 py-2 rounded-lg cursor-pointer transition-colors select-none"
                   :class="{{ $model }}.includes(@js($option)) ? 'bg-brand-50' : 'hover:bg-slate-50'">

                <span class="w-4 h-4 rounded-[5px] border flex items-center justify-center transition-all shrink-0"
                      :class="{{ $model }}.includes(@js($option))
                        ? 'bg-brand-500 border-brand-500'
                        : 'border-slate-300 bg-white'">
                    {{-- Plain <svg> rather than <x-icon>: Blade does not compile @js()
                         inside a component tag's attribute, only inside real markup. --}}
                    <svg class="w-2.5 h-2.5 text-white" viewBox="0 0 24 24" fill="none"
                         stroke="currentColor" stroke-width="3.5" aria-hidden="true"
                         x-show="{{ $model }}.includes(@js($option))">
                        <path stroke-linecap="round" stroke-linejoin="round" d="m4.5 12.75 6 6 9-13.5" />
                    </svg>
                </span>

                <input type="checkbox" class="sr-only"
                       :checked="{{ $model }}.includes(@js($option))"
                       @change="toggle(@js($option))">

                <span class="text-[12.5px] font-medium"
                      :class="{{ $model }}.includes(@js($option)) ? 'text-brand-700' : 'text-slate-600'">{{ $option }}</span>
            </label>
        @endforeach

        <div class="border-t border-slate-100 mt-1.5 pt-1.5 flex items-center justify-between px-1.5">
            <span class="text-[11px] text-slate-400" x-text="{{ $model }}.length + ' selected'"></span>
            <button type="button" @click="{{ $model }} = []"
                    class="text-[11px] font-semibold text-slate-500 hover:text-rose-600 transition-colors">
                Clear
            </button>
        </div>
    </div>
</div>
