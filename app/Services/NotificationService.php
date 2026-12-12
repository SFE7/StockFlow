<?php

namespace App\Services;

use App\Models\Product;
use App\Models\StockMovement;
use App\Models\SystemNotification;
use App\Models\User;

class NotificationService
{
    public function recordMovement(StockMovement $movement, Product $product): void
    {
        if (! $product->user_id) {
            return;
        }

        $isEntry = $movement->type === StockMovement::TYPE_ENTRY;

        SystemNotification::create([
            'user_id' => $product->user_id,
            'type' => 'movement',
            'title' => $isEntry
                ? "Stock entry: {$product->name}"
                : "Stock exit: {$product->name}",
            'message' => sprintf(
                '%s %s units (%d → %d).%s',
                $isEntry ? 'Added' : 'Removed',
                number_format($movement->quantity),
                $movement->quantity_before ?? 0,
                $movement->quantity_after ?? $product->quantity,
                $movement->description ? ' '.$movement->description : ''
            ),
            'severity' => $isEntry ? 'success' : 'info',
            'product_id' => $product->id,
            'stock_movement_id' => $movement->id,
        ]);

        $this->evaluateProductStockAlert($product);
    }

    public function evaluateProductStockAlert(Product $product): void
    {
        if (! $product->user_id) {
            return;
        }

        if ($product->quantity <= 0) {
            $exists = SystemNotification::query()
                ->where('user_id', $product->user_id)
                ->where('product_id', $product->id)
                ->where('type', 'out_of_stock')
                ->whereNull('read_at')
                ->exists();

            if (! $exists) {
                SystemNotification::create([
                    'user_id' => $product->user_id,
                    'type' => 'out_of_stock',
                    'title' => "Out of stock: {$product->name}",
                    'message' => 'This item has reached 0 units and requires immediate restocking.',
                    'severity' => 'danger',
                    'product_id' => $product->id,
                ]);
            }

            return;
        }

        if ($product->quantity <= $product->min_stock) {
            $exists = SystemNotification::query()
                ->where('user_id', $product->user_id)
                ->where('product_id', $product->id)
                ->where('type', 'low_stock')
                ->whereNull('read_at')
                ->exists();

            if (! $exists) {
                SystemNotification::create([
                    'user_id' => $product->user_id,
                    'type' => 'low_stock',
                    'title' => "Low stock alert: {$product->name}",
                    'message' => "Stock is at {$product->quantity} units (threshold: {$product->min_stock}).",
                    'severity' => 'warning',
                    'product_id' => $product->id,
                ]);
            }
        }
    }

    public function syncCurrentInventoryAlertsForUser(User $user): void
    {
        $lowOrOutProducts = $user->products()
            ->whereColumn('quantity', '<=', 'min_stock')
            ->get();

        foreach ($lowOrOutProducts as $product) {
            $this->evaluateProductStockAlert($product);
        }
    }
}
