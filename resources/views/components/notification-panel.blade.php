@props([
    'notifications',
    'unreadCount' => 0,
])

<div class="relative">
    <button
        type="button"
        data-dropdown-toggle="sf-notifications-menu"
        aria-expanded="false"
        aria-label="{{ __('app.notifications.title') }}"
        class="sf-glass relative flex h-10 w-10 items-center justify-center rounded-xl text-slate-600 transition hover:text-slate-900 dark:text-slate-300 dark:hover:text-white cursor-pointer"
    >
        <i data-lucide="bell" class="h-4.5 w-4.5"></i>
        @if ($unreadCount > 0)
            <span class="absolute -end-1 -top-1 flex h-5 min-w-5 items-center justify-center rounded-full bg-rose-500 px-1 text-[10px] font-bold text-white shadow-sm">
                {{ $unreadCount > 99 ? '99+' : $unreadCount }}
            </span>
        @endif
    </button>

    <div
        id="sf-notifications-menu"
        data-dropdown-menu
        class="sf-glass-strong fixed inset-x-3 top-18 z-50 hidden overflow-hidden rounded-2xl sm:absolute sm:inset-x-auto sm:end-0 sm:top-12 sm:w-96"
    >
        <div class="flex items-center justify-between border-b border-slate-200/70 px-4 py-3 dark:border-white/10">
            <div class="flex items-center gap-2">
                <h3 class="text-sm font-semibold text-slate-900 dark:text-white">{{ __('app.notifications.title') }}</h3>
                @if ($unreadCount > 0)
                    <span class="rounded-full bg-rose-500/15 px-2 py-0.5 text-[11px] font-semibold text-rose-600 dark:text-rose-400">
                        {{ trans_choice('app.notifications.unread', $unreadCount, ['count' => $unreadCount]) }}
                    </span>
                @endif
            </div>
            @if ($unreadCount > 0)
                <form method="POST" action="{{ route('notifications.read-all') }}">
                    @csrf
                    <button type="submit" class="text-xs font-semibold text-slate-600 transition hover:text-slate-900 dark:text-slate-400 dark:hover:text-white cursor-pointer">
                        {{ __('app.notifications.mark_all_read') }}
                    </button>
                </form>
            @endif
        </div>

        <div class="max-h-96 divide-y divide-slate-200/60 overflow-y-auto dark:divide-white/10">
            @forelse ($notifications as $notification)
                @php
                    $isUnread = $notification->isUnread();
                    $iconMap = [
                        'danger' => ['icon' => 'alert-octagon', 'classes' => 'bg-rose-500/12 text-rose-600 dark:text-rose-400'],
                        'warning' => ['icon' => 'alert-triangle', 'classes' => 'bg-amber-500/12 text-amber-600 dark:text-amber-400'],
                        'success' => ['icon' => 'arrow-down-left', 'classes' => 'bg-emerald-500/12 text-emerald-600 dark:text-emerald-400'],
                        'info' => ['icon' => 'arrow-up-right', 'classes' => 'bg-slate-500/12 text-slate-600 dark:text-slate-300'],
                    ];
                    $style = $iconMap[$notification->severity] ?? $iconMap['info'];
                @endphp
                <div class="flex items-start gap-3 px-4 py-3 transition {{ $isUnread ? 'bg-slate-900/[0.025] dark:bg-white/[0.04]' : 'opacity-75' }}">
                    <div class="mt-0.5 flex h-8 w-8 shrink-0 items-center justify-center rounded-xl {{ $style['classes'] }}">
                        <i data-lucide="{{ $style['icon'] }}" class="h-4 w-4"></i>
                    </div>
                    <div class="min-w-0 flex-1">
                        <div class="flex items-start justify-between gap-2">
                            <p class="text-xs font-semibold text-slate-900 dark:text-white">{{ $notification->title }}</p>
                            @if ($isUnread)
                                <span class="mt-1 h-2 w-2 shrink-0 rounded-full bg-rose-500"></span>
                            @endif
                        </div>
                        <p class="mt-0.5 text-xs leading-relaxed text-slate-600 dark:text-slate-400">{{ $notification->message }}</p>
                        <div class="mt-1.5 flex items-center justify-between gap-2">
                            <span class="text-[11px] text-slate-400 dark:text-slate-500">{{ $notification->created_at->diffForHumans() }}</span>
                            <div class="flex items-center gap-2.5">
                                @if ($notification->product)
                                    <a href="{{ route('products.movements.index', $notification->product) }}" class="text-[11px] font-semibold text-slate-700 hover:underline dark:text-slate-300">
                                        {{ __('app.notifications.inspect') }}
                                    </a>
                                @endif
                                @if ($isUnread)
                                    <form method="POST" action="{{ route('notifications.read', $notification) }}">
                                        @csrf
                                        <button type="submit" class="text-[11px] font-semibold text-slate-500 hover:text-slate-900 dark:text-slate-400 dark:hover:text-white cursor-pointer">
                                            {{ __('app.notifications.mark_read') }}
                                        </button>
                                    </form>
                                @endif
                            </div>
                        </div>
                    </div>
                </div>
            @empty
                <div class="px-4 py-10 text-center">
                    <i data-lucide="bell-off" class="mx-auto h-6 w-6 text-slate-400"></i>
                    <p class="mt-2 text-xs font-medium text-slate-600 dark:text-slate-300">{{ __('app.notifications.empty_title') }}</p>
                    <p class="mt-0.5 text-xs text-slate-400 dark:text-slate-500">{{ __('app.notifications.empty_desc') }}</p>
                </div>
            @endforelse
        </div>
    </div>
</div>
