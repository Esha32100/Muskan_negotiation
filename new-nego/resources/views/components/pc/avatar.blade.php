{{--
    Avatar — initials chip, or an image when `src` is given.

        <x-pc.avatar initials="VR" tone="violet" size="lg" verified />
--}}
@props([
    'initials' => '',
    'src' => null,
    'alt' => '',
    'tone' => 'brand',
    'size' => 'md',       // sm | md | lg | xl
    'verified' => false,
])

<span {{ $attributes->class(['position-relative d-inline-block']) }}>
    <span class="pc-avatar pc-avatar--{{ $size }} pc-tone-{{ $tone }}">
        @if($src)<img src="{{ $src }}" alt="{{ $alt }}">@else{{ $initials }}@endif
    </span>

    @if($verified)
        <span class="position-absolute bottom-0 end-0 translate-middle-x rounded-circle bg-white d-grid"
              style="width:16px;height:16px;place-items:center" title="Verified">
            <i class="bi bi-patch-check-fill text-primary" style="font-size:.75rem"></i>
        </span>
    @endif
</span>
