@php
    $isAuthenticated = auth()->check();
    $ctaUrl = $isAuthenticated ? route('dashboard') : route('login');
    $signUpUrl = $isAuthenticated ? route('dashboard') : route('register');
@endphp
<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}" class="scroll-smooth">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>StockFlow — Simple Inventory Management for Small Businesses</title>
    <meta name="description" content="Manage products, track stock movements, and monitor inventory with StockFlow. A simpler way for small businesses to stay organized.">
    <meta property="og:title" content="StockFlow — Simple Inventory Management for Small Businesses">
    <meta property="og:description" content="Manage products, track stock movements, and monitor inventory with StockFlow. A simpler way for small businesses to stay organized.">
    <meta property="og:type" content="website">
    <meta property="og:image" content="{{ asset('assets/logo.png') }}">
    <link rel="preconnect" href="https://fonts.bunny.net">
    <link href="https://fonts.bunny.net/css?family=instrument-sans:400,500,600,700" rel="stylesheet">
    <script>
        (function () {
            try {
                // Landing page defaults to dark theme when no preference is saved
                var theme = localStorage.getItem('stockflow_theme') || 'dark';
                if (theme === 'dark') {
                    document.documentElement.classList.add('dark');
                } else {
                    document.documentElement.classList.remove('dark');
                }
            } catch (e) {
                document.documentElement.classList.add('dark');
            }
        })();
    </script>
    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>
