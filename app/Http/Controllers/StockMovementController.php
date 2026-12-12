<?php

namespace App\Http\Controllers;

use App\Models\Product;
use App\Models\StockMovement;
use App\Services\NotificationService;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Validation\Rule;
use Illuminate\Validation\ValidationException;
use Illuminate\View\View;

class StockMovementController extends Controller
{
    public function __construct(private readonly NotificationService $notifications)
    {
    }

    public function all(Request $request): View
    {
        $user = $request->user();

        $validated = $request->validate([
            'search' => ['nullable', 'string', 'max:255'],
            'type' => ['nullable', 'in:IN,OUT'],
            'date' => ['nullable', 'date'],
        ]);

        $movements = $user->stockMovements()
            ->with(['product.category', 'user'])
            ->when($validated['search'] ?? null, function ($query, $search) use ($user) {
                $query->whereHas('product', function ($query) use ($search, $user) {
                    $query->where('user_id', $user->id)
                        ->where(function ($query) use ($search) {
                            $query->where('name', 'like', "%{$search}%")
                                ->orWhere('sku', 'like', "%{$search}%");
                        });
                });
            })
            ->when($validated['type'] ?? null, fn ($query, $type) => $query->where('type', $type))
            ->when($validated['date'] ?? null, fn ($query, $date) => $query->whereDate('created_at', $date))
            ->latest()
            ->paginate(20)
            ->withQueryString();

        $products = $user->products()->orderBy('name')->get(['id', 'name', 'sku', 'quantity']);

        return view('movements.index', compact('movements', 'products'));
    }

    public function storeGlobal(Request $request): RedirectResponse
    {
        $user = $request->user();

        $validated = $request->validate([
            'product_id' => [
                'required',
                'integer',
                Rule::exists('products', 'id')->where(fn ($query) => $query->where('user_id', $user->id)),
            ],
            'type' => ['required', 'in:entry,exit'],
            'quantity' => ['required', 'integer', 'min:1', 'max:2147483647'],
            'description' => ['nullable', 'string', 'max:2000'],
        ]);

        $product = $user->products()->findOrFail($validated['product_id']);
        $this->executeMovement($request, $product, $validated);

        return redirect()
            ->route('movements.index')
            ->with('success', "Stock movement recorded for {$product->name}.");
    }

    public function index(Request $request, Product $product): View
    {
        abort_unless($request->user()->can('view', $product), 404);

        $movements = $product->stockMovements()
            ->where('user_id', $request->user()->id)
            ->with('user')
            ->latest()
            ->paginate(20);

        return view('products.movements', compact('product', 'movements'));
    }

    public function store(Request $request, Product $product): RedirectResponse
    {
        abort_unless($request->user()->can('update', $product), 404);

        $validated = $request->validate([
            'type' => ['required', 'in:entry,exit'],
            'quantity' => ['required', 'integer', 'min:1', 'max:2147483647'],
            'description' => ['nullable', 'string', 'max:2000'],
        ]);

        $this->executeMovement($request, $product, $validated);

        return redirect()
            ->route('products.movements.index', $product)
            ->with('success', 'Stock movement recorded.');
    }

    private function executeMovement(Request $request, Product $product, array $validated): void
    {
        $user = $request->user();

        [$movement, $updatedProduct] = DB::transaction(function () use ($user, $product, $validated) {
            $lockedProduct = $user->products()->lockForUpdate()->findOrFail($product->id);
            $quantityBefore = $lockedProduct->quantity;
            $quantity = (int) $validated['quantity'];

            $movementType = $validated['type'] === 'entry'
                ? StockMovement::TYPE_ENTRY
                : StockMovement::TYPE_EXIT;

            if ($movementType === StockMovement::TYPE_EXIT && $quantity > $quantityBefore) {
                throw ValidationException::withMessages([
                    'quantity' => 'The exit quantity cannot exceed the available stock.',
                ]);
            }

            $quantityAfter = $movementType === StockMovement::TYPE_ENTRY
                ? $quantityBefore + $quantity
                : $quantityBefore - $quantity;

            if ($quantityAfter > 2147483647) {
                throw ValidationException::withMessages([
                    'quantity' => 'The resulting stock exceeds the supported quantity.',
                ]);
            }

            $lockedProduct->quantity = $quantityAfter;
            $lockedProduct->save();

            $movement = $lockedProduct->stockMovements()->create([
                'user_id' => $user->id,
                'type' => $movementType,
                'quantity' => $quantity,
                'quantity_before' => $quantityBefore,
                'quantity_after' => $quantityAfter,
                'description' => $validated['description'] ?? null,
            ]);

            return [$movement, $lockedProduct];
        });

        $this->notifications->recordMovement($movement, $updatedProduct);
    }
}
