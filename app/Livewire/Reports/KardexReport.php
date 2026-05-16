<?php

namespace App\Livewire\Reports;

use App\Models\Product;
use App\Models\KardexEntry;
use Livewire\Component;
use Livewire\Attributes\Title;
use Livewire\Attributes\Computed;

#[Title('Reporte Kardex - Sistema Kardex')]
class KardexReport extends Component
{
    public $product_id = '';
    public $dateFrom = '';
    public $dateTo = '';
    public $showReport = false;

    public function mount()
    {
        $this->dateFrom = now()->startOfMonth()->format('Y-m-d');
        $this->dateTo = now()->format('Y-m-d');
    }

    #[Computed]
    public function products()
    {
        return Product::active()->orderBy('name')->get();
    }

    #[Computed]
    public function selectedProduct()
    {
        if (!$this->product_id) {
            return null;
        }
        return Product::with('category')->find($this->product_id);
    }

    #[Computed]
    public function kardexEntries()
    {
        if (!$this->product_id || !$this->showReport) {
            return collect();
        }

        return KardexEntry::query()
            ->with(['movement.supplier', 'movement.customer'])
            ->where('product_id', $this->product_id)
            ->when($this->dateFrom, fn($q) => $q->where('date', '>=', $this->dateFrom))
            ->when($this->dateTo, fn($q) => $q->where('date', '<=', $this->dateTo))
            ->orderBy('date')
            ->orderBy('id')
            ->get();
    }

    public function generateReport()
    {
        $this->validate([
            'product_id' => 'required|exists:products,id',
            'dateFrom' => 'required|date',
            'dateTo' => 'required|date|after_or_equal:dateFrom',
        ]);

        $this->showReport = true;
    }

    public function resetReport()
    {
        $this->showReport = false;
        $this->product_id = '';
        $this->dateFrom = now()->startOfMonth()->format('Y-m-d');
        $this->dateTo = now()->format('Y-m-d');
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
        return view('livewire.reports.kardex-report');
    }
}
