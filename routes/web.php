<?php

use App\Http\Controllers\ProfileController;
use App\Http\Controllers\MedicineController;
use App\Http\Controllers\CartController;
use App\Http\Controllers\CheckoutController;
use App\Http\Controllers\PrescriptionController;
use App\Http\Controllers\Admin\MedicineController as AdminMedicineController;
use App\Http\Controllers\Admin\OrderController as AdminOrderController;
use App\Http\Controllers\Admin\DashboardController as AdminDashboardController;
use App\Http\Controllers\Admin\PrescriptionController as AdminPrescriptionController;
use App\Http\Controllers\Admin\CustomerController as AdminCustomerController;
use App\Http\Controllers\Admin\ReportController as AdminReportController;
use App\Models\Medicine;

Route::get('/', function () {
    $medicines = Medicine::latest()->take(8)->get();
    return view('welcome', compact('medicines'));
});

Route::get('/medicines', [MedicineController::class, 'index'])->name('medicines.index');
Route::view('/help', 'help')->name('help');

Route::middleware('auth')->group(function () {
    Route::get('/cart', [CartController::class, 'index'])->name('cart.index');
    Route::post('/cart/{medicine}', [CartController::class, 'store'])->name('cart.store');
    Route::delete('/cart/{medicine}', [CartController::class, 'destroy'])->name('cart.destroy');

    Route::get('/checkout', [CheckoutController::class, 'create'])->name('checkout.create');
    Route::post('/checkout', [CheckoutController::class, 'store'])->middleware('throttle:10,1')->name('checkout.store');
    Route::get('/checkout/{order}/success', [CheckoutController::class, 'success'])->name('checkout.success');
    Route::get('/orders', [CheckoutController::class, 'index'])->name('orders.index');
    Route::get('/prescriptions/create', [PrescriptionController::class, 'create'])->name('prescriptions.create');
    Route::post('/prescriptions', [PrescriptionController::class, 'store'])->name('prescriptions.store');
    Route::get('/prescriptions/{prescription}/file', [PrescriptionController::class, 'show'])->name('prescriptions.show');

    Route::get('/dashboard', function () {
        return view('dashboard');
    })->name('dashboard');

    Route::middleware('admin')->prefix('admin')->name('admin.')->group(function () {
        Route::get('/', [AdminDashboardController::class, 'index'])->name('dashboard');
        Route::resource('medicines', AdminMedicineController::class)->except('show');
        Route::patch('medicines/{medicine}/stock', [AdminMedicineController::class, 'stock'])->name('medicines.stock');
        Route::get('orders', [AdminOrderController::class, 'index'])->name('orders.index');
        Route::patch('orders/{order}', [AdminOrderController::class, 'update'])->name('orders.update');
        Route::get('prescriptions', [AdminPrescriptionController::class, 'index'])->name('prescriptions.index');
        Route::patch('prescriptions/{prescription}', [AdminPrescriptionController::class, 'update'])->name('prescriptions.update');
        Route::post('prescriptions/{prescription}/bill', [AdminPrescriptionController::class, 'bill'])->name('prescriptions.bill');
        Route::get('customers', [AdminCustomerController::class, 'index'])->name('customers.index');
        Route::get('reports/orders.csv', [AdminReportController::class, 'orders'])->name('reports.orders');
    });

    Route::get('/profile', [ProfileController::class, 'edit'])->name('profile.edit');
    Route::patch('/profile', [ProfileController::class, 'update'])->name('profile.update');
    Route::delete('/profile', [ProfileController::class, 'destroy'])->name('profile.destroy');
});

require __DIR__.'/auth.php';
