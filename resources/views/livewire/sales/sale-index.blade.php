<div class="space-y-6">
    <div class="flex items-center justify-between">
        <div>
            <flux:heading size="xl">Ventas</flux:heading>
            <flux:subheading>Emisión de comprobantes de venta</flux:subheading>
        </div>
        <flux:button icon="plus" wire:click="create" class="bg-indigo-600 hover:bg-indigo-700 dark:bg-indigo-500 dark:hover:bg-indigo-600 text-white">
            Nueva Venta
        </flux:button>
    </div>

    {{-- Filtros --}}
    <div class="bg-white dark:bg-zinc-800 rounded-lg shadow-sm dark:shadow-zinc-900/50 border border-gray-200 dark:border-zinc-700 p-4">
        <div class="grid grid-cols-1 md:grid-cols-4 gap-4">
            <flux:input icon="magnifying-glass" wire:model.live.debounce.300ms="search" placeholder="Buscar..." />

            <select wire:model.live="statusFilter" class="rounded-lg border-0 bg-white dark:bg-white/5 px-3 py-2 text-sm text-zinc-900 dark:text-white shadow-sm ring-1 ring-inset ring-zinc-950/10 dark:ring-white/10 focus:ring-2 focus:ring-indigo-600 dark:focus:ring-indigo-500 [&>option]:bg-white [&>option]:dark:bg-zinc-800 [&>option]:text-zinc-900 [&>option]:dark:text-white">
                <option value="all">Todos los estados</option>
                <option value="PAGADO">Pagado</option>
                <option value="PENDIENTE">Pendiente</option>
                <option value="ANULADO">Anulado</option>
            </select>

            <flux:input type="date" wire:model.live="dateFrom" placeholder="Desde" />
            <flux:input type="date" wire:model.live="dateTo" placeholder="Hasta" />
        </div>
    </div>

    {{-- Sales Table - Desktop --}}
    <div class="hidden md:block bg-white dark:bg-zinc-800 rounded-lg shadow-sm dark:shadow-zinc-900/50 border border-gray-200 dark:border-zinc-700 overflow-hidden">
        <div class="overflow-x-auto">
            <table class="min-w-full divide-y divide-gray-200 dark:divide-zinc-700">
                <thead class="bg-gray-50 dark:bg-zinc-900/50">
                    <tr>
                        <th scope="col" class="px-6 py-3 text-left text-xs font-medium text-gray-500 dark:text-zinc-400 uppercase">Fecha</th>
                        <th scope="col" class="px-6 py-3 text-left text-xs font-medium text-gray-500 dark:text-zinc-400 uppercase">Comprobante</th>
                        <th scope="col" class="px-6 py-3 text-left text-xs font-medium text-gray-500 dark:text-zinc-400 uppercase">Cliente</th>
                        <th scope="col" class="px-6 py-3 text-center text-xs font-medium text-gray-500 dark:text-zinc-400 uppercase">Pago</th>
                        <th scope="col" class="px-6 py-3 text-right text-xs font-medium text-gray-500 dark:text-zinc-400 uppercase">Total</th>
                        <th scope="col" class="px-6 py-3 text-center text-xs font-medium text-gray-500 dark:text-zinc-400 uppercase">Estado</th>
                        <th scope="col" class="px-6 py-3 text-center text-xs font-medium text-gray-500 dark:text-zinc-400 uppercase">Acciones</th>
                    </tr>
                </thead>
                <tbody class="bg-white dark:bg-zinc-800 divide-y divide-gray-200 dark:divide-zinc-700">
                    @forelse ($sales as $sale)
                        <tr class="hover:bg-gray-50 dark:hover:bg-zinc-700/50 transition-colors">
                            <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-900 dark:text-zinc-100">
                                {{ $sale->sale_date->format('d/m/Y') }}
                            </td>
                            <td class="px-6 py-4">
                                <div>
                                    <p class="font-medium text-gray-900 dark:text-zinc-100">{{ $sale->document_number }}</p>
                                    <p class="text-xs text-gray-500 dark:text-zinc-400">{{ $sale->document_type_name }}</p>
                                </div>
                            </td>
                            <td class="px-6 py-4 text-sm text-gray-900 dark:text-zinc-100">
                                {{ $sale->customer->business_name }}
                            </td>
                            <td class="px-6 py-4 text-center">
                                <span class="inline-flex items-center px-2.5 py-0.5 rounded-full text-xs font-medium bg-gray-100 dark:bg-zinc-700 text-gray-800 dark:text-zinc-300">
                                    {{ $sale->payment_method_name }}
                                </span>
                            </td>
                            <td class="px-6 py-4 text-right font-semibold text-gray-900 dark:text-zinc-100">
                                S/ {{ number_format($sale->total, 2) }}
                            </td>
                            <td class="px-6 py-4 text-center">
                                @if($sale->status === 'PAGADO')
                                    <span class="inline-flex items-center px-2.5 py-0.5 rounded-full text-xs font-medium bg-green-100 dark:bg-green-500/20 text-green-800 dark:text-green-300">Pagado</span>
                                @elseif($sale->status === 'PENDIENTE')
                                    <span class="inline-flex items-center px-2.5 py-0.5 rounded-full text-xs font-medium bg-yellow-100 dark:bg-yellow-500/20 text-yellow-800 dark:text-yellow-300">Pendiente</span>
                                @else
                                    <span class="inline-flex items-center px-2.5 py-0.5 rounded-full text-xs font-medium bg-red-100 dark:bg-red-500/20 text-red-800 dark:text-red-300">Anulado</span>
                                @endif
                            </td>
                            <td class="px-6 py-4 text-center">
                                <div class="flex items-center justify-center gap-2">
                                    <flux:button icon="eye" wire:click="view({{ $sale->id }})" class="p-1 text-gray-600 hover:text-gray-800 dark:text-zinc-400 dark:hover:text-zinc-300 hover:bg-gray-50 dark:hover:bg-zinc-500/10 rounded transition-colors" />
                                    @if($sale->status !== 'ANULADO')
                                        <flux:button icon="x-circle" x-on:click="confirmCancel({{ $sale->id }})" class="p-1 text-red-600 hover:text-red-800 dark:text-red-400 dark:hover:text-red-300 hover:bg-red-50 dark:hover:bg-red-500/10 rounded transition-colors" />
                                    @endif
                                </div>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="7" class="px-6 py-12 text-center">
                                <svg class="mx-auto h-12 w-12 text-gray-400 dark:text-zinc-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12h6m-6 4h6m2 5H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z"/>
                                </svg>
                                <flux:heading class="mt-2 text-gray-500 dark:text-zinc-400">No hay ventas registradas</flux:heading>
                                <flux:subheading class="text-gray-400 dark:text-zinc-500">Registra tu primera venta</flux:subheading>
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>

    {{-- Sales Cards - Mobile --}}
    <div class="md:hidden space-y-4">
        @forelse ($sales as $sale)
            <div class="bg-white dark:bg-zinc-800 rounded-lg shadow-sm dark:shadow-zinc-900/50 border border-gray-200 dark:border-zinc-700 p-4">
                <div class="flex items-start justify-between mb-3">
                    <div class="flex-1">
                        <div class="flex items-center gap-2 mb-2">
                            @if($sale->status === 'PAGADO')
                                <span class="inline-flex items-center px-2 py-0.5 rounded-full text-xs font-medium bg-green-100 dark:bg-green-500/20 text-green-800 dark:text-green-300">Pagado</span>
                            @elseif($sale->status === 'PENDIENTE')
                                <span class="inline-flex items-center px-2 py-0.5 rounded-full text-xs font-medium bg-yellow-100 dark:bg-yellow-500/20 text-yellow-800 dark:text-yellow-300">Pendiente</span>
                            @else
                                <span class="inline-flex items-center px-2 py-0.5 rounded-full text-xs font-medium bg-red-100 dark:bg-red-500/20 text-red-800 dark:text-red-300">Anulado</span>
                            @endif
                            <span class="text-xs text-gray-500 dark:text-zinc-400">{{ $sale->sale_date->format('d/m/Y') }}</span>
                        </div>
                        <h3 class="font-semibold text-gray-900 dark:text-zinc-100">{{ $sale->document_number }}</h3>
                        <p class="text-sm text-gray-600 dark:text-zinc-400">{{ $sale->customer->business_name }}</p>
                    </div>
                    <div class="text-right">
                        <p class="text-lg font-bold text-gray-900 dark:text-zinc-100">S/ {{ number_format($sale->total, 2) }}</p>
                        <p class="text-xs text-gray-500 dark:text-zinc-400">{{ $sale->payment_method_name }}</p>
                    </div>
                </div>

                <div class="flex items-center justify-between pt-3 border-t border-gray-200 dark:border-zinc-700">
                    <span class="text-xs text-gray-500 dark:text-zinc-400">{{ $sale->details->count() }} productos</span>
                    <div class="flex items-center gap-2">
                        <flux:button icon="eye" wire:click="view({{ $sale->id }})" class="p-2 text-gray-600 hover:text-gray-800 dark:text-zinc-400 dark:hover:text-zinc-300 hover:bg-gray-50 dark:hover:bg-zinc-500/10 rounded transition-colors" />
                        @if($sale->status !== 'ANULADO')
                            <flux:button icon="x-circle" x-on:click="confirmCancel({{ $sale->id }})" class="p-2 text-red-600 hover:text-red-800 dark:text-red-400 dark:hover:text-red-300 hover:bg-red-50 dark:hover:bg-red-500/10 rounded transition-colors" />
                        @endif
                    </div>
                </div>
            </div>
        @empty
            <div class="bg-white dark:bg-zinc-800 rounded-lg shadow-sm border p-12 text-center">
                <svg class="mx-auto h-12 w-12 text-gray-400 dark:text-zinc-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12h6m-6 4h6m2 5H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z"/>
                </svg>
                <flux:heading class="mt-2 text-gray-500 dark:text-zinc-400">No hay ventas registradas</flux:heading>
                <flux:subheading class="text-gray-400 dark:text-zinc-500">Registra tu primera venta</flux:subheading>
            </div>
        @endforelse
    </div>

    <div>{{ $sales->links() }}</div>

    {{-- CONTINUARÁ EN SIGUIENTE MENSAJE --}}

    {{-- Modal de Formulario --}}
    <flux:modal name="sale-form" class="md:w-[800px]" variant="flyout">
        <form wire:submit="save" class="space-y-6">
            <div>
                <flux:heading size="lg">Nueva Venta</flux:heading>
                <flux:subheading>Registra una venta y emite el comprobante</flux:subheading>
            </div>

            <flux:separator />

            {{-- Tipo de Comprobante --}}
            <div class="grid grid-cols-3 gap-4">
                <div>
                    <flux:label>Tipo Comprobante <span class="text-red-500">*</span></flux:label>
                    <select wire:model.live="document_type" class="mt-1 w-full rounded-lg border-0 bg-white dark:bg-white/5 px-3 py-2 text-sm text-zinc-900 dark:text-white shadow-sm ring-1 ring-inset ring-zinc-950/10 dark:ring-white/10 focus:ring-2 focus:ring-indigo-600 dark:focus:ring-indigo-500 [&>option]:bg-white [&>option]:dark:bg-zinc-800 [&>option]:text-zinc-900 [&>option]:dark:text-white">
                        @foreach($documentTypes as $value => $label)
                            <option value="{{ $value }}">{{ $label }}</option>
                        @endforeach
                    </select>
                </div>

                <div>
                    <flux:label>Fecha <span class="text-red-500">*</span></flux:label>
                    <flux:input type="date" wire:model="sale_date" />
                </div>

                <div>
                    <flux:label>Método Pago <span class="text-red-500">*</span></flux:label>
                    <select wire:model="payment_method" class="mt-1 w-full rounded-lg border-0 bg-white dark:bg-white/5 px-3 py-2 text-sm text-zinc-900 dark:text-white shadow-sm ring-1 ring-inset ring-zinc-950/10 dark:ring-white/10 focus:ring-2 focus:ring-indigo-600 dark:focus:ring-indigo-500 [&>option]:bg-white [&>option]:dark:bg-zinc-800 [&>option]:text-zinc-900 [&>option]:dark:text-white">
                        @foreach($paymentMethods as $value => $label)
                            <option value="{{ $value }}">{{ $label }}</option>
                        @endforeach
                    </select>
                </div>
            </div>

            {{-- Cliente --}}
            <div>
                <flux:label>Cliente <span class="text-red-500">*</span></flux:label>
                <select wire:model="customer_id" class="mt-1 w-full rounded-lg border-0 bg-white dark:bg-white/5 px-3 py-2 text-sm text-zinc-900 dark:text-white shadow-sm ring-1 ring-inset ring-zinc-950/10 dark:ring-white/10 focus:ring-2 focus:ring-indigo-600 dark:focus:ring-indigo-500 [&>option]:bg-white [&>option]:dark:bg-zinc-800 [&>option]:text-zinc-900 [&>option]:dark:text-white">
                    <option value="">Seleccione cliente...</option>
                    @foreach($this->customers as $customer)
                        <option value="{{ $customer->id }}">{{ $customer->business_name }} - {{ $customer->document_number }}</option>
                    @endforeach
                </select>
                @error('customer_id') <p class="mt-1 text-sm text-red-600 dark:text-red-400">{{ $message }}</p> @enderror
            </div>

            {{-- Productos --}}
            <div>
                <div class="flex items-center justify-between mb-2">
                    <flux:label>Productos <span class="text-red-500">*</span></flux:label>
                    <flux:button type="button" icon="plus" wire:click="addProduct" class="text-indigo-600">Agregar</flux:button>
                </div>

                <div class="space-y-2">
                    @foreach($products as $index => $product)
                        <div class="p-3 bg-gray-50 dark:bg-zinc-900/50 rounded-lg space-y-2">
                            <div class="grid grid-cols-12 gap-2 items-start">
                                <div class="col-span-6">
                                    <select wire:model.live="products.{{ $index }}.product_id" class="w-full rounded-lg border-0 bg-white dark:bg-white/5 px-3 py-2 text-sm text-zinc-900 dark:text-white shadow-sm ring-1 ring-inset ring-zinc-950/10 dark:ring-white/10 [&>option]:bg-white [&>option]:dark:bg-zinc-800 [&>option]:text-zinc-900 [&>option]:dark:text-white">
                                        <option value="">Producto...</option>
                                        @foreach($this->availableProducts as $prod)
                                            <option value="{{ $prod->id }}">{{ $prod->name }} - S/ {{ number_format($prod->sale_price, 2) }}</option>
                                        @endforeach
                                    </select>
                                    @error('products.'.$index.'.product_id') <p class="text-xs text-red-600 dark:text-red-400">{{ $message }}</p> @enderror
                                </div>
                                <div class="col-span-2">
                                    <flux:input type="number" step="0.01" wire:model.live="products.{{ $index }}.quantity" placeholder="Cant." />
                                    @error('products.'.$index.'.quantity') <p class="text-xs text-red-600 dark:text-red-400">{{ $message }}</p> @enderror
                                </div>
                                <div class="col-span-3">
                                    <flux:input type="number" step="0.01" wire:model.live="products.{{ $index }}.unit_price" placeholder="Precio" />
                                    @error('products.'.$index.'.unit_price') <p class="text-xs text-red-600 dark:text-red-400">{{ $message }}</p> @enderror
                                </div>
                                <div class="col-span-1 flex justify-end">
                                    <flux:button type="button" icon="trash" wire:click="removeProduct({{ $index }})" class="text-red-600" />
                                </div>
                            </div>

                            {{-- Stock Disponible --}}
                            @if(!empty($product['product_id']))
                                <div class="flex items-center justify-between text-xs px-2">
                                    <span class="text-gray-600 dark:text-zinc-400">Stock disponible:</span>
                                    <span class="font-semibold {{ ($product['available_stock'] ?? 0) > 0 ? 'text-green-600 dark:text-green-400' : 'text-red-600 dark:text-red-400' }}">
                                        {{ number_format($product['available_stock'] ?? 0, 2) }} unidades
                                    </span>
                                </div>
                                @if(($product['quantity'] ?? 0) > ($product['available_stock'] ?? 0))
                                    <div class="flex items-center gap-2 px-2 py-1 bg-red-50 dark:bg-red-500/10 rounded text-xs text-red-600 dark:text-red-400">
                                        <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 9v2m0 4h.01m-6.938 4h13.856c1.54 0 2.502-1.667 1.732-3L13.732 4c-.77-1.333-2.694-1.333-3.464 0L3.34 16c-.77 1.333.192 3 1.732 3z"/>
                                        </svg>
                                        La cantidad supera el stock disponible
                                    </div>
                                @endif
                            @endif
                        </div>
                    @endforeach
                </div>
            </div>

            {{-- Totales --}}
            <div class="bg-gradient-to-r from-indigo-50 to-purple-50 dark:from-indigo-500/10 dark:to-purple-500/10 rounded-lg p-4 space-y-2">
                <div class="flex items-center justify-between text-sm">
                    <span class="text-gray-700 dark:text-zinc-300">Subtotal:</span>
                    <span class="font-semibold text-gray-900 dark:text-zinc-100">S/ {{ number_format($subtotal, 2) }}</span>
                </div>
                <div class="flex items-center justify-between text-sm">
                    <span class="text-gray-700 dark:text-zinc-300">IGV (18%):</span>
                    <span class="font-semibold text-gray-900 dark:text-zinc-100">S/ {{ number_format($igv, 2) }}</span>
                </div>
                <flux:separator />
                <div class="flex items-center justify-between">
                    <span class="text-lg font-bold text-gray-900 dark:text-zinc-100">Total:</span>
                    <span class="text-2xl font-bold text-indigo-600 dark:text-indigo-400">S/ {{ number_format($total, 2) }}</span>
                </div>
            </div>

            {{-- Notas --}}
            <div>
                <flux:label>Observaciones</flux:label>
                <textarea wire:model="notes" placeholder="Notas adicionales..." rows="2" class="mt-1 w-full rounded-lg border-0 bg-white dark:bg-white/5 px-3 py-2 text-sm text-zinc-900 dark:text-white shadow-sm ring-1 ring-inset ring-zinc-950/10 dark:ring-white/10 placeholder:text-zinc-500 dark:placeholder:text-zinc-400 focus:ring-2 focus:ring-indigo-600 dark:focus:ring-indigo-500 resize-none"></textarea>
            </div>

            <flux:separator />

            <div class="flex gap-2">
                <flux:spacer />
                <flux:button type="button" variant="ghost" wire:click="closeModal">Cancelar</flux:button>
                <flux:button type="submit" variant="primary" class="bg-indigo-600 hover:bg-indigo-700 dark:bg-indigo-500 dark:hover:bg-indigo-600">
                    Registrar Venta
                </flux:button>
            </div>
        </form>
    </flux:modal>

    {{-- Modal de Detalles --}}
    <flux:modal name="sale-details" class="md:w-[600px]" variant="flyout">
        @if($selectedSale)
            <div class="space-y-6">
                <div>
                    <flux:heading size="lg">{{ $selectedSale->document_type_name }}</flux:heading>
                    <flux:subheading>{{ $selectedSale->document_number }}</flux:subheading>
                </div>

                <flux:separator />

                <div class="grid grid-cols-2 gap-4">
                    <div>
                        <span class="text-xs text-gray-500 dark:text-zinc-400">Fecha</span>
                        <p class="font-medium text-gray-900 dark:text-zinc-100">{{ $selectedSale->sale_date->format('d/m/Y') }}</p>
                    </div>
                    <div>
                        <span class="text-xs text-gray-500 dark:text-zinc-400">Estado</span>
                        @if($selectedSale->status === 'PAGADO')
                            <p class="font-medium text-green-600 dark:text-green-400">Pagado</p>
                        @elseif($selectedSale->status === 'PENDIENTE')
                            <p class="font-medium text-yellow-600 dark:text-yellow-400">Pendiente</p>
                        @else
                            <p class="font-medium text-red-600 dark:text-red-400">Anulado</p>
                        @endif
                    </div>
                    <div class="col-span-2">
                        <span class="text-xs text-gray-500 dark:text-zinc-400">Cliente</span>
                        <p class="font-medium text-gray-900 dark:text-zinc-100">{{ $selectedSale->customer->business_name }}</p>
                        <p class="text-xs text-gray-500 dark:text-zinc-400">{{ $selectedSale->customer->document_type }}: {{ $selectedSale->customer->document_number }}</p>
                    </div>
                    <div>
                        <span class="text-xs text-gray-500 dark:text-zinc-400">Método de Pago</span>
                        <p class="font-medium text-gray-900 dark:text-zinc-100">{{ $selectedSale->payment_method_name }}</p>
                    </div>
                </div>

                <flux:separator />

                <div>
                    <flux:label>Productos</flux:label>
                    <div class="mt-2 space-y-2">
                        @foreach($selectedSale->details as $detail)
                            <div class="flex items-center justify-between p-3 bg-gray-50 dark:bg-zinc-900/50 rounded-lg">
                                <div class="flex-1">
                                    <p class="font-medium text-gray-900 dark:text-zinc-100">{{ $detail->product->name }}</p>
                                    <p class="text-xs text-gray-500 dark:text-zinc-400">{{ number_format($detail->quantity, 2) }} × S/ {{ number_format($detail->unit_price, 2) }}</p>
                                </div>
                                <div class="text-right">
                                    <p class="font-semibold text-gray-900 dark:text-zinc-100">S/ {{ number_format($detail->total, 2) }}</p>
                                </div>
                            </div>
                        @endforeach
                    </div>
                </div>

                <div class="space-y-2 bg-indigo-50 dark:bg-indigo-500/10 rounded-lg p-4">
                    <div class="flex items-center justify-between text-sm">
                        <span class="text-gray-700 dark:text-zinc-300">Subtotal:</span>
                        <span class="font-semibold text-gray-900 dark:text-zinc-100">S/ {{ number_format($selectedSale->subtotal, 2) }}</span>
                    </div>
                    <div class="flex items-center justify-between text-sm">
                        <span class="text-gray-700 dark:text-zinc-300">IGV (18%):</span>
                        <span class="font-semibold text-gray-900 dark:text-zinc-100">S/ {{ number_format($selectedSale->igv, 2) }}</span>
                    </div>
                    <flux:separator />
                    <div class="flex items-center justify-between">
                        <span class="text-lg font-bold text-gray-900 dark:text-zinc-100">Total:</span>
                        <span class="text-2xl font-bold text-indigo-600 dark:text-indigo-400">S/ {{ number_format($selectedSale->total, 2) }}</span>
                    </div>
                </div>

                @if($selectedSale->notes)
                    <div>
                        <flux:label>Observaciones</flux:label>
                        <p class="text-sm text-gray-600 dark:text-zinc-400 mt-1">{{ $selectedSale->notes }}</p>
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
    window.confirmCancel = function(id) {
        Swal.fire({
            title: '¿Anular esta venta?',
            text: "El stock se devolverá al inventario",
            icon: 'warning',
            showCancelButton: true,
            confirmButtonColor: '#dc2626',
            cancelButtonColor: '#6b7280',
            confirmButtonText: 'Sí, anular',
            cancelButtonText: 'Cancelar',
            background: document.documentElement.classList.contains('dark') ? '#27272a' : '#ffffff',
            color: document.documentElement.classList.contains('dark') ? '#fafafa' : '#000000'
        }).then((result) => {
            if (result.isConfirmed) {
                $wire.anular(id);
            }
        });
    };

    $wire.on('sale-saved', (event) => {
        Swal.fire({
            icon: 'success',
            title: '¡Venta Registrada!',
            text: event.message,
            showConfirmButton: false,
            timer: 3000,
            toast: true,
            position: 'top-end',
            background: document.documentElement.classList.contains('dark') ? '#27272a' : '#ffffff',
            color: document.documentElement.classList.contains('dark') ? '#fafafa' : '#000000'
        });
    });

    $wire.on('sale-cancelled', (event) => {
        Swal.fire({
            icon: 'success',
            title: 'Venta Anulada',
            text: event.message,
            showConfirmButton: false,
            timer: 3000,
            toast: true,
            position: 'top-end',
            background: document.documentElement.classList.contains('dark') ? '#27272a' : '#ffffff',
            color: document.documentElement.classList.contains('dark') ? '#fafafa' : '#000000'
        });
    });

    $wire.on('sale-error', (event) => {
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
