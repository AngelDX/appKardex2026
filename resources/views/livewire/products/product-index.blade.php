<div class="space-y-6">
    {{-- Header --}}
    <div class="flex items-center justify-between">
        <div>
            <flux:heading size="xl">Productos</flux:heading>
            <flux:subheading>Gestiona el catálogo de productos de IoT y robótica</flux:subheading>
        </div>
        <flux:button icon="plus" wire:click="create" class="bg-indigo-600 hover:bg-indigo-700 dark:bg-indigo-500 dark:hover:bg-indigo-600 text-white">
            Nuevo Producto
        </flux:button>
    </div>

    {{-- Filters --}}
    <div class="bg-white dark:bg-zinc-800 rounded-lg shadow-sm dark:shadow-zinc-900/50 border border-gray-200 dark:border-zinc-700 p-4">
        <div class="grid grid-cols-1 md:grid-cols-3 gap-4">
            <flux:input
                icon="magnifying-glass"
                wire:model.live.debounce.300ms="search"
                placeholder="Buscar por nombre o código..."
            />

            <select
                wire:model.live="categoryFilter"
                class="rounded-lg border-0 bg-white dark:bg-white/5 px-3 py-2 text-sm text-zinc-900 dark:text-white shadow-sm ring-1 ring-inset ring-zinc-950/10 dark:ring-white/10 focus:ring-2 focus:ring-indigo-600 dark:focus:ring-indigo-500"
            >
                <option value="">Todas las categorías</option>
                @foreach($this->categories as $category)
                    <option value="{{ $category->id }}">{{ $category->name }}</option>
                @endforeach
            </select>

            <select
                wire:model.live="stockFilter"
                class="rounded-lg border-0 bg-white dark:bg-white/5 px-3 py-2 text-sm text-zinc-900 dark:text-white shadow-sm ring-1 ring-inset ring-zinc-950/10 dark:ring-white/10 focus:ring-2 focus:ring-indigo-600 dark:focus:ring-indigo-500"
            >
                <option value="all">Todos los stocks</option>
                <option value="low">Stock bajo</option>
                <option value="over">Sobre stock</option>
            </select>
        </div>
    </div>

    {{-- Products Table - Desktop --}}
    <div class="hidden md:block bg-white dark:bg-zinc-800 rounded-lg shadow-sm dark:shadow-zinc-900/50 border border-gray-200 dark:border-zinc-700 overflow-hidden">
        <div class="overflow-x-auto">
            <table class="min-w-full divide-y divide-gray-200 dark:divide-zinc-700">
                <thead class="bg-gray-50 dark:bg-zinc-900/50">
                    <tr>
                        <th scope="col" class="px-6 py-3 text-left text-xs font-medium text-gray-500 dark:text-zinc-400 uppercase tracking-wider">Código</th>
                        <th scope="col" class="px-6 py-3 text-left text-xs font-medium text-gray-500 dark:text-zinc-400 uppercase tracking-wider">Producto</th>
                        <th scope="col" class="px-6 py-3 text-left text-xs font-medium text-gray-500 dark:text-zinc-400 uppercase tracking-wider">Categoría</th>
                        <th scope="col" class="px-6 py-3 text-right text-xs font-medium text-gray-500 dark:text-zinc-400 uppercase tracking-wider">Stock</th>
                        <th scope="col" class="px-6 py-3 text-center text-xs font-medium text-gray-500 dark:text-zinc-400 uppercase tracking-wider">Método</th>
                        <th scope="col" class="px-6 py-3 text-right text-xs font-medium text-gray-500 dark:text-zinc-400 uppercase tracking-wider">P. Venta</th>
                        <th scope="col" class="px-6 py-3 text-center text-xs font-medium text-gray-500 dark:text-zinc-400 uppercase tracking-wider">Estado</th>
                        <th scope="col" class="px-6 py-3 text-center text-xs font-medium text-gray-500 dark:text-zinc-400 uppercase tracking-wider">Acciones</th>
                    </tr>
                </thead>
                <tbody class="bg-white dark:bg-zinc-800 divide-y divide-gray-200 dark:divide-zinc-700">
                    @forelse ($products as $product)
                        <tr class="hover:bg-gray-50 dark:hover:bg-zinc-700/50 transition-colors">
                            <td class="px-6 py-4 whitespace-nowrap">
                                <div class="flex items-center gap-2">
                                    <span class="font-mono text-sm font-semibold text-indigo-600 dark:text-indigo-400">{{ $product->code }}</span>
                                    @if($product->has_serial_control)
                                        <span class="inline-flex items-center px-1.5 py-0.5 rounded text-xs font-medium bg-indigo-100 dark:bg-indigo-500/20 text-indigo-800 dark:text-indigo-300">
                                            <svg class="w-3 h-3" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4v1m6 11h2m-6 0h-2v4m0-11v3m0 0h.01M12 12h4.01M16 20h4M4 12h4m12 0h.01M5 8h2a1 1 0 001-1V5a1 1 0 00-1-1H5a1 1 0 00-1 1v2a1 1 0 001 1zm12 0h2a1 1 0 001-1V5a1 1 0 00-1-1h-2a1 1 0 00-1 1v2a1 1 0 001 1zM5 20h2a1 1 0 001-1v-2a1 1 0 00-1-1H5a1 1 0 00-1 1v2a1 1 0 001 1z"/></svg>
                                        </span>
                                    @endif
                                </div>
                            </td>
                            <td class="px-6 py-4">
                                <div>
                                    <p class="font-medium text-gray-900 dark:text-zinc-100">{{ $product->name }}</p>
                                    @if($product->description)
                                        <p class="text-xs text-gray-500 dark:text-zinc-400 mt-1">{{ Str::limit($product->description, 50) }}</p>
                                    @endif
                                </div>
                            </td>
                            <td class="px-6 py-4 whitespace-nowrap">
                                <span class="text-sm text-gray-600 dark:text-zinc-400">{{ $product->category->name }}</span>
                            </td>
                            <td class="px-6 py-4 text-right">
                                <div>
                                    <p class="font-semibold {{ $product->stock_status === 'low' ? 'text-red-600 dark:text-red-400' : ($product->stock_status === 'over' ? 'text-orange-600 dark:text-orange-400' : 'text-green-600 dark:text-green-400') }}">
                                        {{ number_format($product->current_stock, 2) }} {{ $product->unit }}
                                    </p>
                                    <p class="text-xs text-gray-500 dark:text-zinc-400">
                                        Min: {{ number_format($product->min_stock, 2) }}
                                        @if($product->max_stock) | Max: {{ number_format($product->max_stock, 2) }} @endif
                                    </p>
                                </div>
                            </td>
                            <td class="px-6 py-4 text-center">
                                <span class="inline-flex items-center px-2.5 py-0.5 rounded-full text-xs font-medium {{ $product->valuation_method === 'fifo' ? 'bg-indigo-100 dark:bg-indigo-500/20 text-indigo-800 dark:text-indigo-300' : 'bg-purple-100 dark:bg-purple-500/20 text-purple-800 dark:text-purple-300' }}">
                                    {{ $product->valuation_method_name }}
                                </span>
                            </td>
                            <td class="px-6 py-4 text-right">
                                <span class="font-semibold text-gray-900 dark:text-zinc-100">S/ {{ number_format($product->sale_price, 2) }}</span>
                            </td>
                            <td class="px-6 py-4 text-center">
                                @if($product->active)
                                    <span class="inline-flex items-center px-2.5 py-0.5 rounded-full text-xs font-medium bg-green-100 dark:bg-green-500/20 text-green-800 dark:text-green-300">Activo</span>
                                @else
                                    <span class="inline-flex items-center px-2.5 py-0.5 rounded-full text-xs font-medium bg-gray-100 dark:bg-zinc-700 text-gray-800 dark:text-zinc-300">Inactivo</span>
                                @endif
                            </td>
                            <td class="px-6 py-4 text-center">
                                <div class="flex items-center justify-center gap-2">
                                    <flux:button icon="pencil" wire:click="edit({{ $product->id }})" class="p-1 text-indigo-600 hover:text-indigo-800 dark:text-indigo-400 dark:hover:text-indigo-300 hover:bg-indigo-50 dark:hover:bg-indigo-500/10 rounded transition-colors" />
                                    <flux:button icon="trash" x-on:click="confirmDelete({{ $product->id }})" class="p-1 text-red-600 hover:text-red-800 dark:text-red-400 dark:hover:text-red-300 hover:bg-red-50 dark:hover:bg-red-500/10 rounded transition-colors" />
                                </div>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="8" class="px-6 py-12 text-center">
                                <svg class="mx-auto h-12 w-12 text-gray-400 dark:text-zinc-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M20 7l-8-4-8 4m16 0l-8 4m8-4v10l-8 4m0-10L4 7m8 4v10M4 7v10l8 4"/>
                                </svg>
                                <flux:heading class="mt-2 text-gray-500 dark:text-zinc-400">No se encontraron productos</flux:heading>
                                <flux:subheading class="text-gray-400 dark:text-zinc-500">Comienza agregando tu primer producto</flux:subheading>
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>

    {{-- Products Cards - Mobile --}}
    <div class="md:hidden space-y-4">
        @forelse ($products as $product)
            <div class="bg-white dark:bg-zinc-800 rounded-lg shadow-sm dark:shadow-zinc-900/50 border border-gray-200 dark:border-zinc-700 p-4">
                <div class="flex items-start justify-between mb-3">
                    <div class="flex-1">
                        <div class="flex items-center flex-wrap gap-2 mb-1">
                            <span class="font-mono text-xs font-semibold text-indigo-600 dark:text-indigo-400">{{ $product->code }}</span>
                            @if($product->has_serial_control)
                                <span class="inline-flex items-center px-1.5 py-0.5 rounded text-xs font-medium bg-indigo-100 dark:bg-indigo-500/20 text-indigo-800 dark:text-indigo-300">Serie</span>
                            @endif
                            @if($product->active)
                                <span class="inline-flex items-center px-2 py-0.5 rounded-full text-xs font-medium bg-green-100 dark:bg-green-500/20 text-green-800 dark:text-green-300">Activo</span>
                            @else
                                <span class="inline-flex items-center px-2 py-0.5 rounded-full text-xs font-medium bg-gray-100 dark:bg-zinc-700 text-gray-800 dark:text-zinc-300">Inactivo</span>
                            @endif
                        </div>
                        <h3 class="font-semibold text-gray-900 dark:text-zinc-100">{{ $product->name }}</h3>
                        <p class="text-xs text-gray-500 dark:text-zinc-400">{{ $product->category->name }}</p>
                    </div>
                </div>

                @if($product->description)
                    <p class="text-sm text-gray-600 dark:text-zinc-400 mb-3">{{ Str::limit($product->description, 80) }}</p>
                @endif

                <div class="grid grid-cols-2 gap-3 mb-3">
                    <div>
                        <span class="text-xs text-gray-500 dark:text-zinc-400">Stock</span>
                        <p class="text-sm font-semibold {{ $product->stock_status === 'low' ? 'text-red-600 dark:text-red-400' : 'text-gray-900 dark:text-zinc-100' }}">
                            {{ number_format($product->current_stock, 2) }} {{ $product->unit }}
                        </p>
                    </div>
                    <div>
                        <span class="text-xs text-gray-500 dark:text-zinc-400">P. Venta</span>
                        <p class="text-sm font-semibold text-gray-900 dark:text-zinc-100">S/ {{ number_format($product->sale_price, 2) }}</p>
                    </div>
                </div>

                <div class="flex items-center justify-between pt-3 border-t border-gray-200 dark:border-zinc-700">
                    <span class="text-xs px-2 py-1 rounded {{ $product->valuation_method === 'fifo' ? 'bg-indigo-100 dark:bg-indigo-500/20 text-indigo-800 dark:text-indigo-300' : 'bg-purple-100 dark:bg-purple-500/20 text-purple-800 dark:text-purple-300' }}">
                        {{ $product->valuation_method_name }}
                    </span>
                    <div class="flex items-center gap-2">
                        <flux:button icon="pencil" wire:click="edit({{ $product->id }})" class="p-2 text-indigo-600 hover:text-indigo-800 dark:text-indigo-400 dark:hover:text-indigo-300 hover:bg-indigo-50 dark:hover:bg-indigo-500/10 rounded transition-colors" />
                        <flux:button icon="trash" x-on:click="confirmDelete({{ $product->id }})" class="p-2 text-red-600 hover:text-red-800 dark:text-red-400 dark:hover:text-red-300 hover:bg-red-50 dark:hover:bg-red-500/10 rounded transition-colors" />
                    </div>
                </div>
            </div>
        @empty
            <div class="bg-white dark:bg-zinc-800 rounded-lg shadow-sm border p-12 text-center">
                <svg class="mx-auto h-12 w-12 text-gray-400 dark:text-zinc-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M20 7l-8-4-8 4m16 0l-8 4m8-4v10l-8 4m0-10L4 7m8 4v10M4 7v10l8 4"/>
                </svg>
                <flux:heading class="mt-2 text-gray-500 dark:text-zinc-400">No se encontraron productos</flux:heading>
                <flux:subheading class="text-gray-400 dark:text-zinc-500">Comienza agregando tu primer producto</flux:subheading>
            </div>
        @endforelse
    </div>

    {{-- Pagination --}}
    <div>{{ $products->links() }}</div>

    {{-- Modal --}}
    <flux:modal name="product-form" class="md:w-[600px]" variant="flyout">
        <form wire:submit="save" class="space-y-6">
            <div>
                <flux:heading size="lg">{{ $editMode ? 'Editar Producto' : 'Nuevo Producto' }}</flux:heading>
                <flux:subheading>Complete la información del producto</flux:subheading>
            </div>

            <flux:separator />

            {{-- Category & Code --}}
            <div class="grid grid-cols-2 gap-4">
                <div>
                    <flux:label>Categoría <span class="text-red-500">*</span></flux:label>
                    <select
                        wire:model="category_id"
                        class="mt-1 w-full rounded-lg border-0 bg-white dark:bg-white/5 px-3 py-2 text-sm text-zinc-900 dark:text-white shadow-sm ring-1 ring-inset ring-zinc-950/10 dark:ring-white/10 focus:ring-2 focus:ring-indigo-600 dark:focus:ring-indigo-500"
                    >
                        <option value="">Seleccione...</option>
                        @foreach($this->categories as $category)
                            <option value="{{ $category->id }}">{{ $category->name }}</option>
                        @endforeach
                    </select>
                    @error('category_id') <p class="mt-1 text-sm text-red-600 dark:text-red-400">{{ $message }}</p> @enderror
                </div>

                <div>
                    <flux:label>Código <span class="text-red-500">*</span></flux:label>
                    <flux:input wire:model="code" placeholder="PROD-001" class="uppercase" />
                    @error('code') <p class="mt-1 text-sm text-red-600 dark:text-red-400">{{ $message }}</p> @enderror
                </div>
            </div>

            {{-- Name --}}
            <div>
                <flux:label>Nombre del Producto <span class="text-red-500">*</span></flux:label>
                <flux:input wire:model="name" placeholder="Arduino UNO, Sensor DHT11, etc." />
                @error('name') <p class="mt-1 text-sm text-red-600 dark:text-red-400">{{ $message }}</p> @enderror
            </div>

            {{-- Description --}}
            <div>
                <flux:label>Descripción</flux:label>
                <textarea
                    wire:model="description"
                    placeholder="Descripción detallada del producto"
                    rows="2"
                    class="mt-1 w-full rounded-lg border-0 bg-white dark:bg-white/5 px-3 py-2 text-sm text-zinc-900 dark:text-white shadow-sm ring-1 ring-inset ring-zinc-950/10 dark:ring-white/10 placeholder:text-zinc-500 dark:placeholder:text-zinc-400 focus:ring-2 focus:ring-indigo-600 dark:focus:ring-indigo-500 resize-none"
                ></textarea>
                @error('description') <p class="mt-1 text-sm text-red-600 dark:text-red-400">{{ $message }}</p> @enderror
            </div>

            {{-- Unit, Purchase Price, Sale Price --}}
            <div class="grid grid-cols-3 gap-4">
                <div>
                    <flux:label>Unidad <span class="text-red-500">*</span></flux:label>
                    <select
                        wire:model="unit"
                        class="mt-1 w-full rounded-lg border-0 bg-white dark:bg-white/5 px-3 py-2 text-sm text-zinc-900 dark:text-white shadow-sm ring-1 ring-inset ring-zinc-950/10 dark:ring-white/10 focus:ring-2 focus:ring-indigo-600 dark:focus:ring-indigo-500"
                    >
                        @foreach($units as $value => $label)
                            <option value="{{ $value }}">{{ $label }}</option>
                        @endforeach
                    </select>
                    @error('unit') <p class="mt-1 text-sm text-red-600 dark:text-red-400">{{ $message }}</p> @enderror
                </div>

                <div>
                    <flux:label>P. Compra (S/) <span class="text-red-500">*</span></flux:label>
                    <flux:input type="number" step="0.01" wire:model="purchase_price" placeholder="0.00" />
                    @error('purchase_price') <p class="mt-1 text-sm text-red-600 dark:text-red-400">{{ $message }}</p> @enderror
                </div>

                <div>
                    <flux:label>P. Venta (S/) <span class="text-red-500">*</span></flux:label>
                    <flux:input type="number" step="0.01" wire:model="sale_price" placeholder="0.00" />
                    @error('sale_price') <p class="mt-1 text-sm text-red-600 dark:text-red-400">{{ $message }}</p> @enderror
                </div>
            </div>

            {{-- Min & Max Stock --}}
            <div class="grid grid-cols-2 gap-4">
                <div>
                    <flux:label>Stock Mínimo <span class="text-red-500">*</span></flux:label>
                    <flux:input type="number" step="0.01" wire:model="min_stock" placeholder="0" />
                    @error('min_stock') <p class="mt-1 text-sm text-red-600 dark:text-red-400">{{ $message }}</p> @enderror
                </div>

                <div>
                    <flux:label>Stock Máximo</flux:label>
                    <flux:input type="number" step="0.01" wire:model="max_stock" placeholder="Opcional" />
                    @error('max_stock') <p class="mt-1 text-sm text-red-600 dark:text-red-400">{{ $message }}</p> @enderror
                </div>
            </div>

            {{-- Valuation Method --}}
            <div>
                <flux:label>Método de Valoración <span class="text-red-500">*</span></flux:label>
                <select
                    wire:model="valuation_method"
                    class="mt-1 w-full rounded-lg border-0 bg-white dark:bg-white/5 px-3 py-2 text-sm text-zinc-900 dark:text-white shadow-sm ring-1 ring-inset ring-zinc-950/10 dark:ring-white/10 focus:ring-2 focus:ring-indigo-600 dark:focus:ring-indigo-500"
                >
                    <option value="average">Promedio Ponderado</option>
                    <option value="fifo">PEPS (Primeras Entradas, Primeras Salidas)</option>
                </select>
                @error('valuation_method') <p class="mt-1 text-sm text-red-600 dark:text-red-400">{{ $message }}</p> @enderror
                <flux:subheading class="mt-1">Método utilizado para calcular el costo de inventario</flux:subheading>
            </div>

            {{-- Checkboxes --}}
            <div class="space-y-3 border-t pt-4">
                <div class="flex items-start gap-3">
                    <flux:checkbox wire:model="has_serial_control" />
                    <div class="flex-1">
                        <flux:label>Control de números de serie</flux:label>
                        <flux:subheading>Activar para productos que requieren seguimiento individual (ej: robots, equipos)</flux:subheading>
                    </div>
                </div>

                <div class="flex items-start gap-3">
                    <flux:checkbox wire:model="active" />
                    <div class="flex-1">
                        <flux:label>Producto activo</flux:label>
                        <flux:subheading>Los productos inactivos no estarán disponibles para nuevos movimientos</flux:subheading>
                    </div>
                </div>
            </div>

            <flux:separator />

            {{-- Actions --}}
            <div class="flex gap-2">
                <flux:spacer />
                <flux:button type="button" variant="ghost" wire:click="closeModal">Cancelar</flux:button>
                <flux:button type="submit" variant="primary" class="bg-indigo-600 hover:bg-indigo-700 dark:bg-indigo-500 dark:hover:bg-indigo-600">
                    {{ $editMode ? 'Actualizar' : 'Guardar' }}
                </flux:button>
            </div>
        </form>
    </flux:modal>
</div>

@script
<script>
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

    $wire.on('product-saved', (event) => {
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

    $wire.on('product-deleted', (event) => {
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

    $wire.on('product-error', (event) => {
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
