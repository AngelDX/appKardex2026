<?php

use App\Livewire\Categories\CategoryIndex;
use App\Livewire\Customers\CustomerIndex;
use App\Livewire\Dashboard\DashboardIndex;
use App\Livewire\Movements\MovementIndex;
use App\Livewire\Products\ProductIndex;
use App\Livewire\Reports\InventoryReport;
use App\Livewire\Reports\KardexReport;
use App\Livewire\Sales\SaleIndex;
use App\Livewire\Settings\Appearance;
use App\Livewire\Settings\Password;
use App\Livewire\Settings\Profile;
use App\Livewire\Settings\TwoFactor;
use App\Livewire\Suppliers\SupplierIndex;
use Illuminate\Support\Facades\Route;
use Laravel\Fortify\Features;

Route::middleware(['auth'])->group(function () {
    Route::redirect('settings', 'settings/profile');

    Route::livewire('settings/profile', Profile::class)->name('profile.edit');
});

Route::middleware(['auth', 'verified'])->group(function () {
    Route::livewire('settings/password', Password::class)->name('user-password.edit');
    Route::livewire('settings/appearance', Appearance::class)->name('appearance.edit');

    Route::livewire('settings/two-factor', TwoFactor::class)
        ->middleware(
            when(
                Features::canManageTwoFactorAuthentication()
                && Features::optionEnabled(Features::twoFactorAuthentication(), 'confirmPassword'),
                ['password.confirm'],
                [],
            ),
        )
        ->name('two-factor.show');
});

Route::middleware(['auth','verified'])->group(function () {
     Route::get('/dashboard', DashboardIndex::class)->name('dashboard');
    Route::get('/categorias', CategoryIndex::class)->name('categories.index');
    Route::get('/productos', ProductIndex::class)->name('products.index');
    Route::get('/proveedores', SupplierIndex::class)->name('suppliers.index');
    Route::get('/clientes', CustomerIndex::class)->name('customers.index');
    Route::get('/movimientos', MovementIndex::class)->name('movements.index');
    Route::get('/reportes', KardexReport::class)->name('reports.index');
    Route::get('/inventario', InventoryReport::class)->name('invetory.index');
    Route::get('/ventas', SaleIndex::class)->name('sales.index');
});
