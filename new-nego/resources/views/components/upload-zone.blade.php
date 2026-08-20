{{--
    UploadZone — drag-and-drop media picker. Frontend only: files are previewed
    from URL.createObjectURL and held in Alpine state. Nothing is transmitted, so
    wiring the backend later means posting `model` and deleting nothing here.

      <x-upload-zone model="form.photos" max="12" :max-mb="8"
                     title="Property photos"
                     hint="JPG or PNG · up to 8 MB each · first photo becomes the cover" />

    `model` is an Alpine array path on the parent. Each entry is
    { id, name, bytes, size, url, isImage } and the first entry is the cover.

    Set variant="compact" for the single-file pickers (floor plan, documents).
--}}
@props([
    'model',
    'title' => 'Upload files',
    'hint' => null,
    'accept' => 'image/*',
    'max' => 12,
    'maxMb' => 8,
    'icon' => 'arrow-down-tray',
    'variant' => 'grid',      // grid | compact
    'sortable' => true,
])

@php $uid = 'uz-' . \Illuminate\Support\Str::random(6); @endphp

<div x-data="uploadZone('{{ $model }}', {{ (int) $max }}, {{ (float) $maxMb }})"
     {{ $attributes->merge(['class' => 'space-y-3']) }}>

    {{-- ══════════ Dropzone ══════════ --}}
    <label for="{{ $uid }}"
           @dragover.prevent="dragging = true"
           @dragleave.prevent="dragging = false"
           @drop.prevent="dragging = false; add($event.dataTransfer.files)"
           class="relative block rounded-2xl border-2 border-dashed cursor-pointer transition-all duration-200
                  {{ $variant === 'compact' ? 'px-4 py-4' : 'px-5 py-7 sm:py-9' }}"
           :class="dragging
                ? 'border-brand-500 bg-brand-50/70 scale-[1.01]'
                : (full ? 'border-slate-200 bg-slate-50/70 cursor-not-allowed' : 'border-slate-200 bg-slate-50/50 hover:border-brand-400 hover:bg-brand-50/40')">

        <input id="{{ $uid }}" type="file" class="sr-only"
               accept="{{ $accept }}" @if($max > 1) multiple @endif
               :disabled="full"
               @change="add($event.target.files); $event.target.value = ''">

        <div class="flex {{ $variant === 'compact' ? 'items-center gap-3 text-left' : 'flex-col items-center text-center' }}">
            <span class="rounded-xl flex items-center justify-center shrink-0 transition-colors duration-200
                         {{ $variant === 'compact' ? 'w-9 h-9' : 'w-12 h-12 mb-3' }}"
                  :class="dragging ? 'bg-brand-500 text-white' : 'bg-white text-slate-400 ring-1 ring-slate-200'">
                <x-icon :name="$icon" class="{{ $variant === 'compact' ? 'w-4 h-4' : 'w-5 h-5' }}" />
            </span>

            <span class="min-w-0">
                <span class="block text-[13px] font-semibold text-slate-800">
                    <span x-show="!dragging">{{ $title }} —
                        <span class="text-brand-600">browse</span>
                        <span class="text-slate-400 font-medium">or drag here</span>
                    </span>
                    <span x-show="dragging" x-cloak class="text-brand-600">Drop to add</span>
                </span>
                @if($hint)
                    <span class="block text-[11px] text-slate-400 mt-1 leading-relaxed">{{ $hint }}</span>
                @endif
                <span class="block text-[11px] font-semibold text-amber-600 mt-1" x-show="full" x-cloak>
                    Limit reached — remove one to add another.
                </span>
            </span>
        </div>
    </label>

    {{-- ══════════ Counter ══════════ --}}
    <div class="flex items-center justify-between gap-3" x-show="files.length" x-cloak>
        <p class="text-[11.5px] text-slate-500">
            <span class="font-bold text-slate-800 tabular-nums" x-text="files.length"></span>
            of {{ $max }} added
            <span class="text-slate-300 mx-1">·</span>
            <span class="tabular-nums" x-text="totalSize"></span>
        </p>
        <button type="button" @click="clear()"
                class="text-[11.5px] font-semibold text-slate-400 hover:text-rose-600 transition-colors">
            Remove all
        </button>
    </div>

    {{-- ══════════ Previews ══════════ --}}
    @if($variant === 'grid')
        <div class="grid grid-cols-2 sm:grid-cols-3 lg:grid-cols-4 gap-2.5" x-show="files.length" x-cloak>
            <template x-for="(f, i) in files" :key="f.id">
                <figure class="group relative aspect-[4/3] rounded-xl overflow-hidden bg-slate-100 ring-1 ring-slate-900/5 animate-rise"
                        @if($sortable)
                            draggable="true"
                            @dragstart="from = i"
                            @dragover.prevent
                            @drop.prevent="move(from, i)"
                        @endif>

                    <img :src="f.url" :alt="f.name" x-show="f.isImage"
                         class="w-full h-full object-cover transition-transform duration-300 group-hover:scale-105">

                    {{-- Non-image fallback --}}
                    <span x-show="!f.isImage" class="absolute inset-0 flex flex-col items-center justify-center gap-1.5 text-slate-400">
                        <x-icon name="document-text" class="w-6 h-6" />
                        <span class="text-[10px] font-semibold px-2 truncate max-w-full" x-text="f.name"></span>
                    </span>

                    {{-- Cover flag --}}
                    <figcaption x-show="i === 0" x-cloak
                                class="absolute top-1.5 left-1.5 h-5 px-2 rounded-md bg-slate-900/80 backdrop-blur text-white text-[9.5px] font-bold flex items-center gap-1">
                        <x-icon name="star" solid class="w-2.5 h-2.5" />Cover
                    </figcaption>

                    {{-- Hover controls --}}
                    <div class="absolute inset-0 bg-slate-900/50 opacity-0 group-hover:opacity-100 transition-opacity duration-200
                                flex items-center justify-center gap-1.5">
                        <button type="button" x-show="i !== 0" @click.prevent="move(i, 0)"
                                class="w-7 h-7 rounded-lg bg-white/95 text-slate-700 hover:bg-white flex items-center justify-center transition"
                                title="Make cover">
                            <x-icon name="star" class="w-3.5 h-3.5" />
                        </button>
                        <button type="button" @click.prevent="remove(f.id)"
                                class="w-7 h-7 rounded-lg bg-white/95 text-rose-600 hover:bg-white flex items-center justify-center transition"
                                title="Remove">
                            <x-icon name="trash" class="w-3.5 h-3.5" />
                        </button>
                    </div>
                </figure>
            </template>
        </div>
    @else
        <ul class="space-y-2" x-show="files.length" x-cloak>
            <template x-for="f in files" :key="f.id">
                <li class="flex items-center gap-3 p-2.5 rounded-xl bg-white ring-1 ring-slate-900/5 animate-rise">
                    <span class="w-9 h-9 rounded-lg bg-slate-100 text-slate-400 flex items-center justify-center shrink-0 overflow-hidden">
                        <img :src="f.url" x-show="f.isImage" class="w-full h-full object-cover" alt="">
                        <x-icon name="document-text" class="w-4 h-4" x-show="!f.isImage" />
                    </span>
                    <span class="min-w-0 flex-1">
                        <span class="block text-[12.5px] font-semibold text-slate-800 truncate" x-text="f.name"></span>
                        <span class="block text-[11px] text-slate-400 tabular-nums" x-text="f.size"></span>
                    </span>
                    <button type="button" @click="remove(f.id)"
                            class="w-7 h-7 rounded-lg text-slate-400 hover:text-rose-600 hover:bg-rose-50 flex items-center justify-center transition shrink-0">
                        <x-icon name="x-mark" class="w-3.5 h-3.5" />
                    </button>
                </li>
            </template>
        </ul>
    @endif
