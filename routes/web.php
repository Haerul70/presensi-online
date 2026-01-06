<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\AuthController;
use App\Http\Controllers\ProfileController;
use App\Http\Controllers\PresensiController;
use App\Http\Controllers\DashboardController;

/*
|--------------------------------------------------------------------------
| Web Routes
|--------------------------------------------------------------------------
|
| Here is where you can register web routes for your application. These
| routes are loaded by the RouteServiceProvider and all of them will
| be assigned to the "web" middleware group. Make something great!
|
*/

Route::middleware('only_guest')->group(
    function () {
        Route::get('/', function () {
            return view('auth.login');
        })->name('login');

        Route::prefix('auth')->group(function () {
            Route::post('/login', [AuthController::class, 'showLoginForm'])->name('auth.login.form');
        });
    }
);

Route::middleware('auth:karyawan')->group(
    function () {
        Route::prefix('auth')->group(
            function () {
                Route::post('/logout', [AuthController::class, 'logoutApp'])->name('auth.logout');
            }
        );
        Route::middleware('only_karyawan')->group(
            function () {
                Route::prefix('karyawan')->group(function () {
                    Route::get('/dashboard', [DashboardController::class, 'index'])->name('karyawan.dashboard');
                });
                Route::prefix('presensi')->group(function () {
                    Route::get('/create-presensi', [PresensiController::class, 'createPresensi'])->name('presensi.create-presensi');
                    Route::post('/store-data', [PresensiController::class, 'storeData'])->name('presensi.store-data');
                    Route::get('/history', [PresensiController::class, 'historyPresensi'])->name('presensi.history');
                    Route::get('/history/data', [PresensiController::class, 'getHistoryData'])->name('presensi.history.data');
                    Route::get('/pengajuan-izin', [PresensiController::class, 'izinPresensi'])->name('presensi.pengajuan-izin');
                    Route::post('/pengajuan-izin', [PresensiController::class, 'postPengajuanIzin'])->name('presensi.pengajuan-izin-post');
                });
                Route::prefix('profile')->group(function () {
                    Route::get('/edit-profile', [ProfileController::class, 'viewProfile'])->name('profile.edit-profile');
                    Route::post('/update-profile', [ProfileController::class, 'updateProfile'])->name('profile.update-profile');
                });
            }
        );
    }
);
Route::middleware('auth')->group(
    function () {

        Route::middleware('only_admin')->group(function () {});
    }
);
