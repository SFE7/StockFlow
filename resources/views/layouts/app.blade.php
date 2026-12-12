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
            'noMatches' => __('app.common.no_matches'),
            'viewAllMatching' => __('app.common.view_all_matching'),
            'inStock' => __('app.common.in_stock'),
            'lowStock' => __('app.common.low_stock'),
            'outOfStock' => __('app.common.out_of_stock'),
            'confirmTitle' => __('app.common.confirm_action'),
            'confirmDefault' => __('app.common.confirm_default'),
            'chartIn' => __('app.dashboard.chart_in'),
            'chartOut' => __('app.dashboard.chart_out'),
        ];
    @endphp
    <script>
        window.StockFlowI18n = @json($sfI18n);
        (function () {
            try {
                var theme = localStorage.getItem('stockflow_theme') || 'light';
                if (theme === 'dark') {
                    document.documentElement.classList.add('dark');
                }
                if (localStorage.getItem('stockflow_sidebar_collapsed') === 'true') {
                    document.documentElement.classList.add('sf-sidebar-collapsed');
                }
            } catch (e) {}
        })();
    </script>
    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>
<body class="min-h-screen antialiased">
    {{-- Light Theme Subtle Wash --}}
    <div class="sf-light-wash" aria-hidden="true"></div>

    {{-- Dark Theme Ambient Gradient Orbs (#983275, #811d5e, #fd2f24, #ff6f01, #fed800) --}}
    <div class="sf-ambient-bg" aria-hidden="true">
        <div class="sf-orb sf-orb-1"></div>
        <div class="sf-orb sf-orb-2"></div>
        <div class="sf-orb sf-orb-3"></div>
        <div class="sf-orb sf-orb-4"></div>
        <div class="sf-orb sf-orb-5"></div>
    </div>

    <div class="relative z-10 min-h-screen">
        <x-sidebar />

        <div id="sf-main-shell" class="min-h-screen transition-all duration-200 lg:ps-68">
            <div class="sf-topbar-fade" aria-hidden="true"></div>
            <x-topbar
                :title="$__env->yieldContent('page_title', __('app.nav.dashboard'))"
                :breadcrumbs="$breadcrumbs ?? []"
                :notifications="$navNotifications ?? collect()"
                :unread-count="$unreadNotificationsCount ?? 0"
            />

            <main class="mx-auto max-w-7xl px-4 py-6 sm:px-6 lg:px-8">
                <x-toast />
                @yield('content')
            </main>
        </div>
    </div>

    <x-confirm-modal />
</body>
</html>
