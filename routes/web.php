<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\AuthController;
use App\Http\Controllers\TempahanController;

// ========================== AUTH ==========================
Route::get('/login', [AuthController::class, 'showLogin'])->name('login');
Route::post('/login', [AuthController::class, 'login'])->name('login.submit');
Route::post('/logout', [AuthController::class, 'logout'])->name('logout');
Route::get('/register', [AuthController::class, 'showRegister'])->name('register');
Route::post('/register', [AuthController::class, 'register'])->name('register.submit');

// ========================== ADMIN ==========================
Route::middleware(['auth:admin', 'admin'])->group(function () {
    Route::get('/admin/tempahan', [TempahanController::class, 'index'])->name('tempahan.index');
    Route::get('/admin/tempahan/create', [TempahanController::class, 'create'])->name('tempahan.create');
    Route::post('/admin/tempahan', [TempahanController::class, 'store'])->name('tempahan.store');
    Route::get('/admin/tempahan/{tempahan}/edit', [TempahanController::class, 'edit'])->name('tempahan.edit');
    Route::put('/admin/tempahan/{tempahan}', [TempahanController::class, 'update'])->name('tempahan.update');
    Route::delete('/admin/tempahan/{tempahan}', [TempahanController::class, 'destroy'])->name('tempahan.destroy');
    Route::post('/tempahan/delete-lama', [TempahanController::class, 'deleteLama'])->name('tempahan.deleteLama');
    Route::put('/admin/tempahan/{tempahan}/status', [TempahanController::class, 'updateStatus'])->name('tempahan.updateStatus');
    Route::get('/tempahan/{id}/bukti', [TempahanController::class, 'showBukti'])->name('tempahan.bukti');
    Route::get('/admin/tempahan/{id}/pdf', [TempahanController::class, 'generatePdf'])->name('tempahan.pdf');
    Route::get('/admin/tempahan/all/pdf', [TempahanController::class, 'generateAllPdf'])->name('tempahan.all.pdf');
    Route::get('/tempahan/{id}/bukti/pdf', [TempahanController::class, 'generatePdf'])->name('tempahan.bukti.pdf');
    Route::put('/tempahan/{tempahan}/update-payment', [TempahanController::class, 'updatePaymentStatus'])->name('tempahan.updatePaymentStatus');
});

// ========================== PEMOHON ==========================
Route::middleware(['auth:pemohon', 'pemohon'])->group(function () {
    Route::get('/pemohon/create', [TempahanController::class, 'create'])->name('pemohon.create');
    Route::post('/pemohon/store', [TempahanController::class, 'store'])->name('pemohon.store');
    Route::get('/pemohon/tempahan', [TempahanController::class, 'pemohonTempahan'])->name('pemohon.tempahan');
    Route::get('/pemohon/profile', fn() => view('pemohon.profile'))->name('pemohon.profile');
    Route::post('/pemohon/upload-bukti/{tempahan}', [TempahanController::class, 'uploadBukti'])->name('pemohon.uploadBukti');
    Route::get('/pemohon/tempahan/{id}/pdf', [TempahanController::class, 'generatePdfPemohon'])->name('pemohon.pdf');
});

// ========================== DASHBOARD ==========================
Route::get('/dashboard', function () {
    if (Auth::guard('admin')->check()) {
        return redirect()->route('tempahan.index');
    } elseif (Auth::guard('pemohon')->check()) {
        return redirect()->route('pemohon.tempahan');
    }
    return redirect()->route('login');
})->name('dashboard');

// ========================== HALAMAN UTAMA ==========================
Route::get('/', function () {
    if (Auth::guard('admin')->check()) {
        return redirect()->route('tempahan.index');
    } elseif (Auth::guard('pemohon')->check()) {
        return redirect()->route('pemohon.create');
    }
    return redirect()->route('login');
});
