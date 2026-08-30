{{--
    Modal — Bootstrap modal with PropCid chrome.

        <button class="btn btn-primary" data-bs-toggle="modal" data-bs-target="#make-offer">Make offer</button>

        <x-pc.modal id="make-offer" title="Submit your offer" icon="cash-coin" size="md">
            ...form fields...
            <x-slot:footer>
                <button class="btn btn-outline-secondary" data-bs-dismiss="modal">Cancel</button>
                <button class="btn btn-primary">Send offer</button>
            </x-slot:footer>
        </x-pc.modal>
--}}
@props([
    'id',
    'title' => null,
    'subtitle' => null,
    'icon' => null,
    'tone' => 'brand',
    'size' => 'md',       // sm | md | lg | xl
    'scrollable' => false,
])

@php
    $sizeClass = ['sm' => 'modal-sm', 'md' => '', 'lg' => 'modal-lg', 'xl' => 'modal-xl'][$size] ?? '';
@endphp

<div class="modal fade" id="{{ $id }}" tabindex="-1" aria-labelledby="{{ $id }}-title" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered {{ $sizeClass }} @if($scrollable) modal-dialog-scrollable @endif">
        <div class="modal-content">

            @if($title)
                <div class="modal-header align-items-start">
                    <div class="d-flex align-items-start gap-2 min-w-0">
                        @if($icon)<span class="pc-notice__icon pc-tone-{{ $tone }}"><i class="bi bi-{{ $icon }}"></i></span>@endif
                        <div class="min-w-0">
                            <h5 class="modal-title pc-text-ink fw-bold" id="{{ $id }}-title" style="font-size:1rem">{{ $title }}</h5>
                            @if($subtitle)<p class="pc-text-xs pc-text-muted mb-0 mt-1">{{ $subtitle }}</p>@endif
                        </div>
                    </div>
                    <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                </div>
            @endif

            <div class="modal-body">{{ $slot }}</div>

            @isset($footer)
                <div class="modal-footer gap-2">{{ $footer }}</div>
            @endisset
        </div>
    </div>
</div>
