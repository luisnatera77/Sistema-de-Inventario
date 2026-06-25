<?php

namespace App\Http\Controllers;

use App\Models\Sale;
use App\Models\Product;
use Illuminate\Http\Request;
use Carbon\Carbon;
use Illuminate\Support\Facades\DB;

class ReportController extends Controller
{
    /**
     * Reporte de ventas diarias
     */
    public function dailySales(Request $request)
    {
        $date = $request->get('date', Carbon::today()->toDateString());
        
        $sales = Sale::with(['client', 'user', 'details.product'])
            ->completed()
            ->whereDate('created_at', $date)
            ->orderBy('created_at', 'desc')
            ->get();

        $totals = [
            'count' => $sales->count(),
            'total_bs' => $sales->sum('total_bs'),
            'total_usd' => $sales->sum('total_usd'),
            'subtotal_bs' => $sales->sum('subtotal_bs'),
            'subtotal_usd' => $sales->sum('subtotal_usd'),
            'iva_bs' => $sales->sum('iva_bs'),
            'iva_usd' => $sales->sum('iva_usd'),
        ];

        return view('reports.daily-sales', compact('sales', 'totals', 'date'));
    }

    /**
     * Reporte de ventas mensuales
     */
    public function monthlySales(Request $request)
    {
        $month = $request->get('month', Carbon::now()->month);
        $year = $request->get('year', Carbon::now()->year);
        
        $sales = Sale::with(['client', 'user'])
            ->completed()
            ->whereMonth('created_at', $month)
            ->whereYear('created_at', $year)
            ->orderBy('created_at', 'desc')
            ->get();

        // Agrupar ventas por día
        $dailyTotals = $sales->groupBy(function ($sale) {
            return $sale->created_at->format('Y-m-d');
        })->map(function ($daySales) {
            return [
                'count' => $daySales->count(),
                'total_bs' => $daySales->sum('total_bs'),
                'total_usd' => $daySales->sum('total_usd'),
            ];
        });

        $totals = [
            'count' => $sales->count(),
            'total_bs' => $sales->sum('total_bs'),
            'total_usd' => $sales->sum('total_usd'),
            'subtotal_bs' => $sales->sum('subtotal_bs'),
            'subtotal_usd' => $sales->sum('subtotal_usd'),
            'iva_bs' => $sales->sum('iva_bs'),
            'iva_usd' => $sales->sum('iva_usd'),
            'average_sale_bs' => $sales->count() > 0 ? $sales->avg('total_bs') : 0,
            'average_sale_usd' => $sales->count() > 0 ? $sales->avg('total_usd') : 0,
        ];

        return view('reports.monthly-sales', compact('sales', 'dailyTotals', 'totals', 'month', 'year'));
    }

