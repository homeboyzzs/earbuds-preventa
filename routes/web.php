<?php

use App\Http\Controllers\PreVentaController;
use App\Http\Controllers\AdminLoginController;
use Illuminate\Support\Facades\Route;

// Página de Inicio 
Route::get('/', function () {
    return view('welcome');
});

// Crear y Guardar Preventas (público)
Route::get('/preventas/create', [PreVentaController::class, 'create'])->name('preventas.create');
Route::post('/preventas', [PreVentaController::class, 'store'])->name('preventas.store');

// ADMIN LOGIN + DASHBOARD
Route::get('/admin', [AdminLoginController::class, 'index'])
    ->name('admin.dashboard');

// Procesamiento del Login
Route::post('/admin/login', [AdminLoginController::class, 'login'])->name('admin.login.post');

// Logout
Route::post('/admin/logout', [AdminLoginController::class, 'logout'])->name('admin.logout');

// CRUD Preventas (solo admin)
Route::get('/preventas', [PreVentaController::class, 'index'])->name('preventas.index');
Route::get('/preventas/{preventa}/edit', [PreVentaController::class, 'edit'])->name('preventas.edit');
Route::put('/preventas/{preventa}', [PreVentaController::class, 'update'])->name('preventas.update');
Route::delete('/preventas/{preventa}', [PreVentaController::class, 'destroy'])->name('preventas.destroy');
