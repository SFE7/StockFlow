<?php

namespace App\Http\Controllers;

use App\Models\Category;
use App\Models\Product;
use Illuminate\Database\QueryException;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\View\View;

class ProductController extends Controller
{
    public function index(Request $request): View
    {
        $validated = $request->validate([
            'search' => ['nullable', 'string', 'max:255'],
            'category' => ['nullable', 'string', 'max:100'],
            'status' => ['nullable', 'in:in_stock,low_stock,out_of_stock'],
            'sort' => ['nullable', 'in:name,sku,price,quantity,min_stock'],
            'direction' => ['nullable', 'in:asc,desc'],
        ]);

        $sort = $validated['sort'] ?? 'name';
        $direction = $validated['direction'] ?? 'asc';

        $products = Product::query()
            ->when($validated['search'] ?? null, function ($query, $search) {
                $query->where(function ($query) use ($search) {
                    $query->where('name', 'like', "%{$search}%")
                        ->orWhere('sku', 'like', "%{$search}%");
                });
            })
            ->when($validated['category'] ?? null, fn ($query, $category) => $query->whereHas(
                'category',
                fn ($query) => $query->where('name', $category)
            ))
            ->when($validated['status'] ?? null, function ($query, $status) {
                match ($status) {
                    'out_of_stock' => $query->where('quantity', '<=', 0),
                    'low_stock' => $query->where('quantity', '>', 0)->whereColumn('quantity', '<=', 'min_stock'),
                    'in_stock' => $query->whereColumn('quantity', '>', 'min_stock'),
                };
            })
            ->with('category')
            ->orderBy($sort, $direction)
            ->paginate(15)
            ->withQueryString();

        $categories = Category::query()->orderBy('name')->pluck('name');

        return view('products.index', compact('products', 'categories', 'sort', 'direction'));
    }

    public function search(Request $request): JsonResponse
    {
        $q = $request->string('q')->trim()->toString();

        if ($q === '') {
            return response()->json(['items' => []]);
        }

        $items = Product::query()
            ->with('category')
            ->where(function ($query) use ($q) {
                $query->where('name', 'like', "%{$q}%")
                    ->orWhere('sku', 'like', "%{$q}%");
            })
            ->orderBy('name')
            ->limit(6)
            ->get()
            ->map(fn (Product $product) => [
                'id' => $product->id,
                'name' => $product->name,
                'sku' => $product->sku,
                'category' => $product->category?->name ?? 'Uncategorized',
                'quantity' => $product->quantity,
                'status' => $product->stockStatus(),
                'url' => route('products.movements.index', $product),
                'edit_url' => route('products.edit', $product),
            ]);

        return response()->json(['items' => $items]);
    }

    public function create(): View
    {
        $categories = Category::query()->orderBy('name')->pluck('name');

        return view('products.create', [
            'product' => new Product,
            'categories' => $categories,
        ]);
    }

    public function store(Request $request): RedirectResponse
    {
        $product = DB::transaction(function () use ($request) {
            $validated = $this->validatedProduct($request);
            $category = Category::firstOrCreate(['name' => $validated['category']]);
            unset($validated['category']);

            return $category->products()->create($validated);
        });

        return redirect()->route('products.index')->with('success', "{$product->name} was created.");
    }

    public function edit(Product $product): View
    {
        $categories = Category::query()->orderBy('name')->pluck('name');

        return view('products.edit', compact('product', 'categories'));
    }

    public function update(Request $request, Product $product): RedirectResponse
    {
        DB::transaction(function () use ($request, $product) {
            $validated = $this->validatedProduct($request, $product);
            $category = Category::firstOrCreate(['name' => $validated['category']]);
            unset($validated['category']);

            $product->update($validated + ['category_id' => $category->id]);
        });

        return redirect()->route('products.index')->with('success', "{$product->name} was updated.");
    }

    public function destroy(Product $product): RedirectResponse
    {
        if ($product->stockMovements()->exists()) {
            return back()->withErrors([
                'product' => 'Products with stock movement history cannot be deleted.',
            ]);
        }

        try {
            $product->delete();
        } catch (QueryException $exception) {
            report($exception);

            return back()->withErrors([
                'product' => 'The product could not be deleted because it is referenced by other records.',
            ]);
        }

        return redirect()->route('products.index')->with('success', "{$product->name} was deleted.");
    }

    private function validatedProduct(Request $request, ?Product $product = null): array
    {
        return $request->validate([
            'name' => ['required', 'string', 'max:150'],
            'sku' => ['required', 'string', 'max:100', 'unique:products,sku'.($product ? ','.$product->id : '')],
            'category' => ['required', 'string', 'max:100'],
            'description' => ['nullable', 'string', 'max:5000'],
            'price' => ['required', 'numeric', 'min:0', 'max:99999999.99', 'decimal:0,2'],
            'min_stock' => ['required', 'integer', 'min:0', 'max:2147483647'],
        ]);
    }
}
