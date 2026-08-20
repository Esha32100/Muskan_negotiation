@extends('layouts.auth')

@section('title', 'Reset password · PropCid')

@section('header-link')
    <a href="{{ route('auth.login') }}" class="inline-flex items-center gap-1.5 text-[12.5px] font-semibold text-slate-500 hover:text-slate-800 transition">
        <x-icon name="chevron-left" class="w-3.5 h-3.5" stroke="2.4" />
        Back to sign in
    </a>
@endsection

@section('content')
<div x-data="forgotForm()">

    {{-- ── Request state ────────────────────────────────────────────────── --}}
    <template x-if="!sent">
        <div>
            <span class="inline-flex w-12 h-12 rounded-2xl bg-brand-50 text-brand-600 items-center justify-center mb-5">
                <x-icon name="lock-closed" class="w-5 h-5" />
            </span>

            <h1 class="text-[26px] font-extrabold text-slate-900 tracking-tight">Reset your password</h1>
            <p class="text-[13px] text-slate-500 mt-2 leading-relaxed">
                Enter the email on your account and we'll send a secure link to set a new password.
                The link stays valid for 60 minutes.
            </p>

            <form @submit.prevent="submit()" class="space-y-4 mt-7">
                <div>
                    <x-input label="Email address" type="email" icon="envelope" placeholder="you@example.com"
                             x-model="email" ::class="error ? 'border-rose-400' : ''" />
                    <p x-show="error" x-cloak class="mt-1.5 text-[11px] text-rose-600 flex items-center gap-1">
                        <x-icon name="exclamation-triangle" class="w-3 h-3" /><span x-text="error"></span>
                    </p>
                </div>

                <x-button variant="primary" size="lg" block type="submit" ::disabled="loading">
                    <span x-show="!loading">Send reset link</span>
                    <span x-show="loading" x-cloak class="flex items-center gap-2">
                        <svg class="w-4 h-4 animate-spin" viewBox="0 0 24 24" fill="none">
                            <circle class="opacity-25" cx="12" cy="12" r="10" stroke="currentColor" stroke-width="3"></circle>
                            <path class="opacity-90" fill="currentColor" d="M4 12a8 8 0 0 1 8-8V0C5.4 0 0 5.4 0 12h4Z"></path>
                        </svg>
                        Sending…
                    </span>
                </x-button>
            </form>
        </div>
    </template>

    {{-- ── Sent state ───────────────────────────────────────────────────── --}}
    <template x-if="sent">
        <div class="animate-rise">
            <span class="inline-flex w-12 h-12 rounded-2xl bg-emerald-50 text-emerald-600 items-center justify-center mb-5">
                <x-icon name="envelope" class="w-5 h-5" />
            </span>

            <h1 class="text-[26px] font-extrabold text-slate-900 tracking-tight">Check your inbox</h1>
            <p class="text-[13px] text-slate-500 mt-2 leading-relaxed">
                We sent a reset link to <span class="font-semibold text-slate-800" x-text="email"></span>.
                It can take a minute to arrive — check spam if you don't see it.
            </p>

            <div class="mt-6 rounded-xl bg-slate-50 ring-1 ring-slate-100 p-4">
                <p class="text-[12px] font-semibold text-slate-700 mb-1">Didn't get the email?</p>
                <p class="text-[11.5px] text-slate-500 leading-snug">
                    Make sure the address is right, then resend. Repeated requests invalidate earlier links.
                </p>

                <div class="flex items-center gap-2 mt-3.5">
                    <x-button variant="outline" size="sm" icon="arrow-path" ::disabled="cooldown > 0" @click="resend()">
                        <span x-show="cooldown === 0">Resend link</span>
                        <span x-show="cooldown > 0" x-cloak>Resend in <span x-text="cooldown"></span>s</span>
                    </x-button>

                    <button type="button" @click="sent = false; error = ''"
                            class="text-[12px] font-semibold text-slate-500 hover:text-slate-800 transition">
                        Use a different email
                    </button>
                </div>
            </div>

            <a href="{{ route('auth.login') }}"
               class="mt-6 inline-flex items-center gap-1.5 text-[12.5px] font-semibold text-brand-600 hover:text-brand-700">
                <x-icon name="chevron-left" class="w-3.5 h-3.5" stroke="2.4" />
                Back to sign in
            </a>
        </div>
    </template>

    <x-toast />
</div>
@endsection

@push('scripts')
<script>
document.addEventListener('alpine:init', () => {
    Alpine.data('forgotForm', () => ({
        email: '',
        error: '',
        sent: false,
        loading: false,
        cooldown: 0,
        timer: null,
        toasts: [],
        toastSeq: 0,

        // Stands in for POST /forgot-password.
        submit() {
            this.error = '';
            if (!this.email.trim()) { this.error = 'Enter your email address.'; return; }
            if (!/^\S+@\S+\.\S+$/.test(this.email)) { this.error = 'That email address does not look right.'; return; }

            this.loading = true;
            setTimeout(() => {
                this.loading = false;
                this.sent = true;
                this.startCooldown();
                this.toast('success', 'Reset link sent', 'Check ' + this.email);
            }, 1100);
        },

        resend() {
            if (this.cooldown > 0) return;
            this.startCooldown();
            this.toast('info', 'Link resent', 'Earlier links are now invalid.');
        },

        startCooldown() {
            this.cooldown = 30;
            clearInterval(this.timer);
            this.timer = setInterval(() => {
                this.cooldown--;
                if (this.cooldown <= 0) clearInterval(this.timer);
            }, 1000);
        },

        destroy() { clearInterval(this.timer); },

        toastTones: {
            success: { chip: 'bg-emerald-50 text-emerald-600', bar: 'bg-emerald-500', path: 'M9 12.75 11.25 15 15 9.75M21 12a9 9 0 1 1-18 0 9 9 0 0 1 18 0Z' },
            info:    { chip: 'bg-brand-50 text-brand-600',     bar: 'bg-brand-500',   path: 'M21.75 6.75v10.5a2.25 2.25 0 0 1-2.25 2.25h-15a2.25 2.25 0 0 1-2.25-2.25V6.75m19.5 0A2.25 2.25 0 0 0 19.5 4.5h-15a2.25 2.25 0 0 0-2.25 2.25' },
        },
        toast(type, title, message = '', duration = 3600) {
            const id = ++this.toastSeq;
            this.toasts.push({ id, title, message, duration, visible: false, tone: this.toastTones[type] });
            this.$nextTick(() => { const t = this.toasts.find(x => x.id === id); if (t) t.visible = true; });
            setTimeout(() => this.dismissToast(id), duration);
        },
        dismissToast(id) {
            const t = this.toasts.find(x => x.id === id);
            if (!t) return;
            t.visible = false;
            setTimeout(() => { this.toasts = this.toasts.filter(x => x.id !== id); }, 250);
        },
    }));
});
</script>
@endpush
