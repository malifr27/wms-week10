<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\SparePartController;

Route::get('/', [SparePartController::class, 'index'])->name('spareparts.index');

// Route untuk simpan data
Route::post('/store', [SparePartController::class, 'store'])->name('spareparts.store');

// Route untuk hapus data
Route::delete('/delete/{id}', [SparePartController::class, 'destroy'])->name('spareparts.destroy');