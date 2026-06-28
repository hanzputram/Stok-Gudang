<?php

namespace App\Http\Controllers;

use App\Models\Category;
use App\Models\Product;
use App\Models\StockMovement;

class DashboardController extends Controller
{
    public function index()
    {
        $totalProducts = Product::count();
        $totalCategories = Category::count();
        $lowStockProducts = Product::lowStock()->count();
        $totalStockValue = Product::whereNotNull('price')->selectRaw('SUM(stock * price) as total')->value('total') ?? 0;

        $lowStockItems = Product::lowStock()
            ->with('category')
            ->orderBy('stock', 'asc')
            ->take(5)
            ->get();

        $recentMovements = StockMovement::with(['product', 'user'])
            ->orderBy('created_at', 'desc')
            ->take(10)
            ->get();

        $categorySummary = Category::withCount('products')
            ->withSum('products', 'stock')
            ->orderBy('products_count', 'desc')
            ->get();

        return view('dashboard.index', compact(
            'totalProducts',
            'totalCategories',
            'lowStockProducts',
            'totalStockValue',
            'lowStockItems',
            'recentMovements',
            'categorySummary'
        ));
    }
}
