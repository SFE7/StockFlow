@props([
    'variant' => 'landing', // landing, app
])

@php
    $current = app()->getLocale();
    $menuId = 'sf-lang-menu-'.uniqid();
    $languages = [
        'ar_TN' => 'تونسي',
        'ar' => 'العربية',
        'fr' => 'Français',
        'en' => 'English',
    ];
    $shortLabels = [
        'ar_TN' => 'تونسي',
        'ar' => 'AR',
        'fr' => 'FR',
        'en' => 'EN',
    ];
    $btnClass = $variant === 'app'
        ? 'sf-glass flex h-10 items-center justify-center gap-1.5 rounded-xl px-2.5 text-xs font-semibold text-slate-600 transition hover:text-slate-900 dark:text-slate-300 dark:hover:text-white cursor-pointer'
        : 'sf-btn-quiet flex h-9 items-center justify-center gap-1.5 rounded-full px-3 text-xs font-semibold cursor-pointer';
    $menuClass = $variant === 'app'
        ? 'sf-glass-strong absolute end-0 top-12 z-50 hidden w-40 overflow-hidden rounded-2xl p-1.5'
        : 'absolute end-0 top-11 z-50 hidden w-40 overflow-hidden rounded-2xl border border-slate-200 bg-white/95 p-1.5 shadow-xl backdrop-blur-md dark:border-white/12 dark:bg-[#111117]/95';
@endphp

<div class="relative">
    <button
        type="button"
        data-dropdown-toggle="{{ $menuId }}"
        aria-expanded="false"
        aria-label="{{ __('app.lang.switch') }}"
        title="{{ __('app.lang.switch') }}"
        class="{{ $btnClass }}"
    >
        <i data-lucide="globe" class="h-4 w-4 shrink-0"></i>
        <span class="hidden sm:inline">{{ $shortLabels[$current] ?? $current }}</span>
    </button>

    <div id="{{ $menuId }}" data-dropdown-menu class="{{ $menuClass }}">
        @foreach ($languages as $code => $label)
            <form method="POST" action="{{ route('locale.update') }}">
                @csrf
                <input type="hidden" name="locale" value="{{ $code }}">
                <button
                    type="submit"
                    class="flex w-full items-center justify-between rounded-xl px-3 py-2 text-start text-xs font-medium transition cursor-pointer {{ $current === $code
                        ? 'bg-slate-900 text-white dark:bg-white dark:text-slate-950'
                        : 'text-slate-700 hover:bg-slate-900/5 dark:text-slate-200 dark:hover:bg-white/10' }}"
                >
                    <span>{{ $label }}</span>
                    @if ($current === $code)
                        <i data-lucide="check" class="h-3.5 w-3.5"></i>
                    @endif
                </button>
            </form>
        @endforeach
    </div>
</div>
