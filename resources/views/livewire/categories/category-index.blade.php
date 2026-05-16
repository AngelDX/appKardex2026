<div class="space-y-6">
    {{-- Header --}}
    <div class="flex items-center justify-between">
        <div>
            <flux:heading size="xl">Categorías</flux:heading>
            <flux:subheading>Gestiona las categorías de productos</flux:subheading>
        </div>
        <flux:button icon="plus" wire:click="create" class="bg-indigo-600 hover:bg-indigo-700 dark:bg-indigo-500 dark:hover:bg-indigo-600 text-white">
            Nueva Categoría
        </flux:button>
    </div>

    {{-- Search Bar --}}
    <div>
        <flux:input
            wire:model.live.debounce.300ms="search"
            placeholder="Buscar por nombre o código..."
            class="w-full"
        />
    </div>

    {{-- Categories Table - Desktop --}}
    <div class="hidden md:block bg-white dark:bg-zinc-800 rounded-lg shadow-sm dark:shadow-zinc-900/50 border border-gray-200 dark:border-zinc-700 overflow-hidden">
        <div class="overflow-x-auto">
            <table class="min-w-full divide-y divide-gray-200 dark:divide-zinc-700">
                <thead class="bg-gray-50 dark:bg-zinc-900/50">
                    <tr>
                        <th scope="col" class="px-6 py-3 text-left text-xs font-medium text-gray-500 dark:text-zinc-400 uppercase tracking-wider">
                            Código
                        </th>
                        <th scope="col" class="px-6 py-3 text-left text-xs font-medium text-gray-500 dark:text-zinc-400 uppercase tracking-wider">
                            Nombre
                        </th>
                        <th scope="col" class="px-6 py-3 text-left text-xs font-medium text-gray-500 dark:text-zinc-400 uppercase tracking-wider">
                            Descripción
                        </th>
                        <th scope="col" class="px-6 py-3 text-center text-xs font-medium text-gray-500 dark:text-zinc-400 uppercase tracking-wider">
                            Productos
                        </th>
                        <th scope="col" class="px-6 py-3 text-center text-xs font-medium text-gray-500 dark:text-zinc-400 uppercase tracking-wider">
                            Estado
                        </th>
                        <th scope="col" class="px-6 py-3 text-center text-xs font-medium text-gray-500 dark:text-zinc-400 uppercase tracking-wider">
                            Acciones
                        </th>
                    </tr>
                </thead>
                <tbody class="bg-white dark:bg-zinc-800 divide-y divide-gray-200 dark:divide-zinc-700">
                    @forelse ($categories as $category)
                        <tr class="hover:bg-gray-50 dark:hover:bg-zinc-700/50 transition-colors">
                            <td class="px-6 py-4 whitespace-nowrap">
                                <span class="font-mono text-sm font-semibold text-indigo-600 dark:text-indigo-400">
                                    {{ $category->code }}
                                </span>
                            </td>
                            <td class="px-6 py-4 whitespace-nowrap">
                                <span class="font-medium text-gray-900 dark:text-zinc-100">
                                    {{ $category->name }}
                                </span>
                            </td>
                            <td class="px-6 py-4">
                                <span class="text-sm text-gray-600 dark:text-zinc-400">
                                    {{ Str::limit($category->description, 60) }}
                                </span>
                            </td>
                            <td class="px-6 py-4 text-center">
                                <span class="inline-flex items-center px-2.5 py-0.5 rounded-full text-xs font-medium bg-indigo-100 dark:bg-indigo-500/20 text-indigo-800 dark:text-indigo-300">
                                    {{ $category->products_count }}
                                </span>
                            </td>
                            <td class="px-6 py-4 text-center">
                                @if($category->active)
                                    <span class="inline-flex items-center px-2.5 py-0.5 rounded-full text-xs font-medium bg-green-100 dark:bg-green-500/20 text-green-800 dark:text-green-300">
                                        Activo
                                    </span>
                                @else
                                    <span class="inline-flex items-center px-2.5 py-0.5 rounded-full text-xs font-medium bg-gray-100 dark:bg-zinc-700 text-gray-800 dark:text-zinc-300">
                                        Inactivo
                                    </span>
                                @endif
                            </td>
                            <td class="px-6 py-4 text-center">
                                <div class="flex items-center justify-center gap-2">
                                    <flux:button
                                        icon="pencil"
                                        wire:click="edit({{ $category->id }})"
                                        class="p-1 text-indigo-600 hover:text-indigo-800 dark:text-indigo-400 dark:hover:text-indigo-300 hover:bg-indigo-50 dark:hover:bg-indigo-500/10 rounded transition-colors"
                                    />
                                    <flux:button
                                        icon="trash"
                                        x-on:click="confirmDelete({{ $category->id }})"
                                        class="p-1 text-red-600 hover:text-red-800 dark:text-red-400 dark:hover:text-red-300 hover:bg-red-50 dark:hover:bg-red-500/10 rounded transition-colors"
                                    />
                                </div>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="6" class="px-6 py-12 text-center">
                                <svg class="mx-auto h-12 w-12 text-gray-400 dark:text-zinc-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 7v10a2 2 0 002 2h14a2 2 0 002-2V9a2 2 0 00-2-2h-6l-2-2H5a2 2 0 00-2 2z"/>
                                </svg>
                                <flux:heading class="mt-2 text-gray-500 dark:text-zinc-400">No se encontraron categorías</flux:heading>
                                <flux:subheading class="text-gray-400 dark:text-zinc-500">Comienza creando una nueva categoría</flux:subheading>
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>

    {{-- Categories Cards - Mobile --}}
    <div class="md:hidden space-y-4">
        @forelse ($categories as $category)
            <div class="bg-white dark:bg-zinc-800 rounded-lg shadow-sm dark:shadow-zinc-900/50 border border-gray-200 dark:border-zinc-700 p-4">
                {{-- Header --}}
                <div class="flex items-start justify-between mb-3">
                    <div class="flex-1">
                        <div class="flex items-center gap-2 mb-1">
                            <span class="font-mono text-xs font-semibold text-indigo-600 dark:text-indigo-400">
                                {{ $category->code }}
                            </span>
                            @if($category->active)
                                <span class="inline-flex items-center px-2 py-0.5 rounded-full text-xs font-medium bg-green-100 dark:bg-green-500/20 text-green-800 dark:text-green-300">
                                    Activo
                                </span>
                            @else
                                <span class="inline-flex items-center px-2 py-0.5 rounded-full text-xs font-medium bg-gray-100 dark:bg-zinc-700 text-gray-800 dark:text-zinc-300">
                                    Inactivo
                                </span>
                            @endif
                        </div>
                        <h3 class="font-semibold text-gray-900 dark:text-zinc-100">
                            {{ $category->name }}
                        </h3>
                    </div>
                </div>

                {{-- Description --}}
                @if($category->description)
                    <p class="text-sm text-gray-600 dark:text-zinc-400 mb-3">
                        {{ Str::limit($category->description, 100) }}
                    </p>
                @endif

                {{-- Stats & Actions --}}
                <div class="flex items-center justify-between pt-3 border-t border-gray-200 dark:border-zinc-700">
                    <div class="flex items-center gap-2">
                        <svg class="w-4 h-4 text-gray-400 dark:text-zinc-500" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M20 7l-8-4-8 4m16 0l-8 4m8-4v10l-8 4m0-10L4 7m8 4v10M4 7v10l8 4"/>
                        </svg>
                        <span class="text-sm text-gray-600 dark:text-zinc-400">
                            {{ $category->products_count }} {{ Str::plural('producto', $category->products_count) }}
                        </span>
                    </div>

                    <div class="flex items-center gap-2">
                        <flux:button
                            icon="pencil"
                            wire:click="edit({{ $category->id }})"
                            class="p-2 text-indigo-600 hover:text-indigo-800 dark:text-indigo-400 dark:hover:text-indigo-300 hover:bg-indigo-50 dark:hover:bg-indigo-500/10 rounded transition-colors"
                        />
                        <flux:button
                            icon="trash"
                            x-on:click="confirmDelete({{ $category->id }})"
                            class="p-2 text-red-600 hover:text-red-800 dark:text-red-400 dark:hover:text-red-300 hover:bg-red-50 dark:hover:bg-red-500/10 rounded transition-colors"
                        />
                    </div>
                </div>
            </div>
        @empty
            <div class="bg-white dark:bg-zinc-800 rounded-lg shadow-sm dark:shadow-zinc-900/50 border border-gray-200 dark:border-zinc-700 p-12 text-center">
                <svg class="mx-auto h-12 w-12 text-gray-400 dark:text-zinc-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 7v10a2 2 0 002 2h14a2 2 0 002-2V9a2 2 0 00-2-2h-6l-2-2H5a2 2 0 00-2 2z"/>
                </svg>
                <flux:heading class="mt-2 text-gray-500 dark:text-zinc-400">No se encontraron categorías</flux:heading>
                <flux:subheading class="text-gray-400 dark:text-zinc-500">Comienza creando una nueva categoría</flux:subheading>
            </div>
        @endforelse
    </div>

    {{-- Pagination --}}
    <div>
        {{ $categories->links() }}
    </div>

    {{-- Create/Edit Modal --}}
    <flux:modal name="category-form" class="md:w-96" variant="flyout">
        <form wire:submit="save" class="space-y-6">
            <div>
                <flux:heading size="lg">{{ $editMode ? 'Editar Categoría' : 'Nueva Categoría' }}</flux:heading>
                <flux:subheading>Complete los datos de la categoría</flux:subheading>
            </div>

            <flux:separator />

            {{-- Code --}}
            <div>
                <flux:label>
                    Código <span class="text-red-500">*</span>
                </flux:label>
                <flux:input
                    wire:model="code"
                    placeholder="Ej: SENS, MOT, MCU"
                    class="uppercase"
                />
                @error('code')
                    <p class="mt-1 text-sm text-red-600 dark:text-red-400">{{ $message }}</p>
                @enderror
                <flux:subheading class="mt-1">Código único para identificar la categoría</flux:subheading>
            </div>

            {{-- Name --}}
            <div>
                <flux:label>
                    Nombre <span class="text-red-500">*</span>
                </flux:label>
                <flux:input
                    wire:model="name"
                    placeholder="Nombre de la categoría"
                />
                @error('name')
                    <p class="mt-1 text-sm text-red-600 dark:text-red-400">{{ $message }}</p>
                @enderror
            </div>

            {{-- Description --}}
            <div>
                <flux:label>Descripción</flux:label>
                <textarea
                    wire:model="description"
                    placeholder="Descripción opcional de la categoría"
                    rows="3"
                    class="mt-1 w-full rounded-lg border-0 bg-white dark:bg-white/5 px-3 py-2 text-sm text-zinc-900 dark:text-white shadow-sm ring-1 ring-inset ring-zinc-950/10 dark:ring-white/10 placeholder:text-zinc-500 dark:placeholder:text-zinc-400 focus:ring-2 focus:ring-indigo-600 dark:focus:ring-indigo-500 disabled:cursor-not-allowed disabled:bg-zinc-950/5 disabled:text-zinc-600 dark:disabled:bg-white/[2.5%] dark:disabled:text-white/40 resize-none"
                ></textarea>
                @error('description')
                    <p class="mt-1 text-sm text-red-600 dark:text-red-400">{{ $message }}</p>
                @enderror
            </div>

            {{-- Active --}}
            <div class="flex items-start gap-3">
                <flux:checkbox wire:model="active" />
                <div class="flex-1">
                    <flux:label>Categoría activa</flux:label>
                    <flux:subheading>Las categorías inactivas no estarán disponibles para nuevos productos</flux:subheading>
                </div>
            </div>

            <flux:separator />

            {{-- Actions --}}
            <div class="flex gap-2">
                <flux:spacer />
                <flux:button type="button" variant="ghost" wire:click="closeModal">
                    Cancelar
                </flux:button>
                <flux:button type="submit" variant="primary" class="bg-indigo-600 hover:bg-indigo-700 dark:bg-indigo-500 dark:hover:bg-indigo-600">
                    {{ $editMode ? 'Actualizar' : 'Guardar' }}
                </flux:button>
            </div>
        </form>
    </flux:modal>
