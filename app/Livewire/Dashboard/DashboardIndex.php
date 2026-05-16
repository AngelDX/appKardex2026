<?php

namespace App\Livewire\Dashboard;

use App\Models\Product;
use App\Models\Sale;
use App\Models\Movement;
use App\Models\Category;
use App\Models\Customer;
use App\Models\Supplier;
use Livewire\Component;
use Livewire\Attributes\Title;
use Livewire\Attributes\Computed;

#[Title('Dashboard - Sistema Kardex')]
class DashboardIndex extends Component
{
    #[Computed]
    public function totalProducts()
    {
        return Product::active()->count();
    }

    #[Computed]
    public function totalStock()
    {
        return Product::active()->sum('current_stock');
    }

    #[Computed]
    public function totalStockValue()
    {
        return Product::active()->get()->sum(function($product) {
            return $product->current_stock * $product->sale_price;
        });
    }

    #[Computed]
    public function salesThisMonth()
    {
        return Sale::whereMonth('sale_date', now()->month)
            ->whereYear('sale_date', now()->year)
            ->where('status', 'PAGADO')
            ->sum('total');
    }

    #[Computed]
    public function salesCountThisMonth()
    {
        return Sale::whereMonth('sale_date', now()->month)
            ->whereYear('sale_date', now()->year)
            ->where('status', 'PAGADO')
            ->count();
    }

    #[Computed]
    public function lowStockProducts()
    {
        return Product::active()
            ->whereRaw('current_stock <= min_stock')
            ->count();
    }

    #[Computed]
    public function lowStockProductsList()
    {
        return Product::with('category')
            ->active()
            ->whereRaw('current_stock <= min_stock')
            ->orderBy('current_stock', 'asc')
            ->limit(5)
            ->get();
    }

    #[Computed]
    public function topSellingProducts()
    {
        return Product::with('category')
            ->withCount(['saleDetails as total_sold' => function($query) {
                $query->whereHas('sale', function($q) {
                    $q->whereMonth('sale_date', now()->month)
                      ->whereYear('sale_date', now()->year);
                });
            }])
            ->having('total_sold', '>', 0)
            ->orderBy('total_sold', 'desc')
            ->limit(5)
            ->get();
    }

    #[Computed]
    public function recentSales()
    {
        return Sale::with(['customer', 'details'])
            ->orderBy('sale_date', 'desc')
            ->orderBy('id', 'desc')
            ->limit(5)
            ->get();
    }

    #[Computed]
    public function recentMovements()
    {
        return Movement::with(['supplier', 'customer', 'details'])
            ->orderBy('movement_date', 'desc')
            ->orderBy('id', 'desc')
            ->limit(5)
            ->get();
    }

    #[Computed]
    public function stats()
    {
        return [
            'categories' => Category::active()->count(),
            'customers' => Customer::active()->count(),
            'suppliers' => Supplier::active()->count(),
            'movements_this_month' => Movement::whereMonth('movement_date', now()->month)
                ->whereYear('movement_date', now()->year)
                ->count(),
        ];
    }

    public function render()
    {
        return view('livewire.dashboard.dashboard-index');
    }
}
