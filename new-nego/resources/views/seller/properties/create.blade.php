{{--
    Seller — List a property.

    A four-step listing wizard. Everything lives in one Alpine component (`form` is
    the payload, the rest is derived) so wiring the backend later means posting
    `form` from publish() and saveDraft() — no markup changes.

    Steps are Blade partials under seller/properties/partials so each one stays
    readable on its own; the sticky rail on the right previews the buyer's view.
--}}
@extends('layouts.dashboard')

@section('title', 'List a property · PropCid')
@section('role', 'seller')

@section('content')
<div x-data="listingWizard()" class="px-4 sm:px-6 lg:px-8 py-6 max-w-[1600px] mx-auto pb-28 lg:pb-32">

    <x-page-header title="List a property"
                   subtitle="Set your asking price and your private negotiation floor — PropCid handles the rest."
                   :crumbs="[['Seller', route('seller.dashboard')], ['My properties', route('seller.dashboard')], ['New listing', null]]">
        <x-slot:actions>
            <x-button variant="ghost" size="md" icon="arrow-uturn-left" as="a" href="{{ route('seller.dashboard') }}"
                      class="hidden sm:inline-flex">
                Discard
            </x-button>
            <x-button variant="outline" size="md" icon="clipboard" @click="saveDraft(true)" ::disabled="saving">
                <span x-text="saving ? 'Saving…' : 'Save draft'">Save draft</span>
            </x-button>
        </x-slot:actions>
    </x-page-header>

    {{-- ══════════════ Wizard rail ══════════════ --}}
    <div class="rounded-2xl bg-white ring-1 ring-slate-900/5 shadow-sm px-4 sm:px-6 py-4 sm:py-5 mb-4">
        @include('seller.properties.partials.stepper')
    </div>

    {{-- ══════════════ Body ══════════════ --}}
    <div class="grid lg:grid-cols-[minmax(0,1fr)_20rem] xl:grid-cols-[minmax(0,1fr)_22rem] gap-4 items-start">

        {{-- Steps --}}
        <div>
            <div x-show="step === 0" x-cloak class="animate-rise">
                @include('seller.properties.partials.step-details')
            </div>
            <div x-show="step === 1" x-cloak class="animate-rise">
                @include('seller.properties.partials.step-pricing')
            </div>
            <div x-show="step === 2" x-cloak class="animate-rise">
                @include('seller.properties.partials.step-media')
            </div>
            <div x-show="step === 3" x-cloak class="animate-rise">
                @include('seller.properties.partials.step-review')
            </div>
        </div>

        {{-- Sticky preview rail --}}
        <aside class="order-first lg:order-last">
            @include('seller.properties.partials.live-preview')
        </aside>
    </div>

    {{-- ══════════════ Sticky action bar ══════════════ --}}
    <div class="fixed bottom-0 left-0 right-0 z-30 lg:left-64 xl:left-[17rem] border-t border-slate-200 bg-white/90 backdrop-blur-xl">
        <div class="px-4 sm:px-6 lg:px-8 py-3 max-w-[1600px] mx-auto flex items-center gap-3">

            <x-button variant="outline" size="md" icon="chevron-left" @click="back()" x-show="step > 0" x-cloak>
                Back
            </x-button>

            {{-- Progress readout --}}
            <div class="flex-1 min-w-0 hidden sm:block">
                <p class="text-[11.5px] font-semibold text-slate-500 truncate">
                    <span x-text="steps[step].label"></span>
                    <span class="text-slate-300 mx-1.5">·</span>
                    <span class="text-slate-400" x-text="`step ${step + 1} of ${steps.length}`"></span>
                </p>
                <p class="text-[11px] text-slate-400 truncate mt-0.5" x-show="step < 3" x-cloak x-text="steps[step].hint"></p>
                <p class="text-[11px] truncate mt-0.5" x-show="step === 3" x-cloak
                   :class="blockers.length ? 'text-rose-600 font-semibold' : 'text-emerald-600 font-semibold'"
                   x-text="blockers.length ? `${blockers.length} field(s) still required` : 'Ready to publish'"></p>
            </div>

            <div class="flex-1 sm:hidden"></div>

            <x-button variant="primary" size="md" trailing="chevron-right" @click="next()" x-show="step < 3" x-cloak>
                Continue
            </x-button>

            <x-button variant="success" size="md" icon="paper-airplane" @click="publish()"
                      x-show="step === 3" x-cloak ::disabled="publishing">
                <span x-text="publishing ? 'Publishing…' : publishLabel"></span>
            </x-button>
        </div>
    </div>

    {{-- ══════════════ Published confirmation ══════════════ --}}
    <x-modal show="published" title="Your listing is live" icon="check-circle" tone="green"
             subtitle-expr="`${form.title || 'Your property'} is now visible to buyers in ${form.city || 'your city'}.`">

        <div class="space-y-3">
            <div class="rounded-xl bg-slate-50 ring-1 ring-slate-200/70 p-3.5 space-y-2.5">
                <template x-for="row in publishedSummary" :key="row.label">
                    <div class="flex items-baseline justify-between gap-3">
                        <span class="text-[11.5px] text-slate-400" x-text="row.label"></span>
                        <span class="text-[12.5px] font-bold text-slate-800 tabular-nums" x-text="row.value"></span>
                    </div>
                </template>
            </div>

            <div class="flex items-start gap-2.5 rounded-xl bg-brand-50 ring-1 ring-brand-200 p-3.5">
                <x-icon name="light-bulb" class="w-4 h-4 text-brand-600 shrink-0 mt-px" />
                <p class="text-[11.5px] text-brand-800 leading-relaxed">
                    <span class="font-bold">What happens next.</span>
                    Buyers who send an offer above your auto-reject threshold land in
                    <em>Buyer requests</em>. Accept one and you will be asked to pick three meeting slots.
                </p>
            </div>
        </div>

        <x-slot:footer>
            <x-button variant="outline" size="md" @click="published = false">List another</x-button>
            <x-button variant="primary" size="md" icon="banknotes" as="a" href="{{ route('seller.offers') }}">
                Go to buyer requests
            </x-button>
        </x-slot:footer>
    </x-modal>
