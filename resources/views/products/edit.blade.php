@extends('layouts.app')

@section('title', 'Edit Product · StockFlow')
@section('page_title', 'Edit Product')

@php
    $breadcrumbs = [
        ['label' => 'Dashboard', 'url' => route('dashboard')],
        ['label' => 'Inventory', 'url' => route('products.index')],
        ['label' => $product->name],
    ];
@endphp

@section('content')
    <x-page-header
        eyebrow="Catalog"
        :title="'Edit '.$product->name"
        description="Update product metadata and reorder thresholds. Use stock movements to adjust quantities."
    >
        <x-slot:actions>
            <x-button variant="secondary" size="sm" :href="route('products.movements.index', $product)">
                <i data-lucide="arrow-left-right" class="h-4 w-4"></i>
                <span>Stock Movements</span>
            </x-button>
            <x-button variant="ghost" size="sm" :href="route('products.index')">
                <span>Back to Inventory</span>
            </x-button>
        </x-slot:actions>
    </x-page-header>

    <section class="sf-card max-w-3xl p-6">
        @include('products._form', [
            'action' => route('products.update', $product),
            'method' => 'PUT',
            'submitLabel' => 'Save Changes',
        ])
    </section>
@endsection
