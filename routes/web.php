<?php
use App\Http\Controllers\RiceProductController;
use App\Http\Controllers\ProfileController;
use App\Http\Controllers\OrderController;
use App\Http\Controllers\PaymentController;
use Illuminate\Support\Facades\Route;


Route::get('/', function () {
    return view('welcome');
});

Route::get('/dashboard', function () {
    return view('dashboard');
})->middleware(['auth', 'verified'])->name('dashboard');

Route::middleware('auth')->group(function () {
    
    Route::get('/profile', [ProfileController::class, 'edit'])->name('profile.edit');
    Route::patch('/profile', [ProfileController::class, 'update'])->name('profile.update');
    Route::delete('/profile', [ProfileController::class, 'destroy'])->name('profile.destroy');
    Route::delete('/rice/{id}', [RiceProductController::class, 'destroy'])->name('rice.destroy');
    Route::get('/rice/{id}/edit', [RiceProductController::class, 'edit'])->name('rice.edit');
    Route::put('/rice/{id}', [RiceProductController::class, 'update'])->name('rice.update');    
    Route::get('/orders', [OrderController::class, 'index'])->name('orders.index');
    Route::post('/orders', [OrderController::class, 'store'])->name('orders.store');
    Route::get('/payments', [PaymentController::class, 'index'])->name('payments.index');
    Route::post('/payments', [PaymentController::class, 'store'])->name('payments.store');

    Route::get('/rice', [RiceProductController::class, 'index'])->name('rice.index');
    Route::post('/rice', [RiceProductController::class, 'store'])->name('rice.store');
});

require __DIR__.'/auth.php';