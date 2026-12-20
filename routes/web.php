<?php

use App\Http\Controllers\Admin;
use App\Http\Controllers\AuthController;
use App\Http\Controllers\MedicineController;
use App\Http\Controllers\OrderController;
use App\Http\Controllers\ProfileController;
use Illuminate\Support\Facades\Route;

Route::get('/', [MedicineController::class, 'home'])->name('home');
Route::get('/obat', [MedicineController::class, 'index'])->name('medicines.index');
Route::get('/obat/{medicine}', [MedicineController::class, 'show'])->name('medicines.show');
Route::get('/informasi-apotek', [MedicineController::class, 'info'])->name('pharmacy.info');
Route::get('/profil', [ProfileController::class, 'show'])->middleware('auth')->name('profile');

Route::middleware('guest')->group(function () {
    Route::get('/login', [AuthController::class, 'showLogin'])->name('login');
    Route::post('/login', [AuthController::class, 'login'])->middleware('throttle:5,1');
    Route::get('/register', [AuthController::class, 'showRegister'])->name('register');
    Route::post('/register', [AuthController::class, 'register']);
});

Route::middleware('auth')->group(function () {
    Route::post('/logout', [AuthController::class, 'logout'])->name('logout');
    Route::post('/pesan', [OrderController::class, 'store'])->name('orders.store');
    Route::get('/pesanan-saya', [OrderController::class, 'myOrders'])->name('orders.mine');
    Route::get('/pelacakan/{order}', [OrderController::class, 'track'])->middleware('auth')->name('orders.track');
});

Route::middleware(['auth', 'is_admin'])->prefix('admin')->name('admin.')->group(function () {
    Route::get('/dashboard', [Admin\DashboardController::class, 'index'])->name('dashboard');
    Route::get('/laporan', [Admin\DashboardController::class, 'report'])->name('report');

    Route::resource('medicines', Admin\MedicineController::class)->except('show');

    Route::get('/orders', [Admin\OrderController::class, 'index'])->name('orders.index');
    Route::patch('/orders/{order}/status', [Admin\OrderController::class, 'updateStatus'])->name('orders.status');
    Route::patch('/orders/{order}/resep', [Admin\OrderController::class, 'verify'])->name('orders.verify');
    Route::get('/orders/{order}/resep', [Admin\OrderController::class, 'file'])->name('orders.file');

    Route::get('/pembayaran', [Admin\PaymentController::class, 'index'])->name('payments.index');
    Route::patch('/pembayaran/{order}', [Admin\PaymentController::class, 'decide'])->name('payments.decide');

    Route::get('/serah-terima', [Admin\PickupController::class, 'index'])->name('pickup.index');

    Route::get('/info', [Admin\PharmacyInfoController::class, 'edit'])->name('info.edit');
    Route::put('/info', [Admin\PharmacyInfoController::class, 'update'])->name('info.update');
});
