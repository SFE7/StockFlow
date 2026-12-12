@extends('layouts.app')

@section('title', __('app.products.add_new').' · StockFlow')
@section('page_title', __('app.products.add_new'))

@php
    $breadcrumbs = [
        ['label' => __('app.nav.dashboard'), 'url' => route('dashboard')],
        ['label' => __('app.nav.inventory'), 'url' => route('products.index')],
        ['label' => __('app.products.add_new')],
    ];
@endphp

@section('content')
    <x-page-header
        :eyebrow="__('app.products.eyebrow')"
        :title="__('app.products.add_new')"
        :description="__('app.products.add_sub')"
    >
        <x-slot:actions>
            <x-button variant="secondary" size="sm" :href="route('products.index')">
                <i data-lucide="arrow-left" class="sf-rtl-flip h-4 w-4"></i>
                <span>{{ __('app.products.back_to_inventory') }}</span>
            </x-button>
        </x-slot:actions>
    </x-page-header>

    <section class="sf-card max-w-3xl p-6">
        @include('products._form', [
            'action' => route('products.store'),
            'method' => 'POST',
            'submitLabel' => __('app.products.create_btn'),
        ])
    </section>
@endsection
