<?php

namespace App\Livewire\Reports;

use App\Models\Product;
use App\Models\Category;
use Livewire\Component;
use Livewire\WithPagination;
use Livewire\Attributes\Title;
use Livewire\Attributes\Computed;

#[Title('Reporte de Inventario - Sistema Kardex')]
class InventoryReport extends Component
{
    use WithPagination;

    public $search = '';
    public $categoryFilter = '';
    public $stockFilter = 'all';
    public $showInactive = false;

    public function updatingSearch()
    {
        $this->resetPage();
    }

    public function updatingCategoryFilter()
    {
        $this->resetPage();
    }

    public function updatingStockFilter()
    {
        $this->resetPage();
    }

    #[Computed]
    public function categories()
    {
        return Category::active()->orderBy('name')->get();
    }

    #[Computed]
    public function totals()
    {
        $products = $this->getProductsQuery()->get();

        return [
            'total_products' => $products->count(),
            'total_quantity' => $products->sum('current_stock'),
            'total_purchase_value' => $products->sum(fn($p) => $p->current_stock * $p->purchase_price),
            'total_sale_value' => $products->sum(fn($p) => $p->current_stock * $p->sale_price),
            'potential_profit' => $products->sum(fn($p) => $p->current_stock * ($p->sale_price - $p->purchase_price)),
        ];
    }

    protected function getProductsQuery()
    {
        return Product::query()
            ->with('category')
            ->when($this->search, fn($q) => $q->search($this->search))
            ->when($this->categoryFilter, fn($q) => $q->byCategory($this->categoryFilter))
            ->when($this->stockFilter === 'low', fn($q) => $q->lowStock())
            ->when($this->stockFilter === 'over', fn($q) => $q->overStock())
            ->when($this->stockFilter === 'zero', fn($q) => $q->where('current_stock', '<=', 0))
            ->when(!$this->showInactive, fn($q) => $q->active())
            ->orderBy('name');
    }

    public function exportPdf()
    {
        $this->dispatch('export-pdf');
    }

    public function exportExcel()
    {
        $this->dispatch('export-excel');
    }

    public function render()
    {
        $products = $this->getProductsQuery()->paginate(50);

        return view('livewire.reports.inventory-report', [
            'products' => $products,
        ]);
    }
}
