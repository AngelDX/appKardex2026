<div class="space-y-6">
    <div>
        <flux:heading size="xl">Reporte Kardex</flux:heading>
        <flux:subheading>Consulta el historial de movimientos por producto</flux:subheading>
    </div>

    {{-- Filtros --}}
    <div class="bg-white dark:bg-zinc-800 rounded-lg shadow-sm dark:shadow-zinc-900/50 border border-gray-200 dark:border-zinc-700 p-6">
        <div class="grid grid-cols-1 md:grid-cols-4 gap-4">
            <div class="md:col-span-2">
                <flux:label>Producto <span class="text-red-500">*</span></flux:label>
                <select wire:model="product_id" class="mt-1 w-full rounded-lg border-0 bg-white dark:bg-white/5 px-3 py-2 text-sm text-zinc-900 dark:text-white shadow-sm ring-1 ring-inset ring-zinc-950/10 dark:ring-white/10 focus:ring-2 focus:ring-indigo-600 dark:focus:ring-indigo-500 [&>option]:bg-white [&>option]:dark:bg-zinc-800 [&>option]:text-zinc-900 [&>option]:dark:text-white">
                    <option value="">Seleccione un producto...</option>
                    @foreach($this->products as $product)
                        <option value="{{ $product->id }}">{{ $product->code }} - {{ $product->name }}</option>
                    @endforeach
                </select>
                @error('product_id') <p class="mt-1 text-sm text-red-600 dark:text-red-400">{{ $message }}</p> @enderror
            </div>

            <div>
                <flux:label>Desde <span class="text-red-500">*</span></flux:label>
                <flux:input type="date" wire:model="dateFrom" />
                @error('dateFrom') <p class="mt-1 text-sm text-red-600 dark:text-red-400">{{ $message }}</p> @enderror
            </div>

            <div>
                <flux:label>Hasta <span class="text-red-500">*</span></flux:label>
                <flux:input type="date" wire:model="dateTo" />
                @error('dateTo') <p class="mt-1 text-sm text-red-600 dark:text-red-400">{{ $message }}</p> @enderror
            </div>
        </div>

        <div class="flex items-center gap-3 mt-4">
            <flux:button icon="magnifying-glass" wire:click="generateReport" class="bg-indigo-600 hover:bg-indigo-700 dark:bg-indigo-500 dark:hover:bg-indigo-600 text-white">
                Generar Reporte
            </flux:button>
            @if($showReport)
                <flux:button icon="arrow-path" wire:click="resetReport" variant="ghost">
                    Nuevo Reporte
                </flux:button>
                <flux:spacer />
                <flux:button icon="arrow-down-tray" wire:click="exportExcel" variant="ghost">
                    Excel
                </flux:button>
                <flux:button icon="printer" wire:click="exportPdf" variant="ghost">
                    PDF
                </flux:button>
            @endif
        </div>
    </div>

    {{-- Información del Producto --}}
    @if($showReport && $this->selectedProduct)
        <div class="bg-gradient-to-r from-indigo-500 to-purple-600 rounded-lg shadow-lg p-6 text-white">
            <div class="grid grid-cols-1 md:grid-cols-4 gap-4">
                <div>
                    <p class="text-indigo-100 text-sm">Código</p>
                    <p class="text-xl font-bold">{{ $this->selectedProduct->code }}</p>
                </div>
                <div class="md:col-span-2">
                    <p class="text-indigo-100 text-sm">Producto</p>
                    <p class="text-xl font-bold">{{ $this->selectedProduct->name }}</p>
                    <p class="text-sm text-indigo-100">{{ $this->selectedProduct->category->name }}</p>
                </div>
                <div>
                    <p class="text-indigo-100 text-sm">Método de Valoración</p>
                    <p class="text-lg font-semibold">{{ $this->selectedProduct->valuation_method_name }}</p>
                </div>
            </div>
        </div>

        {{-- Kardex Table --}}
        <div class="bg-white dark:bg-zinc-800 rounded-lg shadow-sm dark:shadow-zinc-900/50 border border-gray-200 dark:border-zinc-700 overflow-hidden">
            <div class="overflow-x-auto">
                <table class="min-w-full divide-y divide-gray-200 dark:divide-zinc-700">
                    <thead class="bg-gray-50 dark:bg-zinc-900/50">
                        <tr>
                            <th scope="col" class="px-4 py-3 text-left text-xs font-medium text-gray-500 dark:text-zinc-400 uppercase">Fecha</th>
                            <th scope="col" class="px-4 py-3 text-left text-xs font-medium text-gray-500 dark:text-zinc-400 uppercase">Detalle</th>
                            <th scope="col" class="px-4 py-3 text-center text-xs font-medium text-gray-500 dark:text-zinc-400 uppercase" colspan="3">Entradas</th>
                            <th scope="col" class="px-4 py-3 text-center text-xs font-medium text-gray-500 dark:text-zinc-400 uppercase" colspan="3">Salidas</th>
                            <th scope="col" class="px-4 py-3 text-center text-xs font-medium text-gray-500 dark:text-zinc-400 uppercase" colspan="3">Saldo</th>
                        </tr>
                        <tr class="bg-gray-100 dark:bg-zinc-800">
                            <th colspan="2"></th>
                            <th class="px-2 py-2 text-center text-xs text-gray-600 dark:text-zinc-400">Cant.</th>
                            <th class="px-2 py-2 text-center text-xs text-gray-600 dark:text-zinc-400">P.U.</th>
                            <th class="px-2 py-2 text-center text-xs text-gray-600 dark:text-zinc-400">Total</th>
                            <th class="px-2 py-2 text-center text-xs text-gray-600 dark:text-zinc-400">Cant.</th>
                            <th class="px-2 py-2 text-center text-xs text-gray-600 dark:text-zinc-400">P.U.</th>
                            <th class="px-2 py-2 text-center text-xs text-gray-600 dark:text-zinc-400">Total</th>
                            <th class="px-2 py-2 text-center text-xs text-gray-600 dark:text-zinc-400">Cant.</th>
                            <th class="px-2 py-2 text-center text-xs text-gray-600 dark:text-zinc-400">P.U.</th>
                            <th class="px-2 py-2 text-center text-xs text-gray-600 dark:text-zinc-400">Total</th>
                        </tr>
                    </thead>
                    <tbody class="bg-white dark:bg-zinc-800 divide-y divide-gray-200 dark:divide-zinc-700">
                        @forelse($this->kardexEntries as $entry)
                            <tr class="hover:bg-gray-50 dark:hover:bg-zinc-700/50 transition-colors">
                                <td class="px-4 py-3 whitespace-nowrap text-sm text-gray-900 dark:text-zinc-100">
                                    {{ $entry->date->format('d/m/Y') }}
                                </td>
                                <td class="px-4 py-3 text-sm text-gray-900 dark:text-zinc-100">
                                    <div>
                                        <p class="font-medium">{{ $entry->movement->document_type }}: {{ $entry->movement->document_number }}</p>
                                        <p class="text-xs text-gray-500 dark:text-zinc-400">
                                            {{ $entry->movement->supplier?->business_name ?? $entry->movement->customer?->business_name }}
                                        </p>
                                    </div>
                                </td>
                                {{-- Entradas --}}
                                @if($entry->type === 'entry')
                                    <td class="px-2 py-3 text-center text-sm text-green-600 dark:text-green-400 font-medium">{{ number_format($entry->quantity, 2) }}</td>
                                    <td class="px-2 py-3 text-center text-sm text-gray-900 dark:text-zinc-100">{{ number_format($entry->unit_price, 2) }}</td>
                                    <td class="px-2 py-3 text-center text-sm text-gray-900 dark:text-zinc-100">{{ number_format($entry->total_price, 2) }}</td>
                                    <td class="px-2 py-3 text-center text-sm text-gray-400">-</td>
                                    <td class="px-2 py-3 text-center text-sm text-gray-400">-</td>
                                    <td class="px-2 py-3 text-center text-sm text-gray-400">-</td>
                                @else
                                    <td class="px-2 py-3 text-center text-sm text-gray-400">-</td>
                                    <td class="px-2 py-3 text-center text-sm text-gray-400">-</td>
                                    <td class="px-2 py-3 text-center text-sm text-gray-400">-</td>
                                    <td class="px-2 py-3 text-center text-sm text-red-600 dark:text-red-400 font-medium">{{ number_format($entry->quantity, 2) }}</td>
                                    <td class="px-2 py-3 text-center text-sm text-gray-900 dark:text-zinc-100">{{ number_format($entry->unit_price, 2) }}</td>
                                    <td class="px-2 py-3 text-center text-sm text-gray-900 dark:text-zinc-100">{{ number_format($entry->total_price, 2) }}</td>
                                @endif
                                {{-- Saldo --}}
                                <td class="px-2 py-3 text-center text-sm font-semibold text-indigo-600 dark:text-indigo-400">{{ number_format($entry->balance_quantity, 2) }}</td>
                                <td class="px-2 py-3 text-center text-sm text-gray-900 dark:text-zinc-100">{{ number_format($entry->balance_unit_price, 2) }}</td>
                                <td class="px-2 py-3 text-center text-sm font-semibold text-gray-900 dark:text-zinc-100">{{ number_format($entry->balance_total_price, 2) }}</td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="11" class="px-6 py-12 text-center">
                                    <svg class="mx-auto h-12 w-12 text-gray-400 dark:text-zinc-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12h6m-6 4h6m2 5H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z"/>
                                    </svg>
                                    <flux:heading class="mt-2 text-gray-500 dark:text-zinc-400">No hay movimientos en el periodo seleccionado</flux:heading>
                                    <flux:subheading class="text-gray-400 dark:text-zinc-500">Intenta con otro rango de fechas</flux:subheading>
                                </td>
                            </tr>
                        @endforelse
                    </tbody>
                    @if($this->kardexEntries->isNotEmpty())
                        <tfoot class="bg-gray-50 dark:bg-zinc-900/50">
                            <tr>
                                <td colspan="8" class="px-4 py-3 text-right font-semibold text-gray-900 dark:text-zinc-100">Saldo Final:</td>
                                <td class="px-2 py-3 text-center font-bold text-indigo-600 dark:text-indigo-400">
                                    {{ number_format($this->kardexEntries->last()->balance_quantity, 2) }}
                                </td>
                                <td class="px-2 py-3 text-center font-semibold text-gray-900 dark:text-zinc-100">
                                    {{ number_format($this->kardexEntries->last()->balance_unit_price, 2) }}
                                </td>
                                <td class="px-2 py-3 text-center font-bold text-gray-900 dark:text-zinc-100">
                                    S/ {{ number_format($this->kardexEntries->last()->balance_total_price, 2) }}
                                </td>
                            </tr>
                        </tfoot>
                    @endif
                </table>
            </div>
        </div>
    @endif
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
