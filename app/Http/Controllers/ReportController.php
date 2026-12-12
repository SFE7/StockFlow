<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\View\View;
use Symfony\Component\HttpFoundation\StreamedResponse;

class ReportController extends Controller
{
    public function index(Request $request): View
    {
        $user = $request->user();

        $summary = $user->products()
            ->selectRaw('COUNT(*) as total_products')
            ->selectRaw('COALESCE(SUM(quantity), 0) as total_units')
            ->selectRaw('COALESCE(SUM(quantity * price), 0) as total_value')
            ->selectRaw('SUM(CASE WHEN quantity <= 0 THEN 1 ELSE 0 END) as out_of_stock_count')
            ->selectRaw('SUM(CASE WHEN quantity > 0 AND quantity <= min_stock THEN 1 ELSE 0 END) as low_stock_count')
            ->selectRaw('SUM(CASE WHEN quantity > min_stock THEN 1 ELSE 0 END) as in_stock_count')
            ->first();

        $categoryBreakdown = $user->categories()
            ->select(['categories.id', 'categories.name'])
            ->leftJoin('products', function ($join) use ($user) {
                $join->on('categories.id', '=', 'products.category_id')
                    ->where('products.user_id', '=', $user->id);
            })
            ->selectRaw('COUNT(products.id) as products_count')
            ->selectRaw('COALESCE(SUM(products.quantity), 0) as total_units')
            ->selectRaw('COALESCE(SUM(products.quantity * products.price), 0) as total_value')
            ->groupBy('categories.id', 'categories.name')
            ->orderByDesc('total_value')
            ->get();

        $movementSummary = $user->stockMovements()
            ->selectRaw("SUM(CASE WHEN type = 'IN' THEN quantity ELSE 0 END) as total_in")
            ->selectRaw("SUM(CASE WHEN type = 'OUT' THEN quantity ELSE 0 END) as total_out")
            ->selectRaw('COUNT(*) as total_movements')
            ->first();

        return view('reports.index', compact('summary', 'categoryBreakdown', 'movementSummary'));
    }

    public function exportInventoryCsv(Request $request): StreamedResponse
    {
        $products = $request->user()->products()
            ->with('category')
            ->orderBy('name')
            ->get();

        return response()->streamDownload(function () use ($products) {
            $handle = fopen('php://output', 'w');
            // UTF-8 BOM so Excel / LibreOffice open Arabic text correctly
            fwrite($handle, "\xEF\xBB\xBF");
            fputcsv($handle, __('app.reports.csv_headers'));

            foreach ($products as $product) {
                $status = match ($product->stockStatus()) {
                    'out_of_stock' => __('app.common.out_of_stock'),
                    'low_stock' => __('app.common.low_stock'),
                    default => __('app.common.in_stock'),
                };

                fputcsv($handle, [
                    $product->sku,
                    $product->name,
                    $product->category?->name ?? '—',
                    number_format((float) $product->price, 2, '.', ''),
                    $product->quantity,
                    $product->min_stock,
                    $status,
                    number_format((float) $product->price * $product->quantity, 2, '.', ''),
                ]);
            }

            fclose($handle);
        }, 'stockflow-inventory-'.now()->format('Y-m-d').'.csv', [
            'Content-Type' => 'text/csv; charset=UTF-8',
        ]);
    }
}
