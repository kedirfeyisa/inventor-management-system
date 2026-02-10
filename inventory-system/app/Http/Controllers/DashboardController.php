<?php

namespace App\Http\Controllers;

use App\Models\Product;
use App\Models\Category;
use App\Models\Supplier;
use App\Models\StockMovement;
use App\Models\User;

class DashboardController extends Controller
{
    public function index()
    {
        $user = auth()->user();
        
        // Common statistics for all roles
        $totalProducts = Product::count();
        $totalCategories = Category::count();
        $lowStockProducts = Product::whereColumn('quantity', '<=', 'min_stock')->count();
        $recentMovements = StockMovement::with('product')->latest()->take(5)->get();
        
        // Role-specific statistics
        $roleStats = [];
        
        if ($user->isAdmin()) {
            $roleStats = [
                'totalUsers' => User::count(),
                'totalSuppliers' => Supplier::count(),
                'totalStockValue' => Product::sum(\DB::raw('price * quantity')),
                'adminCount' => User::where('role', 'admin')->count(),
                'managerCount' => User::where('role', 'manager')->count(),
                'storekeeperCount' => User::where('role', 'storekeeper')->count(),
            ];
        } elseif ($user->isManager()) {
            $roleStats = [
                'totalSuppliers' => Supplier::count(),
                'totalStockValue' => Product::sum(\DB::raw('price * quantity')),
                'incomingStock' => StockMovement::where('type', 'in')->whereDate('created_at', today())->sum('quantity'),
                'outgoingStock' => StockMovement::where('type', 'out')->whereDate('created_at', today())->sum('quantity'),
            ];
        } elseif ($user->isStorekeeper()) {
            $roleStats = [
                'todayMovements' => StockMovement::whereDate('created_at', today())->count(),
                'incomingStock' => StockMovement::where('type', 'in')->whereDate('created_at', today())->sum('quantity'),
                'outgoingStock' => StockMovement::where('type', 'out')->whereDate('created_at', today())->sum('quantity'),
                'criticalStock' => Product::where('quantity', '<=', 5)->count(),
            ];
        }
        
        return view('dashboard', compact('totalProducts', 'totalCategories', 'lowStockProducts', 'recentMovements', 'roleStats'));
    }
}
