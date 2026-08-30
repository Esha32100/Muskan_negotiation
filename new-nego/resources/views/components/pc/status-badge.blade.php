{{--
    StatusBadge — the single vocabulary for every state in PropCid.

        <x-pc.status-badge status="pending" />
        <x-pc.status-badge status="live" label="Negotiating" size="lg" />
        <x-pc.status-badge tone="violet" icon="patch-check">Specialist</x-pc.status-badge>

    Passing `status` picks the tone, icon and default label from the map below,
    so a "Pending verification" pill looks identical on every screen.
--}}
@props([
    'status' => null,
    'label' => null,
    'tone' => 'slate',
    'icon' => null,
    'dot' => false,
    'pulse' => false,
    'size' => 'md',
])

@php
    $map = [
        'pending'    => ['amber',  'hourglass-split',   'Pending'],
        'review'     => ['amber',  'eye',               'In review'],
        'verified'   => ['green',  'patch-check-fill',  'Verified'],
        'approved'   => ['green',  'check-circle-fill', 'Approved'],
        'accepted'   => ['green',  'check-circle-fill', 'Accepted'],
        'published'  => ['green',  'broadcast',         'Published'],
        'closed'     => ['green',  'trophy',            'Deal closed'],
        'rejected'   => ['red',    'x-circle-fill',     'Rejected'],
        'expired'    => ['red',    'clock-history',     'Expired'],
        'suspended'  => ['red',    'slash-circle',      'Suspended'],
        'disputed'   => ['red',    'exclamation-octagon', 'Disputed'],
        'live'       => ['red',    null,                'Live'],
        'negotiating'=> ['brand',  'arrow-left-right',  'Negotiating'],
        'countered'  => ['violet', 'arrow-repeat',      'Countered'],
        'scheduled'  => ['sky',    'calendar-check',    'Scheduled'],
        'draft'       => ['slate', 'pencil',            'Draft'],
        'info'        => ['slate', null,                'Info'],
    ];

    [$mappedTone, $mappedIcon, $mappedLabel] = $map[$status] ?? [$tone, $icon, $label];

    $tone = $map[$status][0] ?? $tone;
    $icon = $icon ?? $mappedIcon;
    $text = $label ?? ($slot->isNotEmpty() ? null : $mappedLabel);
    $dot = $dot || $status === 'live';
    $pulse = $pulse || $status === 'live';
@endphp

<span {{ $attributes->class(['pc-badge', 'pc-badge--lg' => $size === 'lg', 'pc-tone-' . $tone]) }}>
    @if($dot)<span class="pc-badge__dot @if($pulse) pc-badge__dot--pulse @endif"></span>@endif
    @if($icon)<i class="bi bi-{{ $icon }}"></i>@endif
    {{ $text }}{{ $slot }}
</span>
