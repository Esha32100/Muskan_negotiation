{{--
    MessageBubble — renders every message type in the room.

    types: buyer | seller | system | offer | accepted | rejected | video-call-started

    IMPORTANT: this component emits exactly ONE root element so it can be dropped
    straight inside <template x-for="m in messages">.

    Alignment follows the *viewer*: whoever the role toggle says you are sits on the
    right. System-ish messages are always centred.
--}}
@props(['msg' => 'm'])

@php $m = $msg; @endphp

<div class="animate-msg-in" :class="isSystem({{ $m }}) ? 'flex justify-center' : (isMine({{ $m }}) ? 'flex justify-end' : 'flex justify-start')">

    {{-- ── System / accepted / rejected / call notices: centred pills ───────── --}}
    <template x-if="isSystem({{ $m }})">
        <div class="max-w-[85%] my-1">
            <div class="flex items-center gap-2 px-3.5 py-2 rounded-full text-[11px] font-medium ring-1 ring-inset"
                 :class="{
                    'bg-slate-100 text-slate-500 ring-slate-200': {{ $m }}.type === 'system',
                    'bg-emerald-50 text-emerald-700 ring-emerald-200': {{ $m }}.type === 'accepted',
                    'bg-rose-50 text-rose-700 ring-rose-200': {{ $m }}.type === 'rejected',
                    'bg-violet-50 text-violet-700 ring-violet-200': {{ $m }}.type === 'video-call-started',
                 }">
                <svg class="w-3.5 h-3.5 shrink-0" fill="none" viewBox="0 0 24 24" stroke-width="2" stroke="currentColor">
                    <path stroke-linecap="round" stroke-linejoin="round" :d="systemIcon({{ $m }}.type)" />
                </svg>
                <span x-text="{{ $m }}.text"></span>
                <span class="text-[10px] opacity-60 shrink-0" x-text="{{ $m }}.at"></span>
            </div>
        </div>
    </template>

    {{-- ── Offer cards ─────────────────────────────────────────────────────── --}}
    <template x-if="{{ $m }}.type === 'offer'">
        <div class="flex items-end gap-2 max-w-[92%]" :class="isMine({{ $m }}) ? 'flex-row-reverse' : 'flex-row'">
            <x-avatar size="sm" :initials-expr="'participant(' . $m . '.sender).initials'"
                      :color-expr="'avatarTone(' . $m . '.sender)'" class="mb-1 hidden sm:inline-flex" />

            <div class="min-w-0">
                <div class="flex items-center gap-1.5 mb-1 px-0.5" :class="isMine({{ $m }}) ? 'justify-end' : 'justify-start'">
                    <span class="text-[11px] font-semibold text-slate-600" x-text="participant({{ $m }}.sender).name"></span>
                    <span class="text-[10px] text-slate-400" x-text="{{ $m }}.at"></span>
                </div>

                <x-offer-card :offer="'offerOf(' . $m . ')'" variant="chat" />

                {{-- Quick-respond strip, only on the live offer coming from the other side --}}
                <div class="mt-1.5 flex gap-1.5" :class="isMine({{ $m }}) ? 'justify-end' : 'justify-start'"
                     x-show="isLiveOffer({{ $m }}) && ! isMine({{ $m }}) && isOpen()">
                    <x-button size="xs" variant="success" icon="check" @click="openAccept()">Accept</x-button>
                    <x-button size="xs" variant="outline" icon="arrow-path" @click="openCounter()">Counter</x-button>
                    <x-button size="xs" variant="ghost" @click="openReject()">Reject</x-button>
                </div>
            </div>
        </div>
    </template>

    {{-- ── Plain text messages ─────────────────────────────────────────────── --}}
    <template x-if="{{ $m }}.type === 'buyer' || {{ $m }}.type === 'seller'">
        <div class="flex items-end gap-2 max-w-[85%] sm:max-w-[72%]" :class="isMine({{ $m }}) ? 'flex-row-reverse' : 'flex-row'">
            <x-avatar size="sm" :initials-expr="'participant(' . $m . '.sender).initials'"
                      :color-expr="'avatarTone(' . $m . '.sender)'" class="mb-1 hidden sm:inline-flex" />

            <div class="min-w-0">
                <div class="flex items-center gap-1.5 mb-1 px-1" :class="isMine({{ $m }}) ? 'justify-end' : 'justify-start'">
                    <span class="text-[11px] font-semibold text-slate-600" x-text="participant({{ $m }}.sender).name"></span>
                    <span class="text-[10px] text-slate-400" x-text="{{ $m }}.at"></span>
                </div>

                <div class="px-3.5 py-2.5 text-[13px] leading-relaxed shadow-sm transition-shadow hover:shadow-md"
                     :class="isMine({{ $m }})
                        ? 'bg-brand-500 text-white rounded-2xl rounded-br-md'
                        : 'bg-white text-slate-700 ring-1 ring-slate-900/5 rounded-2xl rounded-bl-md'">
                    <p class="whitespace-pre-wrap break-words" x-text="{{ $m }}.text"></p>

                    {{-- Delivery receipt — only on your own messages --}}
                    <div class="flex items-center justify-end gap-1 mt-1 -mb-0.5" x-show="isMine({{ $m }})">
                        <span class="text-[9px] text-white/70" x-text="{{ $m }}.at"></span>
                        <svg class="w-3.5 h-3.5" :class="{{ $m }}.state === 'seen' ? 'text-sky-200' : 'text-white/60'"
                             fill="none" viewBox="0 0 24 24" stroke-width="2.5" stroke="currentColor">
                            <path stroke-linecap="round" stroke-linejoin="round" d="m3 13 3.5 3.5L13 10" x-show="{{ $m }}.state !== 'sent'" />
                            <path stroke-linecap="round" stroke-linejoin="round" d="m9 13 3.5 3.5L21 8" />
                        </svg>
                    </div>
                </div>
            </div>
        </div>
    </template>
</div>
