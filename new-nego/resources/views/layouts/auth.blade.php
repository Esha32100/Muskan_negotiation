{{--
    Auth shell — split screen: form on the left, brand panel with social proof on
    the right (stacked on mobile, panel hidden below lg).
--}}
<!doctype html>
<html lang="en">
<head>
    @include('partials.head')
</head>
<body class="bg-white text-slate-800 antialiased">

<div class="min-h-screen lg:grid lg:grid-cols-2">

    {{-- ── Form side ────────────────────────────────────────────────────── --}}
    <div class="flex flex-col min-h-screen lg:min-h-0">
        <header class="flex items-center justify-between px-6 sm:px-10 h-20 shrink-0">
            <a href="{{ route('property.show') }}" class="flex items-center gap-2.5">
                <span class="w-9 h-9 rounded-xl bg-brand-500 text-white flex items-center justify-center text-xs font-extrabold">PC</span>
                <span class="text-[15px] font-extrabold text-slate-900">PropCid</span>
            </a>

            @hasSection('header-link')
                @yield('header-link')
            @endif
        </header>

        <div class="flex-1 flex items-center justify-center px-6 sm:px-10 pb-12">
            <div class="w-full max-w-[25rem] animate-rise">
                @yield('content')
            </div>
        </div>

        <footer class="shrink-0 px-6 sm:px-10 py-5 text-[11px] text-slate-400 flex flex-wrap items-center justify-between gap-2">
            <span>© {{ date('Y') }} PropCid · Negotiation as a Service</span>
            <span>Frontend prototype — no live accounts.</span>
        </footer>
    </div>

    {{-- ── Brand side ───────────────────────────────────────────────────── --}}
    <div class="hidden lg:flex relative overflow-hidden bg-gradient-to-br from-brand-600 via-brand-500 to-violet-600 text-white">
        <span class="pointer-events-none absolute -top-24 -left-24 w-96 h-96 rounded-full bg-white/10 blur-3xl"></span>
        <span class="pointer-events-none absolute bottom-0 right-0 w-[28rem] h-[28rem] rounded-full bg-violet-400/20 blur-3xl"></span>

        <div class="relative flex flex-col justify-center px-14 xl:px-20 py-16 w-full">
            <p class="inline-flex items-center gap-1.5 h-7 px-3 rounded-full bg-white/15 backdrop-blur text-[11px] font-bold w-fit mb-7">
                <x-icon name="sparkles" class="w-3.5 h-3.5" />
                AI-assisted property negotiation
            </p>

            <h2 class="text-[34px] xl:text-[40px] font-extrabold leading-[1.12] tracking-tight max-w-md">
                Every offer, counter and close — in one room.
            </h2>

            <p class="text-white/75 text-[14px] leading-relaxed mt-5 max-w-md">
                Buyers, sellers and human specialists negotiate side by side, with live market
                valuations and an AI coach guiding every counter.
            </p>

            {{-- Proof --}}
            <dl class="grid grid-cols-3 gap-4 mt-12 max-w-md">
                @foreach([['₹2.4Cr', 'Value negotiated'], ['2,058', 'Deals closed'], ['91%', 'Close rate']] as [$value, $label])
                    <div class="rounded-2xl bg-white/10 backdrop-blur px-4 py-3.5">
                        <dt class="text-[22px] font-extrabold leading-none">{{ $value }}</dt>
                        <dd class="text-[10.5px] text-white/65 font-medium mt-1.5">{{ $label }}</dd>
                    </div>
                @endforeach
            </dl>

            {{-- Testimonial --}}
            <figure class="mt-10 max-w-md rounded-2xl bg-white/10 backdrop-blur p-5">
                <blockquote class="text-[13px] leading-relaxed text-white/90">
                    “We were ₹7.5L apart. The specialist and the AI range got us to a signature
                    in four rounds — without a single awkward phone call.”
                </blockquote>
                <figcaption class="flex items-center gap-2.5 mt-4">
                    <span class="w-8 h-8 rounded-full bg-white/20 flex items-center justify-center text-[10px] font-bold">RM</span>
                    <span>
                        <span class="block text-[12px] font-bold">Rohan Mehta</span>
                        <span class="block text-[10.5px] text-white/60">Bought in Bandra West, Mumbai</span>
                    </span>
                </figcaption>
            </figure>
        </div>
    </div>
</div>

@stack('scripts')
</body>
</html>
