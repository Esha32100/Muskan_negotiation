@extends('layouts.auth')

@section('title', 'Sign in · PropCid')

@section('header-link')
    <p class="text-[12.5px] text-slate-500">
        New here?
        <a href="{{ route('auth.register') }}" class="font-semibold text-brand-600 hover:text-brand-700">Create an account</a>
    </p>
@endsection

@section('content')
<div x-data="loginForm()">

    <h1 class="text-[26px] font-extrabold text-slate-900 tracking-tight">Welcome back</h1>
    <p class="text-[13px] text-slate-500 mt-2">Sign in to pick up your negotiations where you left off.</p>

    {{-- Federated (UI only) --}}
    <div class="grid grid-cols-2 gap-2.5 mt-7">
        @foreach(['Google', 'Apple'] as $provider)
            <button type="button" @click="oauth('{{ $provider }}')"
                    class="h-11 rounded-xl border border-slate-200 bg-white text-[13px] font-semibold text-slate-700
                           flex items-center justify-center gap-2 transition-all hover:bg-slate-50 hover:border-slate-300 active:scale-[.98]">
                <span class="w-4 h-4 rounded-full bg-gradient-to-br from-slate-300 to-slate-400"></span>
                {{ $provider }}
            </button>
        @endforeach
    </div>

    <div class="flex items-center gap-3 my-6">
        <span class="flex-1 h-px bg-slate-200"></span>
        <span class="text-[11px] font-medium text-slate-400">or continue with email</span>
        <span class="flex-1 h-px bg-slate-200"></span>
    </div>

    <form @submit.prevent="submit()" class="space-y-4">
        <x-input label="Email address" type="email" icon="envelope" placeholder="you@example.com"
                 x-model="form.email" ::class="errors.email ? 'border-rose-400 ring-4 ring-rose-500/10' : ''" />
        <p x-show="errors.email" x-cloak class="-mt-2.5 text-[11px] text-rose-600 flex items-center gap-1">
            <x-icon name="exclamation-triangle" class="w-3 h-3" /><span x-text="errors.email"></span>
        </p>

        <div>
            <div class="flex items-center justify-between mb-1.5">
                <label class="text-xs font-semibold text-slate-700">Password</label>
                <a href="{{ route('auth.forgot') }}" class="text-[11px] font-semibold text-brand-600 hover:text-brand-700">Forgot password?</a>
            </div>

            <div class="relative">
                <x-icon name="lock-closed" class="absolute left-3 top-1/2 -translate-y-1/2 w-4 h-4 text-slate-400 pointer-events-none" />
                <input :type="show ? 'text' : 'password'" x-model="form.password" placeholder="••••••••"
                       class="w-full h-11 pl-10 pr-11 rounded-xl bg-white border border-slate-200 shadow-sm text-sm
                              placeholder:text-slate-400 transition
                              focus:outline-none focus:ring-4 focus:ring-brand-500/15 focus:border-brand-500"
                       :class="errors.password ? 'border-rose-400 ring-4 ring-rose-500/10' : ''">
                <button type="button" @click="show = !show"
                        class="absolute right-3 top-1/2 -translate-y-1/2 text-slate-400 hover:text-slate-600 transition"
                        :aria-label="show ? 'Hide password' : 'Show password'">
                    <x-icon name="eye" class="w-4 h-4" />
                </button>
            </div>

            <p x-show="errors.password" x-cloak class="mt-1.5 text-[11px] text-rose-600 flex items-center gap-1">
                <x-icon name="exclamation-triangle" class="w-3 h-3" /><span x-text="errors.password"></span>
            </p>
        </div>

        <label class="flex items-center gap-2 cursor-pointer select-none">
            <input type="checkbox" x-model="form.remember" class="sr-only">
            <span class="w-4 h-4 rounded-[5px] border flex items-center justify-center transition-all"
                  :class="form.remember ? 'bg-brand-500 border-brand-500' : 'border-slate-300 bg-white'">
                <svg class="w-2.5 h-2.5 text-white" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="3.5" x-show="form.remember">
                    <path stroke-linecap="round" stroke-linejoin="round" d="m4.5 12.75 6 6 9-13.5" />
                </svg>
            </span>
            <span class="text-[12.5px] text-slate-600">Keep me signed in for 30 days</span>
        </label>

        {{-- The component's own `loading` prop is server-side; the client-side spinner
             lives in the slot so Alpine can drive it. --}}
        <x-button variant="primary" size="lg" block type="submit" ::disabled="loading" class="mt-2">
            <span x-show="!loading">Sign in</span>
            <span x-show="loading" x-cloak class="flex items-center gap-2">
                <svg class="w-4 h-4 animate-spin" viewBox="0 0 24 24" fill="none">
                    <circle class="opacity-25" cx="12" cy="12" r="10" stroke="currentColor" stroke-width="3"></circle>
                    <path class="opacity-90" fill="currentColor" d="M4 12a8 8 0 0 1 8-8V0C5.4 0 0 5.4 0 12h4Z"></path>
                </svg>
                Signing in…
            </span>
        </x-button>
    </form>

    {{-- Demo hint — this is a prototype, so make the "credentials" obvious --}}
    <div class="mt-6 rounded-xl bg-slate-50 ring-1 ring-slate-100 p-3.5">
        <p class="text-[11px] font-bold text-slate-600 mb-2 flex items-center gap-1.5">
            <x-icon name="information-circle" class="w-3.5 h-3.5 text-slate-400" />
            Prototype — pick a workspace to explore
        </p>
        <div class="grid grid-cols-3 gap-1.5">
            @foreach([
                ['Buyer', 'buyer.dashboard', 'bg-brand-50 text-brand-700 hover:bg-brand-100'],
                ['Seller', 'seller.dashboard', 'bg-emerald-50 text-emerald-700 hover:bg-emerald-100'],
                ['Specialist', 'specialist.dashboard', 'bg-violet-50 text-violet-700 hover:bg-violet-100'],
            ] as [$label, $target, $classes])
                <a href="{{ route($target) }}"
                   class="h-8 rounded-lg text-[11.5px] font-bold flex items-center justify-center transition {{ $classes }}">
                    {{ $label }}
                </a>
            @endforeach
        </div>
    </div>

    <x-toast />
