{{--
    Left column — offer history.

    Included twice: as the fixed xl column and inside the mobile/tablet drawer.
    Both instances share the same Alpine scope, so they stay in sync for free.
--}}
<div class="flex flex-col h-full min-h-0 bg-white rounded-2xl ring-1 ring-slate-900/5 shadow-sm overflow-hidden">

    <header class="shrink-0 flex items-center justify-between gap-2 px-4 py-3.5 border-b border-slate-100">
        <div class="flex items-center gap-2">
            <span class="w-7 h-7 rounded-lg bg-slate-100 text-slate-500 flex items-center justify-center">
                <x-icon name="scale" class="w-4 h-4" />
            </span>
            <div>
                <h2 class="text-[13px] font-bold text-slate-900 leading-tight">Offer timeline</h2>
                <p class="text-[10px] text-slate-400" x-text="offers.length + ' offers · round ' + currentOffer().round"></p>
            </div>
        </div>

        <button type="button" @click="drawer = null"
                class="xl:hidden w-8 h-8 rounded-lg text-slate-400 hover:bg-slate-100 hover:text-slate-700 flex items-center justify-center transition"
                aria-label="Close timeline">
            <x-icon name="x-mark" class="w-4 h-4" />
        </button>
    </header>

    <div class="flex-1 min-h-0 overflow-y-auto chat-scroll p-3.5 space-y-4">

        {{-- Loading skeleton --}}
        <template x-if="loading">
            <div class="space-y-3">
                <div class="skeleton h-28 rounded-2xl"></div>
                @for($i = 0; $i < 5; $i++)
                    <div class="flex gap-3">
                        <div class="skeleton w-4 h-4 rounded-full shrink-0"></div>
                        <div class="flex-1 space-y-1.5">
                            <div class="skeleton h-2.5 rounded w-1/2"></div>
                            <div class="skeleton h-4 rounded w-2/3"></div>
                        </div>
                    </div>
                @endfor
            </div>
        </template>

        <template x-if="!loading">
            <div class="space-y-4">
                {{-- Highlighted active offer --}}
                <x-offer-card offer="currentOffer()" variant="active" />

                {{-- Quick stats --}}
                <div class="grid grid-cols-3 gap-2">
                    <div class="rounded-xl bg-slate-50 ring-1 ring-slate-100 px-2 py-2.5 text-center">
                        <p class="text-[9px] uppercase tracking-wide text-slate-400 font-bold">Gap</p>
                        <p class="text-xs font-extrabold text-slate-900 mt-0.5 tabular-nums" x-text="money(gapToListed())"></p>
                    </div>
                    <div class="rounded-xl bg-slate-50 ring-1 ring-slate-100 px-2 py-2.5 text-center">
                        <p class="text-[9px] uppercase tracking-wide text-slate-400 font-bold">Rounds</p>
                        <p class="text-xs font-extrabold text-slate-900 mt-0.5 tabular-nums" x-text="currentOffer().round"></p>
                    </div>
                    <div class="rounded-xl bg-slate-50 ring-1 ring-slate-100 px-2 py-2.5 text-center">
                        <p class="text-[9px] uppercase tracking-wide text-slate-400 font-bold">Movement</p>
                        <p class="text-xs font-extrabold text-emerald-600 mt-0.5 tabular-nums" x-text="money(totalMovement())"></p>
                    </div>
                </div>

                {{-- Convergence bar: how far the two sides have closed the gap --}}
                <div class="rounded-xl bg-white ring-1 ring-slate-100 px-3 py-3">
                    <div class="flex items-center justify-between text-[10px] font-semibold mb-2">
                        <span class="text-brand-600">Buyer <span x-text="money(lastOfferBy('buyer').amount)"></span></span>
                        <span class="text-slate-500">Seller <span x-text="money(lastOfferBy('seller').amount)"></span></span>
                    </div>
                    <div class="relative h-1.5 rounded-full bg-slate-100 overflow-hidden">
                        <div class="absolute inset-y-0 left-0 bg-brand-500 rounded-full transition-[width] duration-700"
                             :style="`width:${convergence()}%`"></div>
                    </div>
                    <p class="text-[10px] text-slate-400 mt-2 leading-snug">
                        <span class="font-bold text-slate-600" x-text="convergence() + '%'"></span>
                        of the original gap closed · <span x-text="money(openGap())"></span> apart
                    </p>
                </div>

                {{-- History --}}
                <ol class="pt-1">
                    <template x-for="(t, i) in timeline" :key="t.id">
                        <x-timeline-item item="t" index="i" />
                    </template>
                </ol>
            </div>
        </template>
    </div>

    {{-- Prototype-only state previewer — remove when wiring to the backend --}}
    <footer class="shrink-0 border-t border-slate-100 px-3.5 py-2.5 bg-slate-50/70">
        <label class="flex items-center gap-2 text-[10px] font-semibold text-slate-400">
            <x-icon name="eye" class="w-3.5 h-3.5" />
            <span class="whitespace-nowrap">Preview state</span>
            <select x-model="status" @change="onPreviewState()"
                    class="flex-1 min-w-0 text-[10px] font-medium text-slate-600 bg-white border border-slate-200 rounded-lg px-2 py-1.5
                           focus:outline-none focus:ring-2 focus:ring-brand-500/20 focus:border-brand-500">
                <option value="waiting">Waiting</option>
                <option value="counter_pending">Counter pending</option>
                <option value="accepted">Accepted</option>
                <option value="rejected">Rejected</option>
                <option value="expired">Expired</option>
            </select>
        </label>
    </footer>
</div>
