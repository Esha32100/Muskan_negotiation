{{--
    Step 1 — Property details.

    Everything a buyer needs to shortlist the listing: what it is, where it is, how
    big it is and how it is finished. Configuration (price, negotiation floor) lives
    in step 2 so this step stays purely descriptive.
--}}
<div class="space-y-4">

    {{-- ══════════════ What kind of property ══════════════ --}}
    <x-form-section title="Property type" step="1.1" icon="home-modern"
                    subtitle="Buyers filter on this first — it decides which fields matter below.">
        <div class="grid grid-cols-2 sm:grid-cols-3 xl:grid-cols-5 gap-2.5">
            @foreach([
                ['apartment',  'Apartment',       'Flat in a society or tower',  'building-office'],
                ['villa',      'Villa / Bungalow','Independent with land',       'home-modern'],
                ['independent','Builder floor',   'Floor of an independent house','squares-2x2'],
                ['plot',       'Plot / Land',     'Open land, no structure',     'map-pin'],
                ['commercial', 'Commercial',      'Office, shop or showroom',    'briefcase'],
            ] as [$value, $label, $hint, $icon])
                <x-choice-card model="form.type" :value="$value" :label="$label" :hint="$hint" :icon="$icon" />
            @endforeach
        </div>

        <p class="text-[11px] text-rose-600 flex items-center gap-1 mt-2.5" x-show="errors.type" x-cloak>
            <x-icon name="exclamation-triangle" class="w-3 h-3 shrink-0" /><span x-text="errors.type"></span>
        </p>
    </x-form-section>

    {{-- ══════════════ Headline + address ══════════════ --}}
    <x-form-section title="Listing headline & address" step="1.2" icon="map-pin"
                    subtitle="The headline is the single line buyers see in search results.">
        <div class="space-y-4">

            <x-input label="Listing headline" icon="pencil-square"
                     x-model="form.title"

                     placeholder="e.g. 3BHK Sea-View Apartment in Bandra West"
                     hint-expr="titleHint" />

            <div class="grid sm:grid-cols-2 gap-4">
                <x-filter-select label="City" icon="building-office" model="form.city" searchable
                                 search-placeholder="Search city…"
                                 :options="[
                                    ['value' => '',          'label' => 'Select city'],
                                    ['value' => 'Mumbai',    'label' => 'Mumbai',    'hint' => 'Maharashtra'],
                                    ['value' => 'Pune',      'label' => 'Pune',      'hint' => 'Maharashtra'],
                                    ['value' => 'Bengaluru', 'label' => 'Bengaluru', 'hint' => 'Karnataka'],
                                    ['value' => 'Hyderabad', 'label' => 'Hyderabad', 'hint' => 'Telangana'],
                                    ['value' => 'Chennai',   'label' => 'Chennai',   'hint' => 'Tamil Nadu'],
                                    ['value' => 'Delhi NCR', 'label' => 'Delhi NCR', 'hint' => 'Delhi · Noida · Gurugram'],
                                    ['value' => 'Ahmedabad', 'label' => 'Ahmedabad', 'hint' => 'Gujarat'],
                                    ['value' => 'Kolkata',   'label' => 'Kolkata',   'hint' => 'West Bengal'],
                                 ]" />

                <x-input label="Locality" icon="map-pin" x-model="form.locality"
                         placeholder="e.g. Bandra West" />
            </div>

            <x-input label="Full address" textarea rows="2" x-model="form.address" optional
                     placeholder="Tower / society name, street, landmark"
                     hint="Shown only after a buyer's negotiation request is accepted." />

            <div class="grid sm:grid-cols-3 gap-4">
                <x-input label="PIN code" x-model="form.pincode" inputmode="numeric" maxlength="6"
                         placeholder="400050" />
                <x-filter-select label="Facing" icon="globe-alt" model="form.facing"
                                 :options="[
                                    ['value' => '',      'label' => 'Not specified'],
                                    ['value' => 'north', 'label' => 'North'],
                                    ['value' => 'east',  'label' => 'East',  'hint' => 'Usually commands a premium'],
                                    ['value' => 'north-east', 'label' => 'North-East', 'hint' => 'Most requested'],
                                    ['value' => 'south', 'label' => 'South'],
                                    ['value' => 'west',  'label' => 'West'],
                                 ]" />
                <x-filter-select label="Property age" icon="clock" model="form.age"
                                 :options="[
                                    ['value' => '',      'label' => 'Select age'],
                                    ['value' => 'new',   'label' => 'Under construction'],
                                    ['value' => '0-1',   'label' => 'Ready · under 1 year'],
                                    ['value' => '1-5',   'label' => '1 – 5 years'],
                                    ['value' => '5-10',  'label' => '5 – 10 years'],
                                    ['value' => '10+',   'label' => 'Over 10 years'],
                                 ]" />
            </div>

            <p class="text-[11px] text-rose-600 flex items-center gap-1" x-show="errors.where" x-cloak>
                <x-icon name="exclamation-triangle" class="w-3 h-3 shrink-0" /><span x-text="errors.where"></span>
            </p>
        </div>
    </x-form-section>

    {{-- ══════════════ Configuration ══════════════ --}}
    <x-form-section title="Rooms & area" step="1.3" icon="squares-2x2"
                    subtitle="Carpet area drives the ₹/sq.ft buyers compare you against."
                    x-show="form.type !== 'plot'" x-cloak>
        <div class="space-y-4">

            {{-- Steppers --}}
            <div class="grid grid-cols-1 sm:grid-cols-3 gap-3">
                @foreach([
                    ['beds',      'Bedrooms', 'squares-2x2', 1, 10],
                    ['baths',     'Bathrooms','bolt',        1, 10],
                    ['balconies', 'Balconies','globe-alt',   0, 8],
                ] as [$key, $label, $icon, $min, $max])
                    {{-- Label above the control, not beside it: three of these across the
                         form column leaves ~180px each, which truncated "Bedrooms" to "Be…". --}}
                    <div class="p-3 rounded-xl border border-slate-200 bg-white">
                        <span class="flex items-center gap-2">
                            <span class="w-7 h-7 rounded-lg bg-slate-100 text-slate-400 flex items-center justify-center shrink-0">
                                <x-icon :name="$icon" class="w-3.5 h-3.5" />
                            </span>
                            <span class="text-[12.5px] font-semibold text-slate-700">{{ $label }}</span>
                        </span>

                        <span class="flex items-center justify-between gap-1 mt-3">
                            <button type="button" @click="form.{{ $key }} = Math.max({{ $min }}, form.{{ $key }} - 1)"
                                    :disabled="form.{{ $key }} <= {{ $min }}"
                                    class="w-7 h-7 rounded-lg border border-slate-200 text-slate-500 flex items-center justify-center
                                           transition hover:bg-slate-50 hover:text-slate-800 disabled:opacity-40 disabled:cursor-not-allowed"
                                    aria-label="Decrease {{ $label }}">
                                <x-icon name="chevron-left" class="w-3.5 h-3.5" stroke="2.4" />
                            </button>
                            <span class="flex-1 text-center text-[15px] font-bold text-slate-900 tabular-nums"
                                  x-text="form.{{ $key }}"></span>
                            <button type="button" @click="form.{{ $key }} = Math.min({{ $max }}, form.{{ $key }} + 1)"
                                    :disabled="form.{{ $key }} >= {{ $max }}"
                                    class="w-7 h-7 rounded-lg border border-slate-200 text-slate-500 flex items-center justify-center
                                           transition hover:bg-slate-50 hover:text-slate-800 disabled:opacity-40 disabled:cursor-not-allowed"
                                    aria-label="Increase {{ $label }}">
                                <x-icon name="chevron-right" class="w-3.5 h-3.5" stroke="2.4" />
                            </button>
                        </span>
                    </div>
                @endforeach
            </div>

            {{-- Areas --}}
            <div class="grid sm:grid-cols-2 gap-4">
                <x-input label="Carpet area" type="number" min="0" suffix="sq.ft"
                         x-model.number="form.carpet" placeholder="1450" />
                <x-input label="Built-up area" type="number" min="0" suffix="sq.ft" optional
                         x-model.number="form.builtup" placeholder="1720"
                         hint-expr="builtupHint" />
            </div>

            <div class="grid sm:grid-cols-2 gap-4">
                <x-input label="Floor number" type="number" min="0" optional
                         x-model.number="form.floor" placeholder="8"
                         icon="arrow-trending-up" />
                <x-input label="Total floors in building" type="number" min="0" optional
                         x-model.number="form.totalFloors" placeholder="14"
                         icon="building-office" />
            </div>

            {{-- Furnishing --}}
            <div>
                <p class="text-xs font-semibold text-slate-700 mb-2">Furnishing</p>
                <div class="grid grid-cols-1 sm:grid-cols-3 gap-2.5">
                    @foreach([
                        ['unfurnished', 'Unfurnished', 'Bare shell',                       'squares-2x2'],
                        ['semi',        'Semi-furnished','Fittings, wardrobes, modular kitchen','home-modern'],
                        ['full',        'Fully furnished','Move-in ready with appliances',  'sparkles'],
                    ] as [$value, $label, $hint, $icon])
                        <x-choice-card layout="row" model="form.furnishing" :value="$value"
                                       :label="$label" :hint="$hint" :icon="$icon" />
                    @endforeach
                </div>
            </div>

            <p class="text-[11px] text-rose-600 flex items-center gap-1" x-show="errors.area" x-cloak>
                <x-icon name="exclamation-triangle" class="w-3 h-3 shrink-0" /><span x-text="errors.area"></span>
            </p>
        </div>
    </x-form-section>

    {{-- Plot-only area block --}}
    <x-form-section title="Plot area" step="1.3" icon="map-pin"
                    subtitle="Plots are compared on total land area and frontage."
                    x-show="form.type === 'plot'" x-cloak>
        <div class="grid sm:grid-cols-2 gap-4">
            <x-input label="Plot area" type="number" min="0" suffix="sq.ft"
                     x-model.number="form.carpet" placeholder="2400" />
            <x-input label="Road frontage" type="number" min="0" suffix="ft" optional
                     x-model.number="form.builtup" placeholder="40" />
        </div>
    </x-form-section>

    {{-- ══════════════ Description ══════════════ --}}
    <x-form-section title="Description" step="1.4" icon="document-text"
                    subtitle="Sellers who describe the neighbourhood receive 1.8× more offers.">
        <x-slot:aside>
            <x-button variant="soft" size="xs" icon="sparkles" @click="suggestDescription()">
                Draft with AI
            </x-button>
        </x-slot:aside>

        <x-input textarea rows="5" x-model="form.description"
                 placeholder="What makes this property worth a premium? Cover the view, natural light, society amenities, commute times and nearby schools or metro."
                 hint-expr="descriptionHint" />

        {{-- Quick prompts --}}
        <div class="flex flex-wrap gap-1.5 mt-3">
            <template x-for="chip in descriptionChips" :key="chip">
                <button type="button" @click="appendChip(chip)"
                        class="h-7 px-2.5 rounded-lg bg-slate-100 text-slate-600 text-[11px] font-semibold
                               transition hover:bg-brand-50 hover:text-brand-600">
                    + <span x-text="chip"></span>
                </button>
            </template>
        </div>
    </x-form-section>
</div>
