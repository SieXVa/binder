<?php

use App\Http\Controllers\C_Admin;
use App\Http\Controllers\C_Auth;
use App\Http\Controllers\C_Billboard;
use App\Http\Controllers\C_Investor;
use App\Http\Controllers\C_Umkm;
use Illuminate\Support\Facades\Route;

Route::get('/', [C_Billboard::class, 'index'])->name('landing');
Route::resource('billboard', C_Billboard::class)->only(['index', 'show']);

Route::middleware('guest')->group(function () {
    Route::get('/login', [C_Auth::class, 'showLogin'])->name('login');
    Route::post('/login', [C_Auth::class, 'login'])->name('login.post');
    Route::get('/register', [C_Auth::class, 'showRegister'])->name('register');
    Route::post('/register', [C_Auth::class, 'register'])->name('register.post');
});

Route::post('/logout', [C_Auth::class, 'logout'])->middleware('auth')->name('logout');

Route::middleware('auth')->group(function () {
    // Modul UMKM
    Route::middleware('role:umkm')->group(function () {
        Route::get('/umkm/dasboard', [C_Umkm::class, 'dashboard'])->name('umkm.dasbor');
        Route::put('/umkm/ketertarikan/{id}/status', [C_Umkm::class, 'updateInterestStatus'])->name('umkm.ketertarikan.status');
        Route::delete('/umkm/{id}', [C_Umkm::class, 'destroy'])->name('umkm.destroy');
        Route::resource('umkm', C_Umkm::class)->only(['create', 'store', 'edit', 'update']);
    });

    // Modul Investor
    Route::middleware('role:investor')->prefix('investor')->name('investor.')->group(function () {
        Route::post('/ajukan/{umkm_id}', [C_Investor::class, 'connect'])->name('ajukan');
        Route::get('/ketertarikan', [C_Investor::class, 'myInterests'])->name('ketertarikan');
        Route::get('/kerja-sama/{id}/formulir', [C_Investor::class, 'showCooperationForm'])->name('kerja-sama.formulir');
        Route::post('/kerja-sama/{id}/kirim', [C_Investor::class, 'submitCooperation'])->name('kerja-sama.kirim');
        Route::get('/kerja-sama/{id}/dokumen', [C_Investor::class, 'document'])->name('kerja-sama.dokumen');
        Route::get('/kerja-sama/{id}/dokumen/pdf', [C_Investor::class, 'downloadPdf'])->name('kerja-sama.pdf');
    });

    // Modul Admin
    Route::middleware('role:admin')->prefix('admin')->name('admin.')->group(function () {
        Route::get('/dasbor', [C_Admin::class, 'dashboard'])->name('dasbor');
        Route::get('/pengguna/investor', [C_Admin::class, 'investorUsers'])->name('pengguna.investor');
        Route::get('/pengguna/umkm', [C_Admin::class, 'umkmUsers'])->name('pengguna.umkm');
        Route::get('/billboard', [C_Admin::class, 'billboards'])->name('billboard');
        Route::get('/kategori', [C_Admin::class, 'categories'])->name('kategori');
        Route::post('/kategori', [C_Admin::class, 'storeCategory'])->name('kategori.store');
        Route::delete('/kategori/{id}', [C_Admin::class, 'deleteCategory'])->name('kategori.delete');
        Route::get('/kerja-sama', [C_Admin::class, 'cooperations'])->name('kerja-sama');
        Route::get('/laporan/investor', [C_Admin::class, 'reportInvestor'])->name('laporan.investor');
        Route::get('/laporan/umkm', [C_Admin::class, 'reportUmkm'])->name('laporan.umkm');
        Route::delete('/pengguna/{id}', [C_Admin::class, 'deleteUser'])->name('pengguna.delete');
        Route::delete('/billboard/{id}', [C_Admin::class, 'deleteUmkm'])->name('billboard.delete');
    });
});