</div>
@endsection

@push('scripts')
<script>
/**
 * Listing wizard.
 *
 * `form` is the whole payload and the only thing a backend needs; every other
 * property is derived from it. Validation is intentionally split in two:
 *   errors[]    — blocks the Continue button on the current step
 *   blockers[]  — blocks Publish on the review step
 *   warnings[]  — never blocks, but tells the seller what will cost them offers
 */
document.addEventListener('alpine:init', () => {
    Alpine.data('listingWizard', () => ({

        /* ── Wizard position ─────────────────────────────────────────────── */
        step: 0,
        furthest: 0,
        steps: [
            { key: 'details', label: 'Property details',  hint: 'Type, address, rooms and area' },
            { key: 'pricing', label: 'Pricing & terms',   hint: 'Asking price and negotiation floor' },
            { key: 'media',   label: 'Media & documents', hint: 'Photos, amenities and paperwork' },
            { key: 'review',  label: 'Review & publish',  hint: 'Check everything, then go live' },
        ],

        errors: {},
        panels: { details: true, pricing: true, media: false },

        saving: false,
        savedAt: null,
        savedTick: 0,
        publishing: false,
        published: false,

        /* ── The payload ─────────────────────────────────────────────────── */
        form: {
            // step 1 — details
            type: 'apartment',
            title: '',
            city: '',
            locality: '',
            address: '',
            pincode: '',
            facing: '',
            age: '',
            beds: 3,
            baths: 2,
            balconies: 1,
            carpet: null,
            builtup: null,
            floor: null,
            totalFloors: null,
            furnishing: 'semi',
            description: '',

            // step 2 — pricing & guardrails
            price: null,
            maintenance: null,
            booking: null,
            priceIncludes: ['parking'],
            negotiable: true,
            floorPrice: null,
            autoReject: true,
            autoRejectPct: 12,
            responseSla: '24',
            offerWindow: '48',
            allowSpecialist: true,
            commitmentFee: true,

            // step 3 — media
            photos: [],
            floorPlan: [],
            documents: [],
            videoUrl: '',
            amenities: ['lift', 'parking', 'security'],
            verified: [],

            // step 4 — publish
            publishMode: 'live',
            publishAt: '',
            publishTime: '09:00',
            terms: false,
        },

        init() {
            /* Autosave the draft as the seller types. Deep by default in Alpine 3. */
            this.$watch('form', () => this.queueSave());

            /* Keeps "saved 2 min ago" honest without re-rendering on every tick. */
            setInterval(() => { if (this.savedAt) this.savedTick++; }, 30000);
        },

        /* ── Navigation ──────────────────────────────────────────────────── */
        go(i) {
            if (i > this.furthest) return;
            this.step = i;
            this.errors = {};
            this.scrollUp();
        },

        next() {
            if (! this.validateStep()) {
                this.toast('error', 'Almost there', 'Fill in the highlighted fields to continue.');
                return;
            }
            if (this.step >= this.steps.length - 1) return;
            this.step++;
            this.furthest = Math.max(this.furthest, this.step);
            this.errors = {};
            this.scrollUp();
        },

        back() {
            if (this.step === 0) return;
            this.step--;
            this.errors = {};
            this.scrollUp();
        },

        scrollUp() {
            window.scrollTo({ top: 0, behavior: 'smooth' });
        },

        /* ── Per-step validation ─────────────────────────────────────────── */
        validateStep() {
            const e = {};
            const f = this.form;

            if (this.step === 0) {
                if (! f.type) e.type = 'Pick a property type.';
                if (! f.title || f.title.trim().length < 10) e.where = 'Give the listing a headline of at least 10 characters.';
                else if (! f.city || ! f.locality) e.where = 'City and locality are both required.';
                if (! f.carpet || f.carpet <= 0) e.area = f.type === 'plot' ? 'Enter the plot area.' : 'Enter the carpet area.';
            }

            if (this.step === 1) {
                if (! f.price || f.price <= 0) e.price = 'Enter your asking price.';
                else if (f.negotiable) {
                    if (! f.floorPrice || f.floorPrice <= 0) e.price = 'Set a negotiation floor, or turn negotiation off.';
                    else if (f.floorPrice >= f.price) e.price = 'Your floor must be below your asking price.';
                }
            }

            if (this.step === 2) {
                if (! f.photos.length) e.photos = 'Add at least one photo — listings without photos are not shown in Discover.';
            }

            this.errors = e;
            return Object.keys(e).length === 0;
        },

        /* ── Publish gate ────────────────────────────────────────────────── */
        get blockers() {
            const f = this.form, out = [];
            if (! f.title || f.title.trim().length < 10) out.push({ step: 0, label: 'Listing headline is missing or too short', });
            if (! f.city)      out.push({ step: 0, label: 'City is not selected' });
            if (! f.locality)  out.push({ step: 0, label: 'Locality is empty' });
            if (! f.carpet)    out.push({ step: 0, label: f.type === 'plot' ? 'Plot area is empty' : 'Carpet area is empty' });
            if (! f.price)     out.push({ step: 1, label: 'Asking price is not set' });
            if (f.negotiable && (! f.floorPrice || f.floorPrice >= f.price)) {
                out.push({ step: 1, label: 'Negotiation floor must be set below the asking price' });
            }
            if (! f.photos.length) out.push({ step: 2, label: 'No photos uploaded' });
            if (! f.terms)     out.push({ step: 3, label: 'Listing terms not accepted' });
            return out;
        },

        get warnings() {
            const f = this.form, out = [];
            if (f.photos.length && f.photos.length < 8) {
                out.push({ step: 2, label: `Only ${f.photos.length} photo(s) — 8 or more attracts 3.4× more requests` });
            }
            if (! f.description || f.description.trim().length < 120) {
                out.push({ step: 0, label: 'Description is short — buyers skip listings without detail' });
            }
            if (! f.address)   out.push({ step: 0, label: 'No full address — slows down the meeting stage' });
            if (! f.age)       out.push({ step: 0, label: 'Property age not set — it is a common buyer filter' });
            if (f.verified.length < 3) out.push({ step: 2, label: 'Fewer than 3 documents — you miss the Verified badge' });
            if (! f.videoUrl)  out.push({ step: 2, label: 'No video tour — expect more physical viewings' });
            if (! f.maintenance) out.push({ step: 1, label: 'Monthly maintenance not stated — a frequent first question' });
            return out;
        },

        get publishLabel() {
            return { live: 'Publish listing', scheduled: 'Schedule listing', draft: 'Save as draft' }[this.form.publishMode] || 'Publish listing';
        },

        publish() {
            if (this.blockers.length) {
                this.toast('error', 'Cannot publish yet', `${this.blockers.length} required field(s) are still empty.`);
                return;
            }

            this.publishing = true;
            /* Stands in for the POST. Swap for a fetch() and keep everything else. */
            setTimeout(() => {
                this.publishing = false;
                this.savedAt = Date.now();

                if (this.form.publishMode === 'draft') {
                    this.toast('success', 'Draft saved', 'Publish it from My Properties whenever you are ready.');
                    return;
                }
                this.published = true;
            }, 900);
        },

        /* ── Draft autosave ──────────────────────────────────────────────── */
        queueSave() {
            clearTimeout(this._saveTimer);
            this._saveTimer = setTimeout(() => this.saveDraft(), 1200);
        },

        saveDraft(announce = false) {
            if (this.saving) return;
            this.saving = true;
            setTimeout(() => {
                this.saving = false;
                this.savedAt = Date.now();
                this.savedTick++;
                if (announce) this.toast('success', 'Draft saved', 'Pick this up any time from My Properties.');
            }, 600);
        },

        get savedNote() {
            /* savedTick is read so the getter re-evaluates as time passes. */
            void this.savedTick;
            if (! this.savedAt) return 'Draft not saved yet';
            const mins = Math.floor((Date.now() - this.savedAt) / 60000);
            if (mins < 1) return 'Draft saved just now';
            if (mins === 1) return 'Draft saved 1 min ago';
            return `Draft saved ${mins} min ago`;
        },

        /* ── Money & area helpers ────────────────────────────────────────── */
        money(v) {
            if (v === null || v === undefined || v === '' || isNaN(v)) return '₹—';
            const n = Number(v);
            return '₹' + (Number.isInteger(n) ? n : n.toFixed(2).replace(/0+$/, '').replace(/\.$/, '')) + 'L';
        },

        rupees(v) {
            if (! v) return '₹—';
            return '₹' + new Intl.NumberFormat('en-IN', { maximumFractionDigits: 0 }).format(v);
        },

        get perSqftValue() {
            const { price, carpet } = this.form;
            if (! price || ! carpet) return null;
            return (price * 100000) / carpet;
        },

        get perSqft() {
            return this.perSqftValue ? this.rupees(this.perSqftValue) : '₹—';
        },

        get perSqftShort() {
            return this.perSqftValue ? `${this.rupees(this.perSqftValue)}/sq.ft` : '';
        },

        get perSqftNote() {
            if (! this.form.carpet) return 'add carpet area';
            if (! this.form.price) return 'add a price';
            return 'per sq.ft carpet';
        },

        /* ── Locality benchmark (illustrative reference band) ────────────── */
        get benchmark() {
            /*
             * Stand-in for a comparables lookup — replace with the real ₹/sq.ft
             * median for the locality when the backend is wired.
             *
             * These midpoints are deliberately calibrated to the prototype's own
             * demo listings (₹41L–₹92L against 1,120–2,240 sq.ft, i.e. roughly
             * ₹3,800–4,300/sq.ft). Using true market rates here would make every
             * seeded listing read "below market" and the panel would look broken.
             */
            const mid = {
                'Mumbai': 4200, 'Delhi NCR': 4000, 'Bengaluru': 4100, 'Pune': 3900,
                'Hyderabad': 3600, 'Chennai': 3700, 'Ahmedabad': 3200, 'Kolkata': 3300,
            }[this.form.city] || 3800;
            return { low: mid * 0.85, mid, high: mid * 1.15 };
        },

        get benchmarkPos() {
            const v = this.perSqftValue;
            if (! v) return 50;
            const { low, high } = this.benchmark;
            return Math.max(2, Math.min(98, ((v - low) / (high - low)) * 100));
        },

        get benchmarkNote() {
            const v = this.perSqftValue;
            const { low, mid, high } = this.benchmark;
            const band = `${this.rupees(low)} – ${this.rupees(high)}`;

            if (! v) return `Comparable listings in <span class="font-semibold text-slate-700">${this.form.city || 'this city'}</span> trade at ${band} per sq.ft.`;
            if (v < low)  return `At ${this.rupees(v)}/sq.ft you are <span class="font-bold text-emerald-600">below</span> the ${band} local band — expect fast interest, and consider raising your floor.`;
            if (v > high) return `At ${this.rupees(v)}/sq.ft you are <span class="font-bold text-rose-600">above</span> the ${band} local band — expect deeper counter offers.`;
            return `At ${this.rupees(v)}/sq.ft you are <span class="font-bold text-slate-700">in line</span> with the ${band} local band.`;
        },

        /* ── Negotiation band ────────────────────────────────────────────── */
        get discountPct() {
            const { price, floorPrice } = this.form;
            if (! price || ! floorPrice || floorPrice >= price) return 0;
            return ((price - floorPrice) / price) * 100;
        },

        get floorPct() {
            return this.discountPct ? Math.round(this.discountPct) : null;
        },

        setFloorPct(pct) {
            if (! this.form.price) {
                this.toast('warn', 'Add a price first', 'The floor is calculated from your asking price.');
                return;
            }
            this.form.floorPrice = Number((this.form.price * (1 - pct / 100)).toFixed(2));
        },

        /* The rail is scaled 0–20% discount: left edge is the asking price. */
        get bandWidth() {
            return Math.max(0, Math.min(100, (this.discountPct / 20) * 100));
        },

        get autoRejectPos() {
            return Math.max(0, Math.min(100, (this.form.autoRejectPct / 20) * 100));
        },

        get autoRejectPrice() {
            if (! this.form.price) return null;
            return Number((this.form.price * (1 - this.form.autoRejectPct / 100)).toFixed(2));
        },

        get autoRejectBelowFloor() {
            const t = this.autoRejectPrice;
            return !!(t && this.form.floorPrice && t < this.form.floorPrice);
        },

        get bandLabel() {
            const { price, floorPrice } = this.form;
            if (! price) return 'Add an asking price';
            if (! floorPrice || floorPrice >= price) return `${this.money(price)} · no floor set`;
            return `${this.money(floorPrice)} – ${this.money(price)}`;
        },

        get maxDiscount() {
            if (! this.discountPct) return '—';
            const { price, floorPrice } = this.form;
            return `${this.discountPct.toFixed(1)}% · ${this.money(Number((price - floorPrice).toFixed(2)))}`;
        },

        /* ── Live hints ──────────────────────────────────────────────────── */
        get titleHint() {
            const len = (this.form.title || '').trim().length;
            if (! len) return '<span class="text-slate-400">Include the configuration, a standout feature and the locality.</span>';
            if (len < 10) return '<span class="text-rose-600 font-medium">Too short — aim for 30 to 70 characters.</span>';
            if (len > 80) return `<span class="text-amber-600 font-medium">${len} characters — search results truncate around 80.</span>`;
            return `<span class="text-emerald-600 font-medium">Looks good — ${len} characters.</span>`;
        },

        get builtupHint() {
            const { carpet, builtup } = this.form;
            if (! carpet || ! builtup) return '<span class="text-slate-400">Usually 15–25% above carpet area.</span>';
            if (builtup <= carpet) return '<span class="text-rose-600 font-medium">Built-up area should exceed carpet area.</span>';
            const load = ((builtup - carpet) / carpet) * 100;
            const tone = load > 35 ? 'text-amber-600' : 'text-emerald-600';
            return `<span class="${tone} font-medium">${load.toFixed(0)}% loading</span><span class="text-slate-400"> — buyers notice anything above 35%.</span>`;
        },

        get descriptionHint() {
            const len = (this.form.description || '').trim().length;
            if (! len) return '<span class="text-slate-400">Aim for 150–400 characters.</span>';
            if (len < 120) return `<span class="text-amber-600 font-medium">${len} characters</span><span class="text-slate-400"> — add another line or two.</span>`;
            return `<span class="text-emerald-600 font-medium">${len} characters — good detail.</span>`;
        },

        get priceHint() {
            if (! this.form.price) return '<span class="text-slate-400">Enter the figure buyers will see in Discover.</span>';
            return `<span class="text-slate-500">Shown to buyers as </span><span class="font-bold text-slate-800">${this.money(this.form.price)}</span>`;
        },

        get floorHint() {
            const { price, floorPrice } = this.form;
            if (! price) return '<span class="text-slate-400">Set your asking price first.</span>';
            if (! floorPrice) return '<span class="text-slate-400">The lowest figure you would sign at. Never shown to buyers.</span>';
            if (floorPrice >= price) return '<span class="text-rose-600 font-medium">Your floor must be below the asking price.</span>';
            return `<span class="text-emerald-600 font-medium">${this.discountPct.toFixed(1)}% of room</span><span class="text-slate-400"> — the room can move between these two figures.</span>`;
        },

        get videoHint() {
            const u = (this.form.videoUrl || '').trim();
            if (! u) return '<span class="text-slate-400">YouTube, Vimeo or Drive link.</span>';
            if (! /^https?:\/\//i.test(u)) return '<span class="text-rose-600 font-medium">Include the full https:// link.</span>';
            return '<span class="text-emerald-600 font-medium">Link looks valid.</span>';
        },

        get photoChip() {
            const n = this.form.photos.length;
            if (n >= 8) return 'bg-emerald-50 text-emerald-700 ring-emerald-200';
            if (n >= 1) return 'bg-amber-50 text-amber-700 ring-amber-200';
            return 'bg-slate-100 text-slate-500 ring-slate-200';
        },

        /* ── Description helpers ─────────────────────────────────────────── */
        descriptionChips: [
            'Metro connectivity', 'Schools nearby', 'Abundant natural light',
            'Recently renovated', 'Corner unit', 'Vastu compliant', 'Gated society',
        ],

        appendChip(chip) {
            const sentences = {
                'Metro connectivity':     'The nearest metro station is a short walk away.',
                'Schools nearby':         'Reputed schools and daycare are within a 2 km radius.',
                'Abundant natural light': 'Large windows keep every room bright through the day.',
                'Recently renovated':     'The home was fully renovated recently, including flooring and fittings.',
                'Corner unit':            'Being a corner unit, it enjoys extra ventilation and privacy.',
                'Vastu compliant':        'The layout is Vastu compliant.',
                'Gated society':          'It sits inside a gated society with round-the-clock security.',
            };
            const line = sentences[chip] || chip;
            const current = (this.form.description || '').trim();
            if (current.includes(line)) return;
            this.form.description = current ? `${current} ${line}` : line;
        },

        suggestDescription() {
            const f = this.form;
            if (! f.city || ! f.locality) {
                this.toast('warn', 'Add the location first', 'The draft is built from your city and locality.');
                return;
            }

            const typeWord = {
                apartment: 'apartment', villa: 'villa', independent: 'builder floor',
                plot: 'plot', commercial: 'commercial space',
            }[f.type] || 'property';

            const furnish = { unfurnished: 'unfurnished', semi: 'semi-furnished', full: 'fully furnished' }[f.furnishing];

            const parts = [];
            parts.push(f.type === 'plot'
                ? `A ${f.carpet ? f.carpet + ' sq.ft ' : ''}${typeWord} in ${f.locality}, ${f.city}.`
                : `A ${furnish} ${f.beds}BHK ${typeWord} in ${f.locality}, ${f.city}${f.carpet ? `, spread across ${f.carpet} sq.ft of carpet area` : ''}.`);

            if (f.floor && f.totalFloors) parts.push(`Positioned on floor ${f.floor} of ${f.totalFloors}.`);
            if (f.facing) parts.push(`The home is ${f.facing.replace('-', '-')}-facing.`);
            if (f.baths) parts.push(`It offers ${f.baths} bathroom${f.baths > 1 ? 's' : ''}${f.balconies ? ` and ${f.balconies} balcon${f.balconies > 1 ? 'ies' : 'y'}` : ''}.`);
            if (f.amenities.length) parts.push(`Society amenities include ${f.amenities.slice(0, 4).map(a => this.amenityLabel(a).toLowerCase()).join(', ')}.`);
            if (f.negotiable) parts.push('The asking price is open to a reasonable negotiation.');

            this.form.description = parts.join(' ');
            this.toast('success', 'Draft written', 'Edit it freely — this is only a starting point.');
        },

        /* ── Amenity labels (mirrors step-media) ─────────────────────────── */
        amenityLabels: {
            lift: 'Lift', power: 'Power backup', security: '24×7 security', cctv: 'CCTV',
            intercom: 'Intercom', fire: 'Fire safety', gym: 'Gymnasium', pool: 'Swimming pool',
            clubhouse: 'Clubhouse', garden: 'Garden / park', play: 'Kids play area', sports: 'Sports court',
            parking: 'Covered parking', visitor: 'Visitor parking', water: '24×7 water',
            waste: 'Waste disposal', metro: 'Metro under 1 km', school: 'School nearby',
        },

        amenityLabel(key) {
            return this.amenityLabels[key] || key;
        },

        /* ── Listing strength ────────────────────────────────────────────── */
        get strengthFactors() {
            const f = this.form;
            return [
                { label: 'Headline written',        weight: 10, done: !!f.title && f.title.trim().length >= 10 },
                { label: 'City and locality set',   weight: 10, done: !!f.city && !!f.locality },
                { label: 'Area entered',            weight: 10, done: !!f.carpet },
                { label: 'Asking price set',        weight: 15, done: !!f.price },
                { label: 'Description over 120 ch', weight: 10, done: (f.description || '').trim().length >= 120 },
                { label: '8 or more photos',        weight: 20, done: f.photos.length >= 8 },
                { label: 'Negotiation floor set',   weight: 10, done: !f.negotiable || (!!f.floorPrice && f.floorPrice < f.price) },
                { label: '3 or more documents',     weight: 10, done: f.verified.length >= 3 },
                { label: 'Video tour added',        weight: 5,  done: !!(f.videoUrl || '').trim() },
            ];
        },

        get strength() {
            return this.strengthFactors.reduce((sum, f) => sum + (f.done ? f.weight : 0), 0);
        },

        get strengthNote() {
            const s = this.strength;
            if (s >= 90) return 'Excellent — this will rank near the top';
            if (s >= 70) return 'Strong listing, a few easy wins left';
            if (s >= 45) return 'Publishable, but you are leaving offers behind';
            return 'Keep going — thin listings get skipped';
        },

        get strengthStroke() {
            const s = this.strength;
            return s >= 70 ? '#059669' : (s >= 45 ? '#d97706' : '#e11d48');
        },

        get strengthText() {
            const s = this.strength;
            return s >= 70 ? 'text-emerald-600' : (s >= 45 ? 'text-amber-600' : 'text-rose-600');
        },

        /* ── Preview rail ────────────────────────────────────────────────── */
        get coverPhoto() {
            return this.form.photos.length ? this.form.photos[0].url : null;
        },

        get previewLocation() {
            const { locality, city } = this.form;
            if (locality && city) return `${locality}, ${city}`;
            return locality || city || 'Locality, City';
        },

        get previewConfig() {
            const f = this.form;
            const out = [];
            if (f.type !== 'plot') {
                out.push({ label: `${f.beds} Bed`, path: 'M2.25 12l8.954-8.955a1.126 1.126 0 0 1 1.591 0L21.75 12M4.5 9.75v10.125c0 .621.504 1.125 1.125 1.125H9.75v-4.875c0-.621.504-1.125 1.125-1.125h2.25c.621 0 1.125.504 1.125 1.125V21h4.125c.621 0 1.125-.504 1.125-1.125V9.75' });
                out.push({ label: `${f.baths} Bath`, path: 'm3.75 13.5 10.5-11.25L12 10.5h8.25L9.75 21.75 12 13.5H3.75Z' });
            }
            out.push({ label: f.carpet ? `${new Intl.NumberFormat('en-IN').format(f.carpet)} sq.ft` : '— sq.ft', path: 'M3.75 3.75v4.5m0-4.5h4.5m-4.5 0L9 9M3.75 20.25v-4.5m0 4.5h4.5m-4.5 0L9 15M20.25 3.75h-4.5m4.5 0v4.5m0-4.5L15 9m5.25 11.25h-4.5m4.5 0v-4.5m0 4.5L15 15' });
            return out;
        },

        /* ── Review summaries ────────────────────────────────────────────── */
        row(label, value, fallback = 'Not set') {
            const empty = value === null || value === undefined || value === '' || value === 0;
            return { label, value: empty ? fallback : value, missing: empty };
        },

        get summaryDetails() {
            const f = this.form;
            const typeLabel = {
                apartment: 'Apartment', villa: 'Villa / Bungalow', independent: 'Builder floor',
                plot: 'Plot / Land', commercial: 'Commercial',
            }[f.type];
            const ageLabel = {
                new: 'Under construction', '0-1': 'Under 1 year', '1-5': '1 – 5 years',
                '5-10': '5 – 10 years', '10+': 'Over 10 years',
            }[f.age];
            const furnishLabel = { unfurnished: 'Unfurnished', semi: 'Semi-furnished', full: 'Fully furnished' }[f.furnishing];

            const rows = [
                this.row('Type', typeLabel),
                this.row('Headline', f.title),
                this.row('Locality', f.locality),
                this.row('City', f.city),
                this.row('PIN code', f.pincode),
                this.row('Full address', f.address, 'Not provided'),
            ];

            if (f.type !== 'plot') {
                rows.push(
                    this.row('Configuration', f.beds ? `${f.beds} Bed · ${f.baths} Bath · ${f.balconies} Balcony` : null),
                    this.row('Carpet area', f.carpet ? `${new Intl.NumberFormat('en-IN').format(f.carpet)} sq.ft` : null),
                    this.row('Built-up area', f.builtup ? `${new Intl.NumberFormat('en-IN').format(f.builtup)} sq.ft` : null),
                    this.row('Floor', f.floor ? `${f.floor}${f.totalFloors ? ` of ${f.totalFloors}` : ''}` : null),
                    this.row('Furnishing', furnishLabel),
                );
            } else {
                rows.push(this.row('Plot area', f.carpet ? `${new Intl.NumberFormat('en-IN').format(f.carpet)} sq.ft` : null));
            }

            rows.push(
                this.row('Facing', f.facing ? f.facing.charAt(0).toUpperCase() + f.facing.slice(1).replace('-', '-') : null),
                this.row('Age', ageLabel),
                this.row('Description', f.description ? `${f.description.trim().length} characters` : null, 'Empty'),
            );

            return rows;
        },

        get priceTiles() {
            const f = this.form;
            return [
                { label: 'Asking', value: this.money(f.price),      note: 'shown to buyers' },
                { label: 'Floor',  value: f.negotiable ? this.money(f.floorPrice) : '—', note: f.negotiable ? 'private' : 'fixed price' },
                { label: 'Per sq.ft', value: this.perSqft,          note: 'carpet' },
                { label: 'Auto-reject', value: f.negotiable && f.autoReject ? this.money(this.autoRejectPrice) : '—', note: f.negotiable && f.autoReject ? `${f.autoRejectPct}% below` : 'off' },
            ];
        },

        get summaryPricing() {
            const f = this.form;
            const includeLabels = { parking: 'Covered parking', registration: 'Registration', gst: 'GST', furniture: 'Furniture' };
            return [
                this.row('Negotiable', f.negotiable ? 'Yes — offers accepted' : 'No — fixed price'),
                this.row('Max discount', f.negotiable ? this.maxDiscount : null, 'Not applicable'),
                this.row('Monthly maintenance', f.maintenance ? this.rupees(f.maintenance) : null),
                this.row('Token amount', f.booking ? this.rupees(f.booking) : null),
                this.row('Price includes', f.priceIncludes.length ? f.priceIncludes.map(k => includeLabels[k] || k).join(', ') : null, 'Nothing included'),
                this.row('Response window', f.negotiable ? `${f.responseSla} hours` : null, 'Not applicable'),
                this.row('Offer expiry', f.negotiable ? (f.offerWindow === '0' ? 'No expiry' : `${f.offerWindow} hours`) : null, 'Not applicable'),
                this.row('Specialist allowed', f.allowSpecialist ? 'Yes' : 'No'),
                this.row('Commitment fee', f.commitmentFee ? '₹500 before the room opens' : 'Not required'),
            ];
        },

        get summaryMedia() {
            const f = this.form;
            return [
                this.row('Photos', f.photos.length ? `${f.photos.length} uploaded` : null, 'None'),
                this.row('Floor plan', f.floorPlan.length ? `${f.floorPlan.length} file(s)` : null, 'None'),
                this.row('Video tour', (f.videoUrl || '').trim() || null, 'None'),
                this.row('Amenities', f.amenities.length ? `${f.amenities.length} selected` : null, 'None'),
                this.row('Documents ticked', f.verified.length ? `${f.verified.length} of 6` : null, 'None'),
                this.row('Files attached', f.documents.length ? `${f.documents.length} file(s)` : null, 'None'),
                this.row('Verified badge', f.verified.length >= 3 ? 'Earned' : null, 'Needs 3 documents'),
            ];
        },

        get publishedSummary() {
            const f = this.form;
            return [
                { label: 'Listing', value: f.title || '—' },
                { label: 'Asking price', value: this.money(f.price) },
                { label: 'Negotiable down to', value: f.negotiable ? this.money(f.floorPrice) : 'Fixed price' },
                { label: 'Listing strength', value: `${this.strength} / 100` },
                { label: 'Visible from', value: f.publishMode === 'scheduled' && f.publishAt ? `${f.publishAt} ${f.publishTime}` : 'Now' },
            ];
        },
    }));
});
</script>
@endpush
