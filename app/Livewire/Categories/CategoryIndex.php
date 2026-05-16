<?php

namespace App\Livewire\Categories;

use App\Models\Category;
use Livewire\Component;
use Livewire\WithPagination;
use Livewire\Attributes\Title;
use Livewire\Attributes\Validate;

#[Title('Categorías - Sistema Kardex')]
class CategoryIndex extends Component
{
    use WithPagination;

    // Propiedades de búsqueda y filtros
    public $search = '';

    // Propiedades del modal - Ya no necesitamos $showModal
    public $editMode = false;
    public $categoryId = null;

    // Propiedades del formulario
    #[Validate('required|string|max:255')]
    public $name = '';

    #[Validate('required|string|max:20|unique:categories,code')]
    public $code = '';

    #[Validate('nullable|string|max:1000')]
    public $description = '';

    #[Validate('boolean')]
    public $active = true;

    /**
     * Reset pagination when search changes
     */
    public function updatingSearch()
    {
        $this->resetPage();
    }

    /**
     * Open modal to create new category
     */
    public function create()
    {
        $this->reset(['name', 'code', 'description', 'active', 'categoryId', 'editMode']);
        $this->active = true;

        $this->modal('category-form')->show();
    }

    /**
     * Open modal to edit category
     */
    public function edit($id)
    {
        $category = Category::findOrFail($id);

        $this->categoryId = $category->id;
        $this->name = $category->name;
        $this->code = $category->code;
        $this->description = $category->description;
        $this->active = $category->active;
        $this->editMode = true;

        $this->modal('category-form')->show();
    }

    /**
     * Save category (create or update)
     */
    public function save()
    {
        if ($this->editMode) {
            $this->validate([
                'name' => 'required|string|max:255',
                'code' => 'required|string|max:20|unique:categories,code,' . $this->categoryId,
                'description' => 'nullable|string|max:1000',
                'active' => 'boolean',
            ]);

            $category = Category::findOrFail($this->categoryId);
            $category->update([
                'name' => $this->name,
                'code' => strtoupper($this->code),
                'description' => $this->description,
                'active' => $this->active,
            ]);

            $this->dispatch('category-saved', message: 'Categoría actualizada exitosamente');
        } else {
            $this->validate();

            Category::create([
                'name' => $this->name,
                'code' => strtoupper($this->code),
                'description' => $this->description,
                'active' => $this->active,
            ]);

            $this->dispatch('category-saved', message: 'Categoría creada exitosamente');
        }

        $this->closeModal();
    }

    /**
     * Delete category
     */
    public function delete($id)
    {
        $category = Category::findOrFail($id);

        // Verificar si tiene productos asociados
        if ($category->products()->count() > 0) {
            $this->dispatch('category-error', message: 'No se puede eliminar la categoría porque tiene ' . $category->products()->count() . ' productos asociados');
            return;
        }

        $category->delete();
        $this->dispatch('category-deleted', message: 'Categoría eliminada exitosamente');
    }

    /**
     * Close modal and reset form
     */
    public function closeModal()
    {
        $this->modal('category-form')->close();
        $this->reset(['name', 'code', 'description', 'active', 'categoryId', 'editMode']);
        $this->resetValidation();
    }

    /**
     * Render component
     */
    public function render()
    {
        $categories = Category::query()
            ->when($this->search, function ($query) {
                $query->search($this->search);
            })
            ->withCount('products')
            ->orderBy('name')
            ->paginate(10);

        return view('livewire.categories.category-index', [
            'categories' => $categories,
        ]);
    }
}
