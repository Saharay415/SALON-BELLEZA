<?php

use App\Http\Controllers\Admin\ServicioController;
use App\Http\Controllers\CitaController;
use App\Http\Controllers\ProfileController;
use App\Models\Servicio;
use Illuminate\Support\Facades\Route;
use Illuminate\Support\Facades\Schema;

Route::get('/', function () {
    $servicios = Schema::hasTable('servicios')
        ? Servicio::orderBy('nombre')->get()
        : collect();

    return view('welcome', compact('servicios'));
})->name('inicio');

Route::get('/dashboard', function () {
    return view('dashboard');
})->middleware(['auth', 'verified'])->name('dashboard');

Route::middleware('auth')->group(function () {
    Route::get('/profile', [ProfileController::class, 'edit'])->name('profile.edit');
    Route::patch('/profile', [ProfileController::class, 'update'])->name('profile.update');
    Route::delete('/profile', [ProfileController::class, 'destroy'])->name('profile.destroy');

    Route::get('/citas', [CitaController::class, 'index'])->name('citas.index');
    Route::get('/citas/crear', [CitaController::class, 'create'])->name('citas.create');
    Route::post('/citas', [CitaController::class, 'store'])->name('citas.store');
    Route::delete('/citas/{cita}', [CitaController::class, 'destroy'])->name('citas.destroy');
});

Route::middleware(['auth', 'admin'])->prefix('admin')->name('admin.')->group(function () {
    Route::resource('servicios', ServicioController::class);
});

require __DIR__.'/auth.php';
