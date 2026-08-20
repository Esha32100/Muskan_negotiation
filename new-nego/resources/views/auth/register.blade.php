@extends('layouts.auth')

@section('title', 'Create account · PropCid')

@section('header-link')
    <p class="text-[12.5px] text-slate-500">
        Already registered?
        <a href="{{ route('auth.login') }}" class="font-semibold text-brand-600 hover:text-brand-700">Sign in</a>
    </p>
@endsection

@section('content')
<div x-data="registerForm()">

    <h1 class="text-[26px] font-extrabold text-slate-900 tracking-tight">Create your account</h1>
    <p class="text-[13px] text-slate-500 mt-2">Two minutes to set up. No card required to start negotiating.</p>

    {{-- ── Role picker ──────────────────────────────────────────────────── --}}
    <fieldset class="mt-6">
        <legend class="text-xs font-semibold text-slate-700 mb-2">I am joining as a</legend>

        <div class="grid grid-cols-3 gap-2">
            @foreach([
                ['buyer', 'Buyer', 'I want to buy', 'home-modern'],
                ['seller', 'Seller', 'I want to sell', 'banknotes'],
                ['specialist', 'Specialist', 'I negotiate', 'users'],
            ] as [$value, $label, $hint, $icon])
                <button type="button" @click="form.role = '{{ $value }}'"
                        class="relative flex flex-col items-center gap-1.5 px-2 py-3 rounded-xl border text-center transition-all duration-150 active:scale-[.97]"
                        :class="form.role === '{{ $value }}'
                            ? 'border-brand-500 bg-brand-50 ring-4 ring-brand-500/10'
                            : 'border-slate-200 bg-white hover:border-slate-300 hover:bg-slate-50'">
                    <x-icon name="{{ $icon }}" class="w-4 h-4"
                            ::class="form.role === '{{ $value }}' ? 'text-brand-600' : 'text-slate-400'" />
                    <span class="text-[12px] font-bold"
                          :class="form.role === '{{ $value }}' ? 'text-brand-700' : 'text-slate-700'">{{ $label }}</span>
                    <span class="text-[10px] text-slate-400 leading-none">{{ $hint }}</span>
                </button>
            @endforeach
        </div>
    </fieldset>

    <form @submit.prevent="submit()" class="space-y-4 mt-5">

        <div>
            <x-input label="Full name" icon="user-circle" placeholder="Rohan Mehta" x-model="form.name"
                     ::class="errors.name ? 'border-rose-400' : ''" />
            <p x-show="errors.name" x-cloak class="mt-1.5 text-[11px] text-rose-600" x-text="errors.name"></p>
        </div>

        <div>
            <x-input label="Email address" type="email" icon="envelope" placeholder="you@example.com" x-model="form.email"
                     ::class="errors.email ? 'border-rose-400' : ''" />
            <p x-show="errors.email" x-cloak class="mt-1.5 text-[11px] text-rose-600" x-text="errors.email"></p>
        </div>

        {{-- Password + strength --}}
        <div>
            <label class="block text-xs font-semibold text-slate-700 mb-1.5">Password</label>
            <div class="relative">
                <x-icon name="lock-closed" class="absolute left-3 top-1/2 -translate-y-1/2 w-4 h-4 text-slate-400 pointer-events-none" />
                <input :type="show ? 'text' : 'password'" x-model="form.password" placeholder="At least 8 characters"
                       class="w-full h-11 pl-10 pr-11 rounded-xl bg-white border border-slate-200 shadow-sm text-sm
                              placeholder:text-slate-400 transition
                              focus:outline-none focus:ring-4 focus:ring-brand-500/15 focus:border-brand-500"
                       :class="errors.password ? 'border-rose-400' : ''">
                <button type="button" @click="show = !show"
                        class="absolute right-3 top-1/2 -translate-y-1/2 text-slate-400 hover:text-slate-600 transition">
                    <x-icon name="eye" class="w-4 h-4" />
                </button>
            </div>

            {{-- Strength meter --}}
            <div class="flex items-center gap-2 mt-2" x-show="form.password.length > 0" x-cloak>
                <div class="flex-1 flex gap-1">
                    <template x-for="i in 4" :key="i">
                        <span class="h-1 flex-1 rounded-full transition-colors duration-300"
                              :class="i <= strength().score ? strength().bar : 'bg-slate-200'"></span>
                    </template>
                </div>
                <span class="text-[10.5px] font-bold" :class="strength().text" x-text="strength().label"></span>
            </div>

            <p x-show="errors.password" x-cloak class="mt-1.5 text-[11px] text-rose-600" x-text="errors.password"></p>
        </div>

        {{-- Terms --}}
        <label class="flex items-start gap-2 cursor-pointer select-none pt-1">
            <input type="checkbox" x-model="form.terms" class="sr-only">
            <span class="w-4 h-4 mt-0.5 rounded-[5px] border flex items-center justify-center shrink-0 transition-all"
                  :class="form.terms ? 'bg-brand-500 border-brand-500' : 'border-slate-300 bg-white'">
                <svg class="w-2.5 h-2.5 text-white" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="3.5" x-show="form.terms">
                    <path stroke-linecap="round" stroke-linejoin="round" d="m4.5 12.75 6 6 9-13.5" />
                </svg>
            </span>
            <span class="text-[12px] text-slate-600 leading-snug">
                I agree to PropCid's <a href="#" class="font-semibold text-brand-600 hover:underline">Terms</a>
                and <a href="#" class="font-semibold text-brand-600 hover:underline">Privacy Policy</a>.
            </span>
        </label>
        <p x-show="errors.terms" x-cloak class="-mt-2 text-[11px] text-rose-600" x-text="errors.terms"></p>

        <x-button variant="primary" size="lg" block type="submit" ::disabled="loading">
            <span x-show="!loading">Create account</span>
            <span x-show="loading" x-cloak class="flex items-center gap-2">
                <svg class="w-4 h-4 animate-spin" viewBox="0 0 24 24" fill="none">
                    <circle class="opacity-25" cx="12" cy="12" r="10" stroke="currentColor" stroke-width="3"></circle>
                    <path class="opacity-90" fill="currentColor" d="M4 12a8 8 0 0 1 8-8V0C5.4 0 0 5.4 0 12h4Z"></path>
                </svg>
                Creating…
            </span>
        </x-button>
    </form>

    <x-toast />
