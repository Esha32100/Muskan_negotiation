{{--
    Tabs — segmented filter used for deal-status views (All / Pending / Accepted …).

    Binds to an Alpine property so the page controls what the tab filters:

      <x-tabs model="tab" :items="[['all','All',12], ['pending','Pending',4]]" />
--}}
@props([
    'model' => 'tab',
    'items' => [],      // [value, label, count?]
    'variant' => 'pill',
])

@if($variant === 'underline')
    <div {{ $attributes->merge(['class' => 'flex items-center gap-1 border-b border-slate-200 overflow-x-auto chat-scroll']) }}>
        @foreach($items as $item)
            @php [$value, $label] = $item; $count = $item[2] ?? null; @endphp
            <button type="button" @click="{{ $model }} = '{{ $value }}'"
                    class="relative shrink-0 px-3.5 py-2.5 text-[13px] font-semibold transition-colors whitespace-nowrap"
                    :class="{{ $model }} === '{{ $value }}' ? 'text-brand-600' : 'text-slate-500 hover:text-slate-800'">
                {{ $label }}
                @if($count !== null)
                    <span class="ml-1 text-[10.5px] font-bold px-1.5 py-0.5 rounded-md"
                          :class="{{ $model }} === '{{ $value }}' ? 'bg-brand-50 text-brand-600' : 'bg-slate-100 text-slate-500'">{{ $count }}</span>
                @endif
                <span class="absolute left-2 right-2 -bottom-px h-0.5 rounded-full bg-brand-500 transition-opacity duration-200"
                      :class="{{ $model }} === '{{ $value }}' ? 'opacity-100' : 'opacity-0'"></span>
            </button>
        @endforeach
    </div>
@else
    <div {{ $attributes->merge(['class' => 'inline-flex items-center p-1 rounded-xl bg-slate-100 ring-1 ring-slate-200/70 overflow-x-auto chat-scroll max-w-full']) }}>
        @foreach($items as $item)
            @php [$value, $label] = $item; $count = $item[2] ?? null; @endphp
            <button type="button" @click="{{ $model }} = '{{ $value }}'"
                    class="shrink-0 flex items-center gap-1.5 h-8 px-3 rounded-lg text-[12.5px] font-semibold transition-all duration-200 whitespace-nowrap"
                    :class="{{ $model }} === '{{ $value }}' ? 'bg-white text-slate-900 shadow-sm' : 'text-slate-500 hover:text-slate-700'">
                {{ $label }}
                @if($count !== null)
                    <span class="text-[10px] font-bold px-1.5 py-0.5 rounded-md"
                          :class="{{ $model }} === '{{ $value }}' ? 'bg-brand-50 text-brand-600' : 'bg-slate-200/70 text-slate-500'">{{ $count }}</span>
                @endif
            </button>
        @endforeach
    </div>
@endif
