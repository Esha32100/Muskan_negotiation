{{--
    Module 1 reference page — every shell region and every `x-pc.*` component
    rendered once, so the design system can be reviewed (and regressions spotted)
    without waiting for the feature modules.

    Switch the shell with ?role=buyer|seller|specialist|admin.
--}}
@php
    $role = in_array(request('role'), ['buyer', 'seller', 'specialist', 'admin'], true) ? request('role') : 'buyer';
@endphp

@extends('layouts.propcid', [
    'role' => $role,
    'active' => null,
    'breadcrumbs' => [['PropCid', url('/')], ['Design system', null]],
    'quickAction' => ['label' => 'New offer', 'href' => '#', 'icon' => 'plus-lg'],
])

@section('title', 'PropCid design system')

@section('content')

    <x-pc.page-header title="Design system" status="live"
                      subtitle="Module 1 — Bootstrap 5 shell, layout partials and the reusable Blade components every PropCid module is built from.">
        <x-slot:actions>
            <div class="btn-group btn-group-sm" role="group" aria-label="Preview role">
                @foreach(['buyer' => 'Buyer', 'seller' => 'Seller', 'specialist' => 'Specialist', 'admin' => 'Admin'] as $key => $label)
                    <a class="btn {{ $role === $key ? 'btn-primary' : 'btn-outline-secondary' }}"
                       href="{{ url('/ui-kit') }}?role={{ $key }}">{{ $label }}</a>
                @endforeach
            </div>
            <button type="button" class="btn btn-soft btn-sm" data-pc-toast="success"
                    data-pc-toast-title="Toast fired" data-pc-toast-message="PropCid.toast() from vanilla JS.">
                <i class="bi bi-bell"></i> Toast
            </button>
        </x-slot:actions>
    </x-pc.page-header>

    {{-- ── Stats cards ─────────────────────────────────────────────────── --}}
    <h2 class="pc-stat__label mb-2">Stats card</h2>
    <div class="row g-3 mb-4">
        <div class="col-6 col-md-4 col-xl-3">
            <x-pc.stat-card label="Active negotiations" value="4" icon="arrow-left-right" tone="brand"
                            delta="+2" trend="up" hint="vs last month" :spark="[3, 5, 4, 7, 6, 9]" />
        </div>
        <div class="col-6 col-md-4 col-xl-3">
            <x-pc.stat-card label="Offers sent" value="11" icon="cash-coin" tone="violet"
                            delta="+4" trend="up" :spark="[2, 4, 3, 6, 8, 11]" />
        </div>
        <div class="col-6 col-md-4 col-xl-3">
            <x-pc.stat-card label="Pending responses" value="3" icon="hourglass-split" tone="amber"
                            delta="-1" trend="down" hint="2 expire today" />
        </div>
        <div class="col-6 col-md-4 col-xl-3">
            <x-pc.stat-card label="Accepted deals" value="2" icon="trophy" tone="green"
                            delta="+1" trend="up" :spark="[0, 1, 1, 1, 2, 2]" />
        </div>
    </div>

    {{-- ── Badges, avatars, progress ───────────────────────────────────── --}}
    <div class="row g-3 mb-4">
        <div class="col-12 col-lg-6">
            <x-pc.card title="Status badge" subtitle="One vocabulary for every state">
                <div class="d-flex flex-wrap gap-2">
                    @foreach(['pending', 'review', 'verified', 'approved', 'accepted', 'published', 'closed', 'rejected', 'expired', 'suspended', 'disputed', 'live', 'negotiating', 'countered', 'scheduled', 'draft'] as $status)
                        <x-pc.status-badge :status="$status" />
                    @endforeach
                </div>

                <hr class="pc-divider">

                <div class="d-flex flex-wrap align-items-end gap-3">
                    <x-pc.avatar initials="RM" tone="brand" size="sm" />
                    <x-pc.avatar initials="AS" tone="green" size="md" />
                    <x-pc.avatar initials="VR" tone="violet" size="lg" verified />
                    <x-pc.avatar initials="PN" tone="slate" size="xl" />
                </div>
            </x-pc.card>
        </div>

        <div class="col-12 col-lg-6">
            <x-pc.card title="Progress card" subtitle="Deal progress and step trackers">
                <x-pc.progress-card bare title="Deal progress" :value="60"
                                    caption="Meeting scheduled · commitment fee pending"
                                    :steps="['Offer', 'Accepted', 'Slot', 'Fee', 'Room']" :current="4" />

                <hr class="pc-divider">

                <x-pc.progress-card bare title="Profile completeness" :value="35" tone="amber"
                                    caption="Add ownership proof to finish verification" />
            </x-pc.card>
        </div>
    </div>

    {{-- ── Cards ───────────────────────────────────────────────────────── --}}
    <h2 class="pc-stat__label mb-2">Property, offer & negotiation cards</h2>
    <div class="row g-3 mb-4">
        <div class="col-12 col-md-6 col-xl-4">
            <x-pc.property-card saveable :property="[
                'id' => 'PRC-2291',
                'title' => '3BHK Sea-View Apartment',
                'location' => 'Bandra West, Mumbai',
                'price' => '₹56.0L',
                'beds' => 3, 'baths' => 3, 'area' => 1450,
                'status' => 'verified',
                'offers' => 4,
                'href' => url('/'),
            ]" />
        </div>

        <div class="col-12 col-md-6 col-xl-4">
            <x-pc.offer-card :offer="[
                'amount' => '₹52.0L', 'listed' => '₹56.0L', 'gap' => '-7.1%',
                'party' => 'Rohan Mehta', 'initials' => 'RM', 'role' => 'Buyer',
                'property' => '3BHK Sea-View Apartment · PRC-2291',
                'status' => 'pending', 'expires' => 'Expires in 6h 12m',
                'note' => 'Financing pre-approved, can close in 30 days.',
            ]">
                <x-slot:actions>
                    <button class="btn btn-primary btn-sm" data-pc-toast="success" data-pc-toast-title="Offer accepted">Accept</button>
                    <button class="btn btn-outline-secondary btn-sm" data-bs-toggle="modal" data-bs-target="#pc-demo-counter">Counter</button>
                    <button class="btn btn-outline-secondary btn-sm" data-pc-toast="error" data-pc-toast-title="Offer rejected">Reject</button>
                </x-slot:actions>
            </x-pc.offer-card>
        </div>

        <div class="col-12 col-md-6 col-xl-4">
            <x-pc.negotiation-card :deal="[
                'id' => 'PRC-2291', 'property' => '3BHK Sea-View Apartment', 'location' => 'Bandra West',
                'counterparty' => 'Anita Sharma', 'initials' => 'AS', 'role' => 'Seller',
                'specialist' => 'Vikram Rao', 'latest' => '₹53.8L counter', 'status' => 'negotiating',
                'progress' => 60, 'step' => 'Step 3 of 5 · Meeting scheduled', 'updated' => '12 min ago',
                'href' => '#',
            ]" />
        </div>

        <div class="col-12 col-md-6 col-xl-4">
            <x-pc.meeting-card :meeting="[
                'title' => 'Negotiation call · PRC-2291', 'month' => 'Mar', 'day' => '12',
                'date' => 'Wed, 12 Mar', 'time' => '5:00 PM – 5:45 PM', 'mode' => 'Video call',
                'with' => 'Anita Sharma · Vikram Rao', 'status' => 'scheduled',
                'countdown' => 'Starts in 2h 40m', 'href' => '#',
            ]" />
        </div>

        <div class="col-12 col-md-6 col-xl-4">
            <x-pc.specialist-card :specialist="[
                'name' => 'Vikram Rao', 'initials' => 'VR', 'verified' => true,
                'expertise' => ['Residential', 'Luxury'], 'languages' => ['English', 'Hindi', 'Marathi'],
                'rating' => 4.9, 'reviews' => 212, 'success' => 91, 'experience' => 8,
                'price' => '₹2,500 / session', 'available' => 'Available today', 'href' => '#',
            ]">
                <x-slot:actions>
                    <button class="btn btn-primary btn-sm">Book</button>
                </x-slot:actions>
            </x-pc.specialist-card>
        </div>

        <div class="col-12 col-md-6 col-xl-4">
            <x-pc.notification-card title="Counter offer received" unread tone="amber" icon="arrow-repeat"
                                    body="Anita Sharma countered at ₹53.8L on PRC-2291." at="2 min ago" href="#" />
            <x-pc.notification-card class="mt-3" title="Property verified" tone="green" icon="patch-check"
                                    body="PRC-4417 passed document verification." at="Yesterday" href="#" />
        </div>
    </div>

    {{-- ── Timeline & chat ─────────────────────────────────────────────── --}}
    <div class="row g-3 mb-4">
        <div class="col-12 col-lg-6">
            <x-pc.card title="Timeline" subtitle="Offer history and activity trail">
                <x-pc.timeline :items="[
                    ['title' => 'Offer submitted', 'meta' => '10:02', 'body' => '₹52.0L by Rohan Mehta', 'icon' => 'cash-coin', 'tone' => 'brand'],
                    ['title' => 'Counter offer', 'meta' => '11:40', 'body' => '₹53.8L by Anita Sharma', 'icon' => 'arrow-repeat', 'tone' => 'amber', 'badge' => 'countered'],
                    ['title' => 'Specialist assigned', 'meta' => '11:52', 'body' => 'Vikram Rao joined as mediator', 'icon' => 'person-badge', 'tone' => 'violet'],
                    ['title' => 'Meeting scheduled', 'meta' => '12:05', 'body' => 'Wed, 12 Mar · 5:00 PM', 'icon' => 'calendar-check', 'tone' => 'sky', 'badge' => 'scheduled'],
                ]" />
            </x-pc.card>
        </div>

        <div class="col-12 col-lg-6">
            <x-pc.card title="Chat bubble" subtitle="Negotiation room messaging">
                <x-pc.chat-bubble variant="system">Vikram Rao joined the negotiation room</x-pc.chat-bubble>
                <x-pc.chat-bubble author="Anita Sharma" initials="AS" tone="green" time="11:41">
                    I can do ₹53.8L if you close within 30 days.
                </x-pc.chat-bubble>
                <x-pc.chat-bubble own author="You" time="11:42">
                    Let me confirm financing and come back within the hour.
                </x-pc.chat-bubble>
                <x-pc.chat-bubble variant="ai" author="PropCid AI" time="11:42">
                    Market comparables support ₹52.9L. Acceptance probability at that counter: 74%.
                </x-pc.chat-bubble>
            </x-pc.card>
        </div>
    </div>

    {{-- ── Tables, filters, pagination ─────────────────────────────────── --}}
    <h2 class="pc-stat__label mb-2">Filter bar, table & pagination</h2>

    <x-pc.filter-bar search-target="#pc-offer-history" search-placeholder="Search offers"
                     :filters="[
                        ['label' => 'Status', 'options' => ['All statuses', 'Pending', 'Countered', 'Accepted', 'Rejected']],
                        ['label' => 'Party', 'options' => ['Everyone', 'Buyer', 'Seller', 'Specialist']],
                     ]">
        <x-slot:trailing>
            <button type="button" class="btn btn-outline-secondary btn-sm"><i class="bi bi-download"></i> Export</button>
        </x-slot:trailing>
    </x-pc.filter-bar>

    <div class="mb-4">
        <x-pc.offer-history-table subtitle="4 rounds · PRC-2291" :rows="[
            ['round' => 1, 'by' => 'Buyer', 'party' => 'Rohan Mehta', 'initials' => 'RM', 'amount' => '₹52.0L', 'change' => '-7.1%', 'trend' => 'down', 'at' => '12 Mar, 10:02', 'status' => 'countered'],
            ['round' => 2, 'by' => 'Seller', 'party' => 'Anita Sharma', 'initials' => 'AS', 'amount' => '₹53.8L', 'change' => '+3.5%', 'trend' => 'up', 'at' => '12 Mar, 11:40', 'status' => 'pending'],
            ['round' => 3, 'by' => 'Specialist', 'party' => 'Vikram Rao', 'initials' => 'VR', 'amount' => '₹52.9L', 'change' => '-1.7%', 'trend' => 'down', 'at' => '12 Mar, 11:52', 'status' => 'review'],
            ['round' => 4, 'by' => 'Buyer', 'party' => 'Rohan Mehta', 'initials' => 'RM', 'amount' => '₹52.9L', 'at' => '12 Mar, 12:05', 'status' => 'accepted'],
        ]">
            <x-slot:footer>
                <x-pc.pagination :pages="3" :current="1" summary="Showing 1–4 of 12 rounds" />
            </x-slot:footer>
        </x-pc.offer-history-table>
    </div>

    {{-- ── Empty state, skeletons, modal ───────────────────────────────── --}}
    <div class="row g-3 mb-4">
        <div class="col-12 col-lg-6">
            <x-pc.empty-state icon="inbox" title="No buyer requests yet"
                              message="Offers land here the moment a buyer starts a negotiation on one of your listings.">
                <x-slot:actions>
                    <a class="btn btn-primary btn-sm" href="#"><i class="bi bi-share"></i> Share listing</a>
                    <a class="btn btn-outline-secondary btn-sm" href="#">Learn how offers work</a>
                </x-slot:actions>
            </x-pc.empty-state>
        </div>

        <div class="col-12 col-lg-6">
            <x-pc.card title="Loading skeleton" subtitle="Swaps to real content after ~1.2s">
                <div data-pc-skeleton-for="#pc-demo-loaded" data-pc-delay="1200">
                    <x-pc.skeleton type="rows" :count="3" />
                </div>

                <div id="pc-demo-loaded" hidden>
                    <div class="d-flex flex-column gap-3">
                        @foreach([['RM', 'Rohan Mehta', '₹52.0L offer', 'pending'], ['AS', 'Anita Sharma', '₹53.8L counter', 'countered'], ['VR', 'Vikram Rao', 'Mediation note', 'review']] as [$initials, $name, $line, $status])
                            <div class="d-flex align-items-center gap-3">
                                <x-pc.avatar :initials="$initials" size="sm" />
                                <div class="flex-grow-1 min-w-0">
                                    <p class="pc-text-xs fw-semibold pc-text-ink mb-0">{{ $name }}</p>
                                    <p class="pc-text-xs pc-text-muted mb-0">{{ $line }}</p>
                                </div>
                                <x-pc.status-badge :status="$status" />
                            </div>
                        @endforeach
                    </div>
                </div>
            </x-pc.card>
        </div>
    </div>

    <x-pc.card title="Reusable modal" subtitle="Bootstrap modal with PropCid chrome">
        <div class="d-flex flex-wrap gap-2">
            <button type="button" class="btn btn-primary btn-sm" data-bs-toggle="modal" data-bs-target="#pc-demo-counter">
                <i class="bi bi-arrow-repeat"></i> Open counter-offer modal
            </button>
            <button type="button" class="btn btn-outline-secondary btn-sm" data-pc-toast="warning"
                    data-pc-toast-title="Offer expires soon" data-pc-toast-message="₹52.0L on PRC-4417 expires in 2 hours.">
                Warning toast
            </button>
            <button type="button" class="btn btn-outline-secondary btn-sm" data-pc-toast="info"
                    data-pc-toast-title="Heads up" data-pc-toast-message="Press / anywhere to focus global search.">
                Info toast
            </button>
        </div>
    </x-pc.card>

    <x-pc.modal id="pc-demo-counter" title="Send a counter offer" icon="arrow-repeat" tone="amber"
                subtitle="PRC-2291 · listed at ₹56.0L">
        <div class="row g-3">
            <div class="col-12 col-sm-6">
                <label class="form-label" for="pc-demo-amount">Counter amount</label>
                <div class="input-group">
                    <span class="input-group-text">₹</span>
                    <input class="form-control" id="pc-demo-amount" value="52,90,000" inputmode="numeric">
                </div>
            </div>
            <div class="col-12 col-sm-6">
                <label class="form-label" for="pc-demo-expiry">Valid for</label>
                <select class="form-select" id="pc-demo-expiry">
                    <option>12 hours</option>
                    <option selected>24 hours</option>
                    <option>48 hours</option>
                </select>
            </div>
            <div class="col-12">
                <label class="form-label" for="pc-demo-note">Message to the buyer</label>
                <textarea class="form-control" id="pc-demo-note" rows="3">Meeting you in the middle — this is my best price for a 30-day close.</textarea>
            </div>
        </div>

        <x-slot:footer>
            <button type="button" class="btn btn-outline-secondary" data-bs-dismiss="modal">Cancel</button>
            <button type="button" class="btn btn-primary" data-bs-dismiss="modal"
                    data-pc-toast="success" data-pc-toast-title="Counter offer sent"
                    data-pc-toast-message="Rohan Mehta has 24 hours to respond.">Send counter</button>
        </x-slot:footer>
    </x-pc.modal>

@endsection
