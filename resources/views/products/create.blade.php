@extends('layouts.app')

@section('title', 'Add Product · StockFlow')
@section('page_title', 'Add Product')

@php
    $breadcrumbs = [
        ['label' => 'Dashboard', 'url' => route('dashboard')],
        ['label' => 'Inventory', 'url' => route('products.index')],
        ['label' => 'Add Product'],
    ];
@endphp

@section('content')
    <x-page-header
        eyebrow="Catalog"
        title="Add New Product"
        description="New products start at zero stock. Record a stock entry after creation to add inventory."
    >
        <x-slot:actions>
            <x-button variant="secondary" size="sm" :href="route('products.index')">
                <i data-lucide="arrow-left" class="h-4 w-4"></i>
                <span>Back to Inventory</span>
            </x-button>
        </x-slot:actions>
    </x-page-header>

    <section class="sf-card max-w-3xl p-6">
        @include('products._form', [
            'action' => route('products.store'),
            'method' => 'POST',
            'submitLabel' => 'Create Product',
        ])
    </section>
@endsection
