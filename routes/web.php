<?php

use App\Http\Controllers\AuditoriaController;
use App\Http\Controllers\ClienteController;
use App\Http\Controllers\DashboardController;
use App\Http\Controllers\PolizaController;
use App\Http\Controllers\RecordatorioController;
use App\Http\Controllers\VendedorController;
use Illuminate\Support\Facades\Route;

Route::get('/', [DashboardController::class, 'index'])->name('dashboard');

Route::resource('polizas', PolizaController::class)->except(['show']);
Route::resource('clientes', ClienteController::class);
Route::resource('vendedores', VendedorController::class)->parameters(['vendedores' => 'vendedor'])->except(['show']);

Route::get('/auditoria', [AuditoriaController::class, 'index'])->name('auditoria.index');

Route::get('/recordatorios', [RecordatorioController::class, 'index'])->name('recordatorios.index');
Route::post('/recordatorios', [RecordatorioController::class, 'store'])->name('recordatorios.store');
Route::patch('/recordatorios/{recordatorio}/enviado', [RecordatorioController::class, 'marcarEnviado'])->name('recordatorios.enviado');
Route::delete('/recordatorios/{recordatorio}', [RecordatorioController::class, 'destroy'])->name('recordatorios.destroy');
