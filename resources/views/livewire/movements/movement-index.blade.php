<div class="space-y-6">
    <div class="flex items-center justify-between">
        <div>
            <flux:heading size="xl">Movimientos de Inventario</flux:heading>
            <flux:subheading>Registra entradas y salidas de productos</flux:subheading>
        </div>
        <flux:button icon="plus" wire:click="create" class="bg-indigo-600 hover:bg-indigo-700 dark:bg-indigo-500 dark:hover:bg-indigo-600 text-white">
            Nuevo Movimiento
        </flux:button>
    </div>

    {{-- Filters --}}
    <div class="bg-white dark:bg-zinc-800 rounded-lg shadow-sm dark:shadow-zinc-900/50 border border-gray-200 dark:border-zinc-700 p-4">
        <div class="grid grid-cols-1 md:grid-cols-4 gap-4">
            <flux:input icon="magnifying-glass" wire:model.live.debounce.300ms="search" placeholder="Buscar..." />

            <select wire:model.live="typeFilter" class="rounded-lg border-0 bg-white dark:bg-white/5 px-3 py-2 text-sm text-zinc-900 dark:text-white shadow-sm ring-1 ring-inset ring-zinc-950/10 dark:ring-white/10 focus:ring-2 focus:ring-indigo-600 dark:focus:ring-indigo-500 [&>option]:bg-white [&>option]:dark:bg-zinc-800 [&>option]:text-zinc-900 [&>option]:dark:text-white">
                <option value="all">Todos los tipos</option>
                <option value="entry">Entradas</option>
                <option value="exit">Salidas</option>
            </select>

            <flux:input type="date" wire:model.live="dateFrom" placeholder="Desde" />
            <flux:input type="date" wire:model.live="dateTo" placeholder="Hasta" />
        </div>
    </div>

    {{-- Movements Table - Desktop --}}
    <div class="hidden md:block bg-white dark:bg-zinc-800 rounded-lg shadow-sm dark:shadow-zinc-900/50 border border-gray-200 dark:border-zinc-700 overflow-hidden">
        <div class="overflow-x-auto">
            <table class="min-w-full divide-y divide-gray-200 dark:divide-zinc-700">
                <thead class="bg-gray-50 dark:bg-zinc-900/50">
                    <tr>
                        <th scope="col" class="px-6 py-3 text-left text-xs font-medium text-gray-500 dark:text-zinc-400 uppercase">Fecha</th>
                        <th scope="col" class="px-6 py-3 text-left text-xs font-medium text-gray-500 dark:text-zinc-400 uppercase">Tipo</th>
                        <th scope="col" class="px-6 py-3 text-left text-xs font-medium text-gray-500 dark:text-zinc-400 uppercase">Documento</th>
                        <th scope="col" class="px-6 py-3 text-left text-xs font-medium text-gray-500 dark:text-zinc-400 uppercase">Entidad</th>
                        <th scope="col" class="px-6 py-3 text-center text-xs font-medium text-gray-500 dark:text-zinc-400 uppercase">Productos</th>
                        <th scope="col" class="px-6 py-3 text-center text-xs font-medium text-gray-500 dark:text-zinc-400 uppercase">Acciones</th>
                    </tr>
                </thead>
                <tbody class="bg-white dark:bg-zinc-800 divide-y divide-gray-200 dark:divide-zinc-700">
                    @forelse ($movements as $movement)
                        <tr class="hover:bg-gray-50 dark:hover:bg-zinc-700/50 transition-colors">
                            <td class="px-6 py-4 whitespace-nowrap">
                                <span class="text-sm text-gray-900 dark:text-zinc-100">{{ $movement->movement_date->format('d/m/Y') }}</span>
                            </td>
                            <td class="px-6 py-4 whitespace-nowrap">
                                @if($movement->type === 'entry')
                                    <span class="inline-flex items-center px-2.5 py-0.5 rounded-full text-xs font-medium bg-green-100 dark:bg-green-500/20 text-green-800 dark:text-green-300">
                                        <svg class="w-3 h-3 mr-1" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4v16m8-8H4"/></svg>
                                        Entrada
                                    </span>
                                @else
                                    <span class="inline-flex items-center px-2.5 py-0.5 rounded-full text-xs font-medium bg-red-100 dark:bg-red-500/20 text-red-800 dark:text-red-300">
                                        <svg class="w-3 h-3 mr-1" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M20 12H4"/></svg>
                                        Salida
                                    </span>
                                @endif
                            </td>
                            <td class="px-6 py-4">
                                <div class="text-sm">
                                    <p class="font-medium text-gray-900 dark:text-zinc-100">{{ $movement->document_type }}</p>
                                    <p class="text-gray-500 dark:text-zinc-400">{{ $movement->document_number }}</p>
                                </div>
                            </td>
                            <td class="px-6 py-4">
                                <span class="text-sm text-gray-900 dark:text-zinc-100">
                                    {{ $movement->supplier?->business_name ?? $movement->customer?->business_name }}
                                </span>
                            </td>
                            <td class="px-6 py-4 text-center">
                                <span class="inline-flex items-center px-2.5 py-0.5 rounded-full text-xs font-medium bg-indigo-100 dark:bg-indigo-500/20 text-indigo-800 dark:text-indigo-300">
                                    {{ $movement->details->count() }}
                                </span>
                            </td>
                            <td class="px-6 py-4 text-center">
                                <div class="flex items-center justify-center gap-2">
                                    <flux:button icon="eye" wire:click="view({{ $movement->id }})" class="p-1 text-gray-600 hover:text-gray-800 dark:text-zinc-400 dark:hover:text-zinc-300 hover:bg-gray-50 dark:hover:bg-zinc-500/10 rounded transition-colors" />
                                    <flux:button icon="trash" x-on:click="confirmDelete({{ $movement->id }})" class="p-1 text-red-600 hover:text-red-800 dark:text-red-400 dark:hover:text-red-300 hover:bg-red-50 dark:hover:bg-red-500/10 rounded transition-colors" />
                                </div>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="6" class="px-6 py-12 text-center">
                                <svg class="mx-auto h-12 w-12 text-gray-400 dark:text-zinc-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5H7a2 2 0 00-2 2v12a2 2 0 002 2h10a2 2 0 002-2V7a2 2 0 00-2-2h-2M9 5a2 2 0 002 2h2a2 2 0 002-2M9 5a2 2 0 012-2h2a2 2 0 012 2"/>
                                </svg>
                                <flux:heading class="mt-2 text-gray-500 dark:text-zinc-400">No hay movimientos registrados</flux:heading>
                                <flux:subheading class="text-gray-400 dark:text-zinc-500">Registra tu primer movimiento de inventario</flux:subheading>
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>

    {{-- Movements Cards - Mobile --}}
    <div class="md:hidden space-y-4">
        @forelse ($movements as $movement)
            <div class="bg-white dark:bg-zinc-800 rounded-lg shadow-sm dark:shadow-zinc-900/50 border border-gray-200 dark:border-zinc-700 p-4">
                <div class="flex items-start justify-between mb-3">
                    <div class="flex-1">
                        <div class="flex items-center gap-2 mb-2">
                            @if($movement->type === 'entry')
                                <span class="inline-flex items-center px-2 py-0.5 rounded-full text-xs font-medium bg-green-100 dark:bg-green-500/20 text-green-800 dark:text-green-300">Entrada</span>
                            @else
                                <span class="inline-flex items-center px-2 py-0.5 rounded-full text-xs font-medium bg-red-100 dark:bg-red-500/20 text-red-800 dark:text-red-300">Salida</span>
                            @endif
                            <span class="text-xs text-gray-500 dark:text-zinc-400">{{ $movement->movement_date->format('d/m/Y') }}</span>
                        </div>
                        <h3 class="font-semibold text-gray-900 dark:text-zinc-100">{{ $movement->document_type }}: {{ $movement->document_number }}</h3>
                        <p class="text-sm text-gray-600 dark:text-zinc-400">{{ $movement->supplier?->business_name ?? $movement->customer?->business_name }}</p>
                    </div>
                </div>

                <div class="flex items-center justify-between pt-3 border-t border-gray-200 dark:border-zinc-700">
                    <div class="flex items-center gap-2">
                        <svg class="w-4 h-4 text-gray-400 dark:text-zinc-500" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M20 7l-8-4-8 4m16 0l-8 4m8-4v10l-8 4m0-10L4 7m8 4v10M4 7v10l8 4"/>
                        </svg>
                        <span class="text-sm text-gray-600 dark:text-zinc-400">{{ $movement->details->count() }} productos</span>
                    </div>
                    <div class="flex items-center gap-2">
                        <flux:button icon="eye" wire:click="view({{ $movement->id }})" class="p-2 text-gray-600 hover:text-gray-800 dark:text-zinc-400 dark:hover:text-zinc-300 hover:bg-gray-50 dark:hover:bg-zinc-500/10 rounded transition-colors" />
                        <flux:button icon="trash" x-on:click="confirmDelete({{ $movement->id }})" class="p-2 text-red-600 hover:text-red-800 dark:text-red-400 dark:hover:text-red-300 hover:bg-red-50 dark:hover:bg-red-500/10 rounded transition-colors" />
                    </div>
                </div>
            </div>
        @empty
            <div class="bg-white dark:bg-zinc-800 rounded-lg shadow-sm border p-12 text-center">
                <svg class="mx-auto h-12 w-12 text-gray-400 dark:text-zinc-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5H7a2 2 0 00-2 2v12a2 2 0 002 2h10a2 2 0 002-2V7a2 2 0 00-2-2h-2M9 5a2 2 0 002 2h2a2 2 0 002-2M9 5a2 2 0 012-2h2a2 2 0 012 2"/>
                </svg>
                <flux:heading class="mt-2 text-gray-500 dark:text-zinc-400">No hay movimientos registrados</flux:heading>
                <flux:subheading class="text-gray-400 dark:text-zinc-500">Registra tu primer movimiento</flux:subheading>
            </div>
        @endforelse
    </div>

    <div>{{ $movements->links() }}</div>

    {{-- Modal --}}
    <flux:modal name="movement-form" class="md:w-[700px]" variant="flyout">
        <form wire:submit="save" class="space-y-6">
            <div>
                <flux:heading size="lg">Nuevo Movimiento</flux:heading>
                <flux:subheading>Registra una entrada o salida de inventario</flux:subheading>
            </div>

            <flux:separator />

            {{-- Type --}}
            <div>
                <flux:label>Tipo de Movimiento <span class="text-red-500">*</span></flux:label>
                <div class="grid grid-cols-2 gap-4 mt-2">
                    <label class="relative flex cursor-pointer rounded-lg border {{ $type === 'entry' ? 'border-green-500 bg-green-50 dark:bg-green-500/10' : 'border-gray-200 dark:border-zinc-700' }} p-4">
                        <input type="radio" wire:model.live="type" value="entry" class="h-4 w-4 text-green-600 focus:ring-green-600">
                        <div class="ml-3">
                            <span class="block text-sm font-medium {{ $type === 'entry' ? 'text-green-900 dark:text-green-300' : 'text-gray-900 dark:text-zinc-100' }}">Entrada</span>
                            <span class="block text-xs text-gray-500 dark:text-zinc-400">Compra / Ingreso</span>
                        </div>
                    </label>
                    <label class="relative flex cursor-pointer rounded-lg border {{ $type === 'exit' ? 'border-red-500 bg-red-50 dark:bg-red-500/10' : 'border-gray-200 dark:border-zinc-700' }} p-4">
                        <input type="radio" wire:model.live="type" value="exit" class="h-4 w-4 text-red-600 focus:ring-red-600">
                        <div class="ml-3">
                            <span class="block text-sm font-medium {{ $type === 'exit' ? 'text-red-900 dark:text-red-300' : 'text-gray-900 dark:text-zinc-100' }}">Salida</span>
                            <span class="block text-xs text-gray-500 dark:text-zinc-400">Venta / Egreso</span>
                        </div>
                    </label>
                </div>
            </div>

            {{-- Date & Document --}}
            <div class="grid grid-cols-3 gap-4">
                <div>
                    <flux:label>Fecha <span class="text-red-500">*</span></flux:label>
                    <flux:input type="date" wire:model="movement_date" />
                    @error('movement_date') <p class="mt-1 text-sm text-red-600 dark:text-red-400">{{ $message }}</p> @enderror
                </div>
                <div>
                    <flux:label>Tipo Doc. <span class="text-red-500">*</span></flux:label>
                    <select wire:model="document_type" class="mt-1 w-full rounded-lg border-0 bg-white dark:bg-white/5 px-3 py-2 text-sm text-zinc-900 dark:text-white shadow-sm ring-1 ring-inset ring-zinc-950/10 dark:ring-white/10 focus:ring-2 focus:ring-indigo-600 dark:focus:ring-indigo-500 [&>option]:bg-white [&>option]:dark:bg-zinc-800 [&>option]:text-zinc-900 [&>option]:dark:text-white">
                        <option value="">Seleccione...</option>
                        @foreach($documentTypes[$type] as $value => $label)
                            <option value="{{ $value }}">{{ $label }}</option>
                        @endforeach
                    </select>
                    @error('document_type') <p class="mt-1 text-sm text-red-600 dark:text-red-400">{{ $message }}</p> @enderror
                </div>
                <div>
                    <flux:label>N° Documento <span class="text-red-500">*</span></flux:label>
                    <flux:input wire:model="document_number" placeholder="001-00001" />
                    @error('document_number') <p class="mt-1 text-sm text-red-600 dark:text-red-400">{{ $message }}</p> @enderror
                </div>
            </div>

            {{-- Supplier or Customer --}}
            @if($type === 'entry')
                <div>
                    <flux:label>Proveedor <span class="text-red-500">*</span></flux:label>
                    <select wire:model="supplier_id" class="mt-1 w-full rounded-lg border-0 bg-white dark:bg-white/5 px-3 py-2 text-sm text-zinc-900 dark:text-white shadow-sm ring-1 ring-inset ring-zinc-950/10 dark:ring-white/10 focus:ring-2 focus:ring-indigo-600 dark:focus:ring-indigo-500 [&>option]:bg-white [&>option]:dark:bg-zinc-800 [&>option]:text-zinc-900 [&>option]:dark:text-white">
                        <option value="">Seleccione proveedor...</option>
                        @foreach($this->suppliers as $supplier)
                            <option value="{{ $supplier->id }}">{{ $supplier->business_name }}</option>
                        @endforeach
                    </select>
                    @error('supplier_id') <p class="mt-1 text-sm text-red-600 dark:text-red-400">{{ $message }}</p> @enderror
                </div>
            @else
                <div>
                    <flux:label>Cliente <span class="text-red-500">*</span></flux:label>
                    <select wire:model="customer_id" class="mt-1 w-full rounded-lg border-0 bg-white dark:bg-white/5 px-3 py-2 text-sm text-zinc-900 dark:text-white shadow-sm ring-1 ring-inset ring-zinc-950/10 dark:ring-white/10 focus:ring-2 focus:ring-indigo-600 dark:focus:ring-indigo-500 [&>option]:bg-white [&>option]:dark:bg-zinc-800 [&>option]:text-zinc-900 [&>option]:dark:text-white">
                        <option value="">Seleccione cliente...</option>
                        @foreach($this->customers as $customer)
                            <option value="{{ $customer->id }}">{{ $customer->business_name }}</option>
                        @endforeach
                    </select>
                    @error('customer_id') <p class="mt-1 text-sm text-red-600 dark:text-red-400">{{ $message }}</p> @enderror
                </div>
            @endif

            {{-- Products --}}
            <div>
                <div class="flex items-center justify-between mb-2">
                    <flux:label>Productos <span class="text-red-500">*</span></flux:label>
                    <flux:button type="button" icon="plus" wire:click="addProduct" class="text-indigo-600">Agregar</flux:button>
                </div>

                <div class="space-y-2">
                    @foreach($products as $index => $product)
                        <div class="grid grid-cols-12 gap-2 items-start p-3 bg-gray-50 dark:bg-zinc-900/50 rounded-lg">
                            <div class="col-span-6">
                                <select wire:model="products.{{ $index }}.product_id" class="w-full rounded-lg border-0 bg-white dark:bg-white/5 px-3 py-2 text-sm text-zinc-900 dark:text-white shadow-sm ring-1 ring-inset ring-zinc-950/10 dark:ring-white/10 [&>option]:bg-white [&>option]:dark:bg-zinc-800 [&>option]:text-zinc-900 [&>option]:dark:text-white">
                                    <option value="">Producto...</option>
                                    @foreach($this->availableProducts as $prod)
                                        <option value="{{ $prod->id }}">{{ $prod->name }}</option>
                                    @endforeach
                                </select>
                                @error('products.'.$index.'.product_id') <p class="text-xs text-red-600 dark:text-red-400">{{ $message }}</p> @enderror
                            </div>
                            <div class="col-span-2">
                                <flux:input type="number" step="0.01" wire:model="products.{{ $index }}.quantity" placeholder="Cant." />
                                @error('products.'.$index.'.quantity') <p class="text-xs text-red-600 dark:text-red-400">{{ $message }}</p> @enderror
                            </div>
                            <div class="col-span-3">
                                <flux:input type="number" step="0.01" wire:model="products.{{ $index }}.unit_price" placeholder="Precio" />
                                @error('products.'.$index.'.unit_price') <p class="text-xs text-red-600 dark:text-red-400">{{ $message }}</p> @enderror
                            </div>
                            <div class="col-span-1 flex justify-end">
                                <flux:button type="button" icon="trash" wire:click="removeProduct({{ $index }})" class="text-red-600" />
                            </div>
                        </div>
                    @endforeach
                </div>
                @error('products') <p class="mt-1 text-sm text-red-600 dark:text-red-400">{{ $message }}</p> @enderror
            </div>

            {{-- Notes --}}
            <div>
                <flux:label>Observaciones</flux:label>
                <textarea wire:model="notes" placeholder="Notas adicionales..." rows="2" class="mt-1 w-full rounded-lg border-0 bg-white dark:bg-white/5 px-3 py-2 text-sm text-zinc-900 dark:text-white shadow-sm ring-1 ring-inset ring-zinc-950/10 dark:ring-white/10 placeholder:text-zinc-500 dark:placeholder:text-zinc-400 focus:ring-2 focus:ring-indigo-600 dark:focus:ring-indigo-500 resize-none"></textarea>
            </div>

            <flux:separator />

            <div class="flex gap-2">
                <flux:spacer />
                <flux:button type="button" variant="ghost" wire:click="closeModal">Cancelar</flux:button>
                <flux:button type="submit" variant="primary" class="bg-indigo-600 hover:bg-indigo-700 dark:bg-indigo-500 dark:hover:bg-indigo-600">
                    Guardar Movimiento
                </flux:button>
            </div>
        </form>
    </flux:modal>

    {{-- Modal de Detalles --}}
    <flux:modal name="movement-details" class="md:w-[600px]" variant="flyout">
        @if($selectedMovement)
            <div class="space-y-6">
                <div>
                    <flux:heading size="lg">Detalles del Movimiento</flux:heading>
                    <flux:subheading>{{ $selectedMovement->document_type }}: {{ $selectedMovement->document_number }}</flux:subheading>
                </div>

                <flux:separator />

                {{-- Información General --}}
                <div class="grid grid-cols-2 gap-4">
                    <div>
                        <span class="text-xs text-gray-500 dark:text-zinc-400">Tipo</span>
                        @if($selectedMovement->type === 'entry')
                            <p class="font-medium text-green-600 dark:text-green-400">Entrada</p>
                        @else
                            <p class="font-medium text-red-600 dark:text-red-400">Salida</p>
                        @endif
                    </div>
                    <div>
                        <span class="text-xs text-gray-500 dark:text-zinc-400">Fecha</span>
                        <p class="font-medium text-gray-900 dark:text-zinc-100">{{ $selectedMovement->movement_date->format('d/m/Y') }}</p>
                    </div>
                    <div class="col-span-2">
                        <span class="text-xs text-gray-500 dark:text-zinc-400">{{ $selectedMovement->type === 'entry' ? 'Proveedor' : 'Cliente' }}</span>
                        <p class="font-medium text-gray-900 dark:text-zinc-100">
                            {{ $selectedMovement->supplier?->business_name ?? $selectedMovement->customer?->business_name }}
                        </p>
                    </div>
                </div>

                <flux:separator />

                {{-- Productos --}}
                <div>
                    <flux:label>Productos</flux:label>
                    <div class="mt-2 space-y-2">
                        @foreach($selectedMovement->details as $detail)
                            <div class="flex items-center justify-between p-3 bg-gray-50 dark:bg-zinc-900/50 rounded-lg">
                                <div class="flex-1">
                                    <p class="font-medium text-gray-900 dark:text-zinc-100">{{ $detail->product->name }}</p>
                                    <p class="text-xs text-gray-500 dark:text-zinc-400">{{ $detail->product->code }}</p>
                                </div>
                                <div class="text-right">
                                    <p class="font-medium text-gray-900 dark:text-zinc-100">{{ number_format($detail->quantity, 2) }} {{ $detail->product->unit }}</p>
                                    <p class="text-xs text-gray-500 dark:text-zinc-400">S/ {{ number_format($detail->unit_price, 2) }} c/u</p>
                                </div>
                            </div>
                        @endforeach
                    </div>
                </div>

                {{-- Total --}}
                <div class="flex items-center justify-between p-4 bg-indigo-50 dark:bg-indigo-500/10 rounded-lg">
                    <span class="font-semibold text-gray-900 dark:text-zinc-100">Total</span>
                    <span class="text-xl font-bold text-indigo-600 dark:text-indigo-400">
                        S/ {{ number_format($selectedMovement->details->sum(fn($d) => $d->quantity * $d->unit_price), 2) }}
                    </span>
                </div>

                @if($selectedMovement->notes)
                    <div>
                        <flux:label>Observaciones</flux:label>
                        <p class="text-sm text-gray-600 dark:text-zinc-400 mt-1">{{ $selectedMovement->notes }}</p>
                    </div>
                @endif

                <flux:separator />

                <div class="flex gap-2">
                    <flux:spacer />
                    <flux:button type="button" variant="primary" wire:click="closeDetailsModal">Cerrar</flux:button>
                </div>
            </div>
        @endif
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

    $wire.on('movement-saved', (event) => {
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

    $wire.on('movement-deleted', (event) => {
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
</script>
@endscript
