{{--
    Final deal summary — the closing screen for an accepted negotiation.
    Shared shape with the seller's agreement view; only the framing differs.
--}}
@extends('layouts.dashboard')

@section('title', 'Deal summary · PropCid')
@section('role', 'buyer')

@section('content')
<div x-data="dealSummary()" class="px-4 sm:px-6 lg:px-8 py-6 max-w-[1200px] mx-auto">

    <x-page-header title="Deal summary" badge="Closed" badge-color="green"
                   subtitle="PRC-8823 · 3BHK Lakefront Home, Gachibowli — agreed on 12 Aug 2026."
                   :crumbs="[['Buyer', route('buyer.dashboard')], ['Negotiations', route('buyer.negotiations')], ['Deal summary', null]]">
        <x-slot:actions>
            <x-button variant="outline" size="md" icon="arrow-down-tray" @click="window.print()">Download</x-button>
            <x-button variant="primary" size="md" icon="document-text" as="a" href="{{ route('negotiation.agreement') }}">
                View agreement
            </x-button>
        </x-slot:actions>
    </x-page-header>

    {{-- ══════════════ Result banner ══════════════ --}}
    <section class="relative overflow-hidden rounded-2xl bg-gradient-to-br from-emerald-500 to-emerald-600 text-white p-5 sm:p-7 mb-4">
        <span class="pointer-events-none absolute -top-16 -right-10 w-56 h-56 rounded-full bg-white/10 blur-2xl"></span>

        <div class="relative flex flex-wrap items-end justify-between gap-5">
            <div>
                <span class="inline-flex items-center gap-1.5 h-7 px-3 rounded-full bg-white/15 backdrop-blur text-[11px] font-bold">
                    <x-icon name="check-circle" class="w-3.5 h-3.5" />
                    Deal completed
                </span>
                <p class="text-[11px] uppercase tracking-wider text-white/70 font-bold mt-4">Final agreed price</p>
                <p class="text-[42px] sm:text-[52px] font-extrabold leading-none tracking-tight mt-1">₹47.5L</p>
                <p class="text-[13px] text-white/80 mt-2">
                    Listed at ₹50L · you saved <span class="font-bold text-white">₹2.5L (5.0%)</span>
                </p>
            </div>

            <dl class="grid grid-cols-3 gap-3 sm:gap-5">
                @foreach([['3', 'Rounds'], ['2 days', 'To close'], ['₹0.95L', 'Token due']] as [$value, $label])
                    <div class="rounded-xl bg-white/10 backdrop-blur px-3.5 py-3 text-center min-w-[5rem]">
                        <dt class="text-[17px] font-extrabold leading-none">{{ $value }}</dt>
                        <dd class="text-[10px] text-white/65 font-medium mt-1.5">{{ $label }}</dd>
                    </div>
                @endforeach
            </dl>
        </div>
    </section>

    <div class="grid lg:grid-cols-3 gap-4">

        {{-- ══════════════ Left: property, journey, schedule ══════════════ --}}
        {{-- min-w-0: grid children default to min-width:auto, which would let the
             payment table's min-width push the whole page wide instead of
             scrolling inside its own card. --}}
        <div class="lg:col-span-2 min-w-0 space-y-4">

            {{-- Property --}}
            <section class="rounded-2xl bg-white ring-1 ring-slate-900/5 shadow-sm overflow-hidden">
                <div class="flex flex-col sm:flex-row">
                    <div class="sm:w-56 h-40 sm:h-auto bg-slate-100 shrink-0">
                        <img src="https://images.unsplash.com/photo-1600566753190-17f0baa2a6c3?auto=format&fit=crop&w=600&q=70"
                             alt="3BHK Lakefront Home" onerror="this.remove()" class="w-full h-full object-cover">
                    </div>

                    <div class="flex-1 p-5 min-w-0">
                        <h2 class="text-[16px] font-bold text-slate-900">3BHK Lakefront Home</h2>
                        <p class="flex items-center gap-1 text-[12px] text-slate-500 mt-1">
                            <x-icon name="map-pin" class="w-3.5 h-3.5 text-slate-400" />
                            Gachibowli, Hyderabad · PRC-8823
                        </p>

                        <dl class="grid grid-cols-2 sm:grid-cols-4 gap-3 mt-5 pt-4 border-t border-slate-100">
                            @foreach([
                                ['Type', 'Apartment · 3BHK'], ['Carpet area', '1,620 sq.ft'],
                                ['Possession', 'Ready to move'], ['Parking', '2 covered'],
                            ] as [$label, $value])
                                <div>
                                    <dt class="text-[10px] uppercase tracking-wide text-slate-400 font-bold">{{ $label }}</dt>
                                    <dd class="text-[12px] font-semibold text-slate-700 mt-0.5">{{ $value }}</dd>
                                </div>
                            @endforeach
                        </dl>
                    </div>
                </div>
            </section>

            {{-- Price journey --}}
            <x-bar-chart title="How the price moved" subtitle="Every offer exchanged, opening to close"
                         unit="₹L" tone="green"
                         :series="[['You 45',45],['Seller 49',49],['You 47.5',47.5],['Agreed',47.5]]" />

            {{-- Payment schedule --}}
            <x-data-table title="Payment schedule" subtitle="Indicative — confirm with your lender"
                          :columns="['Milestone', 'Due', 'Amount', 'Status']">
                <template x-for="p in payments" :key="p.milestone">
                    <tr class="hover:bg-slate-50/70 transition-colors">
                        <td class="px-4 sm:px-5 py-3.5">
                            <p class="text-[13px] font-semibold text-slate-800" x-text="p.milestone"></p>
                            <p class="text-[11px] text-slate-400" x-text="p.note"></p>
                        </td>
                        <td class="px-4 sm:px-5 py-3.5 text-[12.5px] text-slate-500 whitespace-nowrap" x-text="p.due"></td>
                        <td class="px-4 sm:px-5 py-3.5 text-[13px] font-bold text-slate-900 tabular-nums" x-text="p.amount"></td>
                        <td class="px-4 sm:px-5 py-3.5">
                            <span class="inline-flex items-center h-6 px-2.5 rounded-full text-[10.5px] font-bold ring-1 ring-inset"
                                  :class="p.paid ? 'bg-emerald-50 text-emerald-700 ring-emerald-200' : 'bg-slate-100 text-slate-500 ring-slate-200'"
                                  x-text="p.paid ? 'Paid' : 'Upcoming'"></span>
                        </td>
                    </tr>
                </template>
            </x-data-table>
        </div>

        {{-- ══════════════ Right: parties, docs, next steps ══════════════ --}}
        <div class="space-y-4">

            {{-- Parties --}}
            <section class="rounded-2xl bg-white ring-1 ring-slate-900/5 shadow-sm p-4">
                <h2 class="text-[13.5px] font-bold text-slate-900 mb-3.5">Parties</h2>
                <ul class="space-y-1">
                    <template x-for="p in parties" :key="p.role">
                        <li class="flex items-center gap-3 px-1 py-2 rounded-xl hover:bg-slate-50 transition">
                            <span class="w-9 h-9 rounded-full flex items-center justify-center text-[11px] font-bold shrink-0"
                                  :class="p.tone" x-text="p.initials"></span>
                            <div class="min-w-0 flex-1">
                                <p class="text-[12.5px] font-semibold text-slate-800 truncate" x-text="p.name"></p>
                                <p class="text-[10.5px] text-slate-400 capitalize truncate" x-text="p.role"></p>
                            </div>
                            <x-icon name="check-circle" class="w-4 h-4 text-emerald-500 shrink-0" />
                        </li>
                    </template>
                </ul>
            </section>

            {{-- Cost breakdown --}}
            <section class="rounded-2xl bg-white ring-1 ring-slate-900/5 shadow-sm p-4">
                <h2 class="text-[13.5px] font-bold text-slate-900 mb-3.5">Cost breakdown</h2>
                <dl class="space-y-2.5">
                    @foreach([
                        ['Agreed price', '₹47,50,000', false],
                        ['Stamp duty (5%)', '₹2,37,500', false],
                        ['Registration (1%)', '₹47,500', false],
                        ['PropCid fee', '₹999', false],
                    ] as [$label, $value, $bold])
                        <div class="flex items-center justify-between text-[12.5px]">
                            <dt class="text-slate-500">{{ $label }}</dt>
                            <dd class="font-semibold text-slate-800 tabular-nums">{{ $value }}</dd>
                        </div>
                    @endforeach

                    <div class="flex items-center justify-between pt-2.5 mt-2.5 border-t border-slate-100">
                        <dt class="text-[12.5px] font-bold text-slate-900">Total outlay</dt>
                        <dd class="text-[15px] font-extrabold text-slate-900 tabular-nums">₹50,35,999</dd>
                    </div>
                </dl>
            </section>

            {{-- Documents --}}
            <section class="rounded-2xl bg-white ring-1 ring-slate-900/5 shadow-sm p-4">
                <h2 class="text-[13.5px] font-bold text-slate-900 mb-3.5">Documents</h2>
                <ul class="space-y-1.5">
                    <template x-for="d in documents" :key="d.name">
                        <li>
                            <button type="button" @click="download(d.name)"
                                    class="w-full flex items-center gap-2.5 px-2.5 py-2.5 rounded-xl hover:bg-slate-50 transition text-left group">
                                <span class="w-8 h-8 rounded-lg bg-slate-100 text-slate-500 flex items-center justify-center shrink-0
                                             group-hover:bg-brand-50 group-hover:text-brand-600 transition-colors">
                                    <x-icon name="document-text" class="w-4 h-4" />
                                </span>
                                <span class="min-w-0 flex-1">
                                    <span class="block text-[12.5px] font-semibold text-slate-800 truncate" x-text="d.name"></span>
                                    <span class="block text-[10.5px] text-slate-400" x-text="d.size + ' · ' + d.date"></span>
                                </span>
                                <x-icon name="arrow-down-tray" class="w-4 h-4 text-slate-300 group-hover:text-brand-500 shrink-0 transition-colors" />
                            </button>
                        </li>
                    </template>
                </ul>
            </section>

            {{-- Next steps --}}
            <section class="rounded-2xl bg-white ring-1 ring-slate-900/5 shadow-sm p-4">
                <h2 class="text-[13.5px] font-bold text-slate-900 mb-1">Next steps</h2>
                <p class="text-[11.5px] text-slate-400 mb-3.5">
                    <span class="font-semibold text-slate-600" x-text="steps.filter(s => s.done).length"></span>
                    of <span x-text="steps.length"></span> complete
                </p>

                <ul class="space-y-1">
                    <template x-for="(s, i) in steps" :key="i">
                        <li>
                            <button type="button" @click="s.done = !s.done"
                                    class="w-full flex items-start gap-2.5 px-2 py-2 rounded-xl hover:bg-slate-50 transition text-left">
                                <span class="w-4 h-4 mt-0.5 rounded-md border flex items-center justify-center shrink-0 transition-all"
                                      :class="s.done ? 'bg-emerald-500 border-emerald-500' : 'border-slate-300 bg-white'">
                                    <svg class="w-2.5 h-2.5 text-white" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="3.5" x-show="s.done">
                                        <path stroke-linecap="round" stroke-linejoin="round" d="m4.5 12.75 6 6 9-13.5" />
                                    </svg>
                                </span>
                                <span class="min-w-0">
                                    <span class="block text-[12px] font-medium leading-snug transition-colors"
                                          :class="s.done ? 'text-slate-400 line-through' : 'text-slate-700'" x-text="s.label"></span>
                                    <span class="block text-[10.5px] text-slate-400 mt-0.5" x-text="s.by"></span>
                                </span>
                            </button>
                        </li>
                    </template>
                </ul>
            </section>
        </div>
    </div>
