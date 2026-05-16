<?php

namespace App\Livewire\Sales;

use App\Models\Sale;
use App\Models\Product;
use App\Models\Customer;
use Livewire\Component;
use Livewire\WithPagination;
use Livewire\Attributes\Title;
use Livewire\Attributes\Computed;

#[Title('Ventas - Sistema Kardex')]
class SaleIndex extends Component
{
    use WithPagination;

    public $search = '';
    public $dateFrom = '';
    public $dateTo = '';
    public $statusFilter = 'all';

    public $saleId = null;
    public $selectedSale = null;

    // Formulario
    public $document_type = 'BOLETA';
    public $sale_date = '';
    public $customer_id = '';
    public $payment_method = 'EFECTIVO';
    public $notes = '';

    // Productos
    public $products = [];

    // Totales calculados
    public $subtotal = 0;
    public $igv = 0;
    public $total = 0;

    public $documentTypes = [
        'BOLETA' => 'Boleta de Venta',
        'FACTURA' => 'Factura',
        'NOTA_VENTA' => 'Nota de Venta',
    ];

    public $paymentMethods = [
        'EFECTIVO' => 'Efectivo',
        'TARJETA' => 'Tarjeta',
        'TRANSFERENCIA' => 'Transferencia',
        'YAPE' => 'Yape',
        'PLIN' => 'Plin',
    ];

    public function mount()
    {
        $this->sale_date = now()->format('Y-m-d');
        $this->dateFrom = now()->startOfMonth()->format('Y-m-d');
        $this->dateTo = now()->format('Y-m-d');
    }

    public function updatingSearch()
    {
        $this->resetPage();
    }

    #[Computed]
    public function availableProducts()
    {
        return Product::active()->orderBy('name')->get();
    }

    #[Computed]
    public function customers()
    {
        return Customer::active()->orderBy('business_name')->get();
    }

    public function create()
    {
        $this->reset(['saleId', 'document_type', 'sale_date', 'customer_id', 'payment_method', 'notes', 'products', 'subtotal', 'igv', 'total']);
        $this->sale_date = now()->format('Y-m-d');
        $this->document_type = 'BOLETA';
        $this->payment_method = 'EFECTIVO';
        $this->addProduct();
        $this->modal('sale-form')->show();
    }

    public function addProduct()
    {
        $this->products[] = [
            'product_id' => '',
            'quantity' => 1,
            'unit_price' => 0,
            'available_stock' => 0,
            'product_name' => '',
        ];
    }

    public function removeProduct($index)
    {
        unset($this->products[$index]);
        $this->products = array_values($this->products);
        $this->calculateTotals();
    }

    public function updatedProducts($value, $key)
    {
        // Detectar si se cambió el product_id
        if (str_contains($key, '.product_id')) {
            $index = explode('.', $key)[0];
            $productId = $this->products[$index]['product_id'];

            if ($productId) {
                $product = Product::find($productId);
                if ($product) {
                    $this->products[$index]['unit_price'] = $product->sale_price;
                    $this->products[$index]['available_stock'] = $product->current_stock;
                    $this->products[$index]['product_name'] = $product->name;
                }
            } else {
                $this->products[$index]['unit_price'] = 0;
                $this->products[$index]['available_stock'] = 0;
                $this->products[$index]['product_name'] = '';
            }
        }

        $this->calculateTotals();
    }

    public function calculateTotals()
    {
        $this->subtotal = 0;

        foreach ($this->products as $product) {
            if (isset($product['quantity']) && isset($product['unit_price'])) {
                $this->subtotal += $product['quantity'] * $product['unit_price'];
            }
        }

        $this->igv = $this->subtotal * 0.18;
        $this->total = $this->subtotal + $this->igv;
    }

