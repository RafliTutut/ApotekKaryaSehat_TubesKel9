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