</div>

@script
<script>
    // Función para confirmar eliminación
    window.confirmDelete = function(id) {
        Swal.fire({
            title: '¿Estás seguro?',
            text: "Esta acción no se puede deshacer",
            icon: 'warning',
            showCancelButton: true,
            confirmButtonColor: '#dc2626',
            cancelButtonColor: '#6b7280',
            confirmButtonText: 'Sí, eliminar',
            cancelButtonText: 'Cancelar',
            background: document.documentElement.classList.contains('dark') ? '#27272a' : '#ffffff',
            color: document.documentElement.classList.contains('dark') ? '#fafafa' : '#000000'
        }).then((result) => {
            if (result.isConfirmed) {
                $wire.delete(id);
            }
        });
    };

    // Evento: Categoría guardada
    $wire.on('category-saved', (event) => {
        Swal.fire({
            icon: 'success',
            title: '¡Éxito!',
            text: event.message,
            showConfirmButton: false,
            timer: 3000,
            toast: true,
            position: 'top-end',
            background: document.documentElement.classList.contains('dark') ? '#27272a' : '#ffffff',
            color: document.documentElement.classList.contains('dark') ? '#fafafa' : '#000000'
        });
    });

    // Evento: Categoría eliminada
    $wire.on('category-deleted', (event) => {
        Swal.fire({
            icon: 'success',
            title: '¡Eliminado!',
            text: event.message,
            showConfirmButton: false,
            timer: 3000,
            toast: true,
            position: 'top-end',
            background: document.documentElement.classList.contains('dark') ? '#27272a' : '#ffffff',
            color: document.documentElement.classList.contains('dark') ? '#fafafa' : '#000000'
        });
    });

    // Evento: Error
    $wire.on('category-error', (event) => {
        Swal.fire({
            icon: 'error',
            title: 'Error',
            text: event.message,
            confirmButtonColor: '#4f46e5',
            background: document.documentElement.classList.contains('dark') ? '#27272a' : '#ffffff',
            color: document.documentElement.classList.contains('dark') ? '#fafafa' : '#000000'
        });
    });
</script>
@endscript
