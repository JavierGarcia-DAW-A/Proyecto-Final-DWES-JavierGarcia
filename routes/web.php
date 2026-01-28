<?php

use Illuminate\Support\Facades\Route;
use Illuminate\Support\Facades\Auth;
use App\Http\Controllers\VacacionController;
use App\Http\Controllers\ReservaController;
use App\Http\Controllers\ComentarioController;
use App\Http\Controllers\HomeController;

Route::get('/', function () {
    return redirect()->route('vacaciones.index');
});

Auth::routes(['verify' => true]);

Route::get('/home', [HomeController::class, 'index'])->name('home');
Route::get('/home/edit', [HomeController::class, 'edit'])->name('home.edit');
Route::put('/home', [HomeController::class, 'update'])->name('home.update');

Route::get('/vacaciones', [VacacionController::class, 'index'])->name('vacaciones.index');
Route::get('/vacaciones/{vacacion}', [VacacionController::class, 'show'])->name('vacaciones.show');

Route::middleware(['auth'])->group(function () {
    Route::post('/reservas', [ReservaController::class, 'store'])->name('reservas.store');
    Route::post('/comentarios', [ComentarioController::class, 'store'])->name('comentarios.store');
    Route::put('/comentarios/{comentario}', [ComentarioController::class, 'update'])->name('comentarios.update');
});

Route::prefix('admin')->middleware(['auth', 'role:admin'])->group(function () { 
    Route::get('/users/create-advanced', [App\Http\Controllers\UserManagementController::class, 'create'])->name('users.create_advanced');
    Route::post('/users/create-advanced', [App\Http\Controllers\UserManagementController::class, 'store'])->name('users.store_advanced');
});

Route::middleware(['auth', 'role:admin,advanced'])->group(function () {
    Route::prefix('admin')->group(function () {
        Route::resource('vacaciones', VacacionController::class)->parameters(['vacaciones' => 'vacacion'])->except(['index', 'show']);
    });
});