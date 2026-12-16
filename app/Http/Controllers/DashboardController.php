<?php

namespace App\Http\Controllers;

use App\Models\Category;
use App\Models\Product;
use App\Models\StockTransaction;
use App\Models\Supplier;
use Illuminate\Support\Facades\DB;

class DashboardController extends Controller
{
    public function __invoke()
    {
        return view('dashboard', [
            'productCount' => Product::count(),
            'categoryCount' => Category::count(),
            'supplierCount' => Supplier::count(),
            'stockValue' => Product::sum(DB::raw('quantity * cost_price')),
            'lowStockCount' => Product::lowStock()->count(),
            'lowStock' => Product::lowStock()->orderBy('quantity')->limit(10)->get(),
            'recent' => StockTransaction::with(['product', 'user'])->latest()->latest('id')->limit(10)->get(),
        ]);
    }
}