    /**
     * Reporte de ganancias y pérdidas
     */
    public function profitsReport(Request $request)
    {
        $startDate = $request->get('start_date', Carbon::now()->startOfMonth()->toDateString());
        $endDate = $request->get('end_date', Carbon::now()->toDateString());

        // Totales generales
        $totalSales = Sale::completed()
            ->whereBetween('created_at', [$startDate . ' 00:00:00', $endDate . ' 23:59:59'])
            ->sum('total_bs');
        
        $totalCosts = Sale::completed()
            ->whereBetween('created_at', [$startDate . ' 00:00:00', $endDate . ' 23:59:59'])
            ->sum('total_cost_bs');
        
        $totalProfit = $totalSales - $totalCosts;

        // Ganancias por producto
        $productProfits = DB::table('sale_details')
            ->join('sales', 'sales.id', '=', 'sale_details.sale_id')
            ->join('products', 'products.id', '=', 'sale_details.product_id')
            ->select(
                'products.id',
                'products.name',
                'products.code',
                DB::raw('SUM(sale_details.subtotal_bs) as total_sales'),
                DB::raw('SUM(sale_details.purchase_price_bs * sale_details.quantity) as total_cost'),
                DB::raw('SUM(sale_details.profit_bs) as total_profit'),
                DB::raw('CASE WHEN SUM(sale_details.purchase_price_bs * sale_details.quantity) > 0 
                    THEN (SUM(sale_details.profit_bs) / SUM(sale_details.purchase_price_bs * sale_details.quantity)) * 100 
                    ELSE 0 END as profit_percentage')
            )
            ->where('sales.status', 'completed')
            ->whereBetween('sales.created_at', [$startDate . ' 00:00:00', $endDate . ' 23:59:59'])
            ->groupBy('products.id', 'products.name', 'products.code')
            ->orderBy('total_profit', 'desc')
            ->get();

        return view('reports.profits', compact(
            'totalSales', 
            'totalCosts', 
            'totalProfit', 
            'productProfits',
            'startDate',
            'endDate'
        ));
    }

    /**
     * Reporte de inventario
     */
    public function inventoryReport()
    {
        $products = Product::with('category')
            ->active()
            ->orderBy('stock', 'asc')
            ->get();

        $lowStock = $products->filter(function ($product) {
            return $product->stock <= $product->min_stock;
        });

        $totalValueBs = $products->sum(function ($product) {
            return $product->price_bs * $product->stock;
        });

        $totalValueUsd = $products->sum(function ($product) {
            return $product->price_usd * $product->stock;
        });

        // Calcular ganancia potencial total
        $totalPotentialProfitBs = $products->sum(function ($product) {
            return ($product->price_bs - $product->purchase_price_bs) * $product->stock;
        });

        $totalPotentialProfitUsd = $products->sum(function ($product) {
            return ($product->price_usd - $product->purchase_price_usd) * $product->stock;
        });

        return view('reports.inventory', compact(
            'products', 
            'lowStock', 
            'totalValueBs', 
            'totalValueUsd',
            'totalPotentialProfitBs',
            'totalPotentialProfitUsd'
        ));
    }

    /**
     * Reporte de productos más vendidos
     */
    public function topProducts(Request $request)
    {
        $month = $request->get('month', Carbon::now()->month);
        $year = $request->get('year', Carbon::now()->year);

        $topProducts = DB::table('sale_details')
            ->join('sales', 'sales.id', '=', 'sale_details.sale_id')
            ->join('products', 'products.id', '=', 'sale_details.product_id')
            ->select(
                'products.id',
                'products.name',
                'products.code',
                DB::raw('SUM(sale_details.quantity) as total_quantity'),
                DB::raw('SUM(sale_details.subtotal_bs) as total_bs'),
                DB::raw('SUM(sale_details.subtotal_usd) as total_usd'),
                DB::raw('SUM(sale_details.profit_bs) as total_profit_bs'),
                DB::raw('SUM(sale_details.profit_usd) as total_profit_usd')
            )
            ->where('sales.status', 'completed')
            ->whereMonth('sales.created_at', $month)
            ->whereYear('sales.created_at', $year)
            ->groupBy('products.id', 'products.name', 'products.code')
            ->orderBy('total_quantity', 'desc')
            ->take(20)
            ->get();

        return view('reports.top-products', compact('topProducts', 'month', 'year'));
    }

    /**
     * Dashboard rápido con estadísticas generales
     */
    public function quickStats()
    {
        $today = Carbon::today();
        
        $stats = [
            'today_sales' => Sale::completed()->whereDate('created_at', $today)->count(),
            'today_total_bs' => Sale::completed()->whereDate('created_at', $today)->sum('total_bs'),
            'today_total_usd' => Sale::completed()->whereDate('created_at', $today)->sum('total_usd'),
            'month_sales' => Sale::completed()->thisMonth()->count(),
            'month_total_bs' => Sale::completed()->thisMonth()->sum('total_bs'),
            'month_total_usd' => Sale::completed()->thisMonth()->sum('total_usd'),
            'low_stock_products' => Product::active()->lowStock()->count(),
            'total_products' => Product::active()->count(),
            'total_clients' => \App\Models\Client::active()->count(),
        ];

        return response()->json($stats);
    }
}