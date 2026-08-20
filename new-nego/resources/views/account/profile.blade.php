@extends('layouts.dashboard')

@section('title', 'Profile · PropCid')
@section('role', 'buyer')

@section('content')
<div x-data="profilePage()" class="px-4 sm:px-6 lg:px-8 py-6 max-w-[1200px] mx-auto">

    <x-page-header title="Profile" subtitle="How you appear to sellers, buyers and specialists."
                   :crumbs="[['Account', null], ['Profile', null]]">
        <x-slot:actions>
            <x-button variant="outline" size="md" x-show="editing" @click="cancel()">Cancel</x-button>
            <x-button variant="primary" size="md" icon="pencil-square" x-show="!editing" @click="editing = true">Edit profile</x-button>
            <x-button variant="primary" size="md" icon="check" x-show="editing" @click="save()">Save changes</x-button>
        </x-slot:actions>
    </x-page-header>

    {{-- ══════════════ Cover + identity ══════════════ --}}
    <section class="rounded-2xl bg-white ring-1 ring-slate-900/5 shadow-sm overflow-hidden mb-4">
        {{-- Cover. Only the avatar is allowed to overlap it: the row used to carry
             -mt-10 as a whole, which dragged the name, badges and stat block up onto
             the gradient where they were unreadable. --}}
        <div class="h-24 sm:h-28 bg-gradient-to-br from-brand-500 via-brand-500 to-violet-600 relative">
            <span class="pointer-events-none absolute -top-10 right-10 w-40 h-40 rounded-full bg-white/10 blur-2xl"></span>
            <span class="pointer-events-none absolute -bottom-16 -left-8 w-48 h-48 rounded-full bg-white/5 blur-2xl"></span>

            <button type="button" x-show="editing" x-cloak
                    @click="toast('info', 'Cover image', 'Point this at your media endpoint.')"
                    class="absolute top-3 right-3 h-8 px-3 rounded-lg bg-white/15 backdrop-blur text-white text-[11.5px] font-semibold
                           flex items-center gap-1.5 transition hover:bg-white/25">
                <x-icon name="pencil-square" class="w-3.5 h-3.5" />Change cover
            </button>
        </div>

        <div class="px-4 sm:px-5 pb-5">
            <div class="flex flex-col sm:flex-row sm:items-end gap-4">

                {{-- Avatar — the one element that straddles the cover --}}
                <div class="relative -mt-12 sm:-mt-14 shrink-0">
                    <span class="w-20 h-20 sm:w-24 sm:h-24 rounded-2xl bg-brand-50 text-brand-600 ring-4 ring-white shadow-sm
                                 flex items-center justify-center text-[24px] sm:text-[28px] font-extrabold"
                          x-text="form.initials"></span>
                    <button type="button" x-show="editing" x-cloak
                            @click="toast('info', 'Upload photo', 'Point this at your media endpoint.')"
                            class="absolute -bottom-1 -right-1 w-7 h-7 rounded-lg bg-slate-900 text-white flex items-center justify-center shadow-lg hover:bg-slate-800 transition">
                        <x-icon name="pencil-square" class="w-3.5 h-3.5" />
                    </button>
                </div>

                {{-- Identity --}}
                <div class="min-w-0 flex-1 sm:pb-1">
                    <div class="flex items-center gap-2 flex-wrap">
                        <h2 class="text-[19px] sm:text-[22px] font-extrabold text-slate-900 tracking-tight truncate"
                            x-text="form.name"></h2>
                        <x-badge color="green" size="sm" icon="shield-check">Verified</x-badge>
                        <x-badge color="brand" size="sm">Buyer</x-badge>
                    </div>

                    <p class="text-[12.5px] text-slate-500 mt-1 flex items-center gap-1.5 flex-wrap">
                        <span class="flex items-center gap-1">
                            <x-icon name="map-pin" class="w-3.5 h-3.5 text-slate-400" />
                            <span x-text="form.city"></span>
                        </span>
                        <span class="text-slate-300">·</span>
                        <span>member since Mar 2025</span>
                        <span class="text-slate-300">·</span>
                        <span class="flex items-center gap-1 text-emerald-600 font-semibold">
                            <span class="w-1.5 h-1.5 rounded-full bg-emerald-500"></span>Active now
                        </span>
                    </p>
                </div>

                {{-- Track record --}}
                <dl class="grid grid-cols-3 gap-2 sm:flex sm:items-center sm:gap-2 sm:pb-1 shrink-0">
                    @foreach([
                        ['11',  'Offers',  'paper-airplane'],
                        ['2',   'Closed',  'check-circle'],
                        ['4.8', 'Rating',  'star'],
                    ] as [$v, $l, $icon])
                        <div class="rounded-xl bg-slate-50 ring-1 ring-slate-100 px-3 py-2 text-center min-w-[4.5rem]">
                            <dt class="text-[17px] font-extrabold text-slate-900 leading-none tabular-nums">{{ $v }}</dt>
                            <dd class="text-[10px] text-slate-400 font-semibold mt-1 flex items-center justify-center gap-1">
                                <x-icon :name="$icon" class="w-2.5 h-2.5" />{{ $l }}
                            </dd>
                        </div>
                    @endforeach
                </dl>
            </div>
        </div>
    </section>

    <div class="grid lg:grid-cols-3 gap-4">
        {{-- ══════════════ Details ══════════════ --}}
        <div class="lg:col-span-2 min-w-0 space-y-4">
            <section class="rounded-2xl bg-white ring-1 ring-slate-900/5 shadow-sm p-5">
                <h2 class="text-[13.5px] font-bold text-slate-900 mb-4">Personal details</h2>

                <div class="grid sm:grid-cols-2 gap-4">
                    <x-input label="Full name" x-model="form.name" ::disabled="!editing" icon="user-circle" />
                    <x-input label="Email address" type="email" x-model="form.email" ::disabled="!editing" icon="envelope" />
                    <x-input label="Phone" x-model="form.phone" ::disabled="!editing" icon="phone" />
                    <x-input label="City" x-model="form.city" ::disabled="!editing" icon="map-pin" />
                </div>

                <div class="mt-4">
                    <x-input label="About you" textarea rows="3" optional x-model="form.bio" ::disabled="!editing"
                             placeholder="A short note sellers will see alongside your offers." />
                </div>
            </section>

            <section class="rounded-2xl bg-white ring-1 ring-slate-900/5 shadow-sm p-5">
                <h2 class="text-[13.5px] font-bold text-slate-900 mb-1">Buying preferences</h2>
                <p class="text-[11.5px] text-slate-400 mb-4">Used to match you with listings and specialists.</p>

                <div class="grid sm:grid-cols-2 gap-4">
                    <x-input label="Budget from" prefix="₹" suffix="Lakh" type="number" x-model="form.budgetMin" ::disabled="!editing" />
                    <x-input label="Budget to" prefix="₹" suffix="Lakh" type="number" x-model="form.budgetMax" ::disabled="!editing" />
                </div>

                <div class="mt-4">
                    <p class="text-xs font-semibold text-slate-700 mb-2">Preferred localities</p>
                    <div class="flex flex-wrap gap-1.5">
                        <template x-for="l in form.localities" :key="l">
                            <span class="inline-flex items-center gap-1 h-7 pl-2.5 pr-1.5 rounded-lg bg-brand-50 ring-1 ring-brand-100 text-[11.5px] font-semibold text-brand-700">
                                <span x-text="l"></span>
                                <button type="button" x-show="editing" @click="form.localities = form.localities.filter(x => x !== l)"
                                        class="w-4 h-4 rounded text-brand-400 hover:text-brand-700 flex items-center justify-center">
                                    <x-icon name="x-mark" class="w-3 h-3" stroke="2.6" />
                                </button>
                            </span>
                        </template>

                        <button type="button" x-show="editing" @click="addLocality()"
                                class="inline-flex items-center gap-1 h-7 px-2.5 rounded-lg border border-dashed border-slate-300 text-[11.5px] font-semibold text-slate-500 hover:border-brand-400 hover:text-brand-600 transition">
                            <x-icon name="plus-circle" class="w-3.5 h-3.5" />
                            Add
                        </button>
                    </div>
                </div>
            </section>
        </div>

        {{-- ══════════════ Side ══════════════ --}}
        <div class="space-y-4">
            <section class="rounded-2xl bg-white ring-1 ring-slate-900/5 shadow-sm p-5">
                <h2 class="text-[13.5px] font-bold text-slate-900 mb-3.5">Verification</h2>
                <ul class="space-y-2.5">
                    @foreach([
                        ['Email address', true, 'envelope'],
                        ['Phone number', true, 'phone'],
                        ['Government ID', true, 'shield-check'],
                        ['Income proof', false, 'document-text'],
                    ] as [$label, $done, $icon])
                        <li class="flex items-center gap-2.5">
                            <span class="w-7 h-7 rounded-lg flex items-center justify-center shrink-0
                                         {{ $done ? 'bg-emerald-50 text-emerald-600' : 'bg-slate-100 text-slate-400' }}">
                                <x-icon :name="$icon" class="w-3.5 h-3.5" />
                            </span>
                            <span class="flex-1 text-[12.5px] font-medium text-slate-700">{{ $label }}</span>
                            @if($done)
                                <x-icon name="check-circle" class="w-4 h-4 text-emerald-500" />
                            @else
                                <button type="button" @click="toast('info', 'Verification', 'Wire this to your KYC flow.')"
                                        class="text-[11px] font-bold text-brand-600 hover:text-brand-700">Verify</button>
                            @endif
                        </li>
                    @endforeach
                </ul>

                <div class="mt-4 pt-3.5 border-t border-slate-100">
                    <div class="flex items-center justify-between mb-1.5">
                        <span class="text-[11.5px] font-semibold text-slate-600">Profile strength</span>
                        <span class="text-[11.5px] font-bold text-slate-900">75%</span>
                    </div>
                    <div class="h-1.5 rounded-full bg-slate-100 overflow-hidden">
                        <div class="h-full rounded-full bg-brand-500 transition-[width] duration-700" style="width: 75%"></div>
                    </div>
                    <p class="text-[10.5px] text-slate-400 mt-2">Verified buyers get responses 2.4× faster.</p>
                </div>
            </section>

            <section class="rounded-2xl bg-white ring-1 ring-slate-900/5 shadow-sm p-5">
                <h2 class="text-[13.5px] font-bold text-slate-900 mb-3.5">Recent activity</h2>
                <ul class="space-y-3">
                    @foreach([
                        ['Counter received on PRC-2291', '2 min ago', 'bg-amber-50 text-amber-600', 'arrow-path'],
                        ['Offer sent on PRC-3390', '6 hr ago', 'bg-brand-50 text-brand-600', 'paper-airplane'],
                        ['Deal closed — PRC-8823', '2 days ago', 'bg-emerald-50 text-emerald-600', 'check-circle'],
                        ['Joined video call', '5 days ago', 'bg-violet-50 text-violet-600', 'video-camera'],
                    ] as [$label, $time, $chip, $icon])
                        <li class="flex gap-2.5">
                            <span class="w-7 h-7 rounded-lg {{ $chip }} flex items-center justify-center shrink-0">
                                <x-icon :name="$icon" class="w-3.5 h-3.5" />
                            </span>
                            <div class="min-w-0">
                                <p class="text-[12px] font-medium text-slate-700 leading-snug">{{ $label }}</p>
                                <p class="text-[10.5px] text-slate-400 mt-0.5">{{ $time }}</p>
                            </div>
                        </li>
                    @endforeach
                </ul>
            </section>
        </div>
    </div>
