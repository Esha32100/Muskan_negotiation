{{--
    Step 2 — Pricing and negotiation guardrails.

    This is the step that makes a PropCid listing different from a portal listing.
    The seller sets a public asking price AND a private negotiation floor; the band
    between them is what the negotiation room is allowed to move in. Auto-reject
    turns the floor into an active gate so hopeless offers never reach the inbox.
--}}
<div class="space-y-4">

    {{-- ══════════════ Asking price ══════════════ --}}
    <x-form-section title="Asking price" step="2.1" icon="currency-rupee"
                    subtitle="The public number. Buyers negotiate down from here.">
        <div class="space-y-4">

            <div class="grid sm:grid-cols-2 gap-4">
                <x-input label="Asking price" type="number" min="0" step="0.1" prefix="₹" suffix="Lakh"
                         x-model.number="form.price" placeholder="56"
                         hint-expr="priceHint" />

                <div class="space-y-1.5">
                    <label class="block text-xs font-semibold text-slate-700">Rate per sq.ft</label>
                    <div class="h-11 px-3.5 rounded-xl bg-slate-50 border border-slate-200 flex items-center justify-between gap-2">
                        <span class="text-sm font-bold text-slate-900 tabular-nums" x-text="perSqft"></span>
                        <span class="text-[11px] font-medium text-slate-400 shrink-0" x-text="perSqftNote"></span>
                    </div>
                    <p class="text-[11px] text-slate-400">Calculated from carpet area — buyers compare on this.</p>
                </div>
            </div>

            {{-- Market benchmark: gives the seller a reason to trust or revise the number --}}
            <div class="rounded-xl bg-slate-50 ring-1 ring-slate-200/70 p-3.5" x-show="form.price > 0" x-cloak>
                <div class="flex items-start gap-2.5">
                    <span class="w-7 h-7 rounded-lg bg-white ring-1 ring-slate-200 text-slate-400 flex items-center justify-center shrink-0">
                        <x-icon name="chart-bar" class="w-3.5 h-3.5" />
                    </span>
                    <div class="min-w-0 flex-1">
                        <p class="text-[12px] font-bold text-slate-800">Locality benchmark</p>
                        <p class="text-[11.5px] text-slate-500 mt-0.5 leading-relaxed" x-html="benchmarkNote"></p>

                        {{-- Position of the asking price inside the local band --}}
                        <div class="relative h-1.5 rounded-full bg-gradient-to-r from-emerald-400 via-amber-400 to-rose-400 mt-3">
                            <span class="absolute top-1/2 -translate-y-1/2 -translate-x-1/2 w-3 h-3 rounded-full bg-white ring-2 ring-slate-700 shadow transition-[left] duration-500"
                                  :style="`left:${benchmarkPos}%`"></span>
                        </div>
                        <div class="flex justify-between text-[10px] font-semibold text-slate-400 mt-1.5">
                            <span>Below market</span><span>At market</span><span>Above market</span>
                        </div>
                    </div>
                </div>
            </div>

            {{-- What the price covers --}}
            <div>
                <p class="text-xs font-semibold text-slate-700 mb-2">
                    Price includes
                    <span class="text-[10px] font-medium text-slate-400 ml-1">Anything left unchecked becomes a negotiation lever</span>
                </p>
                <div class="grid grid-cols-2 lg:grid-cols-4 gap-2.5">
                    @foreach([
                        ['parking',      'Covered parking', 'bolt'],
                        ['registration', 'Registration',    'clipboard'],
                        ['gst',          'GST',             'banknotes'],
                        ['furniture',    'Furniture',       'home-modern'],
                    ] as [$value, $label, $icon])
                        <x-choice-card multiple layout="row" model="form.priceIncludes"
                                       :value="$value" :label="$label" :icon="$icon" tone="green" />
                    @endforeach
                </div>
            </div>

            <div class="grid sm:grid-cols-2 gap-4">
                <x-input label="Monthly maintenance" type="number" min="0" prefix="₹" optional
                         x-model.number="form.maintenance" placeholder="4500"
                         hint="Per month, paid to the society." />
                <x-input label="Token / booking amount" type="number" min="0" prefix="₹" optional
                         x-model.number="form.booking" placeholder="200000"
                         hint="Payable by the buyer once the deal is agreed." />
            </div>

            <p class="text-[11px] text-rose-600 flex items-center gap-1" x-show="errors.price" x-cloak>
                <x-icon name="exclamation-triangle" class="w-3 h-3 shrink-0" /><span x-text="errors.price"></span>
            </p>
        </div>
    </x-form-section>

    {{-- ══════════════ Negotiation guardrails ══════════════ --}}
    <x-form-section title="Negotiation guardrails" step="2.2" icon="scale" tone="violet"
                    subtitle="Private to you. Buyers never see your floor — only that the listing is negotiable."
                    badge="PropCid" badge-color="violet">

        <div class="space-y-5">

            <x-toggle model="form.negotiable"
                      label="Accept negotiation requests"
                      hint="Turn this off to list at a fixed price. Buyers can still request a viewing." />

            {{-- Everything below only matters while negotiation is on --}}
            <div x-show="form.negotiable" x-cloak class="space-y-5 pt-1">

                {{-- The band visualiser: asking price down to the floor --}}
                <div class="rounded-2xl bg-gradient-to-br from-slate-900 to-slate-800 p-4 sm:p-5 text-white overflow-hidden relative">
                    <span class="pointer-events-none absolute -top-10 -right-10 w-40 h-40 rounded-full bg-brand-500/20 blur-3xl"></span>

                    <div class="relative">
                        <div class="flex items-start justify-between gap-3 flex-wrap">
                            <div>
                                <p class="text-[11px] font-bold uppercase tracking-wider text-white/50">Your negotiable band</p>
                                <p class="text-[19px] font-extrabold tabular-nums mt-1" x-text="bandLabel"></p>
                            </div>
                            <div class="text-right">
                                <p class="text-[11px] font-bold uppercase tracking-wider text-white/50">Max discount</p>
                                <p class="text-[19px] font-extrabold tabular-nums mt-1" x-text="maxDiscount"></p>
                            </div>
                        </div>

                        {{--
                            Rail scale: 0% (left, your asking price) to 20% below it (right).
                            The fill is the room you have opened up; the rose tick is the
                            auto-reject line; the emerald dot is your floor.
                        --}}
                        <div class="relative mt-6 mb-2 h-2 rounded-full bg-white/15">
                            <div class="absolute inset-y-0 left-0 rounded-full bg-gradient-to-r from-brand-400 to-emerald-400 transition-[width] duration-500"
                                 :style="`width:${bandWidth}%`"></div>

                            {{-- Auto-reject threshold --}}
                            <span x-show="form.autoReject" x-cloak
                                  class="absolute -top-1 w-1 h-4 rounded-full bg-rose-400 -translate-x-1/2 transition-[left] duration-500"
                                  :style="`left:${autoRejectPos}%`"
                                  :title="'Auto-reject below ' + money(autoRejectPrice)"></span>

                            {{-- Asking price sits at the left edge --}}
                            <span class="absolute -top-1 left-0 w-4 h-4 -translate-x-1/2 rounded-full bg-white ring-2 ring-brand-400"></span>

                            {{-- Floor travels with the band --}}
                            <span x-show="bandWidth > 0" x-cloak
                                  class="absolute -top-1 w-4 h-4 -translate-x-1/2 rounded-full bg-white ring-2 ring-emerald-400 transition-[left] duration-500"
                                  :style="`left:${bandWidth}%`"></span>
                        </div>

                        <div class="flex justify-between gap-2 text-[10.5px] font-semibold">
                            <span class="text-brand-200">Asking <span x-text="money(form.price)"></span></span>
                            <span x-show="form.autoReject" x-cloak class="text-rose-300 truncate">
                                Auto-reject <span x-text="money(autoRejectPrice)"></span>
                            </span>
                            <span class="text-emerald-300 text-right">Floor <span x-text="money(form.floorPrice)"></span></span>
                        </div>

                        <p class="text-[10px] text-white/40 mt-2">Scale runs from your asking price to 20% below it.</p>
                    </div>
                </div>

                {{-- Floor price --}}
                <div class="grid sm:grid-cols-2 gap-4">
                    <x-input label="Negotiation floor (private)" type="number" min="0" step="0.1"
                             prefix="₹" suffix="Lakh"
                             x-model.number="form.floorPrice" placeholder="52"
                             hint-expr="floorHint" />

                    <div class="space-y-1.5">
                        <label class="block text-xs font-semibold text-slate-700">Quick set</label>
                        <div class="grid grid-cols-4 gap-1.5">
                            @foreach([3, 5, 8, 12] as $pct)
                                <button type="button" @click="setFloorPct({{ $pct }})"
                                        class="h-11 rounded-xl border text-[12px] font-bold transition-all duration-150"
                                        :class="floorPct === {{ $pct }}
                                            ? 'border-brand-500 bg-brand-50 text-brand-700 ring-4 ring-brand-500/15'
                                            : 'border-slate-200 bg-white text-slate-600 hover:border-slate-300'">
                                    −{{ $pct }}%
                                </button>
                            @endforeach
                        </div>
                        <p class="text-[11px] text-slate-400">Typical settled discount in this segment is 4–6%.</p>
                    </div>
                </div>

                {{-- Auto-reject --}}
                <div class="rounded-xl border border-slate-200 p-3.5 space-y-3.5">
                    <x-toggle model="form.autoReject" tone="red"
                              label="Auto-reject lowball offers"
                              hint="Offers under the threshold are declined instantly with a polite note — they never hit your inbox." />

                    <div x-show="form.autoReject" x-cloak class="pt-1 border-t border-slate-100">
                        <div class="flex items-baseline justify-between gap-3 mb-2 mt-3">
                            <label class="text-xs font-semibold text-slate-700">Reject anything more than</label>
                            <span class="text-[13px] font-extrabold text-rose-600 tabular-nums">
                                <span x-text="form.autoRejectPct"></span>% below asking
                            </span>
                        </div>

                        <input type="range" min="5" max="30" step="1" x-model.number="form.autoRejectPct"
                               class="w-full accent-rose-500 cursor-pointer">

                        <div class="flex justify-between text-[10px] font-semibold text-slate-400 mt-1">
                            <span>5% · strict</span><span>30% · lenient</span>
                        </div>

                        <p class="text-[11.5px] mt-2.5 px-3 py-2 rounded-lg bg-rose-50 text-rose-700 font-medium"
                           x-show="autoRejectBelowFloor" x-cloak>
                            <x-icon name="exclamation-triangle" class="w-3 h-3 inline align-[-1px] mr-1" />
                            This threshold sits below your floor, so offers you would reject anyway can still arrive.
                        </p>
                        <p class="text-[11.5px] text-slate-500 mt-2.5" x-show="!autoRejectBelowFloor" x-cloak>
                            Offers below <span class="font-bold text-slate-800" x-text="money(autoRejectPrice)"></span> are declined automatically.
                        </p>
                    </div>
                </div>

                {{-- Response SLA + specialist --}}
                <div class="grid sm:grid-cols-2 gap-4">
                    <x-filter-select label="Respond to buyers within" icon="clock" model="form.responseSla"
                                     :options="[
                                        ['value' => '6',  'label' => '6 hours',  'hint' => 'Fastest — ranks your listing higher'],
                                        ['value' => '12', 'label' => '12 hours'],
                                        ['value' => '24', 'label' => '24 hours', 'hint' => 'Recommended'],
                                        ['value' => '48', 'label' => '48 hours'],
                                     ]" />

                    <x-filter-select label="Offer expiry window" icon="calendar-days" model="form.offerWindow"
                                     :options="[
                                        ['value' => '24', 'label' => '24 hours', 'hint' => 'Creates urgency'],
                                        ['value' => '48', 'label' => '48 hours', 'hint' => 'Recommended'],
                                        ['value' => '72', 'label' => '72 hours'],
                                        ['value' => '0',  'label' => 'No expiry'],
                                     ]" />
                </div>

                <div class="space-y-3.5 pt-1 border-t border-slate-100">
                    <x-toggle model="form.allowSpecialist" tone="violet"
                              label="Allow a negotiation specialist"
                              hint="Either side may invite a PropCid mediator. Deals with a specialist settle 2.3 rounds sooner." />

                    <x-toggle model="form.commitmentFee" tone="green"
                              label="Require the ₹500 buyer commitment fee"
                              hint="Buyers pay before the negotiation room opens. Filters out non-serious offers." />
                </div>
            </div>

            {{-- Fixed-price notice --}}
            <div x-show="!form.negotiable" x-cloak
                 class="flex items-start gap-2.5 rounded-xl bg-amber-50 ring-1 ring-amber-200 p-3.5">
                <x-icon name="information-circle" class="w-4 h-4 text-amber-600 shrink-0 mt-px" />
                <p class="text-[11.5px] text-amber-800 leading-relaxed">
                    <span class="font-bold">Listed at a fixed price.</span>
                    Your listing will show a <em>Non-negotiable</em> badge and the Start Negotiation button is
                    replaced with Request a viewing. Fixed listings receive around 60% fewer enquiries.
                </p>
            </div>
        </div>
    </x-form-section>
</div>
