<div class="space-y-6">
    <div class="flex items-center justify-between">
        <div>
            <flux:heading size="xl">Reporte de Inventario</flux:heading>
            <flux:subheading>Valorización general de stock por producto</flux:subheading>
        </div>
        <div class="flex gap-2">
            <flux:button icon="arrow-down-tray" wire:click="exportExcel" variant="ghost">Excel</flux:button>
            <flux:button icon="printer" wire:click="exportPdf" variant="ghost">PDF</flux:button>
        </div>
    </div>

    {{-- Totales --}}
    <div class="grid grid-cols-1 md:grid-cols-5 gap-4">
        <div class="bg-white dark:bg-zinc-800 rounded-lg shadow-sm dark:shadow-zinc-900/50 border border-gray-200 dark:border-zinc-700 p-4">
            <div class="flex items-center gap-3">
                <div class="p-3 bg-indigo-100 dark:bg-indigo-500/20 rounded-lg">
                    <svg class="w-6 h-6 text-indigo-600 dark:text-indigo-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M20 7l-8-4-8 4m16 0l-8 4m8-4v10l-8 4m0-10L4 7m8 4v10M4 7v10l8 4"/>
                    </svg>
                </div>
                <div>
                    <p class="text-xs text-gray-500 dark:text-zinc-400">Productos</p>
                    <p class="text-2xl font-bold text-gray-900 dark:text-zinc-100">{{ number_format($this->totals['total_products']) }}</p>
                </div>
            </div>
        </div>

        <div class="bg-white dark:bg-zinc-800 rounded-lg shadow-sm dark:shadow-zinc-900/50 border border-gray-200 dark:border-zinc-700 p-4">
            <div class="flex items-center gap-3">
                <div class="p-3 bg-blue-100 dark:bg-blue-500/20 rounded-lg">
                    <svg class="w-6 h-6 text-blue-600 dark:text-blue-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M7 12l3-3 3 3 4-4M8 21l4-4 4 4M3 4h18M4 4h16v12a1 1 0 01-1 1H5a1 1 0 01-1-1V4z"/>
                    </svg>
                </div>
                <div>
                    <p class="text-xs text-gray-500 dark:text-zinc-400">Unidades Total</p>
                    <p class="text-2xl font-bold text-gray-900 dark:text-zinc-100">{{ number_format($this->totals['total_quantity'], 2) }}</p>
                </div>
            </div>
        </div>

        <div class="bg-white dark:bg-zinc-800 rounded-lg shadow-sm dark:shadow-zinc-900/50 border border-gray-200 dark:border-zinc-700 p-4">
            <div class="flex items-center gap-3">
                <div class="p-3 bg-orange-100 dark:bg-orange-500/20 rounded-lg">
                    <svg class="w-6 h-6 text-orange-600 dark:text-orange-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8c-1.657 0-3 .895-3 2s1.343 2 3 2 3 .895 3 2-1.343 2-3 2m0-8c1.11 0 2.08.402 2.599 1M12 8V7m0 1v8m0 0v1m0-1c-1.11 0-2.08-.402-2.599-1M21 12a9 9 0 11-18 0 9 9 0 0118 0z"/>
                    </svg>
                </div>
                <div>
                    <p class="text-xs text-gray-500 dark:text-zinc-400">Valor Compra</p>
                    <p class="text-xl font-bold text-orange-600 dark:text-orange-400">S/ {{ number_format($this->totals['total_purchase_value'], 2) }}</p>
                </div>
            </div>
        </div>

        <div class="bg-white dark:bg-zinc-800 rounded-lg shadow-sm dark:shadow-zinc-900/50 border border-gray-200 dark:border-zinc-700 p-4">
            <div class="flex items-center gap-3">
                <div class="p-3 bg-green-100 dark:bg-green-500/20 rounded-lg">
                    <svg class="w-6 h-6 text-green-600 dark:text-green-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8c-1.657 0-3 .895-3 2s1.343 2 3 2 3 .895 3 2-1.343 2-3 2m0-8c1.11 0 2.08.402 2.599 1M12 8V7m0 1v8m0 0v1m0-1c-1.11 0-2.08-.402-2.599-1M21 12a9 9 0 11-18 0 9 9 0 0118 0z"/>
                    </svg>
                </div>
                <div>
                    <p class="text-xs text-gray-500 dark:text-zinc-400">Valor Venta</p>
                    <p class="text-xl font-bold text-green-600 dark:text-green-400">S/ {{ number_format($this->totals['total_sale_value'], 2) }}</p>
                </div>
            </div>
        </div>

        <div class="bg-gradient-to-r from-purple-500 to-pink-600 rounded-lg shadow-lg p-4 text-white">
            <div class="flex items-center gap-3">
                <div class="p-3 bg-white/20 rounded-lg">
                    <svg class="w-6 h-6 text-white" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13 7h8m0 0v8m0-8l-8 8-4-4-6 6"/>
                    </svg>
                </div>
                <div>
                    <p class="text-xs text-purple-100">Utilidad Potencial</p>
                    <p class="text-xl font-bold">S/ {{ number_format($this->totals['potential_profit'], 2) }}</p>
                </div>
            </div>
        </div>
    </div>

    {{-- Filtros --}}
    <div class="bg-white dark:bg-zinc-800 rounded-lg shadow-sm dark:shadow-zinc-900/50 border border-gray-200 dark:border-zinc-700 p-4">
        <div class="grid grid-cols-1 md:grid-cols-4 gap-4">
            <flux:input icon="magnifying-glass" wire:model.live.debounce.300ms="search" placeholder="Buscar producto..." />

            <select wire:model.live="categoryFilter" class="rounded-lg border-0 bg-white dark:bg-white/5 px-3 py-2 text-sm text-zinc-900 dark:text-white shadow-sm ring-1 ring-inset ring-zinc-950/10 dark:ring-white/10 focus:ring-2 focus:ring-indigo-600 dark:focus:ring-indigo-500 [&>option]:bg-white [&>option]:dark:bg-zinc-800 [&>option]:text-zinc-900 [&>option]:dark:text-white">
                <option value="">Todas las categorías</option>
                @foreach($this->categories as $category)
                    <option value="{{ $category->id }}">{{ $category->name }}</option>
                @endforeach
            </select>

            <select wire:model.live="stockFilter" class="rounded-lg border-0 bg-white dark:bg-white/5 px-3 py-2 text-sm text-zinc-900 dark:text-white shadow-sm ring-1 ring-inset ring-zinc-950/10 dark:ring-white/10 focus:ring-2 focus:ring-indigo-600 dark:focus:ring-indigo-500 [&>option]:bg-white [&>option]:dark:bg-zinc-800 [&>option]:text-zinc-900 [&>option]:dark:text-white">
                <option value="all">Todo el stock</option>
                <option value="low">Stock bajo</option>
                <option value="over">Sobre stock</option>
                <option value="zero">Sin stock</option>
            </select>

            <div class="flex items-center gap-3">
                <flux:checkbox wire:model.live="showInactive" />
                <flux:label>Mostrar inactivos</flux:label>
            </div>
        </div>
    </div>

    {{-- Tabla --}}
    <div class="bg-white dark:bg-zinc-800 rounded-lg shadow-sm dark:shadow-zinc-900/50 border border-gray-200 dark:border-zinc-700 overflow-hidden">
        <div class="overflow-x-auto">
            <table class="min-w-full divide-y divide-gray-200 dark:divide-zinc-700">
                <thead class="bg-gray-50 dark:bg-zinc-900/50">
                    <tr>
                        <th scope="col" class="px-6 py-3 text-left text-xs font-medium text-gray-500 dark:text-zinc-400 uppercase">Código</th>
                        <th scope="col" class="px-6 py-3 text-left text-xs font-medium text-gray-500 dark:text-zinc-400 uppercase">Producto</th>
                        <th scope="col" class="px-6 py-3 text-left text-xs font-medium text-gray-500 dark:text-zinc-400 uppercase">Categoría</th>
                        <th scope="col" class="px-6 py-3 text-center text-xs font-medium text-gray-500 dark:text-zinc-400 uppercase">Stock</th>
                        <th scope="col" class="px-6 py-3 text-right text-xs font-medium text-gray-500 dark:text-zinc-400 uppercase">P. Compra</th>
                        <th scope="col" class="px-6 py-3 text-right text-xs font-medium text-gray-500 dark:text-zinc-400 uppercase">P. Venta</th>
                        <th scope="col" class="px-6 py-3 text-right text-xs font-medium text-gray-500 dark:text-zinc-400 uppercase">Valor Compra</th>
                        <th scope="col" class="px-6 py-3 text-right text-xs font-medium text-gray-500 dark:text-zinc-400 uppercase">Valor Venta</th>
                        <th scope="col" class="px-6 py-3 text-right text-xs font-medium text-gray-500 dark:text-zinc-400 uppercase">Utilidad</th>
                    </tr>
                </thead>
                <tbody class="bg-white dark:bg-zinc-800 divide-y divide-gray-200 dark:divide-zinc-700">
                    @forelse($products as $product)
                        <tr class="hover:bg-gray-50 dark:hover:bg-zinc-700/50 transition-colors">
                            <td class="px-6 py-4 whitespace-nowrap">
                                <span class="font-mono text-sm font-semibold text-indigo-600 dark:text-indigo-400">{{ $product->code }}</span>
                            </td>
                            <td class="px-6 py-4">
                                <div>
                                    <p class="font-medium text-gray-900 dark:text-zinc-100">{{ $product->name }}</p>
                                    @if(!$product->active)
                                        <span class="inline-flex items-center px-2 py-0.5 rounded text-xs font-medium bg-gray-100 dark:bg-zinc-700 text-gray-800 dark:text-zinc-300 mt-1">Inactivo</span>
                                    @endif
                                </div>
                            </td>
                            <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-600 dark:text-zinc-400">
                                {{ $product->category->name }}
                            </td>
                            <td class="px-6 py-4 text-center">
                                <div>
                                    <p class="font-semibold {{ $product->stock_status === 'low' ? 'text-red-600 dark:text-red-400' : ($product->stock_status === 'over' ? 'text-orange-600 dark:text-orange-400' : ($product->current_stock <= 0 ? 'text-gray-400' : 'text-green-600 dark:text-green-400')) }}">
                                        {{ number_format($product->current_stock, 2) }}
                                    </p>
                                    <p class="text-xs text-gray-500 dark:text-zinc-400">{{ $product->unit }}</p>
                                </div>
                            </td>
                            <td class="px-6 py-4 text-right text-sm text-gray-900 dark:text-zinc-100">
                                S/ {{ number_format($product->purchase_price, 2) }}
                            </td>
                            <td class="px-6 py-4 text-right text-sm font-medium text-gray-900 dark:text-zinc-100">
                                S/ {{ number_format($product->sale_price, 2) }}
                            </td>
                            <td class="px-6 py-4 text-right text-sm font-semibold text-orange-600 dark:text-orange-400">
                                S/ {{ number_format($product->current_stock * $product->purchase_price, 2) }}
                            </td>
                            <td class="px-6 py-4 text-right text-sm font-semibold text-green-600 dark:text-green-400">
                                S/ {{ number_format($product->current_stock * $product->sale_price, 2) }}
                            </td>
                            <td class="px-6 py-4 text-right text-sm font-bold {{ ($product->sale_price - $product->purchase_price) >= 0 ? 'text-purple-600 dark:text-purple-400' : 'text-red-600 dark:text-red-400' }}">
                                S/ {{ number_format($product->current_stock * ($product->sale_price - $product->purchase_price), 2) }}
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="9" class="px-6 py-12 text-center">
                                <svg class="mx-auto h-12 w-12 text-gray-400 dark:text-zinc-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M20 13V6a2 2 0 00-2-2H6a2 2 0 00-2 2v7m16 0v5a2 2 0 01-2 2H6a2 2 0 01-2-2v-5m16 0h-2.586a1 1 0 00-.707.293l-2.414 2.414a1 1 0 01-.707.293h-3.172a1 1 0 01-.707-.293l-2.414-2.414A1 1 0 006.586 13H4"/>
                                </svg>
                                <flux:heading class="mt-2 text-gray-500 dark:text-zinc-400">No se encontraron productos</flux:heading>
                                <flux:subheading class="text-gray-400 dark:text-zinc-500">Ajusta los filtros para ver resultados</flux:subheading>
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>

    {{-- Paginación --}}
    <div>{{ $products->links() }}</div>
</div>

@script
<script>
    $wire.on('export-pdf', () => {
        Swal.fire({
            icon: 'info',
            title: 'Exportar a PDF',
            text: 'Funcionalidad en desarrollo',
            confirmButtonColor: '#4f46e5',
            background: document.documentElement.classList.contains('dark') ? '#27272a' : '#ffffff',
            color: document.documentElement.classList.contains('dark') ? '#fafafa' : '#000000'
        });
    });

    $wire.on('export-excel', () => {
        Swal.fire({
            icon: 'info',
            title: 'Exportar a Excel',
            text: 'Funcionalidad en desarrollo',
            confirmButtonColor: '#4f46e5',
            background: document.documentElement.classList.contains('dark') ? '#27272a' : '#ffffff',
            color: document.documentElement.classList.contains('dark') ? '#fafafa' : '#000000'
        });
    });
</script>
@endscript
