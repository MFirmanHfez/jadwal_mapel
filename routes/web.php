<?php

use Illuminate\Support\Facades\Route;

Route::get('/', function () {
    return view('welcome');
});

use App\Http\Controllers\JadwalController;

Route::get('/jadwal/list', [JadwalController::class, 'list'])->name('jadwal.list');
Route::get('/jadwal', [JadwalController::class, 'index'])->name('jadwal.index');
Route::get('/jadwal/create', [JadwalController::class, 'create'])->name('jadwal.create');
Route::post('/jadwal', [JadwalController::class, 'store'])->name('jadwal.store');
Route::get('/jadwal/{id}/edit', [JadwalController::class, 'edit'])->name('jadwal.edit');
Route::put('/jadwal/{id}', [JadwalController::class, 'update'])->name('jadwal.update');
Route::post('/jadwal/store', [JadwalController::class, 'store'])->name('jadwal.store');
Route::delete('/jadwal/{id}', [JadwalController::class, 'destroy']);
Route::resource('jadwal', JadwalController::class);