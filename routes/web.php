<?php

use App\Http\Controllers\AuthController;
use App\Http\Controllers\DashboardController;
use App\Http\Controllers\ForgotPasswordController;
use App\Http\Controllers\NilaiController;
use App\Http\Controllers\PesertaController;
use App\Http\Controllers\RateController;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Route;

Route::get('/', function () {
    return view('landing');
})->name('landing');

Route::group(['middleware' => 'guest'], function () {
    Route::get('/register', function () {
    return abort(403, 'Pendaftaran sudah ditutup. Silakan menghubungi contact person Whatsapp pada web.'); 
    })->name('register');
    Route::get('/login', function () {
        return view('pages.auth.login');
    })->name('login');
    Route::get('/success', function () {
        return view('success');
    })->name('success');
    Route::post('/register', [PesertaController::class, 'daftarPeserta'])->name('daftarPeserta');
    Route::post('/login', [AuthController::class, 'loginAuth'])->name('loginAuth');
    Route::get('password/reset', [ForgotPasswordController::class, 'showLinkRequestForm'])->name('password.request');
    Route::post('password/email', [ForgotPasswordController::class, 'sendResetLinkEmail'])->name('password.email');
    Route::get('password/reset/{token}', [ForgotPasswordController::class, 'showResetForm'])->name('password.reset');
    Route::post('password/update', [ForgotPasswordController::class, 'reset'])->name('password.update');
});

Route::group(['middleware' => 'auth'], function () {
    Route::get('/dashboard', [DashboardController::class, 'index'])->name('dashboardIndex');
    Route::get('/logout', [AuthController::class, 'logout'])->name('logout');

    Route::get('/dashboard/profile', [DashboardController::class, 'profile'])->name('dashboardProfile');
    Route::get('/dashboard/peserta', [DashboardController::class, 'peserta'])->name('dashboardPeserta');
    Route::get('/dashboard/rate', [DashboardController::class, 'rate'])->name('dashboardRate');
    Route::get('/dashboard/rekap-nilai', [DashboardController::class, 'nilai'])->name('dashboardRekapNilai');
    Route::get('/dashboard/input-nilai', [DashboardController::class, 'inputNilai'])->name('dashboardInputNilai');
    Route::post('/dashboard/input-nilai/store', [PesertaController::class, 'storeNilai'])->name('dashboardStoreNilai');
    Route::get('/dashboard/hasil-nilai', [DashboardController::class, 'hasilNilai'])->name('dashboardHasilNilai');
    Route::get('/hasil-akhir/export', [DashboardController::class, 'exportExcel'])->name('hasil.export');
    Route::get('/peserta/export', [DashboardController::class, 'exportPeserta'])->name('peserta.export');

    // API
    Route::post('/dashboard/rate/update', [RateController::class, 'updateRate'])->name('updateRate');
    Route::get('/api/nilai-peserta/{nim}/{divisi}', [NilaiController::class, 'getNilaiPeserta'])->name('nilaiPeserta');
    Route::get('/api/peserta/{nim}', [PesertaController::class, 'getPeserta'])->name('apiGetPeserta');
    Route::put('/api/peserta/{nim}', [PesertaController::class, 'updatePeserta'])->name('apiUpdatePeserta');
    Route::delete('/api/peserta/{nim}', [PesertaController::class, 'deletePeserta'])->name('apiDeletePeserta');
    Route::put('/api/profile', [AuthController::class, 'changePassword'])->name('apiUpdateProlfile');
    Route::get('/api/get-data-rekap-nilai/{divisi}', [DashboardController::class, 'getNilai'])->name('apiRekapNilaiDivisi');

    Route::post('/api/kirim-pengumuman', [DashboardController::class, 'kirimPengumuman'])->name('kirimPengumuman');
});