    public function save()
    {
        $this->validate([
            'document_type' => 'required|in:BOLETA,FACTURA,NOTA_VENTA',
            'sale_date' => 'required|date',
            'customer_id' => 'required|exists:customers,id',
            'payment_method' => 'required|in:EFECTIVO,TARJETA,TRANSFERENCIA,YAPE,PLIN',
            'notes' => 'nullable|string|max:1000',
            'products' => 'required|array|min:1',
            'products.*.product_id' => 'required|exists:products,id',
            'products.*.quantity' => 'required|numeric|min:0.01',
            'products.*.unit_price' => 'required|numeric|min:0',
        ]);

        // Validar stock disponible
        foreach ($this->products as $index => $productData) {
            $product = Product::find($productData['product_id']);
            if ($productData['quantity'] > $product->current_stock) {
                $this->addError('products.'.$index.'.quantity', 'Stock insuficiente. Disponible: ' . number_format($product->current_stock, 2));
                $this->dispatch('sale-error', message: 'Verifica las cantidades. Algunos productos superan el stock disponible.');
                return;
            }
        }

        $this->calculateTotals();

        $sale = Sale::create([
            'document_type' => $this->document_type,
            'sale_date' => $this->sale_date,
            'customer_id' => $this->customer_id,
            'payment_method' => $this->payment_method,
            'status' => 'PAGADO',
            'subtotal' => $this->subtotal,
            'igv' => $this->igv,
            'total' => $this->total,
            'notes' => $this->notes,
        ]);

        foreach ($this->products as $productData) {
            $itemSubtotal = $productData['quantity'] * $productData['unit_price'];
            $itemIgv = $itemSubtotal * 0.18;
            $itemTotal = $itemSubtotal + $itemIgv;

            $sale->details()->create([
                'product_id' => $productData['product_id'],
                'quantity' => $productData['quantity'],
                'unit_price' => $productData['unit_price'],
                'subtotal' => $itemSubtotal,
                'igv' => $itemIgv,
                'total' => $itemTotal,
            ]);

            // Actualizar stock
            $product = Product::find($productData['product_id']);
            $product->decrement('current_stock', $productData['quantity']);
        }

        $this->dispatch('sale-saved', message: 'Venta registrada exitosamente - ' . $sale->document_number);
        $this->closeModal();
    }

    public function view($id)
    {
        $this->selectedSale = Sale::with(['customer', 'details.product'])->findOrFail($id);
        $this->modal('sale-details')->show();
    }

    public function anular($id)
    {
        $sale = Sale::findOrFail($id);

        if ($sale->status === 'ANULADO') {
            $this->dispatch('sale-error', message: 'La venta ya está anulada');
            return;
        }

        // Devolver stock
        foreach ($sale->details as $detail) {
            $product = Product::find($detail->product_id);
            $product->increment('current_stock', $detail->quantity);
        }

        $sale->update(['status' => 'ANULADO']);
        $this->dispatch('sale-cancelled', message: 'Venta anulada exitosamente');
    }

    public function closeModal()
    {
        $this->modal('sale-form')->close();
        $this->reset(['saleId', 'document_type', 'sale_date', 'customer_id', 'payment_method', 'notes', 'products', 'subtotal', 'igv', 'total']);
        $this->resetValidation();
    }

    public function closeDetailsModal()
    {
        $this->modal('sale-details')->close();
        $this->selectedSale = null;
    }

    public function render()
    {
        $sales = Sale::query()
            ->with(['customer', 'details'])
            ->when($this->search, fn($q) => $q->search($this->search))
            ->when($this->dateFrom, fn($q) => $q->where('sale_date', '>=', $this->dateFrom))
            ->when($this->dateTo, fn($q) => $q->where('sale_date', '<=', $this->dateTo))
            ->when($this->statusFilter !== 'all', fn($q) => $q->where('status', $this->statusFilter))
            ->orderBy('sale_date', 'desc')
            ->orderBy('id', 'desc')
            ->paginate(15);

        return view('livewire.sales.sale-index', ['sales' => $sales]);
    }
}
