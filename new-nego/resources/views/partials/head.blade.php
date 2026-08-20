{{--
    Shared <head> for every layout — Tailwind config, fonts, Alpine and the base
    animation utilities. Kept in one file so the palette can never drift between
    the marketing shell, the dashboard shell and the auth shell.
--}}
<meta charset="utf-8">
<meta name="viewport" content="width=device-width, initial-scale=1">
<title>@yield('title', 'PropCid Negotiation')</title>

<link rel="preconnect" href="https://fonts.googleapis.com">
<link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700;800&display=swap" rel="stylesheet">

<script src="https://cdn.tailwindcss.com"></script>
<script>
    tailwind.config = {
        theme: {
            extend: {
                fontFamily: { sans: ['Inter', 'ui-sans-serif', 'system-ui'] },
                colors: {
                    brand: {
                        50: '#eef2ff', 100: '#e0e7ff', 200: '#c7d2fe',
                        300: '#a5b4fc', 400: '#818cf8', 500: '#4f46e5',
                        600: '#4338ca', 700: '#3730a3', 800: '#312e81',
                        900: '#1e1b4b',
                    },
                },
            },
        },
    };
</script>

<script src="//unpkg.com/alpinejs" defer></script>

<style>
    [x-cloak] { display: none !important; }
    body { font-family: 'Inter', ui-sans-serif, system-ui; }

    .chat-scroll::-webkit-scrollbar { width: 6px; height: 6px; }
    .chat-scroll::-webkit-scrollbar-thumb { background: #cbd5e1; border-radius: 4px; }

    /* ── Shared motion ────────────────────────────────────────────────── */
    @keyframes riseIn   { from { opacity: 0; transform: translateY(10px); } to { opacity: 1; transform: none; } }
    @keyframes toastBar { from { width: 100%; } to { width: 0%; } }
    @keyframes shimmer  { 0% { background-position: 150% 0; } 100% { background-position: -150% 0; } }

    .animate-rise { animation: riseIn .4s cubic-bezier(.16, 1, .3, 1) both; }
    .toast-bar    { animation: toastBar linear forwards; }

    .skeleton {
        background: linear-gradient(90deg, #eef2f7 0%, #f8fafc 50%, #eef2f7 100%);
        background-size: 200% 100%;
        animation: shimmer 1.4s linear infinite;
    }

    @media print {
        .no-print { display: none !important; }
        .print-only { display: block !important; }
        body { background: white; }
    }

    @media (prefers-reduced-motion: reduce) {
        .animate-rise, .skeleton, .toast-bar { animation: none !important; }
    }
</style>

@stack('styles')
