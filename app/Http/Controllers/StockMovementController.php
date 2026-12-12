<?php

namespace App\Http\Controllers;

use App\Models\Product;
use App\Models\StockMovement;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Validation\ValidationException;
use Illuminate\View\View;

class StockMovementController extends Controller
{
    public function index(Product $product): View
    {
        $movements = $product->stockMovements()
            ->with('user')
            ->latest()
            ->paginate(20);

        return view('products.movements', compact('product', 'movements'));
    }

    public function store(Request $request, Product $product): RedirectResponse
    {
        $validated = $request->validate([
            'type' => ['required', 'in:entry,exit'],
            'quantity' => ['required', 'integer', 'min:1', 'max:2147483647'],
            'description' => ['nullable', 'string', 'max:2000'],
        ]);

        DB::transaction(function () use ($request, $product, $validated) {
            $lockedProduct = Product::query()->lockForUpdate()->findOrFail($product->id);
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

            $lockedProduct->stockMovements()->create([
                'user_id' => $request->user()?->id,
                'type' => $movementType,
                'quantity' => $quantity,
                'quantity_before' => $quantityBefore,
                'quantity_after' => $quantityAfter,
                'description' => $validated['description'] ?? null,
            ]);
        });

        return redirect()
            ->route('products.movements.index', $product)
            ->with('success', 'Stock movement recorded.');
    }
}
