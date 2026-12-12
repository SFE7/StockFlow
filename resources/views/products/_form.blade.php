<form method="POST" action="{{ $action }}" class="space-y-6">
    @csrf
    @if ($method !== 'POST')
        @method($method)
    @endif
    <div class="grid gap-5 sm:grid-cols-2">
        <div>
            <label for="name" class="mb-1 block text-sm font-medium text-slate-700">Product name</label>
            <input id="name" name="name" value="{{ old('name', $product->name) }}" required maxlength="150" class="w-full rounded-lg border border-slate-300 px-3 py-2 shadow-sm focus:border-indigo-500 focus:outline-none focus:ring-2 focus:ring-indigo-100">
            @error('name') <p class="mt-1 text-sm text-rose-600">{{ $message }}</p> @enderror
        </div>
        <div>
            <label for="sku" class="mb-1 block text-sm font-medium text-slate-700">SKU</label>
            <input id="sku" name="sku" value="{{ old('sku', $product->sku) }}" required maxlength="100" class="w-full rounded-lg border border-slate-300 px-3 py-2 shadow-sm focus:border-indigo-500 focus:outline-none focus:ring-2 focus:ring-indigo-100">
            @error('sku') <p class="mt-1 text-sm text-rose-600">{{ $message }}</p> @enderror
        </div>
        <div>
            <label for="category" class="mb-1 block text-sm font-medium text-slate-700">Category</label>
            <input id="category" name="category" value="{{ old('category', $product->category?->name) }}" required maxlength="100" placeholder="e.g. Accessories" class="w-full rounded-lg border border-slate-300 px-3 py-2 shadow-sm focus:border-indigo-500 focus:outline-none focus:ring-2 focus:ring-indigo-100">
            @error('category') <p class="mt-1 text-sm text-rose-600">{{ $message }}</p> @enderror
        </div>
        <div>
            <label for="unit_price" class="mb-1 block text-sm font-medium text-slate-700">Unit price</label>
            <input id="price" name="price" type="number" min="0" step="0.01" value="{{ old('price', $product->price) }}" required class="w-full rounded-lg border border-slate-300 px-3 py-2 shadow-sm focus:border-indigo-500 focus:outline-none focus:ring-2 focus:ring-indigo-100">
            @error('price') <p class="mt-1 text-sm text-rose-600">{{ $message }}</p> @enderror
        </div>
        <div>
            <label for="min_stock" class="mb-1 block text-sm font-medium text-slate-700">Low-stock threshold</label>
            <input id="min_stock" name="min_stock" type="number" min="0" step="1" value="{{ old('min_stock', $product->min_stock ?? 5) }}" required class="w-full rounded-lg border border-slate-300 px-3 py-2 shadow-sm focus:border-indigo-500 focus:outline-none focus:ring-2 focus:ring-indigo-100">
            @error('min_stock') <p class="mt-1 text-sm text-rose-600">{{ $message }}</p> @enderror
        </div>
    </div>
    <div>
        <label for="description" class="mb-1 block text-sm font-medium text-slate-700">Description <span class="font-normal text-slate-400">(optional)</span></label>
        <textarea id="description" name="description" rows="3" maxlength="5000" class="w-full rounded-lg border border-slate-300 px-3 py-2 shadow-sm focus:border-indigo-500 focus:outline-none focus:ring-2 focus:ring-indigo-100">{{ old('description', $product->description) }}</textarea>
        @error('description') <p class="mt-1 text-sm text-rose-600">{{ $message }}</p> @enderror
    </div>
    <div class="flex items-center gap-3 border-t border-slate-100 pt-5">
        <button type="submit" class="rounded-lg bg-indigo-600 px-4 py-2 text-sm font-semibold text-white shadow-sm hover:bg-indigo-700">{{ $submitLabel }}</button>
        <a href="{{ route('products.index') }}" class="rounded-lg px-4 py-2 text-sm font-medium text-slate-600 hover:bg-slate-100">Cancel</a>
        @if ($product->exists)
            <span class="ml-auto text-sm text-slate-500">Current stock: <strong class="text-slate-800">{{ number_format($product->quantity) }}</strong></span>
        @endif
    </div>
</form>
