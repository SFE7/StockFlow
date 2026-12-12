<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Carbon;
use Illuminate\View\View;

class DashboardController extends Controller
{
    public function __invoke(Request $request): View
    {
        $user = $request->user();

        $totals = $user->products()
            ->selectRaw('COUNT(*) as total_products')
            ->selectRaw('COALESCE(SUM(quantity), 0) as total_stock_units')
            ->selectRaw('COALESCE(SUM(quantity * price), 0) as inventory_value')
            ->first();

        $lowStockProducts = $user->products()
            ->with('category')
            ->whereColumn('quantity', '<=', 'min_stock')
            ->orderBy('quantity')
            ->orderBy('name')
            ->limit(8)
            ->get();

        $lowStockCount = $user->products()
            ->whereColumn('quantity', '<=', 'min_stock')
            ->count();

        $outOfStockCount = $user->products()
            ->where('quantity', '<=', 0)
            ->count();

        $lowStockOnlyCount = $user->products()
            ->where('quantity', '>', 0)
            ->whereColumn('quantity', '<=', 'min_stock')
            ->count();

        $inStockCount = $user->products()
            ->whereColumn('quantity', '>', 'min_stock')
            ->count();

        $recentMovements = $user->stockMovements()
            ->with('product.category')
            ->latest()
            ->limit(8)
            ->get();

        $days = collect(range(13, 0))->map(fn (int $offset) => Carbon::today()->subDays($offset));
        $startDate = $days->first()->startOfDay();

        $movementsByDay = $user->stockMovements()
            ->where('created_at', '>=', $startDate)
            ->selectRaw('DATE(created_at) as move_date')
            ->selectRaw("SUM(CASE WHEN type = 'IN' THEN quantity ELSE 0 END) as total_in")
            ->selectRaw("SUM(CASE WHEN type = 'OUT' THEN quantity ELSE 0 END) as total_out")
            ->groupBy('move_date')
            ->get()
            ->keyBy('move_date');

        $movementTimeline = [
            'labels' => $days->map(fn (Carbon $d) => $d->translatedFormat('M j'))->values()->all(),
            'in' => $days->map(fn (Carbon $d) => (int) ($movementsByDay->get($d->toDateString())?->total_in ?? 0))->values()->all(),
            'out' => $days->map(fn (Carbon $d) => (int) ($movementsByDay->get($d->toDateString())?->total_out ?? 0))->values()->all(),
        ];

        $distributionChart = [
            'inStock' => $inStockCount,
            'lowStock' => $lowStockOnlyCount,
            'outOfStock' => $outOfStockCount,
        ];

        return view('dashboard', compact(
            'totals',
            'lowStockCount',
            'outOfStockCount',
            'lowStockOnlyCount',
            'inStockCount',
            'lowStockProducts',
            'recentMovements',
            'movementTimeline',
            'distributionChart'
        ));
    }
}
