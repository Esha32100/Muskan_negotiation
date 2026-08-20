{{--
    Step 4 — Review and publish.

    Two jobs: surface anything still blocking publication, and let the seller confirm
    the numbers before the listing goes live. Every row links back to the step that
    owns it so a fix is one click away.
--}}
<div class="space-y-4">

    {{-- ══════════════ Blockers / warnings ══════════════ --}}
    <template x-if="blockers.length || warnings.length">
        <div class="space-y-2.5">

            {{-- Hard blockers --}}
            <template x-if="blockers.length">
                <div class="rounded-2xl bg-rose-50 ring-1 ring-rose-200 p-4">
                    <div class="flex items-start gap-2.5">
                        <span class="w-8 h-8 rounded-xl bg-rose-100 text-rose-600 flex items-center justify-center shrink-0">
                            <x-icon name="exclamation-triangle" class="w-4 h-4" />
                        </span>
                        <div class="min-w-0 flex-1">
                            <p class="text-[13px] font-bold text-rose-900">
                                <span x-text="blockers.length"></span>
                                <span x-text="blockers.length === 1 ? 'field still needs' : 'fields still need'"></span> your attention
                            </p>
                            <ul class="mt-2 space-y-1.5">
                                <template x-for="b in blockers" :key="b.label">
                                    <li>
                                        <button type="button" @click="go(b.step)"
                                                class="group flex items-center gap-1.5 text-[11.5px] font-medium text-rose-700 hover:text-rose-900 transition-colors">
                                            <x-icon name="x-circle" class="w-3 h-3 shrink-0" />
                                            <span x-text="b.label"></span>
                                            <span class="text-rose-400 group-hover:text-rose-600 font-semibold underline decoration-dotted">Fix</span>
                                        </button>
                                    </li>
                                </template>
                            </ul>
                        </div>
                    </div>
                </div>
            </template>

            {{-- Soft warnings --}}
            <template x-if="warnings.length">
                <div class="rounded-2xl bg-amber-50 ring-1 ring-amber-200 p-4">
                    <div class="flex items-start gap-2.5">
                        <span class="w-8 h-8 rounded-xl bg-amber-100 text-amber-600 flex items-center justify-center shrink-0">
                            <x-icon name="light-bulb" class="w-4 h-4" />
                        </span>
                        <div class="min-w-0 flex-1">
                            <p class="text-[13px] font-bold text-amber-900">You can publish, but these will cost you offers</p>
                            <ul class="mt-2 space-y-1.5">
                                <template x-for="w in warnings" :key="w.label">
                                    <li>
                                        <button type="button" @click="go(w.step)"
                                                class="group flex items-center gap-1.5 text-[11.5px] font-medium text-amber-800 hover:text-amber-900 transition-colors text-left">
                                            <x-icon name="information-circle" class="w-3 h-3 shrink-0 mt-px" />
                                            <span x-text="w.label"></span>
                                            <span class="text-amber-500 group-hover:text-amber-700 font-semibold underline decoration-dotted shrink-0">Improve</span>
                                        </button>
                                    </li>
                                </template>
                            </ul>
                        </div>
                    </div>
                </div>
            </template>
        </div>
    </template>

    {{-- All clear --}}
    <template x-if="!blockers.length && !warnings.length">
        <div class="flex items-center gap-3 rounded-2xl bg-emerald-50 ring-1 ring-emerald-200 p-4">
            <span class="w-9 h-9 rounded-xl bg-emerald-100 text-emerald-600 flex items-center justify-center shrink-0">
                <x-icon name="check-circle" class="w-[18px] h-[18px]" />
            </span>
            <div class="min-w-0">
                <p class="text-[13px] font-bold text-emerald-900">This listing is ready to publish</p>
                <p class="text-[11.5px] text-emerald-700 mt-0.5">Every recommended field is filled in.</p>
            </div>
        </div>
    </template>

    {{-- ══════════════ Summary ══════════════ --}}
    <x-form-section title="Property details" step="1" icon="home-modern" collapsible open-model="panels.details">
        <x-slot:aside>
            <button type="button" @click.stop="go(0)"
                    class="text-[11px] font-bold text-brand-600 hover:text-brand-700 transition-colors">Edit</button>
        </x-slot:aside>

        <dl class="grid sm:grid-cols-2 gap-x-6 gap-y-3">
            <template x-for="row in summaryDetails" :key="row.label">
                <div class="flex items-baseline justify-between gap-3 pb-2.5 border-b border-slate-50">
                    <dt class="text-[11.5px] text-slate-400 shrink-0" x-text="row.label"></dt>
                    <dd class="text-[12.5px] font-semibold text-right min-w-0 break-words"
                        :class="row.missing ? 'text-slate-300 italic font-medium' : 'text-slate-800'"
                        x-text="row.value"></dd>
                </div>
            </template>
        </dl>
    </x-form-section>

    <x-form-section title="Pricing & guardrails" step="2" icon="currency-rupee" tone="violet"
                    collapsible open-model="panels.pricing">
        <x-slot:aside>
            <button type="button" @click.stop="go(1)"
                    class="text-[11px] font-bold text-brand-600 hover:text-brand-700 transition-colors">Edit</button>
        </x-slot:aside>

        <div class="space-y-4">
            {{-- Headline numbers --}}
            <div class="grid grid-cols-2 lg:grid-cols-4 gap-2.5">
                <template x-for="tile in priceTiles" :key="tile.label">
                    <div class="rounded-xl bg-slate-50 ring-1 ring-slate-200/70 p-3">
                        <p class="text-[10.5px] font-semibold uppercase tracking-wide text-slate-400" x-text="tile.label"></p>
                        <p class="text-[15px] font-extrabold text-slate-900 tabular-nums mt-1" x-text="tile.value"></p>
                        <p class="text-[10.5px] text-slate-400 mt-0.5" x-text="tile.note"></p>
                    </div>
                </template>
            </div>

            <dl class="grid sm:grid-cols-2 gap-x-6 gap-y-3">
                <template x-for="row in summaryPricing" :key="row.label">
                    <div class="flex items-baseline justify-between gap-3 pb-2.5 border-b border-slate-50">
                        <dt class="text-[11.5px] text-slate-400 shrink-0" x-text="row.label"></dt>
                        <dd class="text-[12.5px] font-semibold text-right min-w-0 break-words"
                            :class="row.missing ? 'text-slate-300 italic font-medium' : 'text-slate-800'"
                            x-text="row.value"></dd>
                    </div>
                </template>
            </dl>
        </div>
    </x-form-section>

    <x-form-section title="Media & amenities" step="3" icon="eye" tone="green"
                    collapsible open-model="panels.media">
        <x-slot:aside>
            <button type="button" @click.stop="go(2)"
                    class="text-[11px] font-bold text-brand-600 hover:text-brand-700 transition-colors">Edit</button>
        </x-slot:aside>

        <div class="space-y-4">
            {{-- Photo strip --}}
            <template x-if="form.photos.length">
                <div class="flex gap-2 overflow-x-auto chat-scroll pb-1">
                    <template x-for="(p, i) in form.photos.slice(0, 8)" :key="p.id">
                        <div class="relative w-20 h-16 rounded-lg overflow-hidden bg-slate-100 ring-1 ring-slate-900/5 shrink-0">
                            <img :src="p.url" alt="" class="w-full h-full object-cover">
                            <span x-show="i === 0"
                                  class="absolute bottom-0 inset-x-0 bg-slate-900/75 text-white text-[8.5px] font-bold text-center py-0.5">COVER</span>
                        </div>
                    </template>
                    <div x-show="form.photos.length > 8"
                         class="w-20 h-16 rounded-lg bg-slate-100 text-slate-500 text-[11px] font-bold flex items-center justify-center shrink-0">
                        +<span x-text="form.photos.length - 8"></span>
                    </div>
                </div>
            </template>

            <template x-if="!form.photos.length">
                <p class="text-[12px] text-slate-400 italic">No photos added yet.</p>
            </template>

            <dl class="grid sm:grid-cols-2 gap-x-6 gap-y-3">
                <template x-for="row in summaryMedia" :key="row.label">
                    <div class="flex items-baseline justify-between gap-3 pb-2.5 border-b border-slate-50">
                        <dt class="text-[11.5px] text-slate-400 shrink-0" x-text="row.label"></dt>
                        <dd class="text-[12.5px] font-semibold text-right min-w-0 break-words"
                            :class="row.missing ? 'text-slate-300 italic font-medium' : 'text-slate-800'"
                            x-text="row.value"></dd>
                    </div>
                </template>
            </dl>

            {{-- Amenity chips --}}
            <template x-if="form.amenities.length">
                <div class="flex flex-wrap gap-1.5 pt-1">
                    <template x-for="a in form.amenities" :key="a">
                        <span class="inline-flex items-center h-6 px-2 rounded-lg bg-brand-50 text-brand-700 text-[10.5px] font-semibold"
                              x-text="amenityLabel(a)"></span>
                    </template>
                </div>
            </template>
        </div>
    </x-form-section>

    {{-- ══════════════ Publish ══════════════ --}}
    <x-form-section title="Publish" step="4" icon="paper-airplane"
                    subtitle="Choose how the listing goes out. You can change this any time from My Properties.">
        <div class="space-y-4">

            <div class="grid sm:grid-cols-3 gap-2.5">
                @foreach([
                    ['live',      'Publish live',   'Visible in Discover immediately', 'globe-alt'],
                    ['scheduled', 'Schedule',       'Goes live on a date you pick',    'calendar-days'],
                    ['draft',     'Save as draft',  'Only you can see it',             'clipboard'],
                ] as [$value, $label, $hint, $icon])
                    <x-choice-card layout="row" model="form.publishMode"
                                   :value="$value" :label="$label" :hint="$hint" :icon="$icon" />
                @endforeach
            </div>

            <div x-show="form.publishMode === 'scheduled'" x-cloak class="grid sm:grid-cols-2 gap-4">
                <x-input label="Go live on" type="date" x-model="form.publishAt" icon="calendar-days" />
                <x-input label="At" type="time" x-model="form.publishTime" icon="clock" />
            </div>

            {{-- Terms --}}
            <label class="flex items-start gap-2.5 p-3.5 rounded-xl border border-slate-200 cursor-pointer transition-colors hover:bg-slate-50">
                <button type="button" @click="form.terms = !form.terms"
                        role="checkbox" :aria-checked="form.terms ? 'true' : 'false'"
                        class="w-[18px] h-[18px] rounded-md shrink-0 mt-px flex items-center justify-center transition-all duration-150 ring-1 ring-inset"
                        :class="form.terms ? 'bg-brand-500 ring-transparent text-white' : 'bg-white ring-slate-300'">
                    <x-icon name="check" class="w-3 h-3 transition-opacity duration-150" stroke="3"
                            ::class="form.terms ? 'opacity-100' : 'opacity-0'" />
                </button>
                <span class="text-[11.5px] text-slate-600 leading-relaxed" @click.prevent="form.terms = !form.terms">
                    I confirm I am the owner or an authorised representative, the details above are accurate, and I
                    accept PropCid's
                    <a href="{{ route('pricing.index') }}" class="font-semibold text-brand-600 hover:text-brand-700 underline decoration-slate-300">listing terms</a>
                    and success-fee schedule.
                </span>
            </label>

            <p class="text-[11px] text-rose-600 flex items-center gap-1" x-show="errors.terms" x-cloak>
                <x-icon name="exclamation-triangle" class="w-3 h-3 shrink-0" /><span x-text="errors.terms"></span>
            </p>
        </div>
    </x-form-section>
</div>
