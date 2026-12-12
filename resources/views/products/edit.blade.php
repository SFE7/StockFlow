@extends('layouts.app')

@section('title', 'Edit product · StockFlow')

@section('content')
    <div class="mb-6">
        <a href="{{ route('products.index') }}" class="text-sm font-medium text-indigo-700 hover:text-indigo-900">← Products</a>
        <h1 class="mt-3 text-2xl font-bold tracking-tight">Edit product</h1>
        <p class="mt-1 text-sm text-slate-500">Update product details. Use stock movements to change inventory quantities.</p>
    </div>
    <section class="max-w-3xl rounded-xl border border-slate-200 bg-white p-6 shadow-sm">
        @include('products._form', ['action' => route('products.update', $product), 'method' => 'PUT', 'submitLabel' => 'Save changes'])
    </section>
@endsection
