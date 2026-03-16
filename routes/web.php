<?php

use App\Http\Controllers\ProfileController;
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\CarController;

Route::get('/', [CarController::class, 'index'])->name('index');

Route::get('/dashboard', function () {
    return view('dashboard');
})->middleware(['auth', 'verified'])->name('dashboard');

Route::middleware('auth')->group(function () {
    Route::get('/profile', [ProfileController::class, 'edit'])->name('profile.edit');
    Route::patch('/profile', [ProfileController::class, 'update'])->name('profile.update');
    Route::delete('/profile', [ProfileController::class, 'destroy'])->name('profile.destroy');
});

Route::middleware(['auth'])->group(function () {
    // Multistep form
    Route::get('/auto-aanbieden', function() {
        return view('offers.offerStep1');
    })->name('offers.offerStep1');
    Route::post('/auto-aanbieden/stap1', [CarController::class, 'create_step1'])->name('offercar.step1');
    Route::get('/auto-aanbieden/stap2', [CarController::class, 'create_step2'])->name('offercar.step2');
    Route::post('/auto-aanbieden/opslaan', [CarController::class, 'store'])->name('cars.store');

    // Eigen auto's
    Route::get('/mijn-autos', [CarController::class, 'owncars'])->name('owncars');
    Route::delete('/mijn-autos/{id}', [CarController::class, 'destroy'])->name('cars.destroy');

    // PDF export
    Route::get('/mijn-autos/{car}/pdf', [CarController::class, 'exportPdf'])->name('cars.pdf');
});

require __DIR__.'/auth.php';
