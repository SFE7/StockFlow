@props([
    'label',
    'value',
    'icon' => 'package',
    'accent' => 'slate', // slate, emerald, amber, rose
    'subtext' => null,
    'href' => null,
])

@php
    $accents = [
        'slate' => 'bg-slate-900/5 text-slate-700 dark:bg-white/10 dark:text-slate-200',
        'emerald' => 'bg-emerald-500/12 text-emerald-600 dark:bg-emerald-500/15 dark:text-emerald-400',
        'amber' => 'bg-amber-500/12 text-amber-600 dark:bg-amber-500/15 dark:text-amber-400',
        'rose' => 'bg-rose-500/12 text-rose-600 dark:bg-rose-500/15 dark:text-rose-400',
    ];
    $iconClasses = $accents[$accent] ?? $accents['slate'];
@endphp

<article class="sf-card sf-card-hover p-5">
    <div class="flex items-start justify-between gap-3">
        <div>
            <p class="text-xs font-semibold uppercase tracking-wider text-slate-500 dark:text-slate-400">{{ $label }}</p>
            <p class="mt-2.5 text-3xl font-bold tracking-tight tabular-nums text-slate-900 dark:text-white">{{ $value }}</p>
        </div>
        <div class="flex h-10 w-10 shrink-0 items-center justify-center rounded-xl {{ $iconClasses }}">
            <i data-lucide="{{ $icon }}" class="h-5 w-5"></i>
        </div>
    </div>
    @if ($subtext || $href)
        <div class="mt-3 flex items-center justify-between text-xs text-slate-500 dark:text-slate-400">
            <span>{{ $subtext }}</span>
            @if ($href)
                <a href="{{ $href }}" class="font-semibold text-slate-700 hover:text-slate-900 dark:text-slate-300 dark:hover:text-white">{{ __('app.common.view') }}</a>
            @endif
        </div>
    @endif
</article>
