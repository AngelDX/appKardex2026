<div class="space-y-6">
    <div class="flex items-center justify-between">
        <div>
            <flux:heading size="xl">Proveedores</flux:heading>
            <flux:subheading>Gestiona tus proveedores de componentes electrónicos</flux:subheading>
        </div>
        <flux:button icon="plus" wire:click="create" class="bg-indigo-600 hover:bg-indigo-700 dark:bg-indigo-500 dark:hover:bg-indigo-600 text-white">
            Nuevo Proveedor
        </flux:button>
    </div>

    <div>
        <flux:input icon="magnifying-glass" wire:model.live.debounce.300ms="search" placeholder="Buscar por razón social, código o documento..." />
    </div>

    <div class="hidden md:block bg-white dark:bg-zinc-800 rounded-lg shadow-sm dark:shadow-zinc-900/50 border border-gray-200 dark:border-zinc-700 overflow-hidden">
        <div class="overflow-x-auto">
            <table class="min-w-full divide-y divide-gray-200 dark:divide-zinc-700">
                <thead class="bg-gray-50 dark:bg-zinc-900/50">
                    <tr>
                        <th scope="col" class="px-6 py-3 text-left text-xs font-medium text-gray-500 dark:text-zinc-400 uppercase">Código</th>
                        <th scope="col" class="px-6 py-3 text-left text-xs font-medium text-gray-500 dark:text-zinc-400 uppercase">Razón Social</th>
                        <th scope="col" class="px-6 py-3 text-left text-xs font-medium text-gray-500 dark:text-zinc-400 uppercase">Documento</th>
                        <th scope="col" class="px-6 py-3 text-left text-xs font-medium text-gray-500 dark:text-zinc-400 uppercase">Contacto</th>
                        <th scope="col" class="px-6 py-3 text-center text-xs font-medium text-gray-500 dark:text-zinc-400 uppercase">Compras</th>
                        <th scope="col" class="px-6 py-3 text-center text-xs font-medium text-gray-500 dark:text-zinc-400 uppercase">Estado</th>
                        <th scope="col" class="px-6 py-3 text-center text-xs font-medium text-gray-500 dark:text-zinc-400 uppercase">Acciones</th>
                    </tr>
                </thead>
                <tbody class="bg-white dark:bg-zinc-800 divide-y divide-gray-200 dark:divide-zinc-700">
                    @forelse ($suppliers as $supplier)
                        <tr class="hover:bg-gray-50 dark:hover:bg-zinc-700/50 transition-colors">
                            <td class="px-6 py-4 whitespace-nowrap">
                                <span class="font-mono text-sm font-semibold text-indigo-600 dark:text-indigo-400">{{ $supplier->code }}</span>
                            </td>
                            <td class="px-6 py-4">
                                <div>
                                    <p class="font-medium text-gray-900 dark:text-zinc-100">{{ $supplier->business_name }}</p>
                                    @if($supplier->trade_name)
                                        <p class="text-xs text-gray-500 dark:text-zinc-400 mt-1">{{ $supplier->trade_name }}</p>
                                    @endif
                                </div>
                            </td>
                            <td class="px-6 py-4">
                                <div class="text-sm">
                                    <p class="font-medium text-gray-700 dark:text-zinc-300">{{ $supplier->document_type }}: {{ $supplier->document_number }}</p>
                                    @if($supplier->email)
                                        <p class="text-gray-500 dark:text-zinc-400 text-xs mt-1">{{ $supplier->email }}</p>
                                    @endif
                                </div>
                            </td>
                            <td class="px-6 py-4">
                                <div class="text-sm text-gray-600 dark:text-zinc-400">
                                    @if($supplier->contact_person)
                                        <p class="font-medium">{{ $supplier->contact_person }}</p>
                                    @endif
                                    @if($supplier->phone)
                                        <p class="text-xs mt-1">{{ $supplier->phone }}</p>
                                    @endif
                                </div>
                            </td>
                            <td class="px-6 py-4 text-center">
                                <span class="inline-flex items-center px-2.5 py-0.5 rounded-full text-xs font-medium bg-indigo-100 dark:bg-indigo-500/20 text-indigo-800 dark:text-indigo-300">
                                    {{ $supplier->movements_count }}
                                </span>
                            </td>
                            <td class="px-6 py-4 text-center">
                                @if($supplier->active)
                                    <span class="inline-flex items-center px-2.5 py-0.5 rounded-full text-xs font-medium bg-green-100 dark:bg-green-500/20 text-green-800 dark:text-green-300">Activo</span>
                                @else
                                    <span class="inline-flex items-center px-2.5 py-0.5 rounded-full text-xs font-medium bg-gray-100 dark:bg-zinc-700 text-gray-800 dark:text-zinc-300">Inactivo</span>
                                @endif
                            </td>
                            <td class="px-6 py-4 text-center">
                                <div class="flex items-center justify-center gap-2">
                                    <flux:button icon="pencil" wire:click="edit({{ $supplier->id }})" class="p-1 text-indigo-600 hover:text-indigo-800 dark:text-indigo-400 dark:hover:text-indigo-300 hover:bg-indigo-50 dark:hover:bg-indigo-500/10 rounded transition-colors" />
                                    <flux:button icon="trash" x-on:click="confirmDelete({{ $supplier->id }})" class="p-1 text-red-600 hover:text-red-800 dark:text-red-400 dark:hover:text-red-300 hover:bg-red-50 dark:hover:bg-red-500/10 rounded transition-colors" />
                                </div>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="7" class="px-6 py-12 text-center">
                                <svg class="mx-auto h-12 w-12 text-gray-400 dark:text-zinc-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 21V5a2 2 0 00-2-2H7a2 2 0 00-2 2v16m14 0h2m-2 0h-5m-9 0H3m2 0h5M9 7h1m-1 4h1m4-4h1m-1 4h1m-5 10v-5a1 1 0 011-1h2a1 1 0 011 1v5m-4 0h4"/>
                                </svg>
                                <flux:heading class="mt-2 text-gray-500 dark:text-zinc-400">No se encontraron proveedores</flux:heading>
                                <flux:subheading class="text-gray-400 dark:text-zinc-500">Agrega tu primer proveedor</flux:subheading>
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>

    <div class="md:hidden space-y-4">
        @forelse ($suppliers as $supplier)
            <div class="bg-white dark:bg-zinc-800 rounded-lg shadow-sm dark:shadow-zinc-900/50 border border-gray-200 dark:border-zinc-700 p-4">
                <div class="flex items-start justify-between mb-3">
                    <div class="flex-1">
                        <div class="flex items-center gap-2 mb-1">
                            <span class="font-mono text-xs font-semibold text-indigo-600 dark:text-indigo-400">{{ $supplier->code }}</span>
                            @if($supplier->active)
                                <span class="inline-flex items-center px-2 py-0.5 rounded-full text-xs font-medium bg-green-100 dark:bg-green-500/20 text-green-800 dark:text-green-300">Activo</span>
                            @else
                                <span class="inline-flex items-center px-2 py-0.5 rounded-full text-xs font-medium bg-gray-100 dark:bg-zinc-700 text-gray-800 dark:text-zinc-300">Inactivo</span>
                            @endif
                        </div>
                        <h3 class="font-semibold text-gray-900 dark:text-zinc-100">{{ $supplier->business_name }}</h3>
                        @if($supplier->trade_name)
                            <p class="text-xs text-gray-500 dark:text-zinc-400">{{ $supplier->trade_name }}</p>
                        @endif
                    </div>
                </div>

                <div class="space-y-2 mb-3">
                    <div class="flex items-center justify-between text-sm">
                        <span class="text-gray-600 dark:text-zinc-400">Documento:</span>
                        <span class="font-medium text-gray-900 dark:text-zinc-100">{{ $supplier->document_type }}: {{ $supplier->document_number }}</span>
                    </div>
                    @if($supplier->phone)
                        <div class="flex items-center justify-between text-sm">
                            <span class="text-gray-600 dark:text-zinc-400">Teléfono:</span>
                            <span class="font-medium text-gray-900 dark:text-zinc-100">{{ $supplier->phone }}</span>
                        </div>
                    @endif
                    @if($supplier->email)
                        <div class="flex items-center justify-between text-sm">
                            <span class="text-gray-600 dark:text-zinc-400">Email:</span>
                            <span class="font-medium text-gray-900 dark:text-zinc-100 truncate max-w-[200px]">{{ $supplier->email }}</span>
                        </div>
                    @endif
                </div>

                <div class="flex items-center justify-between pt-3 border-t border-gray-200 dark:border-zinc-700">
                    <div class="flex items-center gap-2">
                        <svg class="w-4 h-4 text-gray-400 dark:text-zinc-500" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M16 11V7a4 4 0 00-8 0v4M5 9h14l1 12H4L5 9z"/>
                        </svg>
                        <span class="text-sm text-gray-600 dark:text-zinc-400">{{ $supplier->movements_count }} compras</span>
                    </div>
                    <div class="flex items-center gap-2">
                        <flux:button icon="pencil" wire:click="edit({{ $supplier->id }})" class="p-2 text-indigo-600 hover:text-indigo-800 dark:text-indigo-400 dark:hover:text-indigo-300 hover:bg-indigo-50 dark:hover:bg-indigo-500/10 rounded transition-colors" />
                        <flux:button icon="trash" x-on:click="confirmDelete({{ $supplier->id }})" class="p-2 text-red-600 hover:text-red-800 dark:text-red-400 dark:hover:text-red-300 hover:bg-red-50 dark:hover:bg-red-500/10 rounded transition-colors" />
                    </div>
                </div>
            </div>
        @empty
            <div class="bg-white dark:bg-zinc-800 rounded-lg shadow-sm border p-12 text-center">
                <svg class="mx-auto h-12 w-12 text-gray-400 dark:text-zinc-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 21V5a2 2 0 00-2-2H7a2 2 0 00-2 2v16m14 0h2m-2 0h-5m-9 0H3m2 0h5M9 7h1m-1 4h1m4-4h1m-1 4h1m-5 10v-5a1 1 0 011-1h2a1 1 0 011 1v5m-4 0h4"/>
                </svg>
                <flux:heading class="mt-2 text-gray-500 dark:text-zinc-400">No se encontraron proveedores</flux:heading>
                <flux:subheading class="text-gray-400 dark:text-zinc-500">Agrega tu primer proveedor</flux:subheading>
            </div>
        @endforelse
    </div>

    <div>{{ $suppliers->links() }}</div>

    <flux:modal name="supplier-form" class="md:w-96" variant="flyout">
        <form wire:submit="save" class="space-y-6">
            <div>
                <flux:heading size="lg">{{ $editMode ? 'Editar Proveedor' : 'Nuevo Proveedor' }}</flux:heading>
                <flux:subheading>Complete los datos del proveedor</flux:subheading>
            </div>

            <flux:separator />

            <div>
                <flux:label>Código <span class="text-red-500">*</span></flux:label>
                <div class="flex gap-2">
                    <flux:input wire:model="code" placeholder="PROV-001" class="uppercase flex-1" />
                    <flux:button type="button" wire:click="generateCode">Gen</flux:button>
                </div>
                @error('code') <p class="mt-1 text-sm text-red-600 dark:text-red-400">{{ $message }}</p> @enderror
            </div>

            <div class="grid grid-cols-2 gap-4">
                <div>
                    <flux:label>Razón Social <span class="text-red-500">*</span></flux:label>
                    <flux:input wire:model="business_name" placeholder="EMPRESA S.A.C." />
                    @error('business_name') <p class="mt-1 text-sm text-red-600 dark:text-red-400">{{ $message }}</p> @enderror
                </div>
                <div>
                    <flux:label>Nombre Comercial</flux:label>
                    <flux:input wire:model="trade_name" placeholder="Nombre comercial" />
                    @error('trade_name') <p class="mt-1 text-sm text-red-600 dark:text-red-400">{{ $message }}</p> @enderror
                </div>
            </div>

            <div class="grid grid-cols-2 gap-4">
                <div>
                    <flux:label>Tipo Documento <span class="text-red-500">*</span></flux:label>
                    <select wire:model="document_type" class="mt-1 w-full rounded-lg border-0 bg-white dark:bg-white/5 px-3 py-2 text-sm text-zinc-900 dark:text-white shadow-sm ring-1 ring-inset ring-zinc-950/10 dark:ring-white/10 focus:ring-2 focus:ring-indigo-600 dark:focus:ring-indigo-500">
                        @foreach($documentTypes as $value => $label)
                            <option value="{{ $value }}">{{ $label }}</option>
                        @endforeach
                    </select>
                    @error('document_type') <p class="mt-1 text-sm text-red-600 dark:text-red-400">{{ $message }}</p> @enderror
                </div>
                <div>
                    <flux:label>Número Documento <span class="text-red-500">*</span></flux:label>
                    <flux:input wire:model="document_number" placeholder="20123456789" />
                    @error('document_number') <p class="mt-1 text-sm text-red-600 dark:text-red-400">{{ $message }}</p> @enderror
                </div>
            </div>

            <div>
                <flux:label>Dirección</flux:label>
                <flux:input wire:model="address" placeholder="Av. Principal 123, Lima" />
                @error('address') <p class="mt-1 text-sm text-red-600 dark:text-red-400">{{ $message }}</p> @enderror
            </div>

            <div class="grid grid-cols-2 gap-4">
                <div>
                    <flux:label>Teléfono</flux:label>
                    <flux:input wire:model="phone" placeholder="01-1234567" />
                    @error('phone') <p class="mt-1 text-sm text-red-600 dark:text-red-400">{{ $message }}</p> @enderror
                </div>
                <div>
                    <flux:label>Email</flux:label>
                    <flux:input type="email" wire:model="email" placeholder="ventas@proveedor.com" />
                    @error('email') <p class="mt-1 text-sm text-red-600 dark:text-red-400">{{ $message }}</p> @enderror
                </div>
            </div>

            <div>
                <flux:label>Persona de Contacto</flux:label>
                <flux:input wire:model="contact_person" placeholder="Juan Pérez" />
                @error('contact_person') <p class="mt-1 text-sm text-red-600 dark:text-red-400">{{ $message }}</p> @enderror
            </div>

            <div>
                <flux:label>Notas</flux:label>
                <textarea wire:model="notes" placeholder="Observaciones adicionales" rows="3" class="mt-1 w-full rounded-lg border-0 bg-white dark:bg-white/5 px-3 py-2 text-sm text-zinc-900 dark:text-white shadow-sm ring-1 ring-inset ring-zinc-950/10 dark:ring-white/10 placeholder:text-zinc-500 dark:placeholder:text-zinc-400 focus:ring-2 focus:ring-indigo-600 dark:focus:ring-indigo-500 resize-none"></textarea>
                @error('notes') <p class="mt-1 text-sm text-red-600 dark:text-red-400">{{ $message }}</p> @enderror
            </div>

            <div class="border-t pt-4">
                <div class="flex items-start gap-3">
                    <flux:checkbox wire:model="active" />
                    <div class="flex-1">
                        <flux:label>Proveedor activo</flux:label>
                        <flux:subheading>Los proveedores inactivos no estarán disponibles</flux:subheading>
                    </div>
                </div>
            </div>

            <flux:separator />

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

    $wire.on('supplier-saved', (event) => {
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

    $wire.on('supplier-deleted', (event) => {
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

    $wire.on('supplier-error', (event) => {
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
