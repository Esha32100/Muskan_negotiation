{{--
    EmptyState — shown when the filters exclude every specialist.

      <x-empty-state icon="no-symbol" title="No specialists found">
          <x-slot:actions> ... </x-slot:actions>
      </x-empty-state>
--}}
@props([
    'icon' => 'no-symbol',
    'title' => 'Nothing here',
    'message' => null,
    'messageExpr' => null,
])

<div {{ $attributes->merge(['class' => 'flex flex-col items-center justify-center text-center px-6 py-14 rounded-2xl bg-white ring-1 ring-slate-900/5']) }}>

    <span class="relative w-16 h-16 rounded-2xl bg-slate-50 ring-1 ring-slate-100 flex items-center justify-center mb-4">
        <x-icon :name="$icon" class="w-7 h-7 text-slate-300" />
        <span class="absolute inset-0 rounded-2xl bg-slate-100/60 animate-pulse-slow"></span>
    </span>

    <h3 class="text-base font-bold text-slate-900">{{ $title }}</h3>

    @if($messageExpr)
        <p class="text-[13px] text-slate-500 mt-1.5 max-w-sm leading-relaxed" x-text="{{ $messageExpr }}"></p>
    @elseif($message)
        <p class="text-[13px] text-slate-500 mt-1.5 max-w-sm leading-relaxed">{{ $message }}</p>
    @endif

    @isset($actions)
        <div class="flex flex-wrap items-center justify-center gap-2 mt-5">
            {{ $actions }}
        </div>
    @endisset
</div>