</div>
@endsection

@push('scripts')
<script>
document.addEventListener('alpine:init', () => {
    Alpine.data('loginForm', () => ({
        form: { email: '', password: '', remember: true },
        errors: {},
        show: false,
        loading: false,
        toasts: [],
        toastSeq: 0,

        validate() {
            this.errors = {};
            if (!this.form.email.trim()) this.errors.email = 'Enter your email address.';
            else if (!/^\S+@\S+\.\S+$/.test(this.form.email)) this.errors.email = 'That email address does not look right.';
            if (!this.form.password) this.errors.password = 'Enter your password.';
            else if (this.form.password.length < 6) this.errors.password = 'Passwords are at least 6 characters.';
            return Object.keys(this.errors).length === 0;
        },

        // Stands in for POST /login — swap for a real form submit.
        submit() {
            if (!this.validate()) { this.toast('error', 'Check the form', 'A couple of fields need attention.'); return; }
            this.loading = true;
            setTimeout(() => {
                this.loading = false;
                this.toast('success', 'Signed in', 'Taking you to your dashboard…');
                setTimeout(() => { window.location.href = '{{ route('buyer.dashboard') }}'; }, 900);
            }, 1100);
        },

        oauth(provider) { this.toast('info', provider + ' sign-in', 'Federated login is UI-only in this prototype.'); },

        toastTones: {
            success: { chip: 'bg-emerald-50 text-emerald-600', bar: 'bg-emerald-500', path: 'M9 12.75 11.25 15 15 9.75M21 12a9 9 0 1 1-18 0 9 9 0 0 1 18 0Z' },
            error:   { chip: 'bg-rose-50 text-rose-600',       bar: 'bg-rose-500',    path: 'm9.75 9.75 4.5 4.5m0-4.5-4.5 4.5M21 12a9 9 0 1 1-18 0 9 9 0 0 1 18 0Z' },
            info:    { chip: 'bg-brand-50 text-brand-600',     bar: 'bg-brand-500',   path: 'm11.25 11.25.041-.02a.75.75 0 0 1 1.063.852l-.708 2.836a.75.75 0 0 0 1.063.853l.041-.021M21 12a9 9 0 1 1-18 0 9 9 0 0 1 18 0Zm-9-3.75h.008v.008H12V8.25Z' },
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
