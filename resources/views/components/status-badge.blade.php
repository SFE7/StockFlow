@props([
    'status' => 'in_stock', // in_stock, low_stock, out_of_stock, IN, OUT
])

@php
    $map = [
        'in_stock' => ['label' => 'In Stock', 'classes' => 'bg-emerald-500/12 text-emerald-700 border-emerald-500/20 dark:bg-emerald-500/15 dark:text-emerald-300 dark:border-emerald-500/25', 'dot' => 'bg-emerald-500'],
        'low_stock' => ['label' => 'Low Stock', 'classes' => 'bg-amber-500/12 text-amber-700 border-amber-500/20 dark:bg-amber-500/15 dark:text-amber-300 dark:border-amber-500/25', 'dot' => 'bg-amber-500'],
        'out_of_stock' => ['label' => 'Out of Stock', 'classes' => 'bg-rose-500/12 text-rose-700 border-rose-500/20 dark:bg-rose-500/15 dark:text-rose-300 dark:border-rose-500/25', 'dot' => 'bg-rose-500'],
        'IN' => ['label' => 'IN · Entry', 'classes' => 'bg-emerald-500/12 text-emerald-700 border-emerald-500/20 dark:bg-emerald-500/15 dark:text-emerald-300 dark:border-emerald-500/25', 'dot' => 'bg-emerald-500'],
        'OUT' => ['label' => 'OUT · Exit', 'classes' => 'bg-rose-500/12 text-rose-700 border-rose-500/20 dark:bg-rose-500/15 dark:text-rose-300 dark:border-rose-500/25', 'dot' => 'bg-rose-500'],
    ];
    $cfg = $map[$status] ?? $map['in_stock'];
@endphp

<span {{ $attributes->merge(['class' => 'inline-flex items-center gap-1.5 rounded-full border px-2.5 py-1 text-xs font-semibold '.$cfg['classes']]) }}>
    <span class="h-1.5 w-1.5 rounded-full {{ $cfg['dot'] }}"></span>
    {{ $cfg['label'] }}
</span>