<body class="sf-landing min-h-screen overflow-x-hidden antialiased">

    {{-- ================================================================
         SECTION 1 — TOP BAR (minimal, transparent over hero)
         ================================================================ --}}
    <header class="relative z-30 w-full">
        <div class="mx-auto flex h-20 max-w-7xl items-center justify-between px-4 sm:px-6 lg:px-8">
            <a href="{{ route('landing') }}" class="flex items-center gap-2.5">
                <x-logo size="h-8 w-8" rounded="rounded-lg" />
                <span class="text-base font-bold tracking-tight text-slate-900 dark:text-white">StockFlow</span>
            </a>

            <div class="flex items-center gap-2.5">
                @if ($isAuthenticated)
                    <a href="{{ route('dashboard') }}" class="sf-btn-glow rounded-full px-5 py-2 text-xs font-semibold sm:text-sm">
                        Go to Dashboard
                    </a>
                @else
                    <a href="{{ route('login') }}" class="sf-btn-quiet rounded-full px-4 py-2 text-xs font-semibold sm:px-5 sm:text-sm">
                        Log in
                    </a>
                    <a href="{{ route('register') }}" class="sf-btn-glow rounded-full px-4 py-2 text-xs font-semibold sm:px-5 sm:text-sm">
                        Sign up
                    </a>
                @endif
            </div>
        </div>
    </header>

    <main>
        {{-- ================================================================
             SECTION 2 — HERO (with vertical light beam, slogan card, preview)
             ================================================================ --}}
        <section class="relative -mt-20 overflow-hidden pt-28 sm:pt-32 lg:pt-36">
            {{-- Signature Light Beam & Ambient Orbs --}}
            <div class="sf-beam-stage" aria-hidden="true">
                <div class="sf-landing-orb-red"></div>
                <div class="sf-landing-orb-orange"></div>
                <div class="sf-landing-orb-gold"></div>
                <div class="sf-beam-dots"></div>
                <div class="sf-beam-flare"></div>
                <div class="sf-beam-funnel"></div>
                <div class="sf-beam-core"></div>
            </div>

            <div class="relative z-10 mx-auto max-w-7xl px-4 sm:px-6 lg:px-8">
                <div class="grid items-end gap-10 lg:grid-cols-12">
                    {{-- Left: Headline & CTAs --}}
                    <div class="max-w-2xl lg:col-span-7">
                        <p class="inline-flex items-center gap-2 text-[11px] font-semibold uppercase tracking-[0.18em] text-[#983275] dark:text-[#e7a5d0]">
                            <span class="h-1.5 w-1.5 rounded-full bg-[#983275]"></span>
                            Inventory management, made simple
                        </p>

                        <h1 class="mt-5 text-4xl font-bold leading-[1.08] tracking-tight text-slate-900 sm:text-5xl lg:text-6xl dark:text-white">
                            Your business is complicated enough. Your inventory shouldn't be.
                        </h1>

                        <p class="mt-5 max-w-xl text-base leading-relaxed text-slate-600 sm:text-lg dark:text-slate-300">
                            Manage your products, track stock movements, and know exactly what's available. Everything you need, without the overwhelming complexity.
                        </p>

                        <div class="mt-8 flex flex-wrap items-center gap-3.5">
                            <a href="{{ $ctaUrl }}" class="sf-btn-glow rounded-full px-6 py-3 text-sm font-semibold">
                                Get started
                            </a>
                            <a href="#how-it-works" class="sf-btn-quiet rounded-full px-6 py-3 text-sm font-semibold">
                                How it works
                            </a>
                        </div>

                        <p class="mt-4 text-xs text-slate-500 dark:text-slate-400">
                            Simple setup. Easy to use. Built for growing businesses.
                        </p>
                    </div>

                    {{-- Right: Floating Slogan Card (clickable to login/dashboard) --}}
                    <div class="lg:col-span-5 lg:flex lg:justify-end">
                        <a href="{{ $ctaUrl }}" class="sf-slogan-card block max-w-xs rounded-2xl p-5">
                            <div class="flex items-center justify-between gap-3">
                                <span class="rounded-full bg-[#983275]/15 px-2.5 py-0.5 text-[10px] font-bold uppercase tracking-wider text-[#983275] dark:bg-[#983275]/25 dark:text-[#f0c0df]">
                                    StockFlow
                                </span>
                                <i data-lucide="arrow-up-right" class="h-4 w-4 text-[#983275] dark:text-[#e7a5d0]"></i>
                            </div>
                            <p class="mt-3 text-lg font-bold tracking-tight text-slate-900 dark:text-white">
                                Less counting. More selling.
                            </p>
                            <p class="mt-1 text-xs leading-relaxed text-slate-600 dark:text-slate-300">
                                Know what's on your shelves before your customers ask.
                            </p>
                            <p class="mt-3 text-xs font-semibold text-[#811d5e] dark:text-[#f0b4db]">
                                {{ $isAuthenticated ? 'Open your dashboard →' : 'Log in and see your stock →' }}
                            </p>
                        </a>
                    </div>
                </div>

                {{-- Dashboard Preview rising from the bottom of the hero --}}
                <div class="sf-preview-frame mt-14 overflow-hidden sm:mt-16">
                    <div class="grid min-h-[340px] grid-cols-1 lg:grid-cols-12">
                        {{-- Mock Sidebar matching StockFlow --}}
                        <aside class="hidden border-r border-slate-200/70 bg-slate-50/80 p-4 lg:col-span-3 lg:flex lg:flex-col dark:border-white/8 dark:bg-[#09090d]">
                            <div class="flex items-center gap-2.5 px-2 pb-4">
                                <x-logo size="h-7 w-7" rounded="rounded-lg" />
                                <span class="text-sm font-bold text-slate-900 dark:text-white">StockFlow</span>
                            </div>
                            <nav class="space-y-1 text-xs font-medium">
                                <div class="flex items-center gap-2.5 rounded-lg bg-slate-900 px-3 py-2 text-white dark:bg-white dark:text-slate-950">
                                    <i data-lucide="layout-dashboard" class="h-3.5 w-3.5"></i> Dashboard
                                </div>
                                <div class="flex items-center gap-2.5 rounded-lg px-3 py-2 text-slate-500 dark:text-slate-400">
                                    <i data-lucide="package" class="h-3.5 w-3.5"></i> Inventory
                                </div>
                                <div class="flex items-center gap-2.5 rounded-lg px-3 py-2 text-slate-500 dark:text-slate-400">
                                    <i data-lucide="folder-tree" class="h-3.5 w-3.5"></i> Categories
                                </div>
                                <div class="flex items-center gap-2.5 rounded-lg px-3 py-2 text-slate-500 dark:text-slate-400">
                                    <i data-lucide="arrow-left-right" class="h-3.5 w-3.5"></i> Stock Movements
                                </div>
                                <div class="flex items-center gap-2.5 rounded-lg px-3 py-2 text-slate-500 dark:text-slate-400">
                                    <i data-lucide="bar-chart-3" class="h-3.5 w-3.5"></i> Reports
                                </div>
                                <div class="flex items-center gap-2.5 rounded-lg px-3 py-2 text-slate-500 dark:text-slate-400">
                                    <i data-lucide="settings" class="h-3.5 w-3.5"></i> Settings
                                </div>
                            </nav>
                        </aside>

                        {{-- Mock Main Dashboard Content --}}
                        <div class="p-5 sm:p-7 lg:col-span-9">
                            <div class="flex flex-wrap items-center justify-between gap-3 border-b border-slate-200/70 pb-4 dark:border-white/8">
                                <div>
                                    <p class="text-[11px] font-semibold uppercase tracking-wider text-slate-400">Example Preview</p>
                                    <p class="text-base font-bold text-slate-900 dark:text-white">Inventory Dashboard</p>
                                </div>
                                <div class="flex items-center gap-2">
                                    <span class="rounded-lg border border-slate-200 px-3 py-1.5 text-[11px] font-semibold text-slate-600 dark:border-white/10 dark:text-slate-300">
                                        Stock Movements
                                    </span>
                                    <span class="rounded-lg bg-slate-900 px-3 py-1.5 text-[11px] font-semibold text-white dark:bg-white dark:text-slate-950">
                                        + Add Product
                                    </span>
                                </div>
                            </div>

                            {{-- Preview KPIs --}}
                            <div class="mt-5 grid grid-cols-2 gap-3 sm:grid-cols-4">
                                <div class="rounded-xl border border-slate-200/80 bg-slate-50/70 p-3.5 dark:border-white/8 dark:bg-white/[0.03]">
                                    <p class="text-[10px] font-semibold uppercase tracking-wider text-slate-400">Total Products</p>
                                    <p class="mt-1.5 text-xl font-bold tabular-nums text-slate-900 dark:text-white">48</p>
                                </div>
                                <div class="rounded-xl border border-slate-200/80 bg-slate-50/70 p-3.5 dark:border-white/8 dark:bg-white/[0.03]">
                                    <p class="text-[10px] font-semibold uppercase tracking-wider text-slate-400">Stock Units</p>
                                    <p class="mt-1.5 text-xl font-bold tabular-nums text-slate-900 dark:text-white">612</p>
                                </div>
                                <div class="rounded-xl border border-amber-500/20 bg-amber-500/8 p-3.5">
                                    <p class="text-[10px] font-semibold uppercase tracking-wider text-amber-600 dark:text-amber-400">Low Stock</p>
                                    <p class="mt-1.5 text-xl font-bold tabular-nums text-amber-700 dark:text-amber-300">5</p>
                                </div>
                                <div class="rounded-xl border border-rose-500/20 bg-rose-500/8 p-3.5">
                                    <p class="text-[10px] font-semibold uppercase tracking-wider text-rose-600 dark:text-rose-400">Out of Stock</p>
                                    <p class="mt-1.5 text-xl font-bold tabular-nums text-rose-700 dark:text-rose-300">2</p>
                                </div>
                            </div>

                            {{-- Preview Table & Movements --}}
                            <div class="mt-5 grid gap-4 md:grid-cols-12">
                                <div class="overflow-hidden rounded-xl border border-slate-200/80 md:col-span-7 dark:border-white/8 dark:bg-white/[0.02]">
                                    <div class="border-b border-slate-200/70 px-4 py-2.5 text-xs font-semibold text-slate-900 dark:border-white/8 dark:text-white">
                                        Product Inventory
                                    </div>
                                    <div class="divide-y divide-slate-200/60 text-xs dark:divide-white/6">
                                        <div class="flex items-center justify-between px-4 py-2.5">
                                            <div>
                                                <p class="font-medium text-slate-900 dark:text-white">Cotton Crew T-Shirt</p>
                                                <p class="text-[10px] text-slate-400">APP-104 · Clothing</p>
                                            </div>
                                            <div class="flex items-center gap-3">
                                                <span class="font-semibold tabular-nums text-slate-700 dark:text-slate-200">42</span>
                                                <span class="rounded-full bg-emerald-500/12 px-2 py-0.5 text-[10px] font-semibold text-emerald-600 dark:text-emerald-400">In Stock</span>
                                            </div>
                                        </div>
                                        <div class="flex items-center justify-between px-4 py-2.5">
                                            <div>
                                                <p class="font-medium text-slate-900 dark:text-white">USB-C Fast Charger</p>
                                                <p class="text-[10px] text-slate-400">ELC-208 · Electronics</p>
                                            </div>
                                            <div class="flex items-center gap-3">
                                                <span class="font-semibold tabular-nums text-amber-600 dark:text-amber-400">4</span>
                                                <span class="rounded-full bg-amber-500/12 px-2 py-0.5 text-[10px] font-semibold text-amber-600 dark:text-amber-400">Low Stock</span>
                                            </div>
                                        </div>
                                        <div class="flex items-center justify-between px-4 py-2.5">
                                            <div>
                                                <p class="font-medium text-slate-900 dark:text-white">Ceramic Coffee Mug</p>
                                                <p class="text-[10px] text-slate-400">HME-015 · Home</p>
                                            </div>
                                            <div class="flex items-center gap-3">
                                                <span class="font-semibold tabular-nums text-rose-600 dark:text-rose-400">0</span>
                                                <span class="rounded-full bg-rose-500/12 px-2 py-0.5 text-[10px] font-semibold text-rose-600 dark:text-rose-400">Out of Stock</span>
                                            </div>
                                        </div>
                                    </div>
                                </div>

                                <div class="overflow-hidden rounded-xl border border-slate-200/80 md:col-span-5 dark:border-white/8 dark:bg-white/[0.02]">
                                    <div class="border-b border-slate-200/70 px-4 py-2.5 text-xs font-semibold text-slate-900 dark:border-white/8 dark:text-white">
                                        Recent Movements
                                    </div>
                                    <div class="divide-y divide-slate-200/60 text-xs dark:divide-white/6">
                                        <div class="flex items-center justify-between px-4 py-2.5">
                                            <span class="text-slate-700 dark:text-slate-300">Cotton Crew T-Shirt</span>
                                            <span class="font-semibold tabular-nums text-emerald-600 dark:text-emerald-400">+20 IN</span>
                                        </div>
                                        <div class="flex items-center justify-between px-4 py-2.5">
                                            <span class="text-slate-700 dark:text-slate-300">USB-C Fast Charger</span>
                                            <span class="font-semibold tabular-nums text-rose-600 dark:text-rose-400">−6 OUT</span>
                                        </div>
                                        <div class="flex items-center justify-between px-4 py-2.5">
                                            <span class="text-slate-700 dark:text-slate-300">Leather Wallet</span>
                                            <span class="font-semibold tabular-nums text-emerald-600 dark:text-emerald-400">+12 IN</span>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </section>

        {{-- ================================================================
             SECTION 3 — THE PROBLEM
             ================================================================ --}}
        <section class="mx-auto max-w-7xl px-4 py-20 sm:px-6 lg:px-8 lg:py-24">
            <div class="sf-reveal max-w-2xl">
                <p class="text-xs font-semibold uppercase tracking-[0.16em] text-[#983275] dark:text-[#e7a5d0]">The challenge</p>
                <h2 class="mt-3 text-3xl font-bold tracking-tight text-slate-900 sm:text-4xl dark:text-white">
                    Still managing your stock the hard way?
                </h2>
            </div>

            <div class="mt-10 grid gap-5 md:grid-cols-3">
                <article class="sf-land-card sf-reveal p-6">
                    <div class="flex h-11 w-11 items-center justify-center rounded-xl bg-[#983275]/12 text-[#983275] dark:bg-[#983275]/20 dark:text-[#f0b4db]">
                        <i data-lucide="search-x" class="h-5 w-5"></i>
                    </div>
                    <h3 class="mt-5 text-base font-semibold text-slate-900 dark:text-white">Lost track of products</h3>
                    <p class="mt-2 text-sm leading-relaxed text-slate-600 dark:text-slate-400">
                        Not sure what you have left? Stop guessing and get a clear view of your inventory.
                    </p>
                </article>

                <article class="sf-land-card sf-reveal p-6">
                    <div class="flex h-11 w-11 items-center justify-center rounded-xl bg-amber-500/12 text-amber-600 dark:text-amber-400">
                        <i data-lucide="alert-triangle" class="h-5 w-5"></i>
                    </div>
                    <h3 class="mt-5 text-base font-semibold text-slate-900 dark:text-white">Running out unexpectedly</h3>
                    <p class="mt-2 text-sm leading-relaxed text-slate-600 dark:text-slate-400">
                        Discover low-stock products before they become a problem.
                    </p>
                </article>

                <article class="sf-land-card sf-reveal p-6">
                    <div class="flex h-11 w-11 items-center justify-center rounded-xl bg-[#ff6f01]/12 text-[#ff6f01] dark:text-[#ff9c4d]">
                        <i data-lucide="clipboard-list" class="h-5 w-5"></i>
                    </div>
                    <h3 class="mt-5 text-base font-semibold text-slate-900 dark:text-white">Too much manual work</h3>
                    <p class="mt-2 text-sm leading-relaxed text-slate-600 dark:text-slate-400">
                        Forget messy spreadsheets and repetitive stock calculations. Keep everything organized in one place.
                    </p>
                </article>
            </div>
        </section>

        {{-- ================================================================
             SECTION 4 — FEATURES
             ================================================================ --}}
        <section id="features" class="mx-auto max-w-7xl px-4 py-20 sm:px-6 lg:px-8 lg:py-24">
            <div class="sf-reveal max-w-2xl">
                <p class="text-xs font-semibold uppercase tracking-[0.16em] text-[#983275] dark:text-[#e7a5d0]">Features</p>
                <h2 class="mt-3 text-3xl font-bold tracking-tight text-slate-900 sm:text-4xl dark:text-white">
                    Everything you need. Nothing you don't.
                </h2>
            </div>

            <div class="mt-10 grid gap-5 sm:grid-cols-2 lg:grid-cols-3">
                @php
                    $features = [
                        ['icon' => 'package', 'title' => 'Product management', 'desc' => 'Keep all your products organized, with their prices, SKUs, categories, and quantities in one place.'],
                        ['icon' => 'layout-dashboard', 'title' => 'Stock overview', 'desc' => "Know what's available, what's running low, and what needs your attention."],
                        ['icon' => 'arrow-left-right', 'title' => 'Stock movements', 'desc' => 'Record incoming and outgoing products and keep a clear history of every movement.'],
                        ['icon' => 'bell', 'title' => 'Inventory alerts', 'desc' => 'Identify products that need restocking before you run out.'],
                        ['icon' => 'file-spreadsheet', 'title' => 'Simple reports', 'desc' => 'Understand your inventory and export your product information when you need it.'],
                        ['icon' => 'folder-tree', 'title' => 'Organized categories', 'desc' => 'Group your products into categories and find what you need faster.'],
                    ];
                @endphp

                @foreach ($features as $feature)
                    <article class="sf-land-card sf-reveal p-6">
                        <div class="flex h-10 w-10 items-center justify-center rounded-xl bg-slate-900/5 text-slate-800 dark:bg-white/8 dark:text-white">
                            <i data-lucide="{{ $feature['icon'] }}" class="h-5 w-5"></i>
                        </div>
                        <h3 class="mt-4 text-base font-semibold text-slate-900 dark:text-white">{{ $feature['title'] }}</h3>
                        <p class="mt-2 text-sm leading-relaxed text-slate-600 dark:text-slate-400">{{ $feature['desc'] }}</p>
                    </article>
                @endforeach
            </div>
        </section>

        {{-- ================================================================
             SECTION 5 — PRODUCT SHOWCASE (3 alternating blocks)
             ================================================================ --}}
        <section class="mx-auto max-w-7xl px-4 py-20 sm:px-6 lg:px-8 lg:py-24">
            <div class="sf-reveal max-w-2xl">
                <p class="text-xs font-semibold uppercase tracking-[0.16em] text-[#983275] dark:text-[#e7a5d0]">Inside StockFlow</p>
                <h2 class="mt-3 text-3xl font-bold tracking-tight text-slate-900 sm:text-4xl dark:text-white">
                    Less time managing stock. More time growing your business.
                </h2>
            </div>

            <div class="mt-14 space-y-20">
                {{-- Block 1: Inventory --}}
                <div class="sf-reveal grid items-center gap-10 lg:grid-cols-12">
                    <div class="lg:col-span-5">
                        <span class="text-xs font-semibold uppercase tracking-wider text-slate-400">01 · Inventory</span>
                        <h3 class="mt-2 text-2xl font-bold tracking-tight text-slate-900 dark:text-white">Your inventory, at a glance</h3>
                        <p class="mt-3 text-sm leading-relaxed text-slate-600 sm:text-base dark:text-slate-400">
                            Search by product name or SKU, filter by category or stock status, edit details, and keep your catalog clean without jumping through endless menus.
                        </p>
                    </div>
                    <div class="sf-preview-frame overflow-hidden p-5 lg:col-span-7">
                        <div class="flex items-center justify-between gap-2 pb-4">
                            <div class="flex-1 rounded-lg border border-slate-200 px-3 py-1.5 text-xs text-slate-400 dark:border-white/10">Search name or SKU...</div>
                            <div class="rounded-lg border border-slate-200 px-3 py-1.5 text-xs text-slate-600 dark:border-white/10 dark:text-slate-300">All categories</div>
                            <div class="rounded-lg border border-slate-200 px-3 py-1.5 text-xs text-slate-600 dark:border-white/10 dark:text-slate-300">Status</div>
                        </div>
                        <div class="divide-y divide-slate-200/60 rounded-xl border border-slate-200/70 text-xs dark:divide-white/8 dark:border-white/8">
                            <div class="grid grid-cols-12 px-4 py-2.5 text-[10px] font-semibold uppercase tracking-wider text-slate-400">
                                <span class="col-span-5">Product</span>
                                <span class="col-span-3">Category</span>
                                <span class="col-span-2 text-right">Qty</span>
                                <span class="col-span-2 text-right">Status</span>
                            </div>
                            <div class="grid grid-cols-12 items-center px-4 py-3">
                                <span class="col-span-5 font-medium text-slate-900 dark:text-white">Running Sneakers</span>
                                <span class="col-span-3 text-slate-500 dark:text-slate-400">Footwear</span>
                                <span class="col-span-2 text-right font-semibold tabular-nums">18</span>
                                <span class="col-span-2 text-right text-emerald-600 dark:text-emerald-400">In Stock</span>
                            </div>
                            <div class="grid grid-cols-12 items-center px-4 py-3">
                                <span class="col-span-5 font-medium text-slate-900 dark:text-white">Canvas Tote Bag</span>
                                <span class="col-span-3 text-slate-500 dark:text-slate-400">Accessories</span>
                                <span class="col-span-2 text-right font-semibold tabular-nums text-amber-600 dark:text-amber-400">3</span>
                                <span class="col-span-2 text-right text-amber-600 dark:text-amber-400">Low Stock</span>
                            </div>
                            <div class="grid grid-cols-12 items-center px-4 py-3">
                                <span class="col-span-5 font-medium text-slate-900 dark:text-white">Wireless Mouse</span>
                                <span class="col-span-3 text-slate-500 dark:text-slate-400">Electronics</span>
                                <span class="col-span-2 text-right font-semibold tabular-nums">26</span>
                                <span class="col-span-2 text-right text-emerald-600 dark:text-emerald-400">In Stock</span>
                            </div>
                        </div>
                    </div>
                </div>

                {{-- Block 2: Low-stock alerts --}}
                <div class="sf-reveal grid items-center gap-10 lg:grid-cols-12">
                    <div class="sf-preview-frame order-2 overflow-hidden p-5 lg:order-1 lg:col-span-7">
                        <div class="flex items-center justify-between pb-4">
                            <p class="text-sm font-semibold text-slate-900 dark:text-white">Low-Stock Alerts</p>
                            <span class="rounded-full bg-amber-500/15 px-2.5 py-0.5 text-[10px] font-bold text-amber-600 dark:text-amber-400">Needs restock</span>
                        </div>
                        <div class="space-y-2.5 text-xs">
                            <div class="flex items-center justify-between rounded-xl border border-rose-500/20 bg-rose-500/5 px-4 py-3">
                                <div>
                                    <p class="font-semibold text-slate-900 dark:text-white">Ceramic Coffee Mug</p>
                                    <p class="text-[11px] text-slate-500 dark:text-slate-400">SKU HME-015 · Minimum: 5</p>
                                </div>
                                <span class="font-bold tabular-nums text-rose-600 dark:text-rose-400">0 / 5</span>
                            </div>
                            <div class="flex items-center justify-between rounded-xl border border-amber-500/20 bg-amber-500/5 px-4 py-3">
                                <div>
                                    <p class="font-semibold text-slate-900 dark:text-white">USB-C Fast Charger</p>
                                    <p class="text-[11px] text-slate-500 dark:text-slate-400">SKU ELC-208 · Minimum: 10</p>
                                </div>
                                <span class="font-bold tabular-nums text-amber-600 dark:text-amber-400">4 / 10</span>
                            </div>
                            <div class="flex items-center justify-between rounded-xl border border-amber-500/20 bg-amber-500/5 px-4 py-3">
                                <div>
                                    <p class="font-semibold text-slate-900 dark:text-white">Canvas Tote Bag</p>
                                    <p class="text-[11px] text-slate-500 dark:text-slate-400">SKU ACC-041 · Minimum: 6</p>
                                </div>
                                <span class="font-bold tabular-nums text-amber-600 dark:text-amber-400">3 / 6</span>
                            </div>
                        </div>
                    </div>
                    <div class="order-1 lg:order-2 lg:col-span-5">
                        <span class="text-xs font-semibold uppercase tracking-wider text-slate-400">02 · Alerts</span>
                        <h3 class="mt-2 text-2xl font-bold tracking-tight text-slate-900 dark:text-white">Always know what's running low</h3>
                        <p class="mt-3 text-sm leading-relaxed text-slate-600 sm:text-base dark:text-slate-400">
                            Set a minimum stock threshold for every product. StockFlow highlights low-stock and out-of-stock items right on your dashboard and in your notification bell.
                        </p>
                    </div>
                </div>

                {{-- Block 3: Stock movements --}}
                <div class="sf-reveal grid items-center gap-10 lg:grid-cols-12">
                    <div class="lg:col-span-5">
                        <span class="text-xs font-semibold uppercase tracking-wider text-slate-400">03 · Movements</span>
                        <h3 class="mt-2 text-2xl font-bold tracking-tight text-slate-900 dark:text-white">Every movement, clearly recorded</h3>
                        <p class="mt-3 text-sm leading-relaxed text-slate-600 sm:text-base dark:text-slate-400">
                            Log stock coming in and going out in seconds. Every change updates your product quantity automatically, prevents negative stock, and saves a full before-and-after record.
                        </p>
                    </div>
                    <div class="sf-preview-frame overflow-hidden p-5 lg:col-span-7">
                        <div class="flex items-center justify-between pb-4">
                            <p class="text-sm font-semibold text-slate-900 dark:text-white">Stock Movement Ledger</p>
                            <div class="flex gap-1.5 text-[10px] font-semibold">
                                <span class="rounded-full bg-emerald-500/12 px-2.5 py-0.5 text-emerald-600 dark:text-emerald-400">IN · Entry</span>
                                <span class="rounded-full bg-rose-500/12 px-2.5 py-0.5 text-rose-600 dark:text-rose-400">OUT · Exit</span>
                            </div>
                        </div>
                        <div class="divide-y divide-slate-200/60 rounded-xl border border-slate-200/70 text-xs dark:divide-white/8 dark:border-white/8">
                            <div class="flex items-center justify-between px-4 py-3">
                                <div>
                                    <p class="font-medium text-slate-900 dark:text-white">Cotton Crew T-Shirt</p>
                                    <p class="text-[11px] text-slate-400">Supplier restock · 22 → 42</p>
                                </div>
                                <span class="rounded-full bg-emerald-500/12 px-2.5 py-0.5 font-semibold tabular-nums text-emerald-600 dark:text-emerald-400">+20 IN</span>
                            </div>
                            <div class="flex items-center justify-between px-4 py-3">
                                <div>
                                    <p class="font-medium text-slate-900 dark:text-white">USB-C Fast Charger</p>
                                    <p class="text-[11px] text-slate-400">Counter sales · 10 → 4</p>
                                </div>
                                <span class="rounded-full bg-rose-500/12 px-2.5 py-0.5 font-semibold tabular-nums text-rose-600 dark:text-rose-400">−6 OUT</span>
                            </div>
                            <div class="flex items-center justify-between px-4 py-3">
                                <div>
                                    <p class="font-medium text-slate-900 dark:text-white">Wireless Mouse</p>
                                    <p class="text-[11px] text-slate-400">New delivery · 14 → 26</p>
                                </div>
                                <span class="rounded-full bg-emerald-500/12 px-2.5 py-0.5 font-semibold tabular-nums text-emerald-600 dark:text-emerald-400">+12 IN</span>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </section>

        {{-- ================================================================
             SECTION 6 — HOW IT WORKS
             ================================================================ --}}
        <section id="how-it-works" class="mx-auto max-w-7xl px-4 py-20 sm:px-6 lg:px-8 lg:py-24">
            <div class="sf-reveal max-w-2xl">
                <p class="text-xs font-semibold uppercase tracking-[0.16em] text-[#983275] dark:text-[#e7a5d0]">How it works</p>
                <h2 class="mt-3 text-3xl font-bold tracking-tight text-slate-900 sm:text-4xl dark:text-white">
                    Getting organized takes just a few steps.
                </h2>
            </div>

            <div class="mt-12 grid gap-6 md:grid-cols-3">
                <div class="sf-land-card sf-reveal p-6">
                    <span class="inline-flex h-9 w-9 items-center justify-center rounded-full bg-gradient-to-br from-[#983275] to-[#811d5e] text-sm font-bold text-white">1</span>
                    <h3 class="mt-5 text-base font-semibold text-slate-900 dark:text-white">Add your products</h3>
                    <p class="mt-2 text-sm leading-relaxed text-slate-600 dark:text-slate-400">
                        Enter your products, prices, quantities, and categories.
                    </p>
                </div>

                <div class="sf-land-card sf-reveal p-6">
                    <span class="inline-flex h-9 w-9 items-center justify-center rounded-full bg-gradient-to-br from-[#983275] to-[#811d5e] text-sm font-bold text-white">2</span>
                    <h3 class="mt-5 text-base font-semibold text-slate-900 dark:text-white">Track your stock</h3>
                    <p class="mt-2 text-sm leading-relaxed text-slate-600 dark:text-slate-400">
                        Record incoming and outgoing stock as your business operates.
                    </p>
                </div>

                <div class="sf-land-card sf-reveal p-6">
                    <span class="inline-flex h-9 w-9 items-center justify-center rounded-full bg-gradient-to-br from-[#983275] to-[#811d5e] text-sm font-bold text-white">3</span>
                    <h3 class="mt-5 text-base font-semibold text-slate-900 dark:text-white">Stay in control</h3>
                    <p class="mt-2 text-sm leading-relaxed text-slate-600 dark:text-slate-400">
                        Check your dashboard, monitor low-stock products, and keep everything organized.
                    </p>
                </div>
            </div>
        </section>

        {{-- ================================================================
             SECTION 7 — WHO IS IT FOR?
             ================================================================ --}}
        <section class="mx-auto max-w-7xl px-4 py-20 sm:px-6 lg:px-8 lg:py-24">
            <div class="sf-reveal max-w-2xl">
                <p class="text-xs font-semibold uppercase tracking-[0.16em] text-[#983275] dark:text-[#e7a5d0]">Built for real shops</p>
                <h2 class="mt-3 text-3xl font-bold tracking-tight text-slate-900 sm:text-4xl dark:text-white">
                    Small business. Big ambitions. Simple tools.
                </h2>
            </div>

            <div class="mt-10 grid gap-4 sm:grid-cols-2 lg:grid-cols-5">
                @php
                    $audiences = [
                        ['icon' => 'store', 'title' => 'Retail shops', 'desc' => 'Keep track of products and quantities without complicated systems.'],
                        ['icon' => 'shirt', 'title' => 'Clothing stores', 'desc' => 'Organize products by category and monitor available stock.'],
                        ['icon' => 'cpu', 'title' => 'Electronics stores', 'desc' => 'Manage product SKUs, prices, and quantities.'],
                        ['icon' => 'shopping-bag', 'title' => 'Independent sellers', 'desc' => 'Stay organized as your business grows.'],
                        ['icon' => 'trending-up', 'title' => 'Growing businesses', 'desc' => 'Start simple and build better inventory habits.'],
                    ];
                @endphp

                @foreach ($audiences as $audience)
                    <div class="sf-land-card sf-reveal p-5">
                        <i data-lucide="{{ $audience['icon'] }}" class="h-5 w-5 text-[#983275] dark:text-[#e7a5d0]"></i>
                        <h3 class="mt-4 text-sm font-semibold text-slate-900 dark:text-white">{{ $audience['title'] }}</h3>
                        <p class="mt-1.5 text-xs leading-relaxed text-slate-600 dark:text-slate-400">{{ $audience['desc'] }}</p>
                    </div>
                @endforeach
            </div>
        </section>

        {{-- ================================================================
             SECTION 8 — PRICING
             ================================================================ --}}
        <section id="pricing" class="mx-auto max-w-7xl px-4 py-20 sm:px-6 lg:px-8 lg:py-24">
            <div class="sf-reveal max-w-2xl">
                <p class="text-xs font-semibold uppercase tracking-[0.16em] text-[#983275] dark:text-[#e7a5d0]">Pricing</p>
                <h2 class="mt-3 text-3xl font-bold tracking-tight text-slate-900 sm:text-4xl dark:text-white">
                    Start simple. Grow when you're ready.
                </h2>
            </div>

            <div class="mt-10 grid gap-6 lg:grid-cols-2">
                {{-- Free Plan --}}
                <div class="sf-land-card sf-reveal flex flex-col justify-between p-7">
                    <div>
                        <div class="flex items-center justify-between gap-3">
                            <h3 class="text-xl font-bold text-slate-900 dark:text-white">FREE</h3>
                            <span class="rounded-full bg-emerald-500/12 px-3 py-1 text-[11px] font-bold uppercase tracking-wider text-emerald-600 dark:text-emerald-400">Available now</span>
                        </div>
                        <p class="mt-3 text-sm text-slate-600 dark:text-slate-400">
                            Everything small businesses need to get organized right away.
                        </p>
                        <ul class="mt-6 space-y-3 text-sm text-slate-700 dark:text-slate-300">
                            @foreach (['Product management', 'Categories', 'Stock IN/OUT tracking', 'Inventory dashboard', 'Low-stock alerts', 'Basic reports'] as $item)
                                <li class="flex items-center gap-2.5">
                                    <i data-lucide="check-circle-2" class="h-4 w-4 shrink-0 text-emerald-500"></i>
                                    <span>{{ $item }}</span>
                                </li>
                            @endforeach
                        </ul>
                    </div>
                    <div class="mt-8">
                        <a href="{{ $ctaUrl }}" class="sf-btn-glow inline-flex w-full items-center justify-center rounded-full px-6 py-3 text-sm font-semibold">
                            Get started for free
                        </a>
                    </div>
                </div>

                {{-- Pro Plan (Coming Soon, NO price) --}}
                <div class="sf-land-card sf-reveal flex flex-col justify-between p-7">
                    <div>
                        <div class="flex items-center justify-between gap-3">
                            <h3 class="text-xl font-bold text-slate-900 dark:text-white">PRO</h3>
                            <span class="rounded-full bg-amber-500/15 px-3 py-1 text-[11px] font-bold uppercase tracking-wider text-amber-700 dark:text-amber-300">Coming Soon</span>
                        </div>
                        <p class="mt-3 text-sm text-slate-600 dark:text-slate-400">
                            Potential future features for larger operations and growing teams.
                        </p>
                        <ul class="mt-6 space-y-3 text-sm text-slate-600 dark:text-slate-400">
                            @foreach (['Advanced analytics', 'Multiple warehouses', 'Team management', 'Advanced reporting', 'Advanced stock alerts'] as $item)
                                <li class="flex items-center gap-2.5">
                                    <i data-lucide="sparkles" class="h-4 w-4 shrink-0 text-[#983275] dark:text-[#e7a5d0]"></i>
                                    <span>{{ $item }}</span>
                                </li>
                            @endforeach
                        </ul>
                    </div>
                    <div class="mt-8">
                        <button type="button" disabled class="sf-btn-quiet inline-flex w-full cursor-not-allowed items-center justify-center rounded-full px-6 py-3 text-sm font-semibold opacity-60">
                            Coming soon
                        </button>
                    </div>
                </div>
            </div>
        </section>

        {{-- ================================================================
             SECTION 9 — FAQ
             ================================================================ --}}
        <section id="faq" class="mx-auto max-w-4xl px-4 py-20 sm:px-6 lg:px-8 lg:py-24">
            <div class="sf-reveal text-center">
                <p class="text-xs font-semibold uppercase tracking-[0.16em] text-[#983275] dark:text-[#e7a5d0]">FAQ</p>
                <h2 class="mt-3 text-3xl font-bold tracking-tight text-slate-900 sm:text-4xl dark:text-white">
                    Got questions? We've got answers.
                </h2>
            </div>

            <div class="mt-10 space-y-3">
                @php
                    $faqs = [
                        ['q' => 'What is StockFlow?', 'a' => 'StockFlow is a simple inventory management web app that lets you keep track of products, categories, stock levels, and incoming or outgoing movements in one clean workspace.'],
                        ['q' => 'Is StockFlow suitable for small businesses?', 'a' => 'Yes. It is designed specifically for small shops, independent sellers, and growing businesses that want clarity without complicated software.'],
                        ['q' => 'Do I need technical knowledge to use it?', 'a' => 'No. If you can fill out a simple form, you can add products, group them into categories, and record stock changes in seconds.'],
                        ['q' => 'Can I track incoming and outgoing stock?', 'a' => 'Yes. Every stock entry (IN) and stock exit (OUT) is recorded with the date, quantity, before/after balance, and optional note. Stock is prevented from going negative.'],
                        ['q' => 'Can I organize products into categories?', 'a' => 'Yes. You can create, rename, and manage categories, view how many products belong to each, and filter your inventory by category.'],
                        ['q' => 'Is there a free plan?', 'a' => 'Yes. All current core features—product management, categories, stock IN/OUT tracking, dashboard, low-stock alerts, and basic CSV reports—are included in the Free plan.'],
                        ['q' => 'Is StockFlow Pro available yet?', 'a' => 'Not yet. Pro features such as multiple warehouses, team management, and advanced reporting are planned for the future and clearly marked as Coming Soon.'],
                    ];
                @endphp

                @foreach ($faqs as $faq)
                    <div class="sf-faq-item sf-land-card sf-reveal" data-open="false">
                        <button type="button" data-faq-toggle aria-expanded="false" class="flex w-full items-center justify-between gap-4 px-6 py-4 text-left cursor-pointer">
                            <span class="text-sm font-semibold text-slate-900 dark:text-white">{{ $faq['q'] }}</span>
                            <i data-lucide="plus" class="sf-faq-icon h-4 w-4 shrink-0 text-slate-400"></i>
                        </button>
                        <div class="sf-faq-content">
                            <div class="sf-faq-inner">
                                <p class="px-6 pb-5 text-sm leading-relaxed text-slate-600 dark:text-slate-400">{{ $faq['a'] }}</p>
                            </div>
                        </div>
                    </div>
                @endforeach
            </div>
        </section>

        {{-- ================================================================
             SECTION 10 — FINAL CALL TO ACTION (softer repeating light beam)
             ================================================================ --}}
        <section class="relative overflow-hidden py-24 sm:py-28">
            <div class="sf-beam-stage opacity-60" aria-hidden="true">
                <div class="sf-beam-flare" style="right: 50%; transform: translateX(50%); top: -180px;"></div>
                <div class="sf-beam-dots" style="right: 50%; transform: translateX(50%); height: 500px;"></div>
            </div>

            <div class="relative z-10 mx-auto max-w-3xl px-4 text-center sm:px-6 lg:px-8">
                <h2 class="text-3xl font-bold tracking-tight text-slate-900 sm:text-5xl dark:text-white">
                    Take control of your inventory. Keep things simple.
                </h2>
                <p class="mx-auto mt-5 max-w-xl text-base text-slate-600 dark:text-slate-300">
                    Start organizing your products and tracking your stock with a tool that makes sense for your business.
                </p>
                <div class="mt-8">
                    <a href="{{ $ctaUrl }}" class="sf-btn-glow inline-flex items-center justify-center rounded-full px-8 py-3.5 text-sm font-semibold">
                        Get started for free
                    </a>
                </div>
                <p class="mt-4 text-xs text-slate-500 dark:text-slate-400">
                    No complicated setup. Just a simpler way to manage your stock.
                </p>
            </div>
        </section>
    </main>

    {{-- ================================================================
         SECTION 11 — FOOTER (with theme switcher)
         ================================================================ --}}
    <footer class="border-t border-slate-200/70 dark:border-white/8">
        <div class="mx-auto flex max-w-7xl flex-col gap-8 px-4 py-12 sm:px-6 md:flex-row md:items-center md:justify-between lg:px-8">
            <div class="max-w-xs">
                <a href="{{ route('landing') }}" class="flex items-center gap-2.5">
                    <x-logo size="h-7 w-7" rounded="rounded-lg" />
                    <span class="text-sm font-bold text-slate-900 dark:text-white">StockFlow</span>
                </a>
                <p class="mt-2.5 text-xs leading-relaxed text-slate-500 dark:text-slate-400">
                    Simple inventory management for small and growing businesses.
                </p>
            </div>

            <div class="flex flex-wrap items-center gap-6 text-xs font-medium text-slate-600 dark:text-slate-400">
                <a href="#features" class="transition hover:text-slate-900 dark:hover:text-white">Features</a>
                <a href="#pricing" class="transition hover:text-slate-900 dark:hover:text-white">Pricing</a>
                <a href="{{ route('login') }}" class="transition hover:text-slate-900 dark:hover:text-white">Login</a>
                <a href="{{ route('register') }}" class="transition hover:text-slate-900 dark:hover:text-white">Register</a>

                <button
                    type="button"
                    onclick="window.toggleStockFlowTheme()"
                    class="sf-btn-quiet inline-flex items-center gap-2 rounded-full px-3.5 py-1.5 text-xs font-semibold cursor-pointer"
                    aria-label="Toggle color theme"
                >
                    <i data-lucide="moon" class="h-3.5 w-3.5 dark:hidden"></i>
                    <i data-lucide="sun" class="hidden h-3.5 w-3.5 dark:block"></i>
                    <span data-theme-label>Dark</span>
                </button>
            </div>
        </div>

        <div class="border-t border-slate-200/60 py-5 text-center text-xs text-slate-500 dark:border-white/6 dark:text-slate-500">
            © {{ date('Y') }} StockFlow. All rights reserved.
        </div>
    </footer>
</body>
</html>
