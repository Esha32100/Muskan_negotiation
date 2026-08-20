{{--
    Workspace — Documents.

    Role-aware document vault. The important idea in the UI is the *release state*:
    a document can exist without the other side seeing it, so every row states who
    it is shared with, and sharing is a deliberate action rather than a side effect
    of uploading.
--}}
@extends('layouts.dashboard')

@php $role = in_array(request('role'), ['buyer', 'seller', 'specialist']) ? request('role') : 'buyer'; @endphp

@section('title', 'Documents · PropCid')
@section('role', $role)

@section('content')
<div x-data="workspaceDocuments('{{ $role }}')" class="px-4 sm:px-6 lg:px-8 py-6 max-w-[1600px] mx-auto">

    <x-page-header title="Documents"
                   subtitle="Contracts, proofs and agreements for every negotiation you are part of."
                   :crumbs="[[ucfirst($role), route($role . '.dashboard')], ['Documents', null]]">
        <x-slot:actions>
            <x-button variant="outline" size="md" icon="arrow-down-tray"
                      @click="toast('info', 'Export', 'Hook this to your archive endpoint.')">
                Download all
            </x-button>
            <x-button variant="primary" size="md" icon="paper-clip" @click="uploadOpen = true">
                Upload document
            </x-button>
        </x-slot:actions>
    </x-page-header>

    {{-- ══════════════ Stats ══════════════ --}}
    <div class="grid grid-cols-2 lg:grid-cols-4 gap-3">
        <x-stat-card label="Total documents" value-expr="docs.length" value="0" icon="document-text" tone="brand" />
        <x-stat-card label="Shared with others" value-expr="sharedCount" value="0" icon="users" tone="green" />
        <x-stat-card label="Private to you" value-expr="privateCount" value="0" icon="lock-closed" tone="slate" />
        <x-stat-card label="Awaiting signature" value-expr="pendingCount" value="0" icon="pencil-square" tone="amber" />
    </div>

    {{-- ══════════════ Filters ══════════════ --}}
    <div class="flex flex-wrap items-center gap-3 mt-4">
        <x-tabs model="tab" class="shrink-0"
                :items="[['all','All'],['legal','Legal'],['financial','Financial'],['identity','Identity'],['agreement','Agreements']]" />

        <div class="relative flex-1 min-w-[12rem] sm:max-w-xs">
            <x-icon name="magnifying-glass" class="absolute left-3 top-1/2 -translate-y-1/2 w-4 h-4 text-slate-400 pointer-events-none" />
            <input type="text" x-model="q" placeholder="Search documents…"
                   class="w-full h-10 pl-9 pr-3 rounded-xl bg-white border border-slate-200 shadow-sm text-[13px]
                          placeholder:text-slate-400 transition
                          focus:outline-none focus:ring-4 focus:ring-brand-500/10 focus:border-brand-500">
        </div>

        <x-filter-select model="scope" align="right" class="w-full sm:w-48" label="" icon="funnel"
                         :options="[
                            ['value' => '',        'label' => 'Any visibility'],
                            ['value' => 'shared',  'label' => 'Shared'],
                            ['value' => 'private', 'label' => 'Private'],
                         ]" />
    </div>

    {{-- ══════════════ List ══════════════ --}}
    <template x-if="loading"><div class="mt-4"><x-skeleton type="table" :rows="6" /></div></template>

    <template x-if="!loading">
        <div class="mt-4">
            <template x-if="filtered.length">
                <div class="rounded-2xl bg-white ring-1 ring-slate-900/5 shadow-sm overflow-hidden">
                    <div class="overflow-x-auto chat-scroll">
                        <table class="w-full text-left border-collapse">
                            <thead>
                                <tr class="bg-slate-50/70">
                                    @foreach(['Document', 'Category', 'Negotiation', 'Visibility', 'Size', 'Added', ''] as $col)
                                        <th class="px-4 sm:px-5 py-2.5 text-[10.5px] font-bold uppercase tracking-wide text-slate-400 whitespace-nowrap">{{ $col }}</th>
                                    @endforeach
                                </tr>
                            </thead>
                            <tbody class="divide-y divide-slate-50">
                                <template x-for="d in filtered" :key="d.id">
                                    <tr class="hover:bg-slate-50/60 transition-colors">
                                        <td class="px-4 sm:px-5 py-3.5">
                                            <div class="flex items-center gap-3 min-w-0">
                                                <span class="w-9 h-9 rounded-xl flex items-center justify-center shrink-0" :class="d.chip">
                                                    <x-icon name="document-text" class="w-4 h-4" />
                                                </span>
                                                <div class="min-w-0">
                                                    <p class="text-[13px] font-semibold text-slate-900 truncate" x-text="d.name"></p>
                                                    <p class="text-[10.5px] text-slate-400" x-text="d.type + ' · uploaded by ' + d.by"></p>
                                                </div>
                                            </div>
                                        </td>

                                        <td class="px-4 sm:px-5 py-3.5">
                                            <span class="inline-flex items-center h-6 px-2.5 rounded-full text-[10.5px] font-bold bg-slate-100 text-slate-600 whitespace-nowrap"
                                                  x-text="d.categoryLabel"></span>
                                        </td>

                                        <td class="px-4 sm:px-5 py-3.5">
                                            <p class="text-[12.5px] font-medium text-slate-700 truncate" x-text="d.deal"></p>
                                            <p class="text-[10.5px] text-slate-400 truncate" x-text="d.property"></p>
                                        </td>

                                        <td class="px-4 sm:px-5 py-3.5">
                                            <span class="inline-flex items-center gap-1 h-6 px-2.5 rounded-full text-[10.5px] font-bold ring-1 ring-inset whitespace-nowrap"
                                                  :class="d.shared
                                                    ? 'bg-emerald-50 text-emerald-700 ring-emerald-200'
                                                    : 'bg-slate-100 text-slate-500 ring-slate-200'">
                                                <svg class="w-2.5 h-2.5" fill="none" viewBox="0 0 24 24" stroke-width="2.2" stroke="currentColor">
                                                    <path stroke-linecap="round" stroke-linejoin="round"
                                                          :d="d.shared
                                                            ? 'M15 19.128a9.38 9.38 0 0 0 2.625.372 9.337 9.337 0 0 0 4.121-.952 4.125 4.125 0 0 0-7.533-2.493M15 19.128v-.003c0-1.113-.285-2.16-.786-3.07M12 6.375a3.375 3.375 0 1 1-6.75 0 3.375 3.375 0 0 1 6.75 0Z'
                                                            : 'M16.5 10.5V6.75a4.5 4.5 0 1 0-9 0v3.75m-.75 11.25h10.5a2.25 2.25 0 0 0 2.25-2.25v-6.75a2.25 2.25 0 0 0-2.25-2.25H6.75a2.25 2.25 0 0 0-2.25 2.25v6.75a2.25 2.25 0 0 0 2.25 2.25Z'" />
                                                </svg>
                                                <span x-text="d.shared ? d.sharedWith : 'Private'"></span>
                                            </span>
                                        </td>

                                        <td class="px-4 sm:px-5 py-3.5 text-[11.5px] text-slate-500 tabular-nums whitespace-nowrap" x-text="d.size"></td>
                                        <td class="px-4 sm:px-5 py-3.5 text-[11.5px] text-slate-400 whitespace-nowrap" x-text="d.at"></td>

                                        <td class="px-4 sm:px-5 py-3.5">
                                            <div class="flex items-center justify-end gap-1">
                                                <button type="button" @click="toast('info', 'Preview', d.name)"
                                                        class="w-8 h-8 rounded-lg text-slate-400 hover:bg-slate-100 hover:text-slate-700 flex items-center justify-center transition"
                                                        title="Preview">
                                                    <x-icon name="eye" class="w-3.5 h-3.5" />
                                                </button>
                                                <button type="button" @click="toggleShare(d)"
                                                        class="w-8 h-8 rounded-lg flex items-center justify-center transition"
                                                        :class="d.shared ? 'text-emerald-600 hover:bg-emerald-50' : 'text-slate-400 hover:bg-slate-100 hover:text-slate-700'"
                                                        :title="d.shared ? 'Revoke access' : 'Share'">
                                                    <x-icon name="users" class="w-3.5 h-3.5" />
                                                </button>
                                                <button type="button" @click="remove(d.id)"
                                                        class="w-8 h-8 rounded-lg text-slate-400 hover:bg-rose-50 hover:text-rose-600 flex items-center justify-center transition"
                                                        title="Delete">
                                                    <x-icon name="trash" class="w-3.5 h-3.5" />
                                                </button>
                                            </div>
                                        </td>
                                    </tr>
                                </template>
                            </tbody>
                        </table>
                    </div>
                </div>
            </template>

            <template x-if="!filtered.length">
                <x-empty-state icon="document-text" title="No documents here"
                               message="Nothing matches this filter yet. Upload a file or widen the search.">
                    <x-slot:actions>
                        <x-button variant="primary" size="md" icon="paper-clip" @click="uploadOpen = true">Upload document</x-button>
                        <x-button variant="outline" size="md" @click="q = ''; tab = 'all'; scope = ''">Clear filters</x-button>
                    </x-slot:actions>
                </x-empty-state>
            </template>
        </div>
    </template>

    {{-- ══════════════ Upload ══════════════ --}}
    <x-modal show="uploadOpen" title="Upload a document" icon="paper-clip" tone="brand"
             subtitle="Files stay private until you explicitly share them.">
        <div class="space-y-4">
            <x-upload-zone model="staged" :max="6" :max-mb="10" variant="compact"
                           icon="paper-clip" accept="application/pdf,image/*"
                           title="Add files" hint="PDF or image · up to 10 MB each" :sortable="false" />

            <x-filter-select label="Category" model="stagedCategory" icon="clipboard"
                             :options="[
                                ['value' => 'legal',     'label' => 'Legal'],
                                ['value' => 'financial', 'label' => 'Financial'],
                                ['value' => 'identity',  'label' => 'Identity'],
                                ['value' => 'agreement', 'label' => 'Agreement'],
                             ]" />

            <x-toggle model="stagedShare" tone="green"
                      label="Share immediately with the other party"
                      hint="Leave off to keep it private until the negotiation reaches the document stage." />
        </div>

        <x-slot:footer>
            <x-button variant="outline" size="md" @click="uploadOpen = false">Cancel</x-button>
            <x-button variant="primary" size="md" icon="check" @click="commitUpload()">
                Add <span x-show="staged.length" x-text="'(' + staged.length + ')'"></span>
            </x-button>
        </x-slot:footer>
    </x-modal>
