{{--
    Sticky right rail — listing strength meter plus a live buyer's-eye preview.

    The preview mirrors the card buyers meet in Discover, so the seller can see the
    effect of every field as they type. Purely presentational: it reads page state and
    writes none of it.
--}}
<div class="space-y-4 lg:sticky lg:top-20">

    {{-- ══════════════ Listing strength ══════════════ --}}
    <section class="rounded-2xl bg-white ring-1 ring-slate-900/5 shadow-sm p-4 sm:p-5">
        <div class="flex items-start justify-between gap-3">
            <div class="min-w-0">
                <h2 class="text-[13.5px] font-bold text-slate-900">Listing strength</h2>
                <p class="text-[11px] text-slate-400 mt-0.5" x-text="strengthNote"></p>
            </div>

            {{-- Radial score --}}
            <div class="relative w-14 h-14 shrink-0">
                <svg class="w-full h-full -rotate-90" viewBox="0 0 36 36" aria-hidden="true">
                    <circle cx="18" cy="18" r="15.5" fill="none" stroke="#f1f5f9" stroke-width="4" />
                    <circle cx="18" cy="18" r="15.5" fill="none" stroke-width="4" stroke-linecap="round"
                            :stroke="strengthStroke"
                            stroke-dasharray="97.4"
                            :stroke-dashoffset="97.4 - (97.4 * strength / 100)"
                            class="transition-all duration-700 ease-out" />
                </svg>
                <span class="absolute inset-0 flex items-center justify-center text-[13px] font-extrabold tabular-nums"
                      :class="strengthText" x-text="strength"></span>
            </div>
        </div>

        {{-- Contributing factors --}}
        <ul class="space-y-2 mt-4 pt-4 border-t border-slate-100">
            <template x-for="f in strengthFactors" :key="f.label">
                <li class="flex items-center gap-2.5">
                    <span class="w-4 h-4 rounded-full flex items-center justify-center shrink-0 transition-colors duration-300"
                          :class="f.done ? 'bg-emerald-500 text-white' : 'bg-slate-100 text-slate-300'">
                        <x-icon name="check" class="w-2.5 h-2.5" stroke="3.2" x-show="f.done" />
                        <span x-show="!f.done" class="w-1 h-1 rounded-full bg-current"></span>
                    </span>
                    <span class="flex-1 min-w-0 text-[11.5px] font-medium truncate transition-colors duration-300"
                          :class="f.done ? 'text-slate-500 line-through decoration-slate-200' : 'text-slate-700'"
                          x-text="f.label"></span>
                    <span class="text-[10.5px] font-bold tabular-nums shrink-0"
                          :class="f.done ? 'text-emerald-600' : 'text-slate-300'"
                          x-text="'+' + f.weight"></span>
                </li>
            </template>
        </ul>
    </section>

    {{-- ══════════════ Buyer's-eye preview ══════════════ --}}
    <section class="rounded-2xl bg-white ring-1 ring-slate-900/5 shadow-sm overflow-hidden">
        <div class="flex items-center justify-between gap-2 px-4 py-3 border-b border-slate-100">
            <p class="text-[12.5px] font-bold text-slate-900 flex items-center gap-1.5">
                <x-icon name="eye" class="w-3.5 h-3.5 text-slate-400" />
                How buyers see it
            </p>
            <span class="inline-flex items-center gap-1 h-5 px-2 rounded-md bg-emerald-50 text-emerald-600 text-[9.5px] font-bold">
                <span class="w-1 h-1 rounded-full bg-emerald-500 animate-pulse"></span>Live
            </span>
        </div>

        <div class="p-4">
            {{-- The card --}}
            <article class="rounded-xl overflow-hidden ring-1 ring-slate-900/5 bg-white">

                {{-- Cover --}}
                <div class="relative aspect-[16/10] bg-slate-100">
                    <img x-show="coverPhoto" :src="coverPhoto" alt=""
                         class="w-full h-full object-cover">

                    {{-- Placeholder --}}
                    <div x-show="!coverPhoto"
                         class="absolute inset-0 flex flex-col items-center justify-center gap-1.5 text-slate-300">
                        <x-icon name="home-modern" class="w-7 h-7" />
                        <span class="text-[10.5px] font-semibold">Cover photo appears here</span>
                    </div>

                    {{-- Badges --}}
                    <div class="absolute top-2 left-2 flex flex-wrap gap-1.5">
                        <span x-show="form.negotiable" x-cloak
                              class="inline-flex items-center gap-1 h-5 px-2 rounded-md bg-brand-500 text-white text-[9.5px] font-bold shadow-sm">
                            <x-icon name="scale" class="w-2.5 h-2.5" />Negotiable
                        </span>
                        <span x-show="!form.negotiable" x-cloak
                              class="inline-flex items-center h-5 px-2 rounded-md bg-slate-900/80 backdrop-blur text-white text-[9.5px] font-bold">
                            Fixed price
                        </span>
                        <span x-show="form.verified.length >= 3" x-cloak
                              class="inline-flex items-center gap-1 h-5 px-2 rounded-md bg-emerald-500 text-white text-[9.5px] font-bold shadow-sm">
                            <x-icon name="shield-check" class="w-2.5 h-2.5" />Verified
                        </span>
                    </div>

                    {{-- Photo count --}}
                    <span x-show="form.photos.length > 1" x-cloak
                          class="absolute bottom-2 right-2 inline-flex items-center gap-1 h-5 px-2 rounded-md bg-slate-900/70 backdrop-blur text-white text-[9.5px] font-bold">
                        <x-icon name="eye" class="w-2.5 h-2.5" /><span x-text="form.photos.length"></span>
                    </span>

                    {{-- Save affordance, mirroring Discover --}}
                    <span class="absolute top-2 right-2 w-6 h-6 rounded-lg bg-white/90 backdrop-blur text-slate-400 flex items-center justify-center">
                        <x-icon name="star" class="w-3 h-3" />
                    </span>
                </div>

                {{-- Body --}}
                <div class="p-3">
                    <div class="flex items-start justify-between gap-2">
                        <div class="min-w-0">
                            <h3 class="text-[13px] font-bold text-slate-900 leading-snug line-clamp-2"
                                :class="!form.title ? 'text-slate-300 italic font-medium' : ''"
                                x-text="form.title || 'Your listing headline'"></h3>
                            <p class="text-[11px] text-slate-400 truncate mt-0.5 flex items-center gap-1">
                                <x-icon name="map-pin" class="w-2.5 h-2.5 shrink-0" />
                                <span x-text="previewLocation"></span>
                            </p>
                        </div>
                    </div>

                    {{-- Price --}}
                    <div class="flex items-baseline gap-1.5 mt-2.5">
                        <span class="text-[17px] font-extrabold text-slate-900 tabular-nums"
                              :class="!form.price ? 'text-slate-300' : ''"
                              x-text="form.price ? money(form.price) : '₹ —'"></span>
                        <span class="text-[10.5px] text-slate-400 font-medium" x-text="perSqftShort"></span>
                    </div>

                    {{-- Config --}}
                    <div class="flex items-center gap-2.5 mt-2.5 pt-2.5 border-t border-slate-100 flex-wrap">
                        <template x-for="c in previewConfig" :key="c.label">
                            <span class="flex items-center gap-1 text-[10.5px] font-semibold text-slate-500">
                                <svg class="w-2.5 h-2.5 text-slate-400" fill="none" viewBox="0 0 24 24" stroke-width="2" stroke="currentColor">
                                    <path stroke-linecap="round" stroke-linejoin="round" :d="c.path" />
                                </svg>
                                <span x-text="c.label"></span>
                            </span>
                        </template>
                    </div>

                    {{-- CTA --}}
                    <div class="mt-3 h-8 rounded-lg text-[11.5px] font-bold flex items-center justify-center gap-1.5 transition-colors"
                         :class="form.negotiable ? 'bg-brand-500 text-white' : 'bg-slate-100 text-slate-600'">
                        <x-icon name="scale" class="w-3 h-3" x-show="form.negotiable" />
                        <x-icon name="calendar-days" class="w-3 h-3" x-show="!form.negotiable" />
                        <span x-text="form.negotiable ? 'Start negotiation' : 'Request a viewing'"></span>
                    </div>
                </div>
            </article>

            <p class="text-[10.5px] text-slate-400 text-center mt-3 leading-relaxed">
                Your negotiation floor and documents stay private.<br>Buyers only see what is on this card.
            </p>
        </div>
    </section>

    {{-- ══════════════ Draft state ══════════════ --}}
    <div class="flex items-center justify-between gap-2 px-1">
        <p class="text-[11px] text-slate-400 flex items-center gap-1.5 min-w-0">
            <x-icon name="arrow-path" class="w-3 h-3 shrink-0 transition-transform duration-500"
                    ::class="saving ? 'animate-spin text-brand-500' : ''" />
            <span class="truncate" x-text="saving ? 'Saving draft…' : savedNote"></span>
        </p>
        <button type="button" @click="saveDraft()" :disabled="saving"
                class="text-[11px] font-bold text-brand-600 hover:text-brand-700 transition-colors shrink-0 disabled:opacity-40">
            Save now
        </button>
    </div>
</div>
