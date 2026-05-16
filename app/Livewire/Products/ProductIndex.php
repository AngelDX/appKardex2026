<?php

namespace App\Livewire\Products;

use App\Models\Product;
use App\Models\Category;
use Livewire\Component;
use Livewire\WithPagination;
use Livewire\Attributes\Title;
use Livewire\Attributes\Validate;
use Livewire\Attributes\Computed;

#[Title('Productos - Sistema Kardex')]
class ProductIndex extends Component
{
    use WithPagination;

    // Filtros
    public $search = '';
    public $categoryFilter = '';
    public $stockFilter = 'all';

    // Modal
    public $editMode = false;
    public $productId = null;

    // Formulario
    #[Validate('required|exists:categories,id')]
    public $category_id = '';

    #[Validate('required|string|max:50|unique:products,code')]
    public $code = '';

    #[Validate('required|string|max:255')]
    public $name = '';

    #[Validate('nullable|string|max:1000')]
    public $description = '';

    #[Validate('required|string|max:20')]
    public $unit = 'UND';

    #[Validate('required|numeric|min:0')]
    public $purchase_price = 0;

    #[Validate('required|numeric|min:0')]
    public $sale_price = 0;

    #[Validate('required|numeric|min:0')]
    public $min_stock = 0;

    #[Validate('nullable|numeric|min:0')]
    public $max_stock = null;

    #[Validate('required|in:fifo,average')]
    public $valuation_method = 'average';

    #[Validate('boolean')]
    public $has_serial_control = false;

    #[Validate('boolean')]
    public $active = true;

    /**
     * Available units
     */
    public $units = [
        'UND' => 'Unidad',
        'KG' => 'Kilogramo',
        'GR' => 'Gramo',
        'LT' => 'Litro',
        'ML' => 'Mililitro',
        'MT' => 'Metro',
        'CM' => 'Centímetro',
        'CJ' => 'Caja',
        'PQ' => 'Paquete',
        'PAR' => 'Par',
    ];

    /**
     * Reset pagination when filters change
     */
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

    /**
     * Get categories for select
     */
    #[Computed]
    public function categories()
    {
        return Category::active()->orderBy('name')->get();
    }

    /**
     * Create new product
     */
    public function create()
    {
        $this->reset([
            'productId', 'editMode', 'category_id', 'code', 'name', 'description',
            'unit', 'purchase_price', 'sale_price', 'min_stock', 'max_stock',
            'valuation_method', 'has_serial_control', 'active'
        ]);

        $this->unit = 'UND';
        $this->valuation_method = 'average';
        $this->has_serial_control = false;
        $this->active = true;

        $this->modal('product-form')->show();
    }

    /**
     * Edit product
     */
    public function edit($id)
    {
        $product = Product::findOrFail($id);

        $this->productId = $product->id;
        $this->category_id = $product->category_id;
        $this->code = $product->code;
        $this->name = $product->name;
        $this->description = $product->description;
        $this->unit = $product->unit;
        $this->purchase_price = $product->purchase_price;
        $this->sale_price = $product->sale_price;
        $this->min_stock = $product->min_stock;
        $this->max_stock = $product->max_stock;
        $this->valuation_method = $product->valuation_method;
        $this->has_serial_control = $product->has_serial_control;
        $this->active = $product->active;
        $this->editMode = true;

        $this->modal('product-form')->show();
    }

    /**
     * Save product
     */
    public function save()
    {
        if ($this->editMode) {
            $this->validate([
                'category_id' => 'required|exists:categories,id',
                'code' => 'required|string|max:50|unique:products,code,' . $this->productId,
                'name' => 'required|string|max:255',
                'description' => 'nullable|string|max:1000',
                'unit' => 'required|string|max:20',
                'purchase_price' => 'required|numeric|min:0',
                'sale_price' => 'required|numeric|min:0',
                'min_stock' => 'required|numeric|min:0',
                'max_stock' => 'nullable|numeric|min:0',
                'valuation_method' => 'required|in:fifo,average',
                'has_serial_control' => 'boolean',
                'active' => 'boolean',
            ]);

            $product = Product::findOrFail($this->productId);
            $product->update([
                'category_id' => $this->category_id,
                'code' => strtoupper($this->code),
                'name' => $this->name,
                'description' => $this->description,
                'unit' => $this->unit,
                'purchase_price' => $this->purchase_price,
                'sale_price' => $this->sale_price,
                'min_stock' => $this->min_stock,
                'max_stock' => $this->max_stock,
                'valuation_method' => $this->valuation_method,
                'has_serial_control' => $this->has_serial_control,
                'active' => $this->active,
            ]);

            $this->dispatch('product-saved', message: 'Producto actualizado exitosamente');
        } else {
            $this->validate();

            Product::create([
                'category_id' => $this->category_id,
                'code' => strtoupper($this->code),
                'name' => $this->name,
                'description' => $this->description,
                'unit' => $this->unit,
                'purchase_price' => $this->purchase_price,
                'sale_price' => $this->sale_price,
                'current_stock' => 0,
                'min_stock' => $this->min_stock,
                'max_stock' => $this->max_stock,
                'valuation_method' => $this->valuation_method,
                'has_serial_control' => $this->has_serial_control,
                'active' => $this->active,
            ]);

            $this->dispatch('product-saved', message: 'Producto creado exitosamente');
        }

        $this->closeModal();
    }

    /**
     * Delete product
     */
    public function delete($id)
    {
        $product = Product::findOrFail($id);

        // Verificar si tiene movimientos
        if ($product->movementDetails()->count() > 0) {
            $this->dispatch('product-error', message: 'No se puede eliminar el producto porque tiene movimientos registrados');
            return;
        }

        $product->delete();
        $this->dispatch('product-deleted', message: 'Producto eliminado exitosamente');
    }

    /**
     * Close modal
     */
    public function closeModal()
    {
        $this->modal('product-form')->close();
        $this->reset([
            'productId', 'editMode', 'category_id', 'code', 'name', 'description',
            'unit', 'purchase_price', 'sale_price', 'min_stock', 'max_stock',
            'valuation_method', 'has_serial_control', 'active'
        ]);
        $this->resetValidation();
    }

    /**
     * Render component
     */
    public function render()
    {
        $products = Product::query()
            ->with('category')
            ->when($this->search, function ($query) {
                $query->search($this->search);
            })
            ->when($this->categoryFilter, function ($query) {
                $query->byCategory($this->categoryFilter);
            })
            ->when($this->stockFilter === 'low', function ($query) {
                $query->lowStock();
            })
            ->when($this->stockFilter === 'over', function ($query) {
                $query->overStock();
            })
            ->orderBy('name')
            ->paginate(15);

        return view('livewire.products.product-index', [
            'products' => $products,
        ]);
    }
}