</div>
@endsection

@push('scripts')
<script>
document.addEventListener('alpine:init', () => {
    Alpine.data('dealSummary', () => ({
        parties: [
            { role: 'buyer',      name: 'Rohan Mehta',  initials: 'RM', tone: 'bg-brand-50 text-brand-600' },
            { role: 'seller',     name: 'Anita Sharma', initials: 'AS', tone: 'bg-emerald-50 text-emerald-600' },
            { role: 'specialist', name: 'Vikram Rao',   initials: 'VR', tone: 'bg-violet-50 text-violet-600' },
        ],

        payments: [
            { milestone: 'Token amount', note: 'On agreement signing', due: '14 Aug 2026', amount: '₹0.95L', paid: true },
            { milestone: 'Down payment', note: '20% less token',       due: '28 Aug 2026', amount: '₹8.55L', paid: false },
            { milestone: 'Loan disbursal', note: 'Bank to seller',     due: '26 Sep 2026', amount: '₹38.00L', paid: false },
        ],

        documents: [
            { name: 'Sale agreement.pdf',      size: '412 KB', date: '12 Aug 2026' },
            { name: 'Negotiation transcript.pdf', size: '188 KB', date: '12 Aug 2026' },
            { name: 'AI valuation report.pdf', size: '96 KB',  date: '10 Aug 2026' },
            { name: 'Property title deed.pdf', size: '1.2 MB', date: '02 Aug 2026' },
        ],

        steps: [
            { label: 'Sign the digital sale agreement', by: 'Both parties · due 14 Aug', done: true },
            { label: 'Pay the token amount',            by: 'Buyer · ₹0.95L',           done: true },
            { label: 'Submit documents to your lender', by: 'Buyer · due 20 Aug',       done: false },
            { label: 'Schedule property registration',  by: 'Specialist · due 26 Sep',  done: false },
            { label: 'Final handover and key transfer', by: 'Seller · due 30 Sep',      done: false },
        ],

        download(name) { this.toast('info', 'Download started', name + ' — wire this to your storage URL.'); },
    }));
});
</script>
@endpush
