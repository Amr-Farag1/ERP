<?php

namespace App\Http\Controllers;

use App\Models\Expense;
use App\Models\Product;
use App\Models\Purchase;
use App\Models\Sale;
use Illuminate\Http\Request;

class DashboardController extends Controller
{
    public function index()
    {
        $totalSales = Sale::where('status', 'completed')->sum('total');
        $totalPurchases = Purchase::where('status', 'completed')->sum('total');
        $totalExpenses = Expense::where('is_cancelled', false)->sum('amount');
        $productsCount = Product::count();

        $outOfStockProducts = Product::whereDoesntHave('warehouseStocks', function ($query) {
            $query->where('quantity', '>', 0);
        })->count();

        $latestSales = Sale::with(['customer', 'warehouse'])->latest()->take(5)->get();
        $latestPurchases = Purchase::with(['supplier', 'warehouse'])->latest()->take(5)->get();

        return view('dashboard.index', compact('totalSales', 'totalPurchases', 'totalExpenses',
            'productsCount', 'outOfStockProducts', 'latestSales', 'latestPurchases'
        ));
    }
}
