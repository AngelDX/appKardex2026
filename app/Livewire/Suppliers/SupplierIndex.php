<?php

namespace App\Livewire\Suppliers;

use App\Models\Supplier;
use Livewire\Component;
use Livewire\WithPagination;
use Livewire\Attributes\Title;
use Livewire\Attributes\Validate;

#[Title('Proveedores - Sistema Kardex')]
class SupplierIndex extends Component
{
    use WithPagination;

    public $search = '';
    public $editMode = false;
    public $supplierId = null;

    #[Validate('required|string|max:20|unique:suppliers,code')]
    public $code = '';

    #[Validate('required|string|max:255')]
    public $business_name = '';

    #[Validate('nullable|string|max:255')]
    public $trade_name = '';

    #[Validate('required|in:RUC,DNI,CE')]
    public $document_type = 'RUC';

    #[Validate('required|string|max:20|unique:suppliers,document_number')]
    public $document_number = '';

    #[Validate('nullable|string|max:500')]
    public $address = '';

    #[Validate('nullable|string|max:20')]
    public $phone = '';

    #[Validate('nullable|email|max:255')]
    public $email = '';

    #[Validate('nullable|string|max:255')]
    public $contact_person = '';

    #[Validate('nullable|string|max:1000')]
    public $notes = '';

    #[Validate('boolean')]
    public $active = true;

    public $documentTypes = [
        'RUC' => 'RUC (11 dígitos)',
        'DNI' => 'DNI (8 dígitos)',
        'CE' => 'Carnet de Extranjería',
    ];

    public function updatingSearch()
    {
        $this->resetPage();
    }

    public function generateCode()
    {
        $lastSupplier = Supplier::withTrashed()->orderBy('id', 'desc')->first();
        $number = $lastSupplier ? ((int) substr($lastSupplier->code, -3)) + 1 : 1;
        $this->code = 'PROV-' . str_pad($number, 3, '0', STR_PAD_LEFT);
    }

    public function create()
    {
        $this->reset(['supplierId', 'editMode', 'code', 'business_name', 'trade_name', 'document_type', 'document_number', 'address', 'phone', 'email', 'contact_person', 'notes', 'active']);
        $this->document_type = 'RUC';
        $this->active = true;
        $this->generateCode();
        $this->modal('supplier-form')->show();
    }

    public function edit($id)
    {
        $supplier = Supplier::findOrFail($id);
        $this->supplierId = $supplier->id;
        $this->code = $supplier->code;
        $this->business_name = $supplier->business_name;
        $this->trade_name = $supplier->trade_name;
        $this->document_type = $supplier->document_type;
        $this->document_number = $supplier->document_number;
        $this->address = $supplier->address;
        $this->phone = $supplier->phone;
        $this->email = $supplier->email;
        $this->contact_person = $supplier->contact_person;
        $this->notes = $supplier->notes;
        $this->active = $supplier->active;
        $this->editMode = true;
        $this->modal('supplier-form')->show();
    }

    public function save()
    {
        if ($this->editMode) {
            $this->validate([
                'code' => 'required|string|max:20|unique:suppliers,code,' . $this->supplierId,
                'business_name' => 'required|string|max:255',
                'trade_name' => 'nullable|string|max:255',
                'document_type' => 'required|in:RUC,DNI,CE',
                'document_number' => 'required|string|max:20|unique:suppliers,document_number,' . $this->supplierId,
                'address' => 'nullable|string|max:500',
                'phone' => 'nullable|string|max:20',
                'email' => 'nullable|email|max:255',
                'contact_person' => 'nullable|string|max:255',
                'notes' => 'nullable|string|max:1000',
                'active' => 'boolean',
            ]);

            $supplier = Supplier::findOrFail($this->supplierId);
            $supplier->update([
                'code' => strtoupper($this->code),
                'business_name' => $this->business_name,
                'trade_name' => $this->trade_name,
                'document_type' => $this->document_type,
                'document_number' => $this->document_number,
                'address' => $this->address,
                'phone' => $this->phone,
                'email' => $this->email,
                'contact_person' => $this->contact_person,
                'notes' => $this->notes,
                'active' => $this->active,
            ]);

            $this->dispatch('supplier-saved', message: 'Proveedor actualizado exitosamente');
        } else {
            $this->validate();

            Supplier::create([
                'code' => strtoupper($this->code),
                'business_name' => $this->business_name,
                'trade_name' => $this->trade_name,
                'document_type' => $this->document_type,
                'document_number' => $this->document_number,
                'address' => $this->address,
                'phone' => $this->phone,
                'email' => $this->email,
                'contact_person' => $this->contact_person,
                'notes' => $this->notes,
                'active' => $this->active,
            ]);

            $this->dispatch('supplier-saved', message: 'Proveedor creado exitosamente');
        }

        $this->closeModal();
    }

    public function delete($id)
    {
        $supplier = Supplier::findOrFail($id);

        // TODO: Descomentar cuando se cree la tabla movements
        // if ($supplier->movements()->count() > 0) {
        //     $this->dispatch('supplier-error', message: 'No se puede eliminar el proveedor porque tiene movimientos registrados');
        //     return;
        // }

        $supplier->delete();
        $this->dispatch('supplier-deleted', message: 'Proveedor eliminado exitosamente');
    }

    public function closeModal()
    {
        $this->modal('supplier-form')->close();
        $this->reset(['supplierId', 'editMode', 'code', 'business_name', 'trade_name', 'document_type', 'document_number', 'address', 'phone', 'email', 'contact_person', 'notes', 'active']);
        $this->resetValidation();
    }

    public function render()
    {
        $suppliers = Supplier::query()
            ->when($this->search, fn($q) => $q->search($this->search))
            ->orderBy('business_name')
            ->paginate(15);

        return view('livewire.suppliers.supplier-index', ['suppliers' => $suppliers]);
    }
}
