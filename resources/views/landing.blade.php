@php
    $isAuthenticated = auth()->check();
    $ctaUrl = $isAuthenticated ? route('dashboard') : route('login');
@endphp
<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}" dir="{{ in_array(app()->getLocale(), ['ar', 'ar_TN'], true) ? 'rtl' : 'ltr' }}" class="scroll-smooth">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>{{ __('app.meta.landing_title') }}</title>
    <meta name="description" content="{{ __('app.meta.landing_description') }}">
    <meta property="og:title" content="{{ __('app.meta.landing_title') }}">
    <meta property="og:description" content="{{ __('app.meta.landing_description') }}">
    <meta property="og:type" content="website">
    <meta property="og:image" content="{{ asset('assets/cube-white.svg') }}">
    <link rel="icon" type="image/svg+xml" href="{{ asset('assets/cube-favicon.svg') }}">
    <link rel="icon" type="image/png" href="{{ asset('assets/cube-favicon.png') }}">
    <link rel="preconnect" href="https://fonts.bunny.net">
    <link href="https://fonts.bunny.net/css?family=instrument-sans:400,500,600,700|ibm-plex-sans-arabic:400,500,600,700" rel="stylesheet">
    @php
        $sfI18n = [
            'themeLight' => __('app.theme.light'),
            'themeDark' => __('app.theme.dark'),
            'toLight' => __('app.theme.to_light'),
            'toDark' => __('app.theme.to_dark'),
        ];
    @endphp
    <script>
        window.StockFlowI18n = @json($sfI18n);
        (function () {
            try {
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

    {{-- SECTION 1 — TOP BAR --}}
    <header class="relative z-30 w-full">
        <div class="mx-auto flex h-20 max-w-7xl items-center justify-between px-4 sm:px-6 lg:px-8">
            <a href="{{ route('landing') }}" class="inline-flex items-center transition hover:opacity-90">
                <x-logo :size="34" text-class="text-base font-semibold tracking-tight text-slate-900 dark:text-white" />
            </a>

            <div class="flex items-center gap-2 sm:gap-2.5">
                <x-lang-switcher variant="landing" />

                <button
                    type="button"
                    data-theme-toggle-btn
                    onclick="window.toggleStockFlowTheme()"
                    aria-label="{{ __('app.theme.to_light') }}"
                    title="{{ __('app.theme.to_light') }}"
                    class="sf-btn-quiet flex h-9 w-9 shrink-0 items-center justify-center rounded-full cursor-pointer"
                >
                    <i data-lucide="moon" class="h-4 w-4 dark:hidden"></i>
                    <i data-lucide="sun" class="hidden h-4 w-4 dark:block"></i>
                </button>

                @if ($isAuthenticated)
                    <a href="{{ route('dashboard') }}" class="sf-btn-glow rounded-full px-5 py-2 text-xs font-semibold sm:text-sm">
                        {{ __('app.nav.go_to_dashboard') }}
                    </a>
                @else
                    <a href="{{ route('login') }}" class="sf-btn-quiet rounded-full px-4 py-2 text-xs font-semibold sm:px-5 sm:text-sm">
                        {{ __('app.nav.login') }}
                    </a>
                    <a href="{{ route('register') }}" class="sf-btn-glow rounded-full px-4 py-2 text-xs font-semibold sm:px-5 sm:text-sm">
                        {{ __('app.nav.register') }}
                    </a>
                @endif
            </div>
        </div>
    </header>

    <main>
        {{-- SECTION 2 — HERO (beam background flips horizontally in RTL via .sf-hero-bg-img) --}}
        <section class="relative -mt-20 overflow-hidden bg-[#FAFAFC] pt-28 sm:pt-32 lg:pt-36 dark:bg-black">
            <div class="pointer-events-none absolute inset-x-0 top-0 z-0 h-[820px] sm:h-[900px] lg:h-[980px]" aria-hidden="true">
                <div class="sf-hero-bg-img h-full w-full opacity-45 lg:opacity-100"></div>
                <div class="sf-hero-bg-fade absolute inset-0"></div>
            </div>

            <div class="relative z-10 mx-auto max-w-7xl px-4 sm:px-6 lg:px-8">
                <div class="grid items-end gap-10 lg:grid-cols-12">
                    <div class="max-w-4xl lg:col-span-8">
                        <p class="inline-flex items-center gap-2 text-[11px] font-semibold uppercase tracking-[0.18em] text-[#811d5e] dark:text-[#e7a5d0]">
                            <span class="h-1.5 w-1.5 rounded-full bg-[#983275]"></span>
                            {{ __('app.landing.eyebrow') }}
                        </p>

                        <h1 class="mt-5 text-balance text-4xl font-bold leading-[1.12] tracking-tight text-[#0F172A] sm:text-5xl lg:text-[58px] dark:text-white">
                            {{ __('app.landing.headline') }}
                        </h1>

                        <p class="mt-5 max-w-xl text-base leading-relaxed text-slate-600 sm:text-lg dark:text-slate-300">
                            {{ __('app.landing.subheadline') }}
                        </p>

                        <div class="mt-8 flex flex-wrap items-center gap-3.5">
                            <a href="{{ $ctaUrl }}" class="sf-btn-glow rounded-full px-6 py-3 text-sm font-semibold">
                                {{ __('app.landing.cta_primary') }}
                            </a>
                            <a href="#how-it-works" class="sf-btn-quiet rounded-full px-6 py-3 text-sm font-semibold">
                                {{ __('app.landing.cta_secondary') }}
                            </a>
                        </div>

                        <p class="mt-4 text-xs text-slate-500 dark:text-slate-400">
                            {{ __('app.landing.reassurance') }}
                        </p>
                    </div>

                    <div class="lg:col-span-4 lg:flex lg:justify-end">
                        <a href="{{ $ctaUrl }}" class="sf-slogan-card block max-w-xs rounded-2xl p-5">
                            <div class="flex items-center justify-between gap-3">
                                <span class="rounded-full bg-[#983275]/12 px-2.5 py-0.5 text-[10px] font-bold uppercase tracking-wider text-[#811d5e] dark:bg-[#983275]/25 dark:text-[#f0c0df]">
                                    {{ __('app.common.stockflow') }}
                                </span>
                                <i data-lucide="arrow-up-right" class="sf-rtl-flip h-4 w-4 text-[#811d5e] dark:text-[#e7a5d0]"></i>
                            </div>
                            <p class="mt-3 text-lg font-bold tracking-tight text-[#0F172A] dark:text-white">
                                {{ __('app.landing.slogan') }}
                            </p>
                            <p class="mt-1 text-xs leading-relaxed text-slate-600 dark:text-slate-300">
                                {{ __('app.landing.slogan_sub') }}
                            </p>
                            <p class="mt-3 text-xs font-semibold text-[#811d5e] dark:text-[#f0b4db]">
                                {{ $isAuthenticated ? __('app.landing.slogan_link_auth') : __('app.landing.slogan_link_guest') }}
                            </p>
                        </a>
                    </div>
                </div>

                {{-- Dashboard Preview (kept LTR so product screenshot layout stays true) --}}
                <div class="sf-preview-frame mt-14 overflow-hidden sm:mt-16" dir="ltr">
                    <div class="grid min-h-[340px] grid-cols-1 lg:grid-cols-12">
                        <aside class="hidden border-r border-slate-200/80 bg-slate-50/80 p-4 lg:col-span-3 lg:flex lg:flex-col dark:border-white/8 dark:bg-[#08080c]">
                            <div class="px-2 pb-4">
                                <x-logo :size="26" text-class="text-sm font-semibold text-[#0F172A] dark:text-white" />
                            </div>
                            <nav class="space-y-1 text-xs font-medium">
                                <div class="flex items-center gap-2.5 rounded-lg bg-slate-900 px-3 py-2 text-white dark:bg-white dark:text-slate-950">
                                    <i data-lucide="layout-dashboard" class="h-3.5 w-3.5"></i> {{ __('app.nav.dashboard') }}
                                </div>
                                <div class="flex items-center gap-2.5 rounded-lg px-3 py-2 text-slate-500 dark:text-slate-400">
                                    <i data-lucide="package" class="h-3.5 w-3.5"></i> {{ __('app.nav.inventory') }}
                                </div>
                                <div class="flex items-center gap-2.5 rounded-lg px-3 py-2 text-slate-500 dark:text-slate-400">
                                    <i data-lucide="folder-tree" class="h-3.5 w-3.5"></i> {{ __('app.nav.categories') }}
                                </div>
                                <div class="flex items-center gap-2.5 rounded-lg px-3 py-2 text-slate-500 dark:text-slate-400">
                                    <i data-lucide="arrow-left-right" class="h-3.5 w-3.5"></i> {{ __('app.nav.stock_movements') }}
                                </div>
                                <div class="flex items-center gap-2.5 rounded-lg px-3 py-2 text-slate-500 dark:text-slate-400">
                                    <i data-lucide="bar-chart-3" class="h-3.5 w-3.5"></i> {{ __('app.nav.reports') }}
                                </div>
                                <div class="flex items-center gap-2.5 rounded-lg px-3 py-2 text-slate-500 dark:text-slate-400">
                                    <i data-lucide="settings" class="h-3.5 w-3.5"></i> {{ __('app.nav.settings') }}
                                </div>
                            </nav>
                        </aside>

                        <div class="p-5 sm:p-7 lg:col-span-9">
                            <div class="flex flex-wrap items-center justify-between gap-3 border-b border-slate-200/80 pb-4 dark:border-white/8">
                                <div>
                                    <p class="text-[11px] font-semibold uppercase tracking-wider text-slate-400 dark:text-slate-500">{{ __('app.landing.example_preview') }}</p>
                                    <p class="text-base font-bold text-[#0F172A] dark:text-white">{{ __('app.dashboard.heading') }}</p>
                                </div>
                                <div class="flex items-center gap-2">
                                    <span class="rounded-lg border border-slate-200 px-3 py-1.5 text-[11px] font-semibold text-slate-600 dark:border-white/10 dark:text-slate-300">
                                        {{ __('app.nav.stock_movements') }}
                                    </span>
                                    <span class="rounded-lg bg-slate-900 px-3 py-1.5 text-[11px] font-semibold text-white dark:bg-white dark:text-slate-950">
                                        + {{ __('app.dashboard.add_product') }}
                                    </span>
                                </div>
                            </div>

                            <div class="mt-5 grid grid-cols-2 gap-3 sm:grid-cols-4">
                                <div class="rounded-xl border border-slate-200/80 bg-slate-50/70 p-3.5 dark:border-white/8 dark:bg-white/[0.03]">
                                    <p class="text-[10px] font-semibold uppercase tracking-wider text-slate-500 dark:text-slate-400">{{ __('app.dashboard.total_products') }}</p>
                                    <p class="mt-1.5 text-xl font-bold tabular-nums text-[#0F172A] dark:text-white">48</p>
                                </div>
                                <div class="rounded-xl border border-slate-200/80 bg-slate-50/70 p-3.5 dark:border-white/8 dark:bg-white/[0.03]">
                                    <p class="text-[10px] font-semibold uppercase tracking-wider text-slate-500 dark:text-slate-400">{{ __('app.dashboard.total_stock_units') }}</p>
                                    <p class="mt-1.5 text-xl font-bold tabular-nums text-[#0F172A] dark:text-white">612</p>
                                </div>
                                <div class="rounded-xl border border-amber-500/25 bg-amber-500/10 p-3.5">
                                    <p class="text-[10px] font-semibold uppercase tracking-wider text-amber-700 dark:text-amber-400">{{ __('app.common.low_stock') }}</p>
                                    <p class="mt-1.5 text-xl font-bold tabular-nums text-amber-800 dark:text-amber-300">5</p>
                                </div>
                                <div class="rounded-xl border border-rose-500/25 bg-rose-500/10 p-3.5">
                                    <p class="text-[10px] font-semibold uppercase tracking-wider text-rose-700 dark:text-rose-400">{{ __('app.common.out_of_stock') }}</p>
                                    <p class="mt-1.5 text-xl font-bold tabular-nums text-rose-800 dark:text-rose-300">2</p>
                                </div>
                            </div>

                            <div class="mt-5 grid gap-4 md:grid-cols-12">
                                <div class="overflow-hidden rounded-xl border border-slate-200/80 bg-white md:col-span-7 dark:border-white/8 dark:bg-white/[0.02]">
                                    <div class="border-b border-slate-200/80 px-4 py-2.5 text-xs font-semibold text-[#0F172A] dark:border-white/8 dark:text-white">
                                        {{ __('app.nav.inventory') }}
                                    </div>
                                    <div class="divide-y divide-slate-200/60 text-xs dark:divide-white/6">
                                        <div class="flex items-center justify-between px-4 py-2.5">
                                            <div>
                                                <p class="font-medium text-[#0F172A] dark:text-white">Cotton Crew T-Shirt</p>
                                                <p class="text-[10px] text-slate-500 dark:text-slate-400">APP-104 · Clothing</p>
                                            </div>
                                            <div class="flex items-center gap-3">
                                                <span class="font-semibold tabular-nums text-slate-700 dark:text-slate-200">42</span>
                                                <span class="rounded-full bg-emerald-500/12 px-2 py-0.5 text-[10px] font-semibold text-emerald-700 dark:text-emerald-400">{{ __('app.common.in_stock') }}</span>
                                            </div>
                                        </div>
                                        <div class="flex items-center justify-between px-4 py-2.5">
                                            <div>
                                                <p class="font-medium text-[#0F172A] dark:text-white">USB-C Fast Charger</p>
                                                <p class="text-[10px] text-slate-500 dark:text-slate-400">ELC-208 · Electronics</p>
                                            </div>
                                            <div class="flex items-center gap-3">
                                                <span class="font-semibold tabular-nums text-amber-700 dark:text-amber-400">4</span>
                                                <span class="rounded-full bg-amber-500/12 px-2 py-0.5 text-[10px] font-semibold text-amber-700 dark:text-amber-400">{{ __('app.common.low_stock') }}</span>
                                            </div>
                                        </div>
                                        <div class="flex items-center justify-between px-4 py-2.5">
                                            <div>
                                                <p class="font-medium text-[#0F172A] dark:text-white">Ceramic Coffee Mug</p>
                                                <p class="text-[10px] text-slate-500 dark:text-slate-400">HME-015 · Home</p>
                                            </div>
                                            <div class="flex items-center gap-3">
                                                <span class="font-semibold tabular-nums text-rose-700 dark:text-rose-400">0</span>
                                                <span class="rounded-full bg-rose-500/12 px-2 py-0.5 text-[10px] font-semibold text-rose-700 dark:text-rose-400">{{ __('app.common.out_of_stock') }}</span>
                                            </div>
                                        </div>
                                    </div>
                                </div>

                                <div class="overflow-hidden rounded-xl border border-slate-200/80 bg-white md:col-span-5 dark:border-white/8 dark:bg-white/[0.02]">
                                    <div class="border-b border-slate-200/80 px-4 py-2.5 text-xs font-semibold text-[#0F172A] dark:border-white/8 dark:text-white">
                                        {{ __('app.dashboard.recent_movements') }}
                                    </div>
                                    <div class="divide-y divide-slate-200/60 text-xs dark:divide-white/6">
                                        <div class="flex items-center justify-between px-4 py-2.5">
                                            <span class="text-slate-700 dark:text-slate-300">Cotton Crew T-Shirt</span>
                                            <span class="font-semibold tabular-nums text-emerald-700 dark:text-emerald-400">+20 IN</span>
                                        </div>
                                        <div class="flex items-center justify-between px-4 py-2.5">
                                            <span class="text-slate-700 dark:text-slate-300">USB-C Fast Charger</span>
                                            <span class="font-semibold tabular-nums text-rose-700 dark:text-rose-400">−6 OUT</span>
                                        </div>
                                        <div class="flex items-center justify-between px-4 py-2.5">
                                            <span class="text-slate-700 dark:text-slate-300">Leather Wallet</span>
                                            <span class="font-semibold tabular-nums text-emerald-700 dark:text-emerald-400">+12 IN</span>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </section>

        {{-- SECTION 3 — THE PROBLEM --}}
        <section class="bg-[#FAFAFC] dark:bg-black">
            <div class="mx-auto max-w-7xl px-4 py-20 sm:px-6 lg:px-8 lg:py-24">
                <div class="sf-reveal max-w-2xl">
                    <p class="text-xs font-semibold uppercase tracking-[0.16em] text-[#811d5e] dark:text-[#e7a5d0]">{{ __('app.landing.problem_eyebrow') }}</p>
                    <h2 class="mt-3 text-3xl font-bold tracking-tight text-[#0F172A] sm:text-4xl dark:text-white">
                        {{ __('app.landing.problem_heading') }}
                    </h2>
                </div>

                <div class="mt-10 grid gap-5 md:grid-cols-3">
                    <article class="sf-land-card sf-reveal p-6">
                        <div class="flex h-11 w-11 items-center justify-center rounded-xl bg-[#983275]/12 text-[#811d5e] dark:bg-[#983275]/20 dark:text-[#f0b4db]">
                            <i data-lucide="search-x" class="h-5 w-5"></i>
                        </div>
                        <h3 class="mt-5 text-base font-semibold text-[#0F172A] dark:text-white">{{ __('app.landing.problem_1_title') }}</h3>
                        <p class="mt-2 text-sm leading-relaxed text-slate-600 dark:text-slate-400">{{ __('app.landing.problem_1_desc') }}</p>
                    </article>

                    <article class="sf-land-card sf-reveal p-6">
                        <div class="flex h-11 w-11 items-center justify-center rounded-xl bg-amber-500/12 text-amber-600 dark:bg-amber-500/15 dark:text-amber-400">
                            <i data-lucide="alert-triangle" class="h-5 w-5"></i>
                        </div>
                        <h3 class="mt-5 text-base font-semibold text-[#0F172A] dark:text-white">{{ __('app.landing.problem_2_title') }}</h3>
                        <p class="mt-2 text-sm leading-relaxed text-slate-600 dark:text-slate-400">{{ __('app.landing.problem_2_desc') }}</p>
                    </article>

                    <article class="sf-land-card sf-reveal p-6">
                        <div class="flex h-11 w-11 items-center justify-center rounded-xl bg-[#ff6f01]/12 text-[#c95500] dark:bg-[#ff6f01]/15 dark:text-[#ff9c4d]">
                            <i data-lucide="clipboard-list" class="h-5 w-5"></i>
                        </div>
                        <h3 class="mt-5 text-base font-semibold text-[#0F172A] dark:text-white">{{ __('app.landing.problem_3_title') }}</h3>
                        <p class="mt-2 text-sm leading-relaxed text-slate-600 dark:text-slate-400">{{ __('app.landing.problem_3_desc') }}</p>
                    </article>
                </div>
            </div>
        </section>

        {{-- SECTION 4 — FEATURES --}}
        <section id="features" class="bg-slate-50/70 dark:bg-[#050507]">
            <div class="mx-auto max-w-7xl px-4 py-20 sm:px-6 lg:px-8 lg:py-24">
                <div class="sf-reveal max-w-2xl">
                    <p class="text-xs font-semibold uppercase tracking-[0.16em] text-[#811d5e] dark:text-[#e7a5d0]">{{ __('app.landing.features_eyebrow') }}</p>
                    <h2 class="mt-3 text-3xl font-bold tracking-tight text-[#0F172A] sm:text-4xl dark:text-white">
                        {{ __('app.landing.features_heading') }}
                    </h2>
                </div>

                <div class="mt-10 grid gap-5 sm:grid-cols-2 lg:grid-cols-3">
                    @php
                        $features = [
                            ['icon' => 'package', 'title' => __('app.landing.feature_1_title'), 'desc' => __('app.landing.feature_1_desc')],
                            ['icon' => 'layout-dashboard', 'title' => __('app.landing.feature_2_title'), 'desc' => __('app.landing.feature_2_desc')],
                            ['icon' => 'arrow-left-right', 'title' => __('app.landing.feature_3_title'), 'desc' => __('app.landing.feature_3_desc')],
                            ['icon' => 'bell', 'title' => __('app.landing.feature_4_title'), 'desc' => __('app.landing.feature_4_desc')],
                            ['icon' => 'file-spreadsheet', 'title' => __('app.landing.feature_5_title'), 'desc' => __('app.landing.feature_5_desc')],
                            ['icon' => 'folder-tree', 'title' => __('app.landing.feature_6_title'), 'desc' => __('app.landing.feature_6_desc')],
                        ];
                    @endphp

                    @foreach ($features as $feature)
                        <article class="sf-land-card sf-reveal p-6">
                            <div class="flex h-10 w-10 items-center justify-center rounded-xl bg-slate-900/5 text-[#0F172A] dark:bg-white/8 dark:text-white">
                                <i data-lucide="{{ $feature['icon'] }}" class="h-5 w-5"></i>
                            </div>
                            <h3 class="mt-4 text-base font-semibold text-[#0F172A] dark:text-white">{{ $feature['title'] }}</h3>
                            <p class="mt-2 text-sm leading-relaxed text-slate-600 dark:text-slate-400">{{ $feature['desc'] }}</p>
                        </article>
                    @endforeach
                </div>
            </div>
        </section>

        {{-- SECTION 5 — PRODUCT SHOWCASE --}}
        <section class="bg-[#FAFAFC] dark:bg-black">
            <div class="mx-auto max-w-7xl px-4 py-20 sm:px-6 lg:px-8 lg:py-24">
                <div class="sf-reveal max-w-2xl">
                    <p class="text-xs font-semibold uppercase tracking-[0.16em] text-[#811d5e] dark:text-[#e7a5d0]">{{ __('app.landing.showcase_eyebrow') }}</p>
                    <h2 class="mt-3 text-3xl font-bold tracking-tight text-[#0F172A] sm:text-4xl dark:text-white">
                        {{ __('app.landing.showcase_heading') }}
                    </h2>
                </div>

                <div class="mt-14 space-y-20">
                    <div class="sf-reveal grid items-center gap-10 lg:grid-cols-12">
                        <div class="lg:col-span-5">
                            <span class="text-xs font-semibold uppercase tracking-wider text-slate-400 dark:text-slate-500">{{ __('app.landing.showcase_1_label') }}</span>
                            <h3 class="mt-2 text-2xl font-bold tracking-tight text-[#0F172A] dark:text-white">{{ __('app.landing.showcase_1_title') }}</h3>
                            <p class="mt-3 text-sm leading-relaxed text-slate-600 sm:text-base dark:text-slate-400">{{ __('app.landing.showcase_1_desc') }}</p>
                        </div>
                        <div class="sf-preview-frame overflow-hidden p-5 lg:col-span-7" dir="ltr">
                            <div class="flex items-center justify-between gap-2 pb-4">
                                <div class="flex-1 rounded-lg border border-slate-200 px-3 py-1.5 text-xs text-slate-400 dark:border-white/10 dark:text-slate-500">{{ __('app.products.search_placeholder') }}</div>
                                <div class="rounded-lg border border-slate-200 px-3 py-1.5 text-xs text-slate-600 dark:border-white/10 dark:text-slate-300">{{ __('app.products.all_categories') }}</div>
                                <div class="rounded-lg border border-slate-200 px-3 py-1.5 text-xs text-slate-600 dark:border-white/10 dark:text-slate-300">{{ __('app.common.status') }}</div>
                            </div>
                            <div class="divide-y divide-slate-200/70 rounded-xl border border-slate-200/80 text-xs dark:divide-white/8 dark:border-white/8">
                                <div class="grid grid-cols-12 px-4 py-2.5 text-[10px] font-semibold uppercase tracking-wider text-slate-400 dark:text-slate-500">
                                    <span class="col-span-5">{{ __('app.common.product') }}</span>
                                    <span class="col-span-3">{{ __('app.common.category') }}</span>
                                    <span class="col-span-2 text-right">{{ __('app.common.quantity') }}</span>
                                    <span class="col-span-2 text-right">{{ __('app.common.status') }}</span>
                                </div>
                                <div class="grid grid-cols-12 items-center px-4 py-3">
                                    <span class="col-span-5 font-medium text-[#0F172A] dark:text-white">Running Sneakers</span>
                                    <span class="col-span-3 text-slate-500 dark:text-slate-400">Footwear</span>
                                    <span class="col-span-2 text-right font-semibold tabular-nums text-[#0F172A] dark:text-white">18</span>
                                    <span class="col-span-2 text-right text-emerald-600 dark:text-emerald-400">{{ __('app.common.in_stock') }}</span>
                                </div>
                                <div class="grid grid-cols-12 items-center px-4 py-3">
                                    <span class="col-span-5 font-medium text-[#0F172A] dark:text-white">Canvas Tote Bag</span>
                                    <span class="col-span-3 text-slate-500 dark:text-slate-400">Accessories</span>
                                    <span class="col-span-2 text-right font-semibold tabular-nums text-amber-600 dark:text-amber-400">3</span>
                                    <span class="col-span-2 text-right text-amber-600 dark:text-amber-400">{{ __('app.common.low_stock') }}</span>
                                </div>
                                <div class="grid grid-cols-12 items-center px-4 py-3">
                                    <span class="col-span-5 font-medium text-[#0F172A] dark:text-white">Wireless Mouse</span>
                                    <span class="col-span-3 text-slate-500 dark:text-slate-400">Electronics</span>
                                    <span class="col-span-2 text-right font-semibold tabular-nums text-[#0F172A] dark:text-white">26</span>
                                    <span class="col-span-2 text-right text-emerald-600 dark:text-emerald-400">{{ __('app.common.in_stock') }}</span>
                                </div>
                            </div>
                        </div>
                    </div>

                    <div class="sf-reveal grid items-center gap-10 lg:grid-cols-12">
                        <div class="sf-preview-frame order-2 overflow-hidden p-5 lg:order-1 lg:col-span-7" dir="ltr">
                            <div class="flex items-center justify-between pb-4">
                                <p class="text-sm font-semibold text-[#0F172A] dark:text-white">{{ __('app.dashboard.low_stock_alerts') }}</p>
                                <span class="rounded-full bg-amber-500/15 px-2.5 py-0.5 text-[10px] font-bold text-amber-700 dark:text-amber-400">{{ __('app.common.low_stock') }}</span>
                            </div>
                            <div class="space-y-2.5 text-xs">
                                <div class="flex items-center justify-between rounded-xl border border-rose-500/20 bg-rose-500/8 px-4 py-3">
                                    <div>
                                        <p class="font-semibold text-[#0F172A] dark:text-white">Ceramic Coffee Mug</p>
                                        <p class="text-[11px] text-slate-500 dark:text-slate-400">SKU HME-015 · Min: 5</p>
                                    </div>
                                    <span class="font-bold tabular-nums text-rose-600 dark:text-rose-400">0 / 5</span>
                                </div>
                                <div class="flex items-center justify-between rounded-xl border border-amber-500/20 bg-amber-500/8 px-4 py-3">
                                    <div>
                                        <p class="font-semibold text-[#0F172A] dark:text-white">USB-C Fast Charger</p>
                                        <p class="text-[11px] text-slate-500 dark:text-slate-400">SKU ELC-208 · Min: 10</p>
                                    </div>
                                    <span class="font-bold tabular-nums text-amber-700 dark:text-amber-400">4 / 10</span>
                                </div>
                                <div class="flex items-center justify-between rounded-xl border border-amber-500/20 bg-amber-500/8 px-4 py-3">
                                    <div>
                                        <p class="font-semibold text-[#0F172A] dark:text-white">Canvas Tote Bag</p>
                                        <p class="text-[11px] text-slate-500 dark:text-slate-400">SKU ACC-041 · Min: 6</p>
                                    </div>
                                    <span class="font-bold tabular-nums text-amber-700 dark:text-amber-400">3 / 6</span>
                                </div>
                            </div>
                        </div>
                        <div class="order-1 lg:order-2 lg:col-span-5">
                            <span class="text-xs font-semibold uppercase tracking-wider text-slate-400 dark:text-slate-500">{{ __('app.landing.showcase_2_label') }}</span>
                            <h3 class="mt-2 text-2xl font-bold tracking-tight text-[#0F172A] dark:text-white">{{ __('app.landing.showcase_2_title') }}</h3>
                            <p class="mt-3 text-sm leading-relaxed text-slate-600 sm:text-base dark:text-slate-400">{{ __('app.landing.showcase_2_desc') }}</p>
                        </div>
                    </div>

                    <div class="sf-reveal grid items-center gap-10 lg:grid-cols-12">
                        <div class="lg:col-span-5">
                            <span class="text-xs font-semibold uppercase tracking-wider text-slate-400 dark:text-slate-500">{{ __('app.landing.showcase_3_label') }}</span>
                            <h3 class="mt-2 text-2xl font-bold tracking-tight text-[#0F172A] dark:text-white">{{ __('app.landing.showcase_3_title') }}</h3>
                            <p class="mt-3 text-sm leading-relaxed text-slate-600 sm:text-base dark:text-slate-400">{{ __('app.landing.showcase_3_desc') }}</p>
                        </div>
                        <div class="sf-preview-frame overflow-hidden p-5 lg:col-span-7" dir="ltr">
                            <div class="flex items-center justify-between pb-4">
                                <p class="text-sm font-semibold text-[#0F172A] dark:text-white">{{ __('app.nav.stock_movements') }}</p>
                                <div class="flex gap-1.5 text-[10px] font-semibold">
                                    <span class="rounded-full bg-emerald-500/12 px-2.5 py-0.5 text-emerald-700 dark:text-emerald-400">{{ __('app.common.in_entry') }}</span>
                                    <span class="rounded-full bg-rose-500/12 px-2.5 py-0.5 text-rose-700 dark:text-rose-400">{{ __('app.common.out_exit') }}</span>
                                </div>
                            </div>
                            <div class="divide-y divide-slate-200/70 rounded-xl border border-slate-200/80 text-xs dark:divide-white/8 dark:border-white/8">
                                <div class="flex items-center justify-between px-4 py-3">
                                    <div>
                                        <p class="font-medium text-[#0F172A] dark:text-white">Cotton Crew T-Shirt</p>
                                        <p class="text-[11px] text-slate-500 dark:text-slate-400">22 → 42</p>
                                    </div>
                                    <span class="rounded-full bg-emerald-500/12 px-2.5 py-0.5 font-semibold tabular-nums text-emerald-700 dark:text-emerald-400">+20 IN</span>
                                </div>
                                <div class="flex items-center justify-between px-4 py-3">
                                    <div>
                                        <p class="font-medium text-[#0F172A] dark:text-white">USB-C Fast Charger</p>
                                        <p class="text-[11px] text-slate-500 dark:text-slate-400">10 → 4</p>
                                    </div>
                                    <span class="rounded-full bg-rose-500/12 px-2.5 py-0.5 font-semibold tabular-nums text-rose-700 dark:text-rose-400">−6 OUT</span>
                                </div>
                                <div class="flex items-center justify-between px-4 py-3">
                                    <div>
                                        <p class="font-medium text-[#0F172A] dark:text-white">Wireless Mouse</p>
                                        <p class="text-[11px] text-slate-500 dark:text-slate-400">14 → 26</p>
                                    </div>
                                    <span class="rounded-full bg-emerald-500/12 px-2.5 py-0.5 font-semibold tabular-nums text-emerald-700 dark:text-emerald-400">+12 IN</span>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </section>

        {{-- SECTION 6 — HOW IT WORKS --}}
        <section id="how-it-works" class="bg-slate-50/70 dark:bg-[#050507]">
            <div class="mx-auto max-w-7xl px-4 py-20 sm:px-6 lg:px-8 lg:py-24">
                <div class="sf-reveal max-w-2xl">
                    <p class="text-xs font-semibold uppercase tracking-[0.16em] text-[#811d5e] dark:text-[#e7a5d0]">{{ __('app.landing.how_eyebrow') }}</p>
                    <h2 class="mt-3 text-3xl font-bold tracking-tight text-[#0F172A] sm:text-4xl dark:text-white">{{ __('app.landing.how_heading') }}</h2>
                </div>

                <div class="mt-12 grid gap-6 md:grid-cols-3">
                    <div class="sf-land-card sf-reveal p-6">
                        <span class="inline-flex h-9 w-9 items-center justify-center rounded-full bg-gradient-to-br from-[#983275] to-[#811d5e] text-sm font-bold text-white">1</span>
                        <h3 class="mt-5 text-base font-semibold text-[#0F172A] dark:text-white">{{ __('app.landing.how_1_title') }}</h3>
                        <p class="mt-2 text-sm leading-relaxed text-slate-600 dark:text-slate-400">{{ __('app.landing.how_1_desc') }}</p>
                    </div>

                    <div class="sf-land-card sf-reveal p-6">
                        <span class="inline-flex h-9 w-9 items-center justify-center rounded-full bg-gradient-to-br from-[#983275] to-[#811d5e] text-sm font-bold text-white">2</span>
                        <h3 class="mt-5 text-base font-semibold text-[#0F172A] dark:text-white">{{ __('app.landing.how_2_title') }}</h3>
                        <p class="mt-2 text-sm leading-relaxed text-slate-600 dark:text-slate-400">{{ __('app.landing.how_2_desc') }}</p>
                    </div>

                    <div class="sf-land-card sf-reveal p-6">
                        <span class="inline-flex h-9 w-9 items-center justify-center rounded-full bg-gradient-to-br from-[#983275] to-[#811d5e] text-sm font-bold text-white">3</span>
                        <h3 class="mt-5 text-base font-semibold text-[#0F172A] dark:text-white">{{ __('app.landing.how_3_title') }}</h3>
                        <p class="mt-2 text-sm leading-relaxed text-slate-600 dark:text-slate-400">{{ __('app.landing.how_3_desc') }}</p>
                    </div>
                </div>
            </div>
        </section>

        {{-- SECTION 7 — WHO IS IT FOR? --}}
        <section class="bg-[#FAFAFC] dark:bg-black">
            <div class="mx-auto max-w-7xl px-4 py-20 sm:px-6 lg:px-8 lg:py-24">
                <div class="sf-reveal max-w-2xl">
                    <p class="text-xs font-semibold uppercase tracking-[0.16em] text-[#811d5e] dark:text-[#e7a5d0]">{{ __('app.landing.who_eyebrow') }}</p>
                    <h2 class="mt-3 text-3xl font-bold tracking-tight text-[#0F172A] sm:text-4xl dark:text-white">{{ __('app.landing.who_heading') }}</h2>
                </div>

                <div class="mt-10 grid gap-4 sm:grid-cols-2 lg:grid-cols-5">
                    @php
                        $audiences = [
                            ['icon' => 'store', 'title' => __('app.landing.who_1_title'), 'desc' => __('app.landing.who_1_desc')],
                            ['icon' => 'shirt', 'title' => __('app.landing.who_2_title'), 'desc' => __('app.landing.who_2_desc')],
                            ['icon' => 'cpu', 'title' => __('app.landing.who_3_title'), 'desc' => __('app.landing.who_3_desc')],
                            ['icon' => 'shopping-bag', 'title' => __('app.landing.who_4_title'), 'desc' => __('app.landing.who_4_desc')],
                            ['icon' => 'trending-up', 'title' => __('app.landing.who_5_title'), 'desc' => __('app.landing.who_5_desc')],
                        ];
                    @endphp

                    @foreach ($audiences as $audience)
                        <div class="sf-land-card sf-reveal p-5">
                            <i data-lucide="{{ $audience['icon'] }}" class="h-5 w-5 text-[#811d5e] dark:text-[#e7a5d0]"></i>
                            <h3 class="mt-4 text-sm font-semibold text-[#0F172A] dark:text-white">{{ $audience['title'] }}</h3>
                            <p class="mt-1.5 text-xs leading-relaxed text-slate-600 dark:text-slate-400">{{ $audience['desc'] }}</p>
                        </div>
                    @endforeach
                </div>
            </div>
        </section>

        {{-- SECTION 8 — PRICING --}}
        <section id="pricing" class="bg-slate-50/70 dark:bg-[#050507]">
            <div class="mx-auto max-w-7xl px-4 py-20 sm:px-6 lg:px-8 lg:py-24">
                <div class="sf-reveal max-w-2xl">
                    <p class="text-xs font-semibold uppercase tracking-[0.16em] text-[#811d5e] dark:text-[#e7a5d0]">{{ __('app.landing.pricing_eyebrow') }}</p>
                    <h2 class="mt-3 text-3xl font-bold tracking-tight text-[#0F172A] sm:text-4xl dark:text-white">{{ __('app.landing.pricing_heading') }}</h2>
                </div>

                <div class="mt-10 grid gap-6 lg:grid-cols-2">
                    <div class="sf-land-card sf-reveal flex flex-col justify-between p-7">
                        <div>
                            <div class="flex items-center justify-between gap-3">
                                <h3 class="text-xl font-bold text-[#0F172A] dark:text-white">{{ __('app.common.free') }}</h3>
                                <span class="rounded-full bg-emerald-500/12 px-3 py-1 text-[11px] font-bold uppercase tracking-wider text-emerald-700 dark:text-emerald-400">{{ __('app.landing.pricing_free_badge') }}</span>
                            </div>
                            <p class="mt-3 text-sm text-slate-600 dark:text-slate-400">{{ __('app.landing.pricing_free_desc') }}</p>
                            <ul class="mt-6 space-y-3 text-sm text-slate-700 dark:text-slate-300">
                                @foreach (__('app.landing.pricing_free_features') as $item)
                                    <li class="flex items-center gap-2.5">
                                        <i data-lucide="check-circle-2" class="h-4 w-4 shrink-0 text-emerald-500"></i>
                                        <span>{{ $item }}</span>
                                    </li>
                                @endforeach
                            </ul>
                        </div>
                        <div class="mt-8">
                            <a href="{{ $ctaUrl }}" class="sf-btn-glow inline-flex w-full items-center justify-center rounded-full px-6 py-3 text-sm font-semibold">
                                {{ __('app.landing.pricing_free_cta') }}
                            </a>
                        </div>
                    </div>

                    <div class="sf-land-card sf-reveal flex flex-col justify-between p-7">
                        <div>
                            <div class="flex items-center justify-between gap-3">
                                <h3 class="text-xl font-bold text-[#0F172A] dark:text-white">PRO</h3>
                                <span class="rounded-full bg-amber-500/15 px-3 py-1 text-[11px] font-bold uppercase tracking-wider text-amber-700 dark:text-amber-300">{{ __('app.common.coming_soon') }}</span>
                            </div>
                            <p class="mt-3 text-sm text-slate-600 dark:text-slate-400">{{ __('app.landing.pricing_pro_desc') }}</p>
                            <ul class="mt-6 space-y-3 text-sm text-slate-600 dark:text-slate-400">
                                @foreach (__('app.landing.pricing_pro_features') as $item)
                                    <li class="flex items-center gap-2.5">
                                        <i data-lucide="sparkles" class="h-4 w-4 shrink-0 text-[#811d5e] dark:text-[#e7a5d0]"></i>
                                        <span>{{ $item }}</span>
                                    </li>
                                @endforeach
                            </ul>
                        </div>
                        <div class="mt-8">
                            <button type="button" disabled class="sf-btn-quiet inline-flex w-full cursor-not-allowed items-center justify-center rounded-full px-6 py-3 text-sm font-semibold opacity-60">
                                {{ __('app.common.coming_soon') }}
                            </button>
                        </div>
                    </div>
                </div>
            </div>
        </section>

        {{-- SECTION 9 — FAQ --}}
        <section id="faq" class="bg-[#FAFAFC] dark:bg-black">
            <div class="mx-auto max-w-4xl px-4 py-20 sm:px-6 lg:px-8 lg:py-24">
                <div class="sf-reveal text-center">
                    <p class="text-xs font-semibold uppercase tracking-[0.16em] text-[#811d5e] dark:text-[#e7a5d0]">{{ __('app.landing.faq_eyebrow') }}</p>
                    <h2 class="mt-3 text-3xl font-bold tracking-tight text-[#0F172A] sm:text-4xl dark:text-white">{{ __('app.landing.faq_heading') }}</h2>
                </div>

                <div class="mt-10 space-y-3">
                    @foreach (__('app.landing.faqs') as $faq)
                        <div class="sf-faq-item sf-land-card sf-reveal" data-open="false">
                            <button type="button" data-faq-toggle aria-expanded="false" class="flex w-full items-center justify-between gap-4 px-6 py-4 text-start cursor-pointer">
                                <span class="text-sm font-semibold text-[#0F172A] dark:text-white">{{ $faq['q'] }}</span>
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
            </div>
        </section>

        {{-- SECTION 10 — FINAL CTA --}}
        <section class="relative overflow-hidden bg-slate-50/70 py-24 sm:py-28 dark:bg-[#050507]">
            <div class="relative z-10 mx-auto max-w-3xl px-4 text-center sm:px-6 lg:px-8">
                <h2 class="text-balance text-3xl font-bold tracking-tight text-[#0F172A] sm:text-5xl dark:text-white">{{ __('app.landing.cta_heading') }}</h2>
                <p class="mx-auto mt-5 max-w-xl text-base text-slate-600 dark:text-slate-300">{{ __('app.landing.cta_desc') }}</p>
                <div class="mt-8">
                    <a href="{{ $ctaUrl }}" class="sf-btn-glow inline-flex items-center justify-center rounded-full px-8 py-3.5 text-sm font-semibold">
                        {{ __('app.landing.cta_button') }}
                    </a>
                </div>
                <p class="mt-4 text-xs text-slate-500 dark:text-slate-400">{{ __('app.landing.cta_reassurance') }}</p>
            </div>
        </section>
    </main>

    {{-- SECTION 11 — FOOTER --}}
    <footer class="border-t border-slate-200/80 bg-[#FAFAFC] dark:border-white/8 dark:bg-black">
        <div class="mx-auto flex max-w-7xl flex-col gap-8 px-4 py-12 sm:px-6 md:flex-row md:items-center md:justify-between lg:px-8">
            <div class="max-w-xs">
                <a href="{{ route('landing') }}" class="inline-flex items-center transition hover:opacity-90">
                    <x-logo :size="28" text-class="text-sm font-semibold text-[#0F172A] dark:text-white" />
                </a>
                <p class="mt-2.5 text-xs leading-relaxed text-slate-500 dark:text-slate-400">{{ __('app.landing.footer_desc') }}</p>
            </div>

            <div class="flex flex-wrap items-center gap-6 text-xs font-medium text-slate-600 dark:text-slate-400">
                <a href="#features" class="transition hover:text-[#0F172A] dark:hover:text-white">{{ __('app.landing.footer_features') }}</a>
                <a href="#pricing" class="transition hover:text-[#0F172A] dark:hover:text-white">{{ __('app.landing.footer_pricing') }}</a>
                <a href="{{ route('login') }}" class="transition hover:text-[#0F172A] dark:hover:text-white">{{ __('app.landing.footer_login') }}</a>
                <a href="{{ route('register') }}" class="transition hover:text-[#0F172A] dark:hover:text-white">{{ __('app.landing.footer_register') }}</a>
            </div>
        </div>

        <div class="border-t border-slate-200/70 py-5 text-center text-xs text-slate-500 dark:border-white/6">
            {{ __('app.common.copyright', ['year' => date('Y')]) }}
        </div>
    </footer>
</body>
</html>
