<?php

use App\Http\Controllers\IndexController;
use Illuminate\Support\Facades\Route;

Route::get('/', function () {
    return view('welcome');
});

Route::get('/index', [IndexController::class, 'index']);
Route::get('/dashboard', [IndexController::class, 'index'])->name('dashboard');
Route::get('/profile', [IndexController::class, 'index'])->name('profile');

// Layanan Medis
Route::get('/registration', [IndexController::class, 'index'])->name('registration.index');
Route::get('/doctors/schedule', [IndexController::class, 'index'])->name('doctors.schedule');
Route::get('/medical-records', [IndexController::class, 'index'])->name('medical-records.index');

// Rawat Inap
Route::get('/rooms', [IndexController::class, 'index'])->name('rooms.index');
Route::get('/inpatients/active', [IndexController::class, 'index'])->name('inpatients.active');

// Farmasi & Obat
Route::get('/pharmacy', [IndexController::class, 'index'])->name('pharmacy.index');

// Keuangan
Route::get('/finance', [IndexController::class, 'index'])->name('finance.index');

// Pengaturan
Route::get('/settings', [IndexController::class, 'index'])->name('settings.index');
