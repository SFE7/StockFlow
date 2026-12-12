@props([
    'size' => 40,
    'showText' => true,
    'theme' => 'auto', // auto, dark, light
    'textClass' => 'text-base font-semibold tracking-tight text-slate-900 dark:text-white',
])

@php
    $px = is_numeric($size) ? (int) $size : 40;
    $alt = $showText ? '' : 'StockFlow';
    $imgStyle = "width: {$px}px; height: {$px}px;";
@endphp

<span {{ $attributes->merge(['class' => 'inline-flex items-center gap-2.5 shrink-0']) }}>
    @if ($theme === 'dark')
        <img
            src="{{ asset('assets/cube-white.svg') }}"
            alt="{{ $alt }}"
            width="{{ $px }}"
            height="{{ $px }}"
            style="{{ $imgStyle }}"
            class="block shrink-0 object-contain"
        >
    @elseif ($theme === 'light')
        <img
            src="{{ asset('assets/cube-dark.svg') }}"
            alt="{{ $alt }}"
            width="{{ $px }}"
            height="{{ $px }}"
            style="{{ $imgStyle }}"
            class="block shrink-0 object-contain"
        >
    @else
        <img
            src="{{ asset('assets/cube-dark.svg') }}"
            alt="{{ $alt }}"
            width="{{ $px }}"
            height="{{ $px }}"
            style="{{ $imgStyle }}"
            class="block shrink-0 object-contain dark:hidden"
        >
        <img
            src="{{ asset('assets/cube-white.svg') }}"
            alt="{{ $alt }}"
            width="{{ $px }}"
            height="{{ $px }}"
            style="{{ $imgStyle }}"
            class="hidden shrink-0 object-contain dark:block"
        >
    @endif

    @if ($showText)
        <span class="{{ $textClass }}">StockFlow</span>
    @endif
</span>
