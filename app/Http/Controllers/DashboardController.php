<?php

namespace App\Http\Controllers;

use App\Models\Product;
use App\Models\StockMovement;
use Illuminate\View\View;

class DashboardController extends Controller
{
    public function __invoke(): View
    {
        $totals = Product::query()
            ->selectRaw('COUNT(*) as total_products')
            ->selectRaw('COALESCE(SUM(quantity), 0) as total_stock_units')
            ->selectRaw('COALESCE(SUM(quantity * price), 0) as inventory_value')
            ->first();

        $lowStockProducts = Product::query()
            ->with('category')
            ->whereColumn('quantity', '<=', 'min_stock')
            ->orderBy('quantity')
            ->orderBy('name')
            ->limit(8)
            ->get();

        $lowStockCount = Product::query()
            ->whereColumn('quantity', '<=', 'min_stock')
            ->count();

        $recentMovements = StockMovement::query()
            ->with('product.category')
            ->latest()
            ->limit(8)
            ->get();

        return view('dashboard', compact('totals', 'lowStockCount', 'lowStockProducts', 'recentMovements'));
    }
}
