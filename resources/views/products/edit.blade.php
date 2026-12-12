@extends('layouts.app')

@section('title', __('app.products.edit_title', ['name' => $product->name]).' · StockFlow')
@section('page_title', __('app.products.edit_title', ['name' => $product->name]))

@php
    $breadcrumbs = [
        ['label' => __('app.nav.dashboard'), 'url' => route('dashboard')],
        ['label' => __('app.nav.inventory'), 'url' => route('products.index')],
        ['label' => $product->name],
    ];
@endphp

@section('content')
    <x-page-header
        :eyebrow="__('app.products.eyebrow')"
        :title="__('app.products.edit_title', ['name' => $product->name])"
        :description="__('app.products.edit_sub')"
    >
        <x-slot:actions>
            <x-button variant="secondary" size="sm" :href="route('products.movements.index', $product)">
                <i data-lucide="arrow-left-right" class="h-4 w-4"></i>
                <span>{{ __('app.nav.stock_movements') }}</span>
            </x-button>
            <x-button variant="ghost" size="sm" :href="route('products.index')">
                <span>{{ __('app.products.back_to_inventory') }}</span>
            </x-button>
        </x-slot:actions>
    </x-page-header>

    <section class="sf-card max-w-3xl p-6">
        @include('products._form', [
            'action' => route('products.update', $product),
            'method' => 'PUT',
            'submitLabel' => __('app.common.save_changes'),
        ])
    </section>
@endsection
