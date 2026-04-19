<?php

use App\Http\Controllers\ProfileController;
use App\Http\Controllers\PlantController;
use App\Http\Controllers\CareGuideController;
use App\Http\Controllers\OrderController;
use App\Http\Controllers\CartController;
use App\Http\Controllers\ReportController;
use Illuminate\Support\Facades\Route;

Route::get('/', function () {
    return redirect('/plants');
});

// =============================================
// PLANT ROUTES - NO MIDDLEWARE, PUBLIC ACCESS
// =============================================
Route::get('/plants', [PlantController::class, 'index'])->name('plants.index');
Route::get('/plants/create', [PlantController::class, 'create'])->name('plants.create');
Route::post('/plants', [PlantController::class, 'store'])->name('plants.store');
Route::get('/plants/{plant}', [PlantController::class, 'show'])->name('plants.show');
Route::get('/plants/{plant}/edit', [PlantController::class, 'edit'])->name('plants.edit');
Route::put('/plants/{plant}', [PlantController::class, 'update'])->name('plants.update');
Route::delete('/plants/{plant}', [PlantController::class, 'destroy'])->name('plants.destroy');

// =============================================
// CART ROUTES
// =============================================
Route::get('/cart', [CartController::class, 'index'])->name('cart.index');
Route::post('/cart/add/{plant}', [CartController::class, 'add'])->name('cart.add');
Route::put('/cart/update', [CartController::class, 'update'])->name('cart.update');
Route::delete('/cart/remove/{plantId}', [CartController::class, 'remove'])->name('cart.remove');
Route::post('/cart/clear', [CartController::class, 'clear'])->name('cart.clear');

// =============================================
// PROTECTED ROUTES (AUTH REQUIRED)
// =============================================
Route::middleware(['auth', 'verified'])->group(function () {

    Route::get('/dashboard', function () {
        return redirect('/plants');
    })->name('dashboard');

    Route::get('/profile', [ProfileController::class, 'edit'])->name('profile.edit');
    Route::patch('/profile', [ProfileController::class, 'update'])->name('profile.update');
    Route::delete('/profile', [ProfileController::class, 'destroy'])->name('profile.destroy');

    Route::get('/orders', [OrderController::class, 'index'])->name('orders.index');
    Route::get('/orders/create', [OrderController::class, 'create'])->name('orders.create');
    Route::post('/orders', [OrderController::class, 'store'])->name('orders.store');
    Route::get('/orders/{order}', [OrderController::class, 'show'])->name('orders.show');
    Route::put('/orders/{order}/status', [OrderController::class, 'updateStatus'])->name('orders.update-status');

    Route::get('/care-guides/{careGuide}/download', [CareGuideController::class, 'download'])->name('care-guides.download');
    Route::get('/plants/{plant}/care-guide/create', [CareGuideController::class, 'create'])->name('care-guides.create');
    Route::post('/plants/{plant}/care-guide', [CareGuideController::class, 'store'])->name('care-guides.store');
    Route::get('/care-guides/{careGuide}/edit', [CareGuideController::class, 'edit'])->name('care-guides.edit');
    Route::put('/care-guides/{careGuide}', [CareGuideController::class, 'update'])->name('care-guides.update');

    Route::get('/admin', function () {
        return view('admin.dashboard');
    })->name('admin.dashboard');

    Route::prefix('reports')->name('reports.')->group(function () {
        Route::get('/', [ReportController::class, 'index'])->name('index');
        Route::get('/sales', [ReportController::class, 'salesReport'])->name('sales');
        Route::get('/inventory', [ReportController::class, 'inventoryReport'])->name('inventory');
        Route::get('/download/inventory', [ReportController::class, 'downloadInventoryPDF'])->name('download.inventory');
        Route::post('/send-inventory-email', [ReportController::class, 'sendInventoryEmail'])->name('send-inventory-email');
        Route::get('/download/sales', [ReportController::class, 'downloadSalesPDF'])->name('download.sales');
        Route::post('/send-sales-email', [ReportController::class, 'sendSalesEmail'])->name('send-sales-email');
    });
});

require __DIR__.'/auth.php';
