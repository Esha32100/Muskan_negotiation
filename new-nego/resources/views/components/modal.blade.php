{{--
    Modal — glass backdrop + spring-in panel, closed by Esc, backdrop click or the ✕.

    `show` is an Alpine expression (usually a boolean on the room state) and `close`
    is the statement that dismisses it — defaults to setting `show` back to false.

      <x-modal show="modals.accept" title="Accept this offer?" icon="check-circle" tone="green">
          ...body...
          <x-slot:footer> ...buttons... </x-slot:footer>
      </x-modal>
--}}
@props([
    'show',
    'close' => null,
    'title' => null,
    'subtitle' => null,
    'subtitleExpr' => null,
    'icon' => null,
    'tone' => 'brand',
    'maxWidth' => 'max-w-lg',
    'dismissible' => true,
])

@php
    $close = $close ?? ($show . ' = false');

    $tones = [
        'brand' => 'bg-brand-50 text-brand-600',
        'green' => 'bg-emerald-50 text-emerald-600',
        'red'   => 'bg-rose-50 text-rose-600',
        'amber' => 'bg-amber-50 text-amber-600',
        'slate' => 'bg-slate-100 text-slate-600',
    ];
@endphp

<div x-show="{{ $show }}"
     x-cloak
     @keydown.escape.window="@if($dismissible) {{ $close }} @endif"
     class="fixed inset-0 z-[60] flex items-end sm:items-center justify-center p-0 sm:p-4"
     role="dialog"
     aria-modal="true">

    {{-- Backdrop --}}
    <div x-show="{{ $show }}"
         x-transition:enter="transition ease-out duration-200"
         x-transition:enter-start="opacity-0" x-transition:enter-end="opacity-100"
         x-transition:leave="transition ease-in duration-150"
         x-transition:leave-start="opacity-100" x-transition:leave-end="opacity-0"
         @click="@if($dismissible) {{ $close }} @endif"
         class="absolute inset-0 bg-slate-900/50 backdrop-blur-sm"></div>

    {{-- Panel --}}
    <div x-show="{{ $show }}"
         x-transition:enter="transition ease-out duration-250"
         x-transition:enter-start="opacity-0 translate-y-6 sm:translate-y-2 sm:scale-95"
         x-transition:enter-end="opacity-100 translate-y-0 sm:scale-100"
         x-transition:leave="transition ease-in duration-150"
         x-transition:leave-start="opacity-100 translate-y-0 sm:scale-100"
         x-transition:leave-end="opacity-0 translate-y-4 sm:scale-95"
         {{ $attributes->merge(['class' => "relative w-full {$maxWidth} bg-white rounded-t-3xl sm:rounded-3xl shadow-2xl shadow-slate-900/20 ring-1 ring-slate-900/5 max-h-[92dvh] flex flex-col"]) }}>

        {{-- Mobile grab handle --}}
        <div class="sm:hidden pt-3 pb-1 flex justify-center">
            <span class="w-10 h-1 rounded-full bg-slate-200"></span>
        </div>

        @if($title || $icon)
            <div class="flex items-start gap-3.5 px-5 sm:px-6 pt-5 pb-4">
                @if($icon)
                    <span class="w-11 h-11 rounded-2xl flex items-center justify-center shrink-0 {{ $tones[$tone] ?? $tones['brand'] }}">
                        <x-icon :name="$icon" class="w-5 h-5" />
                    </span>
                @endif

                <div class="flex-1 min-w-0 pt-0.5">
                    <h3 class="text-base font-bold text-slate-900 leading-tight">{{ $title }}</h3>
                    @if($subtitleExpr)
                        <p class="text-xs text-slate-500 mt-1" x-text="{{ $subtitleExpr }}"></p>
                    @elseif($subtitle)
                        <p class="text-xs text-slate-500 mt-1">{{ $subtitle }}</p>
                    @endif
                </div>

                @if($dismissible)
                    <button type="button" @click="{{ $close }}"
                            class="w-8 h-8 -mr-1 -mt-1 rounded-lg text-slate-400 hover:text-slate-700 hover:bg-slate-100 flex items-center justify-center transition"
                            aria-label="Close">
                        <x-icon name="x-mark" class="w-4 h-4" stroke="2" />
                    </button>
                @endif
            </div>
        @endif

        {{-- Body --}}
        <div class="px-5 sm:px-6 pb-5 overflow-y-auto chat-scroll">
            {{ $slot }}
        </div>

        {{-- Footer --}}
        @isset($footer)
            <div class="px-5 sm:px-6 py-4 border-t border-slate-100 bg-slate-50/70 rounded-b-3xl flex flex-col-reverse sm:flex-row sm:justify-end gap-2.5">
                {{ $footer }}
            </div>
        @endisset
    </div>
</div>
