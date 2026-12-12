@php
    $navItems = [
        [
            'label' => __('app.nav.dashboard'),
            'route' => 'dashboard',
            'active' => request()->routeIs('dashboard'),
            'icon' => 'layout-dashboard',
        ],
        [
            'label' => __('app.nav.inventory'),
            'route' => 'products.index',
            'active' => request()->routeIs('products.*'),
            'icon' => 'package',
            'tour' => 'inventory',
        ],
        [
            'label' => __('app.nav.categories'),
            'route' => 'categories.index',
            'active' => request()->routeIs('categories.*'),
            'icon' => 'folder-tree',
            'tour' => 'categories',
        ],
        [
            'label' => __('app.nav.stock_movements'),
            'route' => 'movements.index',
            'active' => request()->routeIs('movements.*'),
            'icon' => 'arrow-left-right',
            'tour' => 'stock-movements',
        ],
        [
            'label' => __('app.nav.reports'),
            'route' => 'reports.index',
            'active' => request()->routeIs('reports.*'),
            'icon' => 'bar-chart-3',
            'tour' => 'reports',
        ],
        [
            'label' => __('app.nav.settings'),
            'route' => 'settings.index',
            'active' => request()->routeIs('settings.*') || request()->routeIs('subscription.*'),
            'icon' => 'settings',
        ],
    ];
@endphp

<div id="sf-sidebar-backdrop" class="fixed inset-0 z-40 hidden bg-slate-950/45 backdrop-blur-xs lg:hidden"></div>

<aside
    id="sf-sidebar"
    class="sf-glass fixed inset-y-0 start-0 z-40 flex w-68 -translate-x-full flex-col border-y-0 border-s-0 transition-all duration-200 rtl:translate-x-full lg:translate-x-0 lg:rtl:translate-x-0"
>
    {{-- Brand --}}
    <div id="sf-sidebar-header" class="flex h-16 items-center justify-between gap-3 border-b border-slate-200/70 px-4 dark:border-white/10">
        <a href="{{ route('dashboard') }}" class="sf-sidebar-brand flex items-center overflow-hidden">
            <x-logo :size="36" :show-text="true" text-class="sf-sidebar-label truncate text-base font-semibold tracking-tight text-slate-900 dark:text-white" />
        </a>

        <button
            id="sf-sidebar-collapse-btn"
            type="button"
            class="hidden h-9 w-9 shrink-0 items-center justify-center rounded-xl text-slate-500 transition hover:bg-slate-900/5 hover:text-slate-900 lg:flex dark:text-slate-400 dark:hover:bg-white/10 dark:hover:text-white cursor-pointer"
            aria-label="{{ __('app.nav.toggle_sidebar') }}"
            title="{{ __('app.nav.toggle_sidebar') }}"
        >
            <i data-lucide="panel-left-close" class="sf-icon-collapse sf-rtl-flip h-4.5 w-4.5"></i>
            <i data-lucide="panel-left-open" class="sf-icon-expand sf-rtl-flip hidden h-4.5 w-4.5"></i>
        </button>

        <button
            id="sf-sidebar-close-btn"
            type="button"
            class="flex h-8 w-8 items-center justify-center rounded-lg text-slate-500 hover:bg-slate-900/5 lg:hidden dark:text-slate-400 dark:hover:bg-white/10"
            aria-label="{{ __('app.nav.close_nav') }}"
        >
            <i data-lucide="x" class="h-4 w-4"></i>
        </button>
    </div>

    {{-- Navigation --}}
    <nav class="flex-1 space-y-1 overflow-y-auto px-3 py-4" aria-label="{{ __('app.nav.workspace') }}">
        <p class="sf-sidebar-section-title px-3 pb-1.5 text-[11px] font-semibold uppercase tracking-wider text-slate-400 dark:text-slate-500">
            {{ __('app.nav.workspace') }}
        </p>

        @foreach ($navItems as $item)
            <a
                href="{{ route($item['route']) }}"
                @if (!empty($item['tour'])) data-tour="{{ $item['tour'] }}" @endif
                class="sf-sidebar-link group relative flex items-center gap-3 rounded-xl px-3 py-2.5 text-sm font-medium transition {{ $item['active']
                    ? 'bg-slate-900 text-white shadow-sm dark:bg-white dark:text-slate-950'
                    : 'text-slate-600 hover:bg-slate-900/5 hover:text-slate-900 dark:text-slate-300 dark:hover:bg-white/8 dark:hover:text-white' }}"
            >
                <i data-lucide="{{ $item['icon'] }}" class="h-4.5 w-4.5 shrink-0"></i>
                <span class="sf-sidebar-label truncate">{{ $item['label'] }}</span>

                <span class="sf-sidebar-tooltip pointer-events-none absolute start-full top-1/2 z-50 ms-3 hidden -translate-y-1/2 whitespace-nowrap rounded-lg bg-slate-900 px-2.5 py-1 text-xs font-medium text-white opacity-0 shadow-lg transition group-hover:opacity-100 dark:bg-white dark:text-slate-950">
                    {{ $item['label'] }}
                </span>
            </a>
        @endforeach
    </nav>

    {{-- Subscription card --}}
    <div class="sf-sidebar-plan-card p-3">
        <a href="{{ route('subscription.index') }}" class="sf-card sf-card-hover block p-3.5">
            <div class="flex items-center justify-between gap-2">
                <span class="text-[11px] font-bold uppercase tracking-wider text-slate-500 dark:text-slate-400">{{ __('app.nav.current_plan') }}</span>
                <span class="rounded-full bg-slate-900/8 px-2 py-0.5 text-[10px] font-bold uppercase tracking-wider text-slate-800 dark:bg-white/12 dark:text-white">
                    {{ __('app.common.free') }}
                </span>
            </div>
            <p class="mt-2 text-xs font-semibold text-slate-900 dark:text-white">{{ __('app.nav.upgrade_title') }}</p>
            <p class="mt-0.5 text-[11px] text-slate-500 dark:text-slate-400">{{ __('app.nav.upgrade_sub') }}</p>
            <div class="mt-2.5 flex items-center justify-between">
                <span class="rounded-full bg-amber-500/15 px-2 py-0.5 text-[10px] font-bold uppercase tracking-wider text-amber-700 dark:text-amber-300">
                    {{ __('app.common.coming_soon') }}
                </span>
                <span class="text-[11px] font-semibold text-slate-700 dark:text-slate-300">{{ __('app.nav.view_plans') }}</span>
            </div>
        </a>
    </div>
</aside>