</div>
@endsection

@push('scripts')
<script>
document.addEventListener('alpine:init', () => {
    Alpine.data('profilePage', () => ({
        editing: false,
        form: {
            name: 'Rohan Mehta', initials: 'RM', email: 'rohan.mehta@example.com',
            phone: '+91 98200 41123', city: 'Mumbai, Maharashtra',
            bio: 'Looking for a 3BHK near the Bandra seafront. Loan pre-approved, can close in 45 days.',
            budgetMin: 45, budgetMax: 60,
            localities: ['Bandra West', 'Khar', 'Santacruz West'],
        },
        snapshot: null,

        init() { this.snapshot = JSON.parse(JSON.stringify(this.form)); },

        addLocality() {
            const pool = ['Juhu', 'Powai', 'Andheri West', 'Worli', 'Lower Parel'];
            const next = pool.find(p => !this.form.localities.includes(p));
            if (next) this.form.localities.push(next);
        },

        cancel() { this.form = JSON.parse(JSON.stringify(this.snapshot)); this.editing = false; },

        // Stands in for PATCH /profile.
        save() {
            this.snapshot = JSON.parse(JSON.stringify(this.form));
            this.editing = false;
            this.toast('success', 'Profile saved', 'Your details are up to date.');
        },
    }));
});
</script>
@endpush