</div>
@endsection

@push('scripts')
<script>
document.addEventListener('alpine:init', () => {
    Alpine.data('registerForm', () => ({
        form: { role: 'buyer', name: '', email: '', password: '', terms: false },
        errors: {},
        show: false,
        loading: false,
        toasts: [],
        toastSeq: 0,

        // Cheap client-side strength read-out — the real check belongs server-side.
        strength() {
            const p = this.form.password;
            let score = 0;
            if (p.length >= 8) score++;
            if (/[A-Z]/.test(p) && /[a-z]/.test(p)) score++;
            if (/\d/.test(p)) score++;
            if (/[^A-Za-z0-9]/.test(p)) score++;

            return [
                { score: 0, label: '', bar: 'bg-slate-200', text: 'text-slate-400' },
                { score: 1, label: 'Weak', bar: 'bg-rose-500', text: 'text-rose-600' },
                { score: 2, label: 'Fair', bar: 'bg-amber-500', text: 'text-amber-600' },
                { score: 3, label: 'Good', bar: 'bg-brand-500', text: 'text-brand-600' },
                { score: 4, label: 'Strong', bar: 'bg-emerald-500', text: 'text-emerald-600' },
            ][score];
        },

        validate() {
            this.errors = {};
            if (!this.form.name.trim()) this.errors.name = 'Tell us your name.';
            if (!this.form.email.trim()) this.errors.email = 'Enter your email address.';
            else if (!/^\S+@\S+\.\S+$/.test(this.form.email)) this.errors.email = 'That email address does not look right.';
            if (this.form.password.length < 8) this.errors.password = 'Use at least 8 characters.';
            if (!this.form.terms) this.errors.terms = 'Please accept the terms to continue.';
            return Object.keys(this.errors).length === 0;
        },

        // Stands in for POST /register.
        submit() {
            if (!this.validate()) { this.toast('error', 'Almost there', 'Fix the highlighted fields.'); return; }
            this.loading = true;
            setTimeout(() => {
                this.loading = false;
                this.toast('success', 'Account created', 'Setting up your workspace…');
                const target = {
                    buyer: '{{ route('buyer.dashboard') }}',
                    seller: '{{ route('seller.dashboard') }}',
                    specialist: '{{ route('specialist.dashboard') }}',
                }[this.form.role];
                setTimeout(() => { window.location.href = target; }, 900);
            }, 1200);
        },

        toastTones: {
            success: { chip: 'bg-emerald-50 text-emerald-600', bar: 'bg-emerald-500', path: 'M9 12.75 11.25 15 15 9.75M21 12a9 9 0 1 1-18 0 9 9 0 0 1 18 0Z' },
            error:   { chip: 'bg-rose-50 text-rose-600',       bar: 'bg-rose-500',    path: 'm9.75 9.75 4.5 4.5m0-4.5-4.5 4.5M21 12a9 9 0 1 1-18 0 9 9 0 0 1 18 0Z' },
            info:    { chip: 'bg-brand-50 text-brand-600',     bar: 'bg-brand-500',   path: 'm11.25 11.25.041-.02a.75.75 0 0 1 1.063.852l-.708 2.836a.75.75 0 0 0 1.063.853M21 12a9 9 0 1 1-18 0 9 9 0 0 1 18 0Z' },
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
