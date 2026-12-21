<?php

use App\Http\Controllers\C_Admin;
use App\Http\Controllers\C_Auth;
use App\Http\Controllers\C_Billboard;
use App\Http\Controllers\C_Investor;
use App\Http\Controllers\C_Umkm;
use Illuminate\Support\Facades\Route;

Route::get('/', [C_Billboard::class, 'index'])->name('landing');
Route::get('/billboard', [C_Billboard::class, 'index'])->name('billboard.index');
Route::get('/billboard/{id}', [C_Billboard::class, 'detail'])->name('billboard.detail');

Route::middleware('guest')->group(function () {
    Route::get('/login', [C_Auth::class, 'showLogin'])->name('login');
    Route::post('/login', [C_Auth::class, 'login'])->name('login.post');
    Route::get('/register', [C_Auth::class, 'showRegister'])->name('register');
    Route::post('/register', [C_Auth::class, 'register'])->name('register.post');
});

Route::post('/logout', [C_Auth::class, 'logout'])->middleware('auth')->name('logout');

Route::middleware('auth')->group(function () {
    // Modul UMKM
    Route::middleware('role:umkm')->prefix('umkm')->name('umkm.')->group(function () {
        Route::get('/dashboard', [C_Umkm::class, 'dashboard'])->name('dashboard');
        Route::get('/create', [C_Umkm::class, 'create'])->name('create');
        Route::post('/store', [C_Umkm::class, 'store'])->name('store');
        Route::get('/edit/{id}', [C_Umkm::class, 'edit'])->name('edit');
        Route::put('/update/{id}', [C_Umkm::class, 'update'])->name('update');
        Route::put('/interests/{id}/status', [C_Umkm::class, 'updateInterestStatus'])->name('interest.status');
    });

    // Modul Investor
    Route::middleware('role:investor')->prefix('investor')->name('investor.')->group(function () {
        Route::post('/connect/{umkm_id}', [C_Investor::class, 'connect'])->name('connect');
        Route::get('/interests', [C_Investor::class, 'myInterests'])->name('interests');
        Route::get('/cooperation/{id}/form', [C_Investor::class, 'showCooperationForm'])->name('cooperation.form');
        Route::post('/cooperation/{id}/submit', [C_Investor::class, 'submitCooperation'])->name('cooperation.submit');
        Route::get('/cooperation/{id}/document', [C_Investor::class, 'document'])->name('cooperation.document');
        Route::get('/cooperation/{id}/document/pdf', [C_Investor::class, 'downloadPdf'])->name('cooperation.pdf');
    });

    // Modul Admin
    Route::middleware('role:admin')->prefix('admin')->name('admin.')->group(function () {
        Route::get('/dashboard', [C_Admin::class, 'dashboard'])->name('dashboard');
        Route::get('/users/investor', [C_Admin::class, 'investorUsers'])->name('users.investor');
        Route::get('/users/umkm', [C_Admin::class, 'umkmUsers'])->name('users.umkm');
        Route::get('/billboards', [C_Admin::class, 'billboards'])->name('billboards');
        Route::get('/categories', [C_Admin::class, 'categories'])->name('categories');
        Route::post('/categories', [C_Admin::class, 'storeCategory'])->name('categories.store');
        Route::delete('/categories/{id}', [C_Admin::class, 'deleteCategory'])->name('categories.delete');
        Route::get('/cooperations', [C_Admin::class, 'cooperations'])->name('cooperations');
        Route::get('/reports/investor', [C_Admin::class, 'reportInvestor'])->name('reports.investor');
        Route::get('/reports/umkm', [C_Admin::class, 'reportUmkm'])->name('reports.umkm');
        Route::delete('/user/{id}', [C_Admin::class, 'deleteUser'])->name('user.delete');
        Route::delete('/umkm/{id}', [C_Admin::class, 'deleteUmkm'])->name('umkm.delete');
    });
});
