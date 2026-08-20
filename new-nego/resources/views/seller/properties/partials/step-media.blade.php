{{--
    Step 3 — Media, amenities and paperwork.

    Photos are the single biggest driver of offer volume, so this step leads with the
    dropzone and keeps a visible count against the recommended minimum. The document
    checklist is deliberately last: it is what lets a listing carry the Verified badge.
--}}
<div class="space-y-4">

    {{-- ══════════════ Photos ══════════════ --}}
    <x-form-section title="Photos" step="3.1" icon="eye"
                    subtitle="Listings with 8 or more photos receive 3.4× more negotiation requests.">
        <x-slot:aside>
            <span class="inline-flex items-center h-6 px-2.5 rounded-full text-[10.5px] font-bold ring-1 ring-inset"
                  :class="photoChip">
                <span x-text="form.photos.length"></span> / 8 recommended
            </span>
        </x-slot:aside>

        <x-upload-zone model="form.photos" :max="12" :max-mb="8"
                       title="Add property photos"
                       hint="JPG or PNG · up to 8 MB each · drag to reorder, the first photo becomes the cover" />

        {{-- Shot-list nudge: tells the seller which rooms are still missing --}}
        <div class="mt-4 pt-4 border-t border-slate-100">
            <p class="text-[11.5px] font-semibold text-slate-600 mb-2">Buyers look for these shots</p>
            <div class="flex flex-wrap gap-1.5">
                @foreach(['Living room', 'Kitchen', 'Master bedroom', 'Bathroom', 'Balcony / view', 'Building exterior', 'Parking', 'Society amenities'] as $shot)
                    <span class="inline-flex items-center gap-1 h-6 px-2 rounded-lg bg-slate-100 text-slate-500 text-[10.5px] font-semibold">
                        <x-icon name="eye" class="w-2.5 h-2.5" />{{ $shot }}
                    </span>
                @endforeach
            </div>
        </div>

        <p class="text-[11px] text-rose-600 flex items-center gap-1 mt-3" x-show="errors.photos" x-cloak>
            <x-icon name="exclamation-triangle" class="w-3 h-3 shrink-0" /><span x-text="errors.photos"></span>
        </p>
    </x-form-section>

    {{-- ══════════════ Video + floor plan ══════════════ --}}
    <x-form-section title="Video tour & floor plan" step="3.2" icon="video-camera"
                    subtitle="Optional, but both cut the number of physical viewings a deal needs.">
        <div class="space-y-4">
            <x-input label="Video tour link" icon="link" optional
                     x-model="form.videoUrl"
                     placeholder="https://youtube.com/watch?v=…"
                     hint-expr="videoHint" />

            <div>
                <p class="text-xs font-semibold text-slate-700 mb-2">
                    Floor plan <span class="text-[10px] font-medium text-slate-400 ml-1">Optional</span>
                </p>
                <x-upload-zone model="form.floorPlan" :max="2" :max-mb="5" variant="compact"
                               icon="document-text" accept="image/*,application/pdf"
                               title="Add a floor plan"
                               hint="Image or PDF · up to 5 MB" :sortable="false" />
            </div>
        </div>
    </x-form-section>

    {{-- ══════════════ Amenities ══════════════ --}}
    <x-form-section title="Amenities" step="3.3" icon="sparkles"
                    subtitle="Each amenity is a filter a buyer can search on — and a reason to hold your price.">
        <x-slot:aside>
            <span class="text-[11px] font-bold text-slate-400 tabular-nums">
                <span x-text="form.amenities.length"></span> selected
            </span>
        </x-slot:aside>

        <div class="space-y-4">
            @foreach([
                ['Building', [
                    ['lift',      'Lift',            'arrow-trending-up'],
                    ['power',     'Power backup',    'bolt'],
                    ['security',  '24×7 security',   'shield-check'],
                    ['cctv',      'CCTV',            'video-camera'],
                    ['intercom',  'Intercom',        'phone'],
                    ['fire',      'Fire safety',     'exclamation-triangle'],
                ]],
                ['Lifestyle', [
                    ['gym',       'Gymnasium',       'trophy'],
                    ['pool',      'Swimming pool',   'globe-alt'],
                    ['clubhouse', 'Clubhouse',       'building-office'],
                    ['garden',    'Garden / park',   'home-modern'],
                    ['play',      'Kids play area',  'face-smile'],
                    ['sports',    'Sports court',    'trophy'],
                ]],
                ['Convenience', [
                    ['parking',   'Covered parking', 'truck'],
                    ['visitor',   'Visitor parking', 'map-pin'],
                    ['water',     '24×7 water',      'globe-alt'],
                    ['waste',     'Waste disposal',  'trash'],
                    ['metro',     'Metro under 1 km','signal'],
                    ['school',    'School nearby',   'clipboard'],
                ]],
            ] as [$group, $items])
                <div>
                    <p class="text-[10.5px] font-bold uppercase tracking-wider text-slate-400 mb-2">{{ $group }}</p>
                    <div class="grid grid-cols-2 sm:grid-cols-3 xl:grid-cols-4 gap-2">
                        @foreach($items as [$value, $label, $icon])
                            <x-choice-card multiple model="form.amenities"
                                           :value="$value" :label="$label" :icon="$icon" />
                        @endforeach
                    </div>
                </div>
            @endforeach
        </div>
    </x-form-section>

    {{-- ══════════════ Documents ══════════════ --}}
    <x-form-section title="Ownership documents" step="3.4" icon="shield-check" tone="green"
                    subtitle="Uploaded documents stay private until you release them inside the negotiation room."
                    badge="Earns the Verified badge" badge-color="green">

        <div class="space-y-4">
            {{-- Checklist --}}
            <div class="grid sm:grid-cols-2 gap-2">
                @foreach([
                    ['title',    'Title deed / sale deed',     'Proof you own the property'],
                    ['tax',      'Latest property tax receipt','Confirms no dues'],
                    ['noc',      'Society NOC',                'Required for resale flats'],
                    ['occupancy','Occupancy certificate',      'Confirms legal completion'],
                    ['approval', 'Approved building plan',     'Sanctioned layout'],
                    ['ec',       'Encumbrance certificate',    'Shows the property is loan-free'],
                ] as [$value, $label, $hint])
                    <x-choice-card multiple layout="row" tone="green" model="form.verified"
                                   :value="$value" :label="$label" :hint="$hint" icon="document-text" />
                @endforeach
            </div>

            <x-upload-zone model="form.documents" :max="8" :max-mb="10" variant="compact"
                           icon="paper-clip" accept="application/pdf,image/*"
                           title="Attach the documents you ticked"
                           hint="PDF or image · up to 10 MB each · encrypted at rest" :sortable="false" />

            <div class="flex items-start gap-2.5 rounded-xl bg-emerald-50 ring-1 ring-emerald-200 p-3.5">
                <x-icon name="lock-closed" class="w-4 h-4 text-emerald-600 shrink-0 mt-px" />
                <p class="text-[11.5px] text-emerald-800 leading-relaxed">
                    <span class="font-bold">Nothing is shared automatically.</span>
                    Buyers see only that a document exists. You choose what to release, and when, from the
                    Documents tab of the negotiation room.
                </p>
            </div>
        </div>
    </x-form-section>
</div>
