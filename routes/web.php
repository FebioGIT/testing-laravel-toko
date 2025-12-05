<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\TableController;
use App\Http\Controllers\KaryawanController;

Route::get('/', function () {
    return view('dashboard');
});

Route::get('/table', [TableController::class, 'index'])->name('table.index');
Route::get('/table/create', [TableController::class, 'create'])->name('table.create');
Route::post('/table/store', [TableController::class, 'store'])->name('table.store');
Route::get('/table/{id}/edit', [TableController::class, 'edit'])->name('table.edit');
Route::put('/table/{id}', [TableController::class, 'update'])->name('table.update');
Route::delete('/table/{id}', [TableController::class, 'destroy'])->name('table.destroy');

Route::resource('karyawan', KaryawanController::class);