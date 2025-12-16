<?php

use App\Http\Controllers\ItsupportController;
use Illuminate\Support\Facades\Route;


Route::get('/index', function () {
    return view('welcome');
});


// halaman utama
Route::get('/it_support/index', [ItsupportController::class, 'index'])
    ->name('it_support.index');

// halaman edit
Route::get('/it_support/edit/{id}', [ItsupportController::class, 'edit'])->name('it_support.edit');

// proses update
Route::post('/it_support/update/{id}', [ItsupportController::class, 'update'])->name('it_support.update');

// hapus anggota
Route::get('/it_support/delete/{id}', [ItsupportController::class, 'delete'])->name('it_support.delete');

// halaman anggota
Route::get('/it-support/anggota', [ItsupportController::class, 'showAnggota'])->name('anggota');

// tambah anggota
Route::get('/it-support/tambah', [ItsupportController::class, 'tambahAnggota'])->name('anggota.tambah');
Route::post('/it-support/tambah', [ItsupportController::class, 'simpanAnggota'])->name('anggota.simpan');

//hlaman daily
Route::get('/daily', [ItsupportController::class, 'daily'])->name('daily');

//halaman tugas
// =======================================================
// HALAMAN TUGAS — DISAMBUNG KE FUNCTION tugas() DI CONTROLLER
// =======================================================
Route::get('/tugas', [ItsupportController::class, 'tugas'])
    ->name('tugas');

// halaman 5s
Route::get('/5s', [ITSupportController::class, 'fiveS'])->name('5s');

