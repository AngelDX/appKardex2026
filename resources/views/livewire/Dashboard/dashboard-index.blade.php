<div class="space-y-6">
    <!-- Header -->
    <div>
        <h1 class="text-3xl font-bold text-gray-900 dark:text-white">Dashboard</h1>
        <p class="mt-1 text-sm text-gray-500 dark:text-zinc-400">Bienvenido al Sistema de Gestión de Inventario Kardex IoT</p>
    </div>

    <!-- Stats Cards -->
    <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-4 gap-6">
        <!-- Total Productos -->
        <div class="bg-white dark:bg-zinc-800 rounded-lg shadow-sm dark:shadow-zinc-900/50 border border-gray-200 dark:border-zinc-700 p-6">
            <div class="flex items-center justify-between">
                <div>
                    <p class="text-sm font-medium text-gray-600 dark:text-zinc-400">Total Productos</p>
                    <p class="text-3xl font-bold text-gray-900 dark:text-white mt-2">{{ number_format($this->totalProducts) }}</p>
                </div>
                <div class="p-3 bg-indigo-100 dark:bg-indigo-500/20 rounded-lg">
                    <svg class="w-8 h-8 text-indigo-600 dark:text-indigo-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M20 7l-8-4-8 4m16 0l-8 4m8-4v10l-8 4m0-10L4 7m8 4v10M4 7v10l8 4"/>
                    </svg>
                </div>
            </div>
            <p class="text-xs text-gray-500 dark:text-zinc-400 mt-4">Productos activos en el sistema</p>
        </div>

        <!-- Stock Total -->
        <div class="bg-white dark:bg-zinc-800 rounded-lg shadow-sm dark:shadow-zinc-900/50 border border-gray-200 dark:border-zinc-700 p-6">
            <div class="flex items-center justify-between">
                <div>
                    <p class="text-sm font-medium text-gray-600 dark:text-zinc-400">Stock Total</p>
                    <p class="text-3xl font-bold text-gray-900 dark:text-white mt-2">{{ number_format($this->totalStock, 0) }}</p>
                </div>
                <div class="p-3 bg-blue-100 dark:bg-blue-500/20 rounded-lg">
                    <svg class="w-8 h-8 text-blue-600 dark:text-blue-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M7 12l3-3 3 3 4-4M8 21l4-4 4 4M3 4h18M4 4h16v12a1 1 0 01-1 1H5a1 1 0 01-1-1V4z"/>
                    </svg>
                </div>
            </div>
            <p class="text-xs text-gray-500 dark:text-zinc-400 mt-4">S/ {{ number_format($this->totalStockValue, 2) }} en inventario</p>
        </div>

        <!-- Ventas del Mes -->
        <div class="bg-white dark:bg-zinc-800 rounded-lg shadow-sm dark:shadow-zinc-900/50 border border-gray-200 dark:border-zinc-700 p-6">
            <div class="flex items-center justify-between">
                <div>
                    <p class="text-sm font-medium text-gray-600 dark:text-zinc-400">Ventas del Mes</p>
                    <p class="text-3xl font-bold text-gray-900 dark:text-white mt-2">S/ {{ number_format($this->salesThisMonth, 0) }}</p>
                </div>
                <div class="p-3 bg-green-100 dark:bg-green-500/20 rounded-lg">
                    <svg class="w-8 h-8 text-green-600 dark:text-green-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8c-1.657 0-3 .895-3 2s1.343 2 3 2 3 .895 3 2-1.343 2-3 2m0-8c1.11 0 2.08.402 2.599 1M12 8V7m0 1v8m0 0v1m0-1c-1.11 0-2.08-.402-2.599-1M21 12a9 9 0 11-18 0 9 9 0 0118 0z"/>
                    </svg>
                </div>
            </div>
            <p class="text-xs text-gray-500 dark:text-zinc-400 mt-4">{{ number_format($this->salesCountThisMonth) }} ventas realizadas</p>
        </div>

        <!-- Stock Bajo -->
        <div class="bg-white dark:bg-zinc-800 rounded-lg shadow-sm dark:shadow-zinc-900/50 border border-gray-200 dark:border-zinc-700 p-6">
            <div class="flex items-center justify-between">
                <div>
                    <p class="text-sm font-medium text-gray-600 dark:text-zinc-400">Alertas Stock</p>
                    <p class="text-3xl font-bold {{ $this->lowStockProducts > 0 ? 'text-red-600 dark:text-red-400' : 'text-gray-900 dark:text-white' }} mt-2">{{ number_format($this->lowStockProducts) }}</p>
                </div>
                <div class="p-3 {{ $this->lowStockProducts > 0 ? 'bg-red-100 dark:bg-red-500/20' : 'bg-gray-100 dark:bg-zinc-700' }} rounded-lg">
                    <svg class="w-8 h-8 {{ $this->lowStockProducts > 0 ? 'text-red-600 dark:text-red-400' : 'text-gray-600 dark:text-zinc-400' }}" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 9v2m0 4h.01m-6.938 4h13.856c1.54 0 2.502-1.667 1.732-3L13.732 4c-.77-1.333-2.694-1.333-3.464 0L3.34 16c-.77 1.333.192 3 1.732 3z"/>
                    </svg>
                </div>
            </div>
            <p class="text-xs text-gray-500 dark:text-zinc-400 mt-4">Productos bajo stock mínimo</p>
        </div>
    </div>

    <!-- Secondary Stats -->
    <div class="grid grid-cols-2 md:grid-cols-4 gap-4">
        <div class="bg-white dark:bg-zinc-800 rounded-lg shadow-sm border border-gray-200 dark:border-zinc-700 p-4">
            <p class="text-xs text-gray-500 dark:text-zinc-400">Categorías</p>
            <p class="text-2xl font-bold text-gray-900 dark:text-white mt-1">{{ number_format($this->stats['categories']) }}</p>
        </div>
        <div class="bg-white dark:bg-zinc-800 rounded-lg shadow-sm border border-gray-200 dark:border-zinc-700 p-4">
            <p class="text-xs text-gray-500 dark:text-zinc-400">Clientes</p>
            <p class="text-2xl font-bold text-gray-900 dark:text-white mt-1">{{ number_format($this->stats['customers']) }}</p>
        </div>
        <div class="bg-white dark:bg-zinc-800 rounded-lg shadow-sm border border-gray-200 dark:border-zinc-700 p-4">
            <p class="text-xs text-gray-500 dark:text-zinc-400">Proveedores</p>
            <p class="text-2xl font-bold text-gray-900 dark:text-white mt-1">{{ number_format($this->stats['suppliers']) }}</p>
        </div>
        <div class="bg-white dark:bg-zinc-800 rounded-lg shadow-sm border border-gray-200 dark:border-zinc-700 p-4">
            <p class="text-xs text-gray-500 dark:text-zinc-400">Movimientos (mes)</p>
            <p class="text-2xl font-bold text-gray-900 dark:text-white mt-1">{{ number_format($this->stats['movements_this_month']) }}</p>
        </div>
    </div>

    <div class="grid grid-cols-1 lg:grid-cols-2 gap-6">
        <!-- Productos con Stock Bajo -->
        <div class="bg-white dark:bg-zinc-800 rounded-lg shadow-sm dark:shadow-zinc-900/50 border border-gray-200 dark:border-zinc-700 p-6">
            <div class="flex items-center justify-between mb-4">
                <h2 class="text-lg font-semibold text-gray-900 dark:text-white">Productos con Stock Bajo</h2>
                <a href="{{ route('products.index') }}" class="text-sm text-indigo-600 dark:text-indigo-400 hover:text-indigo-700 dark:hover:text-indigo-300">
                    Ver todos →
                </a>
            </div>
            @if($this->lowStockProductsList->count() > 0)
                <div class="space-y-3">
                    @foreach($this->lowStockProductsList as $product)
                        <div class="flex items-center justify-between p-3 bg-red-50 dark:bg-red-500/10 rounded-lg border border-red-200 dark:border-red-500/20">
                            <div class="flex-1">
                                <p class="font-medium text-gray-900 dark:text-zinc-100">{{ $product->name }}</p>
                                <p class="text-xs text-gray-500 dark:text-zinc-400">{{ $product->category->name }}</p>
                            </div>
                            <div class="text-right">
                                <p class="text-sm font-bold text-red-600 dark:text-red-400">{{ number_format($product->current_stock, 2) }}</p>
                                <p class="text-xs text-gray-500 dark:text-zinc-400">Mín: {{ number_format($product->min_stock, 2) }}</p>
                            </div>
                        </div>
                    @endforeach
                </div>
            @else
                <div class="text-center py-8">
                    <svg class="mx-auto h-12 w-12 text-gray-400 dark:text-zinc-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z"/>
                    </svg>
                    <p class="mt-2 text-sm text-green-600 dark:text-green-400 font-medium">¡Todo el stock está en niveles óptimos!</p>
                </div>
            @endif
        </div>

        <!-- Productos Más Vendidos -->
        <div class="bg-white dark:bg-zinc-800 rounded-lg shadow-sm dark:shadow-zinc-900/50 border border-gray-200 dark:border-zinc-700 p-6">
            <div class="flex items-center justify-between mb-4">
                <h2 class="text-lg font-semibold text-gray-900 dark:text-white">Más Vendidos (Este Mes)</h2>
                <a href="{{ route('invetory.index') }}" class="text-sm text-indigo-600 dark:text-indigo-400 hover:text-indigo-700 dark:hover:text-indigo-300">
                    Ver reporte →
                </a>
            </div>
            @if($this->topSellingProducts->count() > 0)
                <div class="space-y-3">
                    @foreach($this->topSellingProducts as $product)
                        <div class="flex items-center justify-between p-3 bg-green-50 dark:bg-green-500/10 rounded-lg">
                            <div class="flex-1">
                                <p class="font-medium text-gray-900 dark:text-zinc-100">{{ $product->name }}</p>
                                <p class="text-xs text-gray-500 dark:text-zinc-400">{{ $product->category->name }}</p>
                            </div>
                            <div class="text-right">
                                <p class="text-sm font-bold text-green-600 dark:text-green-400">{{ number_format($product->total_sold) }}</p>
                                <p class="text-xs text-gray-500 dark:text-zinc-400">vendidos</p>
                            </div>
                        </div>
                    @endforeach
                </div>
            @else
                <div class="text-center py-8">
                    <svg class="mx-auto h-12 w-12 text-gray-400 dark:text-zinc-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M16 11V7a4 4 0 00-8 0v4M5 9h14l1 12H4L5 9z"/>
                    </svg>
                    <p class="mt-2 text-sm text-gray-500 dark:text-zinc-400">No hay ventas este mes</p>
                </div>
            @endif
        </div>
    </div>

    <!-- Recent Activity -->
    <div class="grid grid-cols-1 lg:grid-cols-2 gap-6">
        <!-- Últimas Ventas -->
        <div class="bg-white dark:bg-zinc-800 rounded-lg shadow-sm dark:shadow-zinc-900/50 border border-gray-200 dark:border-zinc-700 p-6">
            <div class="flex items-center justify-between mb-4">
                <h2 class="text-lg font-semibold text-gray-900 dark:text-white">Últimas Ventas</h2>
                <a href="{{ route('sales.index') }}" class="text-sm text-indigo-600 dark:text-indigo-400 hover:text-indigo-700 dark:hover:text-indigo-300">
                    Ver todas →
                </a>
            </div>
            @if($this->recentSales->count() > 0)
                <div class="space-y-3">
                    @foreach($this->recentSales as $sale)
                        <div class="flex items-center justify-between p-3 hover:bg-gray-50 dark:hover:bg-zinc-700/50 rounded-lg transition-colors">
                            <div class="flex-1">
                                <div class="flex items-center gap-2 mb-1">
                                    <p class="font-medium text-gray-900 dark:text-zinc-100">{{ $sale->document_number }}</p>
                                    @if($sale->status === 'PAGADO')
                                        <span class="px-2 py-0.5 text-xs rounded-full bg-green-100 dark:bg-green-500/20 text-green-800 dark:text-green-300">Pagado</span>
                                    @endif
                                </div>
                                <p class="text-xs text-gray-500 dark:text-zinc-400">{{ $sale->customer->business_name }}</p>
                            </div>
                            <div class="text-right">
                                <p class="text-sm font-semibold text-gray-900 dark:text-zinc-100">S/ {{ number_format($sale->total, 2) }}</p>
                                <p class="text-xs text-gray-500 dark:text-zinc-400">{{ $sale->sale_date->format('d/m/Y') }}</p>
                            </div>
                        </div>
                    @endforeach
                </div>
            @else
                <div class="text-center py-8">
                    <svg class="mx-auto h-12 w-12 text-gray-400 dark:text-zinc-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12h6m-6 4h6m2 5H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z"/>
                    </svg>
                    <p class="mt-2 text-sm text-gray-500 dark:text-zinc-400">No hay ventas registradas</p>
                </div>
            @endif
        </div>

        <!-- Últimos Movimientos -->
        <div class="bg-white dark:bg-zinc-800 rounded-lg shadow-sm dark:shadow-zinc-900/50 border border-gray-200 dark:border-zinc-700 p-6">
            <div class="flex items-center justify-between mb-4">
                <h2 class="text-lg font-semibold text-gray-900 dark:text-white">Últimos Movimientos</h2>
                <a href="{{ route('movements.index') }}" class="text-sm text-indigo-600 dark:text-indigo-400 hover:text-indigo-700 dark:hover:text-indigo-300">
                    Ver todos →
                </a>
            </div>
            @if($this->recentMovements->count() > 0)
                <div class="space-y-3">
                    @foreach($this->recentMovements as $movement)
                        <div class="flex items-center justify-between p-3 hover:bg-gray-50 dark:hover:bg-zinc-700/50 rounded-lg transition-colors">
                            <div class="flex-1">
                                <div class="flex items-center gap-2 mb-1">
                                    <p class="font-medium text-gray-900 dark:text-zinc-100">{{ $movement->document_number }}</p>
                                    @if($movement->type === 'entry')
                                        <span class="px-2 py-0.5 text-xs rounded-full bg-green-100 dark:bg-green-500/20 text-green-800 dark:text-green-300">Entrada</span>
                                    @else
                                        <span class="px-2 py-0.5 text-xs rounded-full bg-red-100 dark:bg-red-500/20 text-red-800 dark:text-red-300">Salida</span>
                                    @endif
                                </div>
                                <p class="text-xs text-gray-500 dark:text-zinc-400">
                                    {{ $movement->supplier?->business_name ?? $movement->customer?->business_name }}
                                </p>
                            </div>
                            <div class="text-right">
                                <p class="text-xs text-gray-500 dark:text-zinc-400">{{ $movement->movement_date->format('d/m/Y') }}</p>
                            </div>
                        </div>
                    @endforeach
                </div>
            @else
                <div class="text-center py-8">
                    <svg class="mx-auto h-12 w-12 text-gray-400 dark:text-zinc-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8 7h12m0 0l-4-4m4 4l-4 4m0 6H4m0 0l4 4m-4-4l4-4"/>
                    </svg>
                    <p class="mt-2 text-sm text-gray-500 dark:text-zinc-400">No hay movimientos registrados</p>
                </div>
            @endif
        </div>
    </div>

    <!-- Quick Actions -->
    <div class="grid grid-cols-1 md:grid-cols-3 gap-6">
        <a href="{{ route('products.index') }}" class="block p-6 bg-white dark:bg-zinc-800 rounded-lg shadow-sm dark:shadow-zinc-900/50 border border-gray-200 dark:border-zinc-700 hover:border-indigo-500 dark:hover:border-indigo-500 transition-colors group">
            <div class="flex items-center gap-4">
                <div class="p-3 bg-indigo-100 dark:bg-indigo-500/20 rounded-lg group-hover:bg-indigo-200 dark:group-hover:bg-indigo-500/30 transition-colors">
                    <svg class="w-6 h-6 text-indigo-600 dark:text-indigo-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 6v6m0 0v6m0-6h6m-6 0H6"/>
                    </svg>
                </div>
                <div>
                    <h3 class="font-semibold text-gray-900 dark:text-white">Nuevo Producto</h3>
                    <p class="text-sm text-gray-500 dark:text-zinc-400">Registrar producto</p>
                </div>
            </div>
        </a>

        <a href="{{ route('sales.index') }}" class="block p-6 bg-white dark:bg-zinc-800 rounded-lg shadow-sm dark:shadow-zinc-900/50 border border-gray-200 dark:border-zinc-700 hover:border-green-500 dark:hover:border-green-500 transition-colors group">
            <div class="flex items-center gap-4">
                <div class="p-3 bg-green-100 dark:bg-green-500/20 rounded-lg group-hover:bg-green-200 dark:group-hover:bg-green-500/30 transition-colors">
                    <svg class="w-6 h-6 text-green-600 dark:text-green-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12h6m-6 4h6m2 5H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z"/>
                    </svg>
                </div>
                <div>
                    <h3 class="font-semibold text-gray-900 dark:text-white">Nueva Venta</h3>
                    <p class="text-sm text-gray-500 dark:text-zinc-400">Emitir comprobante</p>
                </div>
            </div>
        </a>

        <a href="{{ route('invetory.index') }}" class="block p-6 bg-white dark:bg-zinc-800 rounded-lg shadow-sm dark:shadow-zinc-900/50 border border-gray-200 dark:border-zinc-700 hover:border-purple-500 dark:hover:border-purple-500 transition-colors group">
            <div class="flex items-center gap-4">
                <div class="p-3 bg-purple-100 dark:bg-purple-500/20 rounded-lg group-hover:bg-purple-200 dark:group-hover:bg-purple-500/30 transition-colors">
                    <svg class="w-6 h-6 text-purple-600 dark:text-purple-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 17v-2m3 2v-4m3 4v-6m2 10H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z"/>
                    </svg>
                </div>
                <div>
                    <h3 class="font-semibold text-gray-900 dark:text-white">Ver Inventario</h3>
                    <p class="text-sm text-gray-500 dark:text-zinc-400">Reporte general</p>
                </div>
            </div>
        </a>
    </div>
</div>
