<?php

namespace App\Livewire\Movements;

use App\Models\Movement;
use App\Models\Product;
use App\Models\Supplier;
use App\Models\Customer;
use Livewire\Component;
use Livewire\WithPagination;
use Livewire\Attributes\Title;
use Livewire\Attributes\Validate;
use Livewire\Attributes\Computed;

#[Title('Movimientos - Sistema Kardex')]
class MovementIndex extends Component
{
    use WithPagination;

    public $search = '';
    public $typeFilter = 'all';
    public $dateFrom = '';
    public $dateTo = '';

    public $editMode = false;
    public $movementId = null;
    public $showDetails = false;
    public $selectedMovement = null;

    #[Validate('required|in:entry,exit')]
    public $type = 'entry';

    #[Validate('required|date')]
    public $movement_date = '';

    #[Validate('required|string|max:50')]
    public $document_type = '';

    #[Validate('required|string|max:50')]
    public $document_number = '';

    #[Validate('nullable|exists:suppliers,id')]
    public $supplier_id = null;

    #[Validate('nullable|exists:customers,id')]
    public $customer_id = null;

    #[Validate('nullable|string|max:1000')]
    public $notes = '';

    public $products = [];

    public $documentTypes = [
        'entry' => [
            'FACTURA' => 'Factura',
            'BOLETA' => 'Boleta',
            'GUIA' => 'Guía de Remisión',
            'NOTA_ENTRADA' => 'Nota de Entrada',
        ],
        'exit' => [
            'FACTURA' => 'Factura',
            'BOLETA' => 'Boleta',
            'GUIA' => 'Guía de Remisión',
            'NOTA_SALIDA' => 'Nota de Salida',
        ],
    ];

    public function mount()
    {
        $this->movement_date = now()->format('Y-m-d');
    }

    public function updatingSearch()
    {
        $this->resetPage();
    }

    public function updatingTypeFilter()
    {
        $this->resetPage();
    }

    #[Computed]
    public function availableProducts()
    {
        return Product::active()->orderBy('name')->get();
    }

    #[Computed]
    public function suppliers()
    {
        return Supplier::active()->orderBy('business_name')->get();
    }

    #[Computed]
    public function customers()
    {
        return Customer::active()->orderBy('business_name')->get();
    }

    public function create()
    {
        $this->reset(['movementId', 'editMode', 'type', 'movement_date', 'document_type', 'document_number', 'supplier_id', 'customer_id', 'notes', 'products']);
        $this->movement_date = now()->format('Y-m-d');
        $this->type = 'entry';
        $this->addProduct();
        $this->modal('movement-form')->show();
    }

    public function view($id)
    {
        $this->selectedMovement = Movement::with(['supplier', 'customer', 'details.product'])->findOrFail($id);
        $this->modal('movement-details')->show();
    }

    public function closeDetailsModal()
    {
        $this->modal('movement-details')->close();
        $this->selectedMovement = null;
    }

    public function addProduct()
    {
        $this->products[] = [
            'product_id' => '',
            'quantity' => 1,
            'unit_price' => 0,
        ];
    }

    public function removeProduct($index)
    {
        unset($this->products[$index]);
        $this->products = array_values($this->products);
    }

    public function save()
    {
        $this->validate([
            'type' => 'required|in:entry,exit',
            'movement_date' => 'required|date',
            'document_type' => 'required|string|max:50',
            'document_number' => 'required|string|max:50',
            'supplier_id' => $this->type === 'entry' ? 'required|exists:suppliers,id' : 'nullable',
            'customer_id' => $this->type === 'exit' ? 'required|exists:customers,id' : 'nullable',
            'notes' => 'nullable|string|max:1000',
            'products' => 'required|array|min:1',
            'products.*.product_id' => 'required|exists:products,id',
            'products.*.quantity' => 'required|numeric|min:0.01',
            'products.*.unit_price' => 'required|numeric|min:0',
        ]);

        $movement = Movement::create([
            'type' => $this->type,
            'movement_date' => $this->movement_date,
            'document_type' => $this->document_type,
            'document_number' => $this->document_number,
            'supplier_id' => $this->supplier_id,
            'customer_id' => $this->customer_id,
            'notes' => $this->notes,
        ]);

        foreach ($this->products as $productData) {
            $movement->details()->create([
                'product_id' => $productData['product_id'],
                'quantity' => $productData['quantity'],
                'unit_price' => $productData['unit_price'],
            ]);
        }

        $this->dispatch('movement-saved', message: 'Movimiento registrado exitosamente');
        $this->closeModal();
    }

    public function delete($id)
    {
        $movement = Movement::findOrFail($id);
        $movement->delete();
        $this->dispatch('movement-deleted', message: 'Movimiento eliminado exitosamente');
    }

    public function closeModal()
    {
        $this->modal('movement-form')->close();
        $this->reset(['movementId', 'editMode', 'type', 'movement_date', 'document_type', 'document_number', 'supplier_id', 'customer_id', 'notes', 'products']);
        $this->resetValidation();
    }

    public function render()
    {
        $movements = Movement::query()
            ->with(['supplier', 'customer', 'details.product'])
            ->when($this->search, fn($q) => $q->search($this->search))
            ->when($this->typeFilter !== 'all', fn($q) => $q->where('type', $this->typeFilter))
            ->when($this->dateFrom, fn($q) => $q->where('movement_date', '>=', $this->dateFrom))
            ->when($this->dateTo, fn($q) => $q->where('movement_date', '<=', $this->dateTo))
            ->orderBy('movement_date', 'desc')
            ->orderBy('id', 'desc')
            ->paginate(15);

        return view('livewire.movements.movement-index', ['movements' => $movements]);
    }
}
