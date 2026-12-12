@extends('layouts.app')

@section('title', 'Products · StockFlow')

@section('content')
    <div class="mb-6 flex flex-wrap items-end justify-between gap-4">
        <div>
            <p class="text-sm font-medium text-indigo-700">Inventory</p>
            <h1 class="mt-1 text-2xl font-bold tracking-tight">Products</h1>
            <p class="mt-1 text-sm text-slate-500">Search, filter, and manage your product catalog.</p>
        </div>
        <a href="{{ route('products.create') }}" class="rounded-lg bg-indigo-600 px-4 py-2.5 text-sm font-semibold text-white shadow-sm hover:bg-indigo-700">Add product</a>
    </div>

    <form method="GET" action="{{ route('products.index') }}" class="mb-5 flex flex-wrap gap-3 rounded-xl border border-slate-200 bg-white p-4 shadow-sm">
        <input type="search" name="search" value="{{ request('search') }}" placeholder="Search name or SKU" class="min-w-52 flex-1 rounded-lg border border-slate-300 px-3 py-2 text-sm focus:border-indigo-500 focus:outline-none focus:ring-2 focus:ring-indigo-100">
        <select name="category" class="min-w-48 rounded-lg border border-slate-300 bg-white px-3 py-2 text-sm focus:border-indigo-500 focus:outline-none focus:ring-2 focus:ring-indigo-100">
            <option value="">All categories</option>
            @foreach ($categories as $category)
                <option value="{{ $category }}" @selected(request('category') === $category)>{{ $category }}</option>
            @endforeach
        </select>
        <button class="rounded-lg bg-slate-900 px-4 py-2 text-sm font-semibold text-white hover:bg-slate-700">Apply filters</button>
        @if (request()->hasAny(['search', 'category']))
            <a href="{{ route('products.index') }}" class="rounded-lg px-3 py-2 text-sm font-medium text-slate-600 hover:bg-slate-100">Clear</a>
        @endif
    </form>

    <div class="overflow-hidden rounded-xl border border-slate-200 bg-white shadow-sm">
        <div class="overflow-x-auto">
            <table class="min-w-full divide-y divide-slate-200 text-sm">
                <thead class="bg-slate-50 text-left text-xs font-semibold uppercase tracking-wide text-slate-500">
                    <tr>
                        <th class="px-5 py-3">Product</th>
                        <th class="px-5 py-3">Category</th>
                        <th class="px-5 py-3 text-right">Unit price</th>
                        <th class="px-5 py-3 text-right">Stock</th>
                        <th class="px-5 py-3">Status</th>
                        <th class="px-5 py-3 text-right">Actions</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-slate-100">
                    @forelse ($products as $product)
                        <tr class="hover:bg-slate-50">
                            <td class="px-5 py-4">
                                <p class="font-semibold text-slate-900">{{ $product->name }}</p>
                                <p class="mt-0.5 text-xs text-slate-500">SKU {{ $product->sku }}</p>
                            </td>
                            <td class="px-5 py-4 text-slate-600">{{ $product->category->name }}</td>
                            <td class="px-5 py-4 text-right tabular-nums">{{ number_format((float) $product->price, 2) }}</td>
                            <td class="px-5 py-4 text-right font-medium tabular-nums">{{ number_format($product->quantity) }}</td>
                            <td class="px-5 py-4">
                                @if ($product->isLowOnStock())
                                    <span class="rounded-full bg-amber-50 px-2.5 py-1 text-xs font-semibold text-amber-700">Low stock</span>
                                @else
                                    <span class="rounded-full bg-emerald-50 px-2.5 py-1 text-xs font-semibold text-emerald-700">In stock</span>
                                @endif
                            </td>
                            <td class="px-5 py-4">
                                <div class="flex justify-end gap-3 whitespace-nowrap">
                                    <a href="{{ route('products.movements.index', $product) }}" class="font-medium text-indigo-700 hover:text-indigo-900">Movements</a>
                                    <a href="{{ route('products.edit', $product) }}" class="font-medium text-slate-600 hover:text-slate-900">Edit</a>
                                    <form method="POST" action="{{ route('products.destroy', $product) }}" onsubmit="return confirm('Delete this product?')">
                                        @csrf
                                        @method('DELETE')
                                        <button class="font-medium text-rose-600 hover:text-rose-800">Delete</button>
                                    </form>
                                </div>
                            </td>
                        </tr>
                    @empty
                        <tr><td colspan="6" class="px-5 py-12 text-center text-slate-500">No products match your filters.</td></tr>
                    @endforelse
                </tbody>
            </table>
        </div>
        @if ($products->hasPages())
            <div class="border-t border-slate-100 px-5 py-4">{{ $products->links() }}</div>
        @endif
    </div>
@endsection
