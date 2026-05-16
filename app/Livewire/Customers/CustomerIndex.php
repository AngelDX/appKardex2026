<?php

namespace App\Livewire\Customers;

use App\Models\Customer;
use Livewire\Component;
use Livewire\WithPagination;
use Livewire\Attributes\Title;
use Livewire\Attributes\Validate;

#[Title('Clientes - Sistema Kardex')]
class CustomerIndex extends Component
{
    use WithPagination;

    public $search = '';
    public $editMode = false;
    public $customerId = null;

    #[Validate('required|string|max:20|unique:customers,code')]
    public $code = '';

    #[Validate('required|string|max:255')]
    public $business_name = '';

    #[Validate('nullable|string|max:255')]
    public $trade_name = '';

    #[Validate('required|in:DNI,RUC,CE,PASAPORTE')]
    public $document_type = 'DNI';

    #[Validate('required|string|max:20|unique:customers,document_number')]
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
        'DNI' => 'DNI (8 dígitos)',
        'RUC' => 'RUC (11 dígitos)',
        'CE' => 'Carnet de Extranjería',
        'PASAPORTE' => 'Pasaporte',
    ];

    public function updatingSearch()
    {
        $this->resetPage();
    }

    public function generateCode()
    {
        $lastCustomer = Customer::withTrashed()->orderBy('id', 'desc')->first();
        $number = $lastCustomer ? ((int) substr($lastCustomer->code, -3)) + 1 : 1;
        $this->code = 'CLI-' . str_pad($number, 3, '0', STR_PAD_LEFT);
    }

    public function create()
    {
        $this->reset(['customerId', 'editMode', 'code', 'business_name', 'trade_name', 'document_type', 'document_number', 'address', 'phone', 'email', 'contact_person', 'notes', 'active']);
        $this->document_type = 'DNI';
        $this->active = true;
        $this->generateCode();
        $this->modal('customer-form')->show();
    }

    public function edit($id)
    {
        $customer = Customer::findOrFail($id);
        $this->customerId = $customer->id;
        $this->code = $customer->code;
        $this->business_name = $customer->business_name;
        $this->trade_name = $customer->trade_name;
        $this->document_type = $customer->document_type;
        $this->document_number = $customer->document_number;
        $this->address = $customer->address;
        $this->phone = $customer->phone;
        $this->email = $customer->email;
        $this->contact_person = $customer->contact_person;
        $this->notes = $customer->notes;
        $this->active = $customer->active;
        $this->editMode = true;
        $this->modal('customer-form')->show();
    }

    public function save()
    {
        if ($this->editMode) {
            $this->validate([
                'code' => 'required|string|max:20|unique:customers,code,' . $this->customerId,
                'business_name' => 'required|string|max:255',
                'trade_name' => 'nullable|string|max:255',
                'document_type' => 'required|in:DNI,RUC,CE,PASAPORTE',
                'document_number' => 'required|string|max:20|unique:customers,document_number,' . $this->customerId,
                'address' => 'nullable|string|max:500',
                'phone' => 'nullable|string|max:20',
                'email' => 'nullable|email|max:255',
                'contact_person' => 'nullable|string|max:255',
                'notes' => 'nullable|string|max:1000',
                'active' => 'boolean',
            ]);

            $customer = Customer::findOrFail($this->customerId);
            $customer->update([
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

            $this->dispatch('customer-saved', message: 'Cliente actualizado exitosamente');
        } else {
            $this->validate();

            Customer::create([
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

            $this->dispatch('customer-saved', message: 'Cliente creado exitosamente');
        }

        $this->closeModal();
    }

    public function delete($id)
    {
        $customer = Customer::findOrFail($id);

        // TODO: Descomentar cuando se cree la tabla movements
        // if ($customer->movements()->count() > 0) {
        //     $this->dispatch('customer-error', message: 'No se puede eliminar el cliente porque tiene movimientos registrados');
        //     return;
        // }

        $customer->delete();
        $this->dispatch('customer-deleted', message: 'Cliente eliminado exitosamente');
    }

    public function closeModal()
    {
        $this->modal('customer-form')->close();
        $this->reset(['customerId', 'editMode', 'code', 'business_name', 'trade_name', 'document_type', 'document_number', 'address', 'phone', 'email', 'contact_person', 'notes', 'active']);
        $this->resetValidation();
    }

    public function render()
    {
        $customers = Customer::query()
            ->when($this->search, fn($q) => $q->search($this->search))
            ->orderBy('business_name')
            ->paginate(15);

        return view('livewire.customers.customer-index', ['customers' => $customers]);
    }
}
