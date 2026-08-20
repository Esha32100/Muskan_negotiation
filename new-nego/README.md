# PropCid — AI-Assisted Negotiation Platform (Frontend Prototype)

A Laravel + Blade frontend prototype of the PropCid negotiation experience described in
`Negotition.pdf` and `PropCid_Negotiation_Flow (1).pdf`. **Frontend only** — there is no
database and no real backend logic. Every screen is rendered from mock data in
`app/Support/MockData.php`, and state is carried between steps via query strings and
client-side Alpine.js state (chat, offer countdowns, deal health, etc.).

## What's included

- **Property page** (`/`) — listing details + "Start Negotiation" popup (offer price,
  reason, financing type, closing time, T&Cs).
- **Updated buyer↔seller flow** (from the update doc): offer sent → seller picks time
  slots → buyer chooses a slot → ₹500 early-entry fee + optional specialist selection →
  meeting link generated (WhatsApp/email share) → join room.
- **Negotiation Room** (`/negotiation/room`) — offer timeline, real-time chat mockup
  (Buyer/Seller/Specialist/AI), AI recommendation panel (market value, suggested
  counter, acceptance probability, risk score), Deal Health Meter, live AI negotiation
  coach hint while typing, offer expiry countdown, Accept/Reject/Counter flow, and a
  mock video-consultation overlay.
- **Digital Agreement** (`/negotiation/agreement`) — buyer/seller/property details,
  final price, token amount, payment schedule, conditions, click-to-sign, and a
  working **Download PDF** button (uses the browser's print-to-PDF via `window.print()`
  with print-only styling).
- **Specialists** (`/specialists`) and **Pricing** (`/pricing`) — Free / Premium / VIP
  plans and the auto-assign priority-score breakdown (location 40%, workload 20%,
  experience 20%, rating 10%, language 10%).

Styling is Tailwind CSS (via CDN — no build step) and interactivity is Alpine.js (CDN).

## Running it

This environment doesn't have PHP or Composer installed, so the app has not been booted
or tested here. To run it locally:

```bash
# 1. Install PHP 8.2+ and Composer if you don't have them (e.g. via Laravel Herd,
#    XAMPP, or your package manager).

# 2. From this project folder:
composer install
copy .env.example .env        # (or `cp .env.example .env` on macOS/Linux)
php artisan key:generate
php artisan serve
```

Then open `http://localhost:8000`.

No `npm install` / asset build is required — Tailwind and Alpine load from CDN.

## Where to make changes

- `app/Support/MockData.php` — all mock data (property, buyer/seller, specialists,
  chat seed, offer timeline, notifications, pricing plans). Edit here to change numbers.
- `app/Http/Controllers/` — one controller per area, just passes mock data to views.
- `resources/views/` — all Blade templates, organized by feature (`property`,
  `negotiation`, `specialists`, `pricing`) plus `layouts/app.blade.php` and
  `partials/navbar.blade.php` shared across pages.
- `routes/web.php` — all named routes.

## Product notes / decisions made while updating the spec

- Merged both PDFs into one linear journey: the original spec's negotiation-room +
  AI-recommendation design, wrapped by the update doc's slot-scheduling + entry-fee +
  meeting-link steps.
- Specialist selection is offered as **optional** during the entry step (per the update
  doc), defaulting to the original doc's priority-score auto-assign.
- Added a computed **Deal Health Meter** (Excellent/Medium/Risky) driven by the live
  gap between current offer and listed price, and a lightweight **AI Negotiation
  Coach** heuristic that reads the chat input as you type.
- "Download PDF" is implemented honestly for a frontend-only build: a print-optimized
  agreement view triggered via the browser's print dialog, rather than faking a PDF
  export that would need a backend library.
