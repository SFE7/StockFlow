<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}" dir="{{ in_array(app()->getLocale(), ['ar', 'ar_TN'], true) ? 'rtl' : 'ltr' }}">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>@yield('title', __('app.common.stockflow'))</title>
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
    <div class="relative grid min-h-screen lg:grid-cols-2">
        {{-- Mobile-only faint beam background behind form --}}
        <div class="pointer-events-none absolute inset-0 z-0 overflow-hidden lg:hidden" aria-hidden="true">
            <div class="sf-hero-bg-img h-full w-full opacity-25"></div>
        </div>

        {{-- Form Column (~480px wide) --}}
        <main class="relative z-10 flex min-h-screen flex-col justify-center px-6 py-10 sm:px-10 lg:px-14">
            <div class="mx-auto w-full max-w-[480px]">
                <div class="flex items-center justify-between gap-3">
                    <a href="{{ route('landing') }}" class="inline-flex items-center transition hover:opacity-90">
                        <x-logo :size="36" text-class="text-lg font-semibold tracking-tight text-[#0F172A] dark:text-white" />
                    </a>

                    <div class="flex items-center gap-2">
                        <x-lang-switcher variant="landing" />
                        <button
                            type="button"
                            data-theme-toggle-btn
                            onclick="window.toggleStockFlowTheme()"
                            aria-label="{{ __('app.theme.to_light') }}"
                            title="{{ __('app.theme.to_light') }}"
                            class="sf-nav-pill flex h-9 w-9 items-center justify-center rounded-full cursor-pointer"
                        >
                            <i data-lucide="moon" class="h-4 w-4 dark:hidden"></i>
                            <i data-lucide="sun" class="hidden h-4 w-4 dark:block"></i>
                        </button>
                    </div>
                </div>

                @if (session('success'))
                    <div class="mt-6 flex items-center gap-2.5 rounded-2xl border border-emerald-500/25 bg-emerald-500/10 px-4 py-3 text-sm text-emerald-700 dark:text-emerald-300" role="status">
                        <i data-lucide="check-circle-2" class="h-4 w-4 shrink-0 text-emerald-600 dark:text-emerald-400"></i>
                        <span>{{ session('success') }}</span>
                    </div>
                @endif

                @yield('content')
            </div>
        </main>

        {{-- Right / End Column (Desktop): Active Theme Background + Slogan + Preview --}}
        <aside class="relative hidden overflow-hidden border-s border-slate-200/80 bg-[#FAFAFC] lg:flex lg:flex-col lg:justify-between lg:p-12 dark:border-white/8 dark:bg-black">
            <div class="pointer-events-none absolute inset-0 z-0" aria-hidden="true">
                <div class="sf-hero-bg-img h-full w-full"></div>
                <div class="sf-hero-bg-fade absolute inset-0"></div>
            </div>

            <div class="relative z-10 mt-10 max-w-md">
                <p class="inline-flex items-center gap-2 rounded-full border border-[#983275]/30 bg-[#983275]/10 px-3 py-1 text-[11px] font-semibold uppercase tracking-wider text-[#811d5e] dark:border-[#983275]/40 dark:bg-[#983275]/15 dark:text-[#f0c0df]">
                    {{ __('app.auth.panel_badge') }}
                </p>
                <h2 class="mt-5 text-4xl font-bold leading-tight tracking-tight text-[#0F172A] dark:text-white">
                    {{ __('app.auth.panel_slogan') }}
                </h2>
                <p class="mt-3 text-sm leading-relaxed text-slate-600 dark:text-slate-300">
                    {{ __('app.auth.panel_sub') }}
                </p>
            </div>

            <div class="sf-preview-frame relative z-10 mt-10 overflow-hidden p-5" dir="ltr">
                <div class="flex items-center justify-between border-b border-slate-200/80 pb-3 dark:border-white/8">
                    <div>
                        <p class="text-[10px] font-semibold uppercase tracking-wider text-slate-400 dark:text-slate-500">{{ __('app.dashboard.eyebrow') }}</p>
                        <p class="text-sm font-bold text-[#0F172A] dark:text-white">{{ __('app.dashboard.heading') }}</p>
                    </div>
                    <span class="rounded-full bg-emerald-500/12 px-2.5 py-0.5 text-[10px] font-semibold text-emerald-700 dark:bg-emerald-500/15 dark:text-emerald-400">{{ __('app.landing.live_view') }}</span>
                </div>

                <div class="mt-4 grid grid-cols-3 gap-2.5">
                    <div class="rounded-xl border border-slate-200/80 bg-slate-50/70 p-3 dark:border-white/8 dark:bg-white/[0.03]">
                        <p class="text-[10px] text-slate-500 dark:text-slate-400">{{ __('app.common.products') }}</p>
                        <p class="mt-1 text-lg font-bold tabular-nums text-[#0F172A] dark:text-white">48</p>
                    </div>
                    <div class="rounded-xl border border-slate-200/80 bg-slate-50/70 p-3 dark:border-white/8 dark:bg-white/[0.03]">
                        <p class="text-[10px] text-slate-500 dark:text-slate-400">{{ __('app.reports.total_units') }}</p>
                        <p class="mt-1 text-lg font-bold tabular-nums text-[#0F172A] dark:text-white">612</p>
                    </div>
                    <div class="rounded-xl border border-amber-500/25 bg-amber-500/10 p-3">
                        <p class="text-[10px] text-amber-700 dark:text-amber-400">{{ __('app.common.low_stock') }}</p>
                        <p class="mt-1 text-lg font-bold tabular-nums text-amber-800 dark:text-amber-300">5</p>
                    </div>
                </div>

                <div class="mt-4 divide-y divide-slate-200/60 rounded-xl border border-slate-200/80 bg-white text-xs dark:divide-white/6 dark:border-white/8 dark:bg-white/[0.02]">
                    <div class="flex items-center justify-between px-3.5 py-2.5">
                        <span class="font-medium text-[#0F172A] dark:text-white">Cotton Crew T-Shirt</span>
                        <span class="font-semibold tabular-nums text-emerald-700 dark:text-emerald-400">+20 IN</span>
                    </div>
                    <div class="flex items-center justify-between px-3.5 py-2.5">
                        <span class="font-medium text-[#0F172A] dark:text-white">USB-C Fast Charger</span>
                        <span class="font-semibold tabular-nums text-amber-700 dark:text-amber-400">4</span>
                    </div>
                    <div class="flex items-center justify-between px-3.5 py-2.5">
                        <span class="font-medium text-[#0F172A] dark:text-white">Wireless Mouse</span>
                        <span class="font-semibold tabular-nums text-rose-700 dark:text-rose-400">−6 OUT</span>
                    </div>
                </div>
            </div>
        </aside>
    </div>
</body>
</html>