</div>

@once
    @push('scripts')
    <script>
    /**
     * Shared behaviour for every upload-zone instance. Registered once no matter how many
     * zones a page renders.
     *
     * `path` is the dotted Alpine path of the array on the parent component, so the
     * zone reads and writes the page's own state — the page keeps a single source of
     * truth and this component owns no data of its own.
     */
    document.addEventListener('alpine:init', () => {
        Alpine.data('uploadZone', (path, max = 12, maxMb = 8) => ({
            dragging: false,
            from: null,
            seq: 0,

            /*
             * Resolve the dotted path against the Alpine scope chain.
             *
             * The path MUST contain a dot (e.g. "form.photos"). Alpine gives this
             * component its own scope layered over the parent's, so assigning to a
             * bare key would create a shadow property here instead of updating the
             * page's state. Walking into the parent object first avoids that.
             */
            _bag() {
                const parts = path.split('.');
                if (parts.length < 2) {
                    console.error(`upload-zone model="${path}" needs a dotted path such as "form.photos"; a bare key would shadow the parent's state.`);
                    return [this, parts[0]];
                }
                let owner = this;
                for (let i = 0; i < parts.length - 1; i++) owner = owner[parts[i]];
                return [owner, parts[parts.length - 1]];
            },

            get files() {
                const [owner, key] = this._bag();
                return owner[key] ?? [];
            },
            set files(v) {
                const [owner, key] = this._bag();
                owner[key] = v;
            },

            get full() { return this.files.length >= max; },

            get totalSize() {
                return this.humanise(this.files.reduce((sum, f) => sum + (f.bytes || 0), 0));
            },

            humanise(bytes) {
                if (bytes < 1024) return bytes + ' B';
                if (bytes < 1048576) return (bytes / 1024).toFixed(0) + ' KB';
                return (bytes / 1048576).toFixed(1) + ' MB';
            },

            add(fileList) {
                const incoming = Array.from(fileList || []);
                if (! incoming.length) return;

                const room = max - this.files.length;
                const tooBig = [];
                const accepted = [];

                for (const file of incoming) {
                    if (accepted.length >= room) break;
                    if (file.size > maxMb * 1048576) { tooBig.push(file.name); continue; }

                    accepted.push({
                        id: 'f' + (++this.seq) + '-' + file.size + '-' + file.name.length,
                        name: file.name,
                        bytes: file.size,
                        size: this.humanise(file.size),
                        url: URL.createObjectURL(file),
                        isImage: file.type.indexOf('image/') === 0,
                    });
                }

                if (accepted.length) this.files = this.files.concat(accepted);

                /* toast() lives on the dashboard shell and resolves up the scope chain. */
                if (typeof this.toast === 'function') {
                    if (tooBig.length) {
                        this.toast('warn', 'File too large', tooBig.length + ' file(s) exceeded ' + maxMb + ' MB and were skipped.');
                    } else if (incoming.length > room) {
                        this.toast('warn', 'Limit reached', 'Only ' + max + ' files allowed — ' + (incoming.length - room) + ' skipped.');
                    } else if (accepted.length) {
                        this.toast('success', 'Added', accepted.length + ' file(s) ready to upload.');
                    }
                }
            },

            remove(id) {
                const gone = this.files.find(f => f.id === id);
                if (gone && gone.url) URL.revokeObjectURL(gone.url);
                this.files = this.files.filter(f => f.id !== id);
            },

            clear() {
                this.files.forEach(f => f.url && URL.revokeObjectURL(f.url));
                this.files = [];
            },

            /* Drag-reorder; index 0 is the cover image. */
            move(from, to) {
                if (from === null || from === to) return;
                const next = this.files.slice();
                next.splice(to, 0, next.splice(from, 1)[0]);
                this.files = next;
                this.from = null;
            },
        }));
    });
    </script>
    @endpush
@endonce
