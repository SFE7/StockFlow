<form method="POST" action="{{ $action }}" class="space-y-6">
    @csrf
    @if ($method !== 'POST')
        @method($method)
    @endif

    <div class="grid gap-5 sm:grid-cols-2">
        <x-input
            label="Product Name"
            name="name"
            :value="old('name', $product->name)"
            required
            maxlength="150"
            placeholder="e.g. Wireless Barcode Scanner"
        />

        <x-input
            label="SKU"
            name="sku"
            :value="old('sku', $product->sku)"
            required
            maxlength="100"
            placeholder="e.g. SCAN-001"
        />

        <div>
            <label for="category" class="mb-1.5 block text-xs font-semibold uppercase tracking-wider text-slate-600 dark:text-slate-400">
                Category
            </label>
            <input
                id="category"
                name="category"
                list="sf-category-suggestions"
                value="{{ old('category', $product->category?->name) }}"
                required
                maxlength="100"
                placeholder="Select or type a category"
                class="w-full rounded-xl border border-slate-200/90 bg-white/80 px-3.5 py-2.5 text-sm text-slate-900 placeholder:text-slate-400 shadow-xs transition focus:border-slate-400 focus:bg-white focus:outline-none focus:ring-2 focus:ring-slate-900/10 dark:border-white/10 dark:bg-white/5 dark:text-white dark:placeholder:text-slate-500 dark:focus:border-white/25"
            >
            <datalist id="sf-category-suggestions">
                @foreach ($categories ?? [] as $cat)
                    <option value="{{ $cat }}"></option>
                @endforeach
            </datalist>
            @error('category')
                <p class="mt-1.5 text-xs font-medium text-rose-600 dark:text-rose-400">{{ $message }}</p>
            @enderror
        </div>

        <x-input
            label="Unit Price"
            name="price"
            id="price"
            type="number"
            min="0"
            step="0.01"
            :value="old('price', $product->price)"
            required
            placeholder="0.00"
        />

        <x-input
            label="Minimum Stock Threshold"
            name="min_stock"
            type="number"
            min="0"
            step="1"
            :value="old('min_stock', $product->min_stock ?? 5)"
            required
            hint="Products at or below this quantity trigger a low-stock alert."
        />
    </div>

    <div>
        <label for="description" class="mb-1.5 flex items-center justify-between text-xs font-semibold uppercase tracking-wider text-slate-600 dark:text-slate-400">
            <span>Description</span>
            <span class="font-normal normal-case tracking-normal text-slate-400 dark:text-slate-500">Optional</span>
        </label>
        <textarea
            id="description"
            name="description"
            rows="3"
            maxlength="5000"
            placeholder="Notes about supplier, specifications, or storage location..."
            class="w-full rounded-xl border border-slate-200/90 bg-white/80 px-3.5 py-2.5 text-sm text-slate-900 placeholder:text-slate-400 shadow-xs transition focus:border-slate-400 focus:bg-white focus:outline-none focus:ring-2 focus:ring-slate-900/10 dark:border-white/10 dark:bg-white/5 dark:text-white dark:placeholder:text-slate-500 dark:focus:border-white/25"
        >{{ old('description', $product->description) }}</textarea>
        @error('description')
            <p class="mt-1.5 text-xs font-medium text-rose-600 dark:text-rose-400">{{ $message }}</p>
        @enderror
    </div>

    <div class="flex flex-wrap items-center gap-3 border-t border-slate-200/70 pt-5 dark:border-white/10">
        <x-button type="submit" variant="primary">{{ $submitLabel }}</x-button>
        <x-button variant="ghost" :href="route('products.index')">Cancel</x-button>

        @if ($product->exists)
            <span class="ml-auto text-xs text-slate-500 dark:text-slate-400">
                Current stock: <strong class="font-semibold text-slate-900 dark:text-white">{{ number_format($product->quantity) }}</strong>
            </span>
        @endif
    </div>
</form>
