{{--
    PropertyGallery — Airbnb-style photo mosaic with a lightbox.

    <x-property-gallery :images="$images" title="3BHK Sea-View Apartment" />

    Each image is ['src' => …, 'thumb' => …, 'label' => …]. Every tile paints a
    gradient placeholder underneath the <img>, and the <img> removes itself if it
    fails to load — so the page still looks intentional with no network.

    Wiring later: pass $property['images'] straight in; nothing else changes.
--}}
@props([
    'images' => [],
    'title' => 'Property',
])

@php
    $hero = $images[0] ?? null;
    $rest = array_slice($images, 1, 4);
    $count = count($images);
@endphp

<div x-data="{
        images: {{ \Illuminate\Support\Js::from($images) }},
        lightbox: false,
        active: 0,
        open(i) { this.active = i; this.lightbox = true; },
        next()  { this.active = (this.active + 1) % this.images.length; },
        prev()  { this.active = (this.active - 1 + this.images.length) % this.images.length; },
     }"
     @keydown.escape.window="lightbox = false"
     @keydown.arrow-right.window="if (lightbox) next()"
     @keydown.arrow-left.window="if (lightbox) prev()"
     {{ $attributes->merge(['class' => 'relative']) }}>

    {{-- ── Mosaic ───────────────────────────────────────────────────────── --}}
    <div class="grid grid-cols-4 grid-rows-2 gap-2 h-[260px] sm:h-[340px] lg:h-[420px] rounded-2xl overflow-hidden">

        {{-- Hero --}}
        @if($hero)
            <button type="button" @click="open(0)"
                    class="group relative col-span-4 row-span-2 sm:col-span-2 overflow-hidden bg-gradient-to-br from-brand-600 via-brand-500 to-indigo-400
                           focus:outline-none focus-visible:ring-4 focus-visible:ring-brand-500/40">
                <x-icon name="home-modern" class="absolute inset-0 m-auto w-16 h-16 text-white/40" />
                <img src="{{ $hero['src'] }}" alt="{{ $title }} — {{ $hero['label'] }}"
                     onerror="this.remove()"
                     class="relative w-full h-full object-cover transition-transform duration-500 ease-out group-hover:scale-[1.04]">
                <span class="absolute inset-0 bg-slate-900/0 group-hover:bg-slate-900/10 transition-colors"></span>
            </button>
        @endif

        {{-- Four supporting tiles (hidden on the narrowest screens) --}}
        @foreach($rest as $i => $image)
            <button type="button" @click="open({{ $i + 1 }})"
                    class="group relative hidden sm:block col-span-1 row-span-1 overflow-hidden bg-gradient-to-br from-slate-200 to-slate-300
                           focus:outline-none focus-visible:ring-4 focus-visible:ring-brand-500/40">
                <x-icon name="home-modern" class="absolute inset-0 m-auto w-8 h-8 text-white/60" />
                <img src="{{ $image['thumb'] }}" alt="{{ $title }} — {{ $image['label'] }}"
                     loading="lazy" onerror="this.remove()"
                     class="relative w-full h-full object-cover transition-transform duration-500 ease-out group-hover:scale-[1.06]">
                <span class="absolute inset-0 bg-slate-900/0 group-hover:bg-slate-900/10 transition-colors"></span>
            </button>
        @endforeach
    </div>

    {{-- ── Overlays ─────────────────────────────────────────────────────── --}}

    {{-- Verified pill --}}
    <div class="absolute top-3 left-3 flex items-center gap-2">
        <span class="inline-flex items-center gap-1.5 h-7 px-2.5 rounded-full bg-white/90 backdrop-blur
                     text-[11px] font-bold text-emerald-700 shadow-sm ring-1 ring-black/5">
            <x-icon name="shield-check" class="w-3.5 h-3.5" />
            Verified listing
        </span>
    </div>

    {{-- Show all photos --}}
    <button type="button" @click="open(0)"
            class="absolute bottom-3 right-3 inline-flex items-center gap-1.5 h-9 px-3.5 rounded-xl
                   bg-white/95 backdrop-blur text-[12px] font-bold text-slate-700 shadow-md ring-1 ring-black/5
                   transition-all duration-150 hover:bg-white active:scale-95">
        <x-icon name="squares-2x2" class="w-4 h-4 text-slate-400" />
        Show all {{ $count }} photos
    </button>

    {{-- ── Lightbox ─────────────────────────────────────────────────────── --}}
    <div x-show="lightbox" x-cloak
         x-transition:enter="transition ease-out duration-200"
         x-transition:enter-start="opacity-0" x-transition:enter-end="opacity-100"
         x-transition:leave="transition ease-in duration-150"
         x-transition:leave-start="opacity-100" x-transition:leave-end="opacity-0"
         class="fixed inset-0 z-[70] bg-slate-950/95 backdrop-blur-sm flex flex-col"
         role="dialog" aria-modal="true" aria-label="Property photos">

        {{-- Top bar --}}
        <div class="shrink-0 flex items-center justify-between gap-3 px-4 sm:px-6 py-3.5">
            <div class="min-w-0">
                <p class="text-sm font-bold text-white truncate">{{ $title }}</p>
                <p class="text-[11px] text-white/50 truncate" x-text="images[active].label"></p>
            </div>

            <div class="flex items-center gap-3">
                <span class="text-[11px] font-bold text-white/70 tabular-nums px-2.5 py-1.5 rounded-lg bg-white/10"
                      x-text="(active + 1) + ' / ' + images.length"></span>
                <button type="button" @click="lightbox = false"
                        class="w-9 h-9 rounded-xl text-white/60 hover:text-white hover:bg-white/10 flex items-center justify-center transition"
                        aria-label="Close photos">
                    <x-icon name="x-mark" class="w-5 h-5" />
                </button>
            </div>
        </div>

        {{-- Stage --}}
        <div class="flex-1 min-h-0 relative flex items-center justify-center px-3 sm:px-16 pb-3"
             @click.self="lightbox = false">

            <button type="button" @click="prev()"
                    class="absolute left-2 sm:left-5 z-10 w-10 h-10 sm:w-11 sm:h-11 rounded-full bg-white/10 hover:bg-white/20
                           text-white flex items-center justify-center transition active:scale-90"
                    aria-label="Previous photo">
                <x-icon name="chevron-left" class="w-5 h-5" stroke="2.2" />
            </button>

            <template x-for="(img, i) in images" :key="img.src">
                <img x-show="i === active" :src="img.src" :alt="img.label"
                     x-transition:enter="transition ease-out duration-250"
                     x-transition:enter-start="opacity-0 scale-[.98]" x-transition:enter-end="opacity-100 scale-100"
                     class="max-w-full max-h-full object-contain rounded-xl shadow-2xl">
            </template>

            <button type="button" @click="next()"
                    class="absolute right-2 sm:right-5 z-10 w-10 h-10 sm:w-11 sm:h-11 rounded-full bg-white/10 hover:bg-white/20
                           text-white flex items-center justify-center transition active:scale-90"
                    aria-label="Next photo">
                <x-icon name="chevron-right" class="w-5 h-5" stroke="2.2" />
            </button>
        </div>

        {{-- Thumbnail strip --}}
        <div class="shrink-0 flex justify-center gap-2 px-4 pb-5 overflow-x-auto chat-scroll">
            <template x-for="(img, i) in images" :key="'t-' + img.src">
                <button type="button" @click="active = i"
                        class="relative w-16 h-12 sm:w-20 sm:h-14 rounded-lg overflow-hidden shrink-0 transition-all duration-200"
                        :class="i === active ? 'ring-2 ring-white opacity-100' : 'opacity-50 hover:opacity-90'"
                        :aria-label="'View ' + img.label">
                    <img :src="img.thumb" alt="" loading="lazy" onerror="this.remove()"
                         class="w-full h-full object-cover bg-slate-800">
                </button>
            </template>
        </div>
    </div>
</div>