</div>
@endsection

@push('scripts')
<script>
document.addEventListener('alpine:init', () => {
    Alpine.data('workspaceDocuments', (role = 'buyer') => ({
        loading: true,
        tab: 'all',
        q: '',
        scope: '',
        uploadOpen: false,
        staged: [],
        stagedCategory: 'legal',
        stagedShare: false,
        seq: 100,

        init() { setTimeout(() => { this.loading = false; }, 450); },

        categories: { legal: 'Legal', financial: 'Financial', identity: 'Identity', agreement: 'Agreement' },
        chips: {
            legal:     'bg-brand-50 text-brand-600',
            financial: 'bg-emerald-50 text-emerald-600',
            identity:  'bg-violet-50 text-violet-600',
            agreement: 'bg-amber-50 text-amber-600',
        },

        docs: (() => {
            const base = [
                { id: 1, name: 'Sale deed — PRC-2291.pdf', category: 'legal', type: 'PDF', size: '2.4 MB', at: '2 days ago',
                  deal: 'NEG-2291', property: '3BHK Sea-View · Bandra West', shared: true, sharedWith: 'Seller + specialist', by: 'Anita Sharma' },
                { id: 2, name: 'Loan pre-approval letter.pdf', category: 'financial', type: 'PDF', size: '640 KB', at: '3 days ago',
                  deal: 'NEG-2291', property: '3BHK Sea-View · Bandra West', shared: true, sharedWith: 'Seller', by: 'Rohan Mehta' },
                { id: 3, name: 'PAN card.jpg', category: 'identity', type: 'Image', size: '180 KB', at: '5 days ago',
                  deal: 'NEG-2291', property: '3BHK Sea-View · Bandra West', shared: false, sharedWith: '', by: 'Rohan Mehta' },
                { id: 4, name: 'Society NOC.pdf', category: 'legal', type: 'PDF', size: '1.1 MB', at: '1 week ago',
                  deal: 'NEG-4417', property: '2BHK Garden · Koregaon Park', shared: false, sharedWith: '', by: 'Rajesh Kumar' },
                { id: 5, name: 'Draft agreement v2.pdf', category: 'agreement', type: 'PDF', size: '890 KB', at: 'Yesterday',
                  deal: 'NEG-2291', property: '3BHK Sea-View · Bandra West', shared: true, sharedWith: 'Both parties', by: 'Vikram Rao' },
                { id: 6, name: 'Property tax receipt 2025.pdf', category: 'financial', type: 'PDF', size: '320 KB', at: '2 weeks ago',
                  deal: 'NEG-2291', property: '3BHK Sea-View · Bandra West', shared: true, sharedWith: 'Buyer', by: 'Anita Sharma' },
                { id: 7, name: 'Encumbrance certificate.pdf', category: 'legal', type: 'PDF', size: '1.6 MB', at: '2 weeks ago',
                  deal: 'NEG-6620', property: '4BHK Sky Villa · Whitefield', shared: false, sharedWith: '', by: 'Anita Sharma' },
            ];
            return base;
        })(),

        get decorated() {
            return this.docs.map(d => ({
                ...d,
                categoryLabel: this.categories[d.category] ?? d.category,
                chip: this.chips[d.category] ?? this.chips.legal,
            }));
        },

        get filtered() {
            const q = this.q.trim().toLowerCase();
            return this.decorated
                .filter(d => this.tab === 'all' || d.category === this.tab)
                .filter(d => ! this.scope || (this.scope === 'shared' ? d.shared : ! d.shared))
                .filter(d => ! q || (d.name + ' ' + d.deal + ' ' + d.property + ' ' + d.by).toLowerCase().includes(q));
        },

        get sharedCount()  { return this.docs.filter(d => d.shared).length; },
        get privateCount() { return this.docs.filter(d => ! d.shared).length; },
        get pendingCount() { return this.docs.filter(d => d.category === 'agreement').length; },

        toggleShare(doc) {
            const real = this.docs.find(d => d.id === doc.id);
            if (! real) return;
            real.shared = ! real.shared;
            real.sharedWith = real.shared ? 'Both parties' : '';
            this.toast(real.shared ? 'success' : 'warn',
                       real.shared ? 'Shared' : 'Access revoked',
                       real.name);
        },

        remove(id) {
            const gone = this.docs.find(d => d.id === id);
            this.docs = this.docs.filter(d => d.id !== id);
            this.toast('warn', 'Removed', gone ? gone.name : 'Document deleted.');
        },

        commitUpload() {
            if (! this.staged.length) {
                this.toast('warn', 'Nothing selected', 'Add at least one file first.');
                return;
            }

            this.staged.forEach(f => {
                this.docs.unshift({
                    id: ++this.seq,
                    name: f.name,
                    category: this.stagedCategory,
                    type: f.isImage ? 'Image' : 'PDF',
                    size: f.size,
                    at: 'Just now',
                    deal: 'NEG-2291',
                    property: '3BHK Sea-View · Bandra West',
                    shared: this.stagedShare,
                    sharedWith: this.stagedShare ? 'Both parties' : '',
                    by: 'You',
                });
            });

            this.toast('success', 'Uploaded', this.staged.length + ' document(s) added.');
            this.staged = [];
            this.uploadOpen = false;
        },
    }));
});
</script>
@endpush
