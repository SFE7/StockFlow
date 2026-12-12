@props([
    'size' => 'h-9 w-9',
    'rounded' => 'rounded-xl',
])

<div {{ $attributes->merge(['class' => "relative shrink-0 {$size} overflow-hidden {$rounded}"]) }}>
    <img
        src="{{ asset('assets/logo.png') }}"
        alt="StockFlow Logo"
        class="h-full w-full object-contain dark:hidden"
    >
    <img
        src="{{ asset('assets/logo-dark.png') }}"
        alt="StockFlow Logo"
        class="hidden h-full w-full object-contain dark:block"
    >
</div>
