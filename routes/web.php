<?php

use App\Http\Controllers\MoneyController;
use Illuminate\Support\Facades\Route;

// Route::get('/', function () {
//     return view('welcome');
// });

// buat nampilin data
Route::get('/', [MoneyController::class, 'index'])->name ('Moneys.index');
// buat ke halaman tambah
Route::get('/Moneys/create', [MoneyController::class, 'create'])->name ('Moneys.create');
// buat simpan data
Route::post('/Moneys/store', [MoneyController::class, 'store'])->name ('Moneys.store');
// buat ke halaman edit
Route::get('/Moneys/{id}/edit', [MoneyController::class, 'edit'])->name ('Moneys.edit');
// buat simpen perubahan edit
Route::put('/Moneys/{id}', [MoneyController::class, 'update'])->name ('Moneys.update');
// buat delete data
Route::delete('/Moneys/{id}', [MoneyController::class, 'destroy'])->name ('Moneys.destroy');