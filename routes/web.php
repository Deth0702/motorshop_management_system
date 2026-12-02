<?php

use App\Http\Controllers\ProfileController;
use App\Http\Controllers\MotorcycleController;
use Illuminate\Support\Facades\Route;


// Front-end: ទំព័រដើម (អតិថិជនមើលឃើញម៉ូតូ និងតម្លៃដោយមិនបាច់ Login)
Route::get('/', [MotorcycleController::class, 'welcome'])->name('welcome');
// Route សម្រាប់បង្ហាញម៉ូតូទាំងអស់តាមប្រេននីមួយៗ
Route::get('/motorcycles/brand/{brand}', [MotorcycleController::class, 'showByBrand'])->name('motorcycles.brand');
// ស្វែងរកម៉ូតូ សម្រាប់អតិថិជន
Route::get('/search', [MotorcycleController::class, 'search'])->name('motorcycles.search');
// Dashboard សម្រាប់ Admin តែប៉ុណ្ណោះ
Route::get('/dashboard', [MotorcycleController::class, 'dashboard'])
    ->middleware(['auth', 'verified', 'admin'])
    ->name('dashboard');
// ទំព័រលម្អិតម៉ូតូ សម្រាប់អតិថិជន
Route::get('/motorcycle/{id}', [MotorcycleController::class, 'show'])->whereNumber('id')->name('motorcycles.show');

// គ្រប់គ្រងស្តុក សម្រាប់ Admin តែប៉ុណ្ណោះ
Route::middleware(['auth', 'admin'])->group(function () {
    Route::get('/motorcycles', [MotorcycleController::class, 'index'])->name('motorcycles.index');
    Route::post('/motorcycles', [MotorcycleController::class, 'store'])->name('motorcycles.store');
    Route::put('/motorcycles/{id}', [MotorcycleController::class, 'update'])->name('motorcycles.update');
    Route::delete('/motorcycles/{id}', [MotorcycleController::class, 'destroy'])->name('motorcycles.destroy');
});

// Profile សម្រាប់អ្នកដែល Login (ទូទៅ)
Route::middleware('auth')->group(function () {
    Route::get('/profile', [ProfileController::class, 'edit'])->name('profile.edit');
    Route::patch('/profile', [ProfileController::class, 'update'])->name('profile.update');
    Route::delete('/profile', [ProfileController::class, 'destroy'])->name('profile.destroy');
});

require __DIR__.'/auth.php';
