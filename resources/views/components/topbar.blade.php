@props([
    'title' => null,
    'breadcrumbs' => [],
    'notifications' => collect(),
    'unreadCount' => 0,
])

@php
    $user = auth()->user();
    $resolvedTitle = $title ?: __('app.nav.dashboard');
@endphp

<header class="sticky top-0 z-30 px-4 pt-3 sm:px-6 lg:px-8">
    <div class="sf-glass flex h-15 items-center justify-between gap-3 rounded-2xl px-3.5 sm:px-5">
        <div class="flex min-w-0 items-center gap-3">
            <button
                id="sf-mobile-menu-btn"
                type="button"
                class="flex h-9 w-9 shrink-0 items-center justify-center rounded-xl text-slate-600 hover:bg-slate-900/5 lg:hidden dark:text-slate-300 dark:hover:bg-white/10"
                aria-label="{{ __('app.nav.open_nav') }}"
            >
                <i data-lucide="menu" class="h-5 w-5"></i>
            </button>

            <div class="min-w-0">
                @if (count($breadcrumbs) > 0)
                    <nav class="hidden items-center gap-1.5 text-xs text-slate-400 sm:flex dark:text-slate-500" aria-label="Breadcrumb">
                        @foreach ($breadcrumbs as $crumb)
                            @if (!$loop->first)
                                <i data-lucide="chevron-right" class="sf-rtl-flip h-3 w-3"></i>
                            @endif
                            @if (!empty($crumb['url']))
                                <a href="{{ $crumb['url'] }}" class="hover:text-slate-700 dark:hover:text-slate-300">{{ $crumb['label'] }}</a>
                            @else
                                <span class="font-medium text-slate-600 dark:text-slate-300">{{ $crumb['label'] }}</span>
                            @endif
                        @endforeach
                    </nav>
                @endif
                <p class="truncate text-sm font-semibold text-slate-900 sm:text-base dark:text-white">{{ $resolvedTitle }}</p>
            </div>
        </div>

        {{-- Global product search --}}
        <div id="sf-global-search-wrapper" class="relative hidden max-w-md flex-1 md:block">
            <div class="relative">
                <i data-lucide="search" class="pointer-events-none absolute start-3.5 top-1/2 h-4 w-4 -translate-y-1/2 text-slate-400"></i>
                <input
                    id="sf-global-search"
                    type="search"
                    data-search-url="{{ route('products.search') }}"
                    placeholder="{{ __('app.nav.search_placeholder') }}"
                    autocomplete="off"
                    class="w-full rounded-xl border border-slate-200/80 bg-white/65 py-2 ps-10 pe-4 text-sm text-slate-900 placeholder:text-slate-400 transition focus:border-slate-400 focus:bg-white focus:outline-none dark:border-white/10 dark:bg-white/5 dark:text-white dark:placeholder:text-slate-500 dark:focus:border-white/25 dark:focus:bg-white/10"
                >
            </div>
            <div
                id="sf-global-search-results"
                class="sf-glass-strong absolute start-0 end-0 top-12 z-50 hidden overflow-hidden rounded-2xl divide-y divide-slate-200/60 dark:divide-white/10"
            ></div>
        </div>

        {{-- Language, Theme, Notifications, User menu --}}
        <div class="flex items-center gap-2">
            <x-lang-switcher variant="app" />

            <button
                type="button"
                data-theme-toggle-btn
                onclick="window.toggleStockFlowTheme()"
                class="sf-glass flex h-10 w-10 items-center justify-center rounded-xl text-slate-600 transition hover:text-slate-900 dark:text-slate-300 dark:hover:text-white cursor-pointer"
                aria-label="{{ __('app.theme.toggle') }}"
                title="{{ __('app.theme.toggle') }}"
            >
                <i data-lucide="moon" class="h-4.5 w-4.5 dark:hidden"></i>
                <i data-lucide="sun" class="hidden h-4.5 w-4.5 dark:block"></i>
            </button>

            <x-notification-panel :notifications="$notifications" :unread-count="$unreadCount" />

            <div class="relative">
                <button
                    type="button"
                    data-dropdown-toggle="sf-user-menu"
                    aria-expanded="false"
                    class="sf-glass flex items-center gap-2.5 rounded-xl py-1.5 ps-1.5 pe-2.5 transition hover:border-slate-300 dark:hover:border-white/20 cursor-pointer"
                >
                    @if ($user && $user->avatarUrl())
                        <img src="{{ $user->avatarUrl() }}" alt="{{ $user->name }}" class="h-7 w-7 rounded-lg object-cover">
                    @elseif ($user)
                        <div class="flex h-7 w-7 items-center justify-center rounded-lg bg-slate-900 text-xs font-bold text-white dark:bg-white dark:text-slate-950">
                            {{ $user->initials() }}
                        </div>
                    @else
                        <div class="flex h-7 w-7 items-center justify-center rounded-lg bg-slate-900/10 text-slate-700 dark:bg-white/10 dark:text-slate-200">
                            <i data-lucide="user" class="h-4 w-4"></i>
                        </div>
                    @endif
                    <span class="hidden max-w-28 truncate text-xs font-semibold text-slate-800 sm:block dark:text-slate-200">
                        {{ $user ? $user->name : __('app.nav.account') }}
                    </span>
                    <i data-lucide="chevron-down" class="h-3.5 w-3.5 text-slate-400"></i>
                </button>

                <div
                    id="sf-user-menu"
                    data-dropdown-menu
                    class="sf-glass-strong absolute end-0 top-12 z-50 hidden w-64 overflow-hidden rounded-2xl"
                >
                    @if ($user)
                        <div class="border-b border-slate-200/70 px-4 py-3 dark:border-white/10">
                            <div class="flex items-center gap-3">
                                @if ($user->avatarUrl())
                                    <img src="{{ $user->avatarUrl() }}" alt="{{ $user->name }}" class="h-9 w-9 rounded-xl object-cover">
                                @else
                                    <div class="flex h-9 w-9 items-center justify-center rounded-xl bg-slate-900 text-xs font-bold text-white dark:bg-white dark:text-slate-950">
                                        {{ $user->initials() }}
                                    </div>
                                @endif
                                <div class="min-w-0 flex-1">
                                    <p class="truncate text-sm font-semibold text-slate-900 dark:text-white">{{ $user->name }}</p>
                                    <p class="truncate text-xs text-slate-500 dark:text-slate-400">{{ $user->email }}</p>
                                </div>
                            </div>
                            <div class="mt-2.5 flex items-center justify-between rounded-lg bg-slate-900/5 px-2.5 py-1.5 dark:bg-white/5">
                                <span class="text-[11px] font-medium text-slate-500 dark:text-slate-400">{{ __('app.nav.plan') }}</span>
                                <span class="text-[11px] font-bold uppercase tracking-wider text-slate-800 dark:text-white">{{ __('app.common.free_plan') }}</span>
                            </div>
                        </div>
                    @endif

                    <div class="p-1.5 text-sm">
                        <a href="{{ route('settings.index') }}#profile" class="flex items-center gap-2.5 rounded-xl px-3 py-2 text-slate-700 transition hover:bg-slate-900/5 dark:text-slate-200 dark:hover:bg-white/10">
                            <i data-lucide="user-circle" class="h-4 w-4 text-slate-400"></i>
                            <span>{{ __('app.nav.my_profile') }}</span>
                        </a>
                        <a href="{{ route('settings.index') }}#account" class="flex items-center gap-2.5 rounded-xl px-3 py-2 text-slate-700 transition hover:bg-slate-900/5 dark:text-slate-200 dark:hover:bg-white/10">
                            <i data-lucide="sliders-horizontal" class="h-4 w-4 text-slate-400"></i>
                            <span>{{ __('app.nav.account_settings') }}</span>
                        </a>
                        <button type="button" onclick="window.toggleStockFlowTheme()" class="flex w-full items-center justify-between rounded-xl px-3 py-2 text-start text-slate-700 transition hover:bg-slate-900/5 dark:text-slate-200 dark:hover:bg-white/10 cursor-pointer">
                            <span class="flex items-center gap-2.5">
                                <i data-lucide="palette" class="h-4 w-4 text-slate-400"></i>
                                <span>{{ __('app.nav.appearance') }}</span>
                            </span>
                            <span data-theme-label class="rounded-md bg-slate-900/5 px-2 py-0.5 text-[11px] font-semibold text-slate-600 dark:bg-white/10 dark:text-slate-300">{{ __('app.theme.light') }}</span>
                        </button>
                        <a href="{{ route('subscription.index') }}" class="flex items-center justify-between rounded-xl px-3 py-2 text-slate-700 transition hover:bg-slate-900/5 dark:text-slate-200 dark:hover:bg-white/10">
                            <span class="flex items-center gap-2.5">
                                <i data-lucide="sparkles" class="h-4 w-4 text-slate-400"></i>
                                <span>{{ __('app.nav.subscription') }}</span>
                            </span>
                            <span class="rounded-md bg-slate-900/5 px-1.5 py-0.5 text-[10px] font-bold uppercase dark:bg-white/10">{{ __('app.common.free') }}</span>
                        </a>
                    </div>

                    @if ($user)
                        <div class="border-t border-slate-200/70 p-1.5 dark:border-white/10">
                            <form method="POST" action="{{ route('logout') }}">
                                @csrf
                                <button type="submit" class="flex w-full items-center gap-2.5 rounded-xl px-3 py-2 text-start text-sm font-medium text-rose-600 transition hover:bg-rose-500/10 dark:text-rose-400 cursor-pointer">
                                    <i data-lucide="log-out" class="sf-rtl-flip h-4 w-4"></i>
                                    <span>{{ __('app.nav.logout') }}</span>
                                </button>
                            </form>
                        </div>
                    @endif
                </div>
            </div>
        </div>
    </div>
</header>
