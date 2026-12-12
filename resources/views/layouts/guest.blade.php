<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}" class="dark">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>@yield('title', 'StockFlow')</title>
    <link rel="preconnect" href="https://fonts.bunny.net">
    <link href="https://fonts.bunny.net/css?family=instrument-sans:400,500,600,700" rel="stylesheet">
    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>
<body class="sf-landing min-h-screen overflow-x-hidden bg-black text-white antialiased">
    <div class="relative grid min-h-screen lg:grid-cols-2">
        {{-- Mobile-only faint beam background behind form --}}
        <div class="pointer-events-none absolute inset-0 z-0 overflow-hidden lg:hidden" aria-hidden="true">
            <picture>
                <source srcset="{{ asset('assets/sock_bg.webp') }}" type="image/webp">
                <img
                    src="{{ asset('assets/sock_bg.png') }}"
                    alt=""
                    class="h-full w-full object-cover object-[74%_top] opacity-25"
                >
            </picture>
        </div>

        {{-- Left Column: Form (~480px wide) --}}
        <main class="relative z-10 flex min-h-screen flex-col justify-center px-6 py-12 sm:px-10 lg:px-14">
            <div class="mx-auto w-full max-w-[480px]">
                <a href="{{ route('landing') }}" class="inline-flex items-center gap-2.5 transition hover:opacity-90">
                    <x-logo size="h-9 w-9" rounded="rounded-xl" />
                    <span class="text-lg font-bold tracking-tight text-white">StockFlow</span>
                </a>

                @if (session('success'))
                    <div class="mt-6 flex items-center gap-2.5 rounded-2xl border border-emerald-500/25 bg-emerald-500/10 px-4 py-3 text-sm text-emerald-300" role="status">
                        <i data-lucide="check-circle-2" class="h-4 w-4 shrink-0 text-emerald-400"></i>
                        <span>{{ session('success') }}</span>
                    </div>
                @endif

                @yield('content')
            </div>
        </main>

        {{-- Right Column (Desktop): sock_bg + Slogan + Dashboard Preview --}}
        <aside class="relative hidden overflow-hidden border-l border-white/8 bg-black lg:flex lg:flex-col lg:justify-between lg:p-12">
            <div class="pointer-events-none absolute inset-0 z-0" aria-hidden="true">
                <picture>
                    <source srcset="{{ asset('assets/sock_bg.webp') }}" type="image/webp">
                    <img
                        src="{{ asset('assets/sock_bg.png') }}"
                        alt=""
                        class="h-full w-full object-cover object-[74%_top]"
                    >
                </picture>
                <div class="sf-hero-bg-fade absolute inset-0"></div>
            </div>

            <div class="relative z-10 mt-10 max-w-md">
                <p class="inline-flex items-center gap-2 rounded-full border border-[#983275]/40 bg-[#983275]/15 px-3 py-1 text-[11px] font-semibold uppercase tracking-wider text-[#f0c0df]">
                    Simple inventory for small business
                </p>
                <h2 class="mt-5 text-4xl font-bold leading-tight tracking-tight text-white">
                    Less counting. More selling.
                </h2>
                <p class="mt-3 text-sm leading-relaxed text-slate-300">
                    Know what's on your shelves before your customers ask.
                </p>
            </div>

            {{-- Compact Dark Dashboard Preview --}}
            <div class="sf-preview-frame relative z-10 mt-10 overflow-hidden p-5">
                <div class="flex items-center justify-between border-b border-white/8 pb-3">
                    <div>
                        <p class="text-[10px] font-semibold uppercase tracking-wider text-slate-500">Overview</p>
                        <p class="text-sm font-bold text-white">Inventory Dashboard</p>
                    </div>
                    <span class="rounded-full bg-emerald-500/15 px-2.5 py-0.5 text-[10px] font-semibold text-emerald-400">Live view</span>
                </div>

                <div class="mt-4 grid grid-cols-3 gap-2.5">
                    <div class="rounded-xl border border-white/8 bg-white/[0.03] p-3">
                        <p class="text-[10px] text-slate-400">Products</p>
                        <p class="mt-1 text-lg font-bold tabular-nums text-white">48</p>
                    </div>
                    <div class="rounded-xl border border-white/8 bg-white/[0.03] p-3">
                        <p class="text-[10px] text-slate-400">Units</p>
                        <p class="mt-1 text-lg font-bold tabular-nums text-white">612</p>
                    </div>
                    <div class="rounded-xl border border-amber-500/20 bg-amber-500/10 p-3">
                        <p class="text-[10px] text-amber-400">Low stock</p>
                        <p class="mt-1 text-lg font-bold tabular-nums text-amber-300">5</p>
                    </div>
                </div>

                <div class="mt-4 divide-y divide-white/6 rounded-xl border border-white/8 bg-white/[0.02] text-xs">
                    <div class="flex items-center justify-between px-3.5 py-2.5">
                        <span class="font-medium text-white">Cotton Crew T-Shirt</span>
                        <span class="font-semibold tabular-nums text-emerald-400">+20 IN</span>
                    </div>
                    <div class="flex items-center justify-between px-3.5 py-2.5">
                        <span class="font-medium text-white">USB-C Fast Charger</span>
                        <span class="font-semibold tabular-nums text-amber-400">4 left</span>
                    </div>
                    <div class="flex items-center justify-between px-3.5 py-2.5">
                        <span class="font-medium text-white">Wireless Mouse</span>
                        <span class="font-semibold tabular-nums text-rose-400">−6 OUT</span>
                    </div>
                </div>
            </div>
        </aside>
    </div>
</body>
</html>
