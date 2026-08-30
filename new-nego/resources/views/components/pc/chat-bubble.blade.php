{{--
    ChatBubble — negotiation room messaging.

        <x-pc.chat-bubble author="Anita Sharma" initials="AS" time="11:41" tone="green">
            I can do ₹53.8L if you close within 30 days.
        </x-pc.chat-bubble>

        <x-pc.chat-bubble own author="You" time="11:42">Let me check financing.</x-pc.chat-bubble>
        <x-pc.chat-bubble variant="ai" author="PropCid AI" time="11:42">Counter at ₹52.9L …</x-pc.chat-bubble>
        <x-pc.chat-bubble variant="system">Specialist Vikram Rao joined the room</x-pc.chat-bubble>
--}}
@props([
    'author' => null,
    'initials' => null,
    'time' => null,
    'own' => false,
    'variant' => null,     // null | ai | system
    'tone' => 'brand',
])

@if($variant === 'system')
    <div class="d-flex justify-content-center mb-2">
        <span class="pc-bubble pc-bubble--system px-3 py-1">{{ $slot }}</span>
    </div>
@else
    <div {{ $attributes->class(['pc-bubble-row', 'pc-bubble-row--own' => $own]) }}>
        @if($initials || $variant === 'ai')
            <x-pc.avatar size="sm" :tone="$variant === 'ai' ? 'violet' : $tone"
                         :initials="$variant === 'ai' ? 'AI' : $initials" />
        @endif

        <div class="pc-bubble @if($variant === 'ai') pc-bubble--ai @elseif($own) pc-bubble--own @else pc-bubble--them @endif">
            @if($author && ! $own)<p class="pc-bubble__name">{{ $author }}</p>@endif
            <div>{{ $slot }}</div>
            @if($time)<span class="pc-bubble__time">{{ $time }}</span>@endif
        </div>
    </div>
@endif
