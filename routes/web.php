<?php

use Illuminate\Support\Facades\Route;

//Route::get('/', function () {
   // return view('welcome');
//});
Route::get('/registrasi', [RegistrasiController::class, 'index'])->name('registrasi.index');

Route::get('/registrasi/baru', [RegistrasiController::class, 'formBaru'])->name('registrasi.baru');
Route::post('/registrasi/simpanBaru', [RegistrasiController::class, 'simpanBaru'])->name('registrasi.simpanBaru');

Route::get('/registrasi/lama', [RegistrasiController::class, 'formLama'])->name('registrasi.lama');
Route::post('/registrasi/cariPasien', [RegistrasiController::class, 'cariPasien'])->name('registrasi.cariPasien');
Route::post('/registrasi/simpanLama', [RegistrasiController::class, 'simpanLama'])->name('registrasi.simpanLama');
