<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\AuthController;
use App\Http\Controllers\KriteriaController;
use App\Http\Controllers\DashboardController;
use App\Http\Controllers\PenilaianController;
use App\Http\Controllers\AlternatifController;
use App\Http\Controllers\PerhitunganController;
use App\Http\Controllers\SubKriteriaController;
use App\Http\Controllers\PerangkinganController;
use App\Http\Controllers\UserController;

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

Route::middleware(['guest:web'])->group(function () {
    Route::get('/', function () {
        return view('welcome');
    });

    Route::get('/login', [AuthController::class, 'index'])->name('login');
    Route::post('/proseslogin', [AuthController::class, 'proseslogin'])->name('proseslogin');
});


Route::middleware(['auth:web'])->group(function () {
    Route::get('/dashboard', [DashboardController::class, 'index'])->name('dashboard');
    Route::get('/proseslogout', [AuthController::class, 'proseslogout'])->name('proseslogout');

    // Kriteria
    Route::get('/kriteria', [KriteriaController::class, 'index'])->name('kriteria');
    Route::post('/kriteria/store', [KriteriaController::class, 'store'])->name('kriteria.store');
    Route::post('/kriteria/edit', [KriteriaController::class, 'edit'])->name('kriteria.edit');
    Route::post('/kriteria/{kode_kriteria}/update', [KriteriaController::class, 'update'])->name('kriteria.update');
    Route::post('/kriteria/{kode_kriteria}/delete', [KriteriaController::class, 'delete'])->name('kriteria.delete');

    // Alternatif
    Route::get('/alternatif', [AlternatifController::class, 'index'])->name('alternatif');
    Route::post('/alternatif/store', [AlternatifController::class, 'store'])->name('alternatif.store');
    Route::post('/alternatif/edit', [AlternatifController::class, 'edit'])->name('alternatif.edit');
    Route::post('/alternatif/{id}/update', [AlternatifController::class, 'update'])->name('alternatif.update');
    Route::post('/alternatif/{id}/delete', [AlternatifController::class, 'delete'])->name('alternatif.delete');
    Route::post('/alternatif/{email}/resetpassword', [AlternatifController::class, 'resetpassword'])->name('alternatif.resetpassword');
    Route::get('/alternatif/export', [AlternatifController::class, 'export'])->name('alternatif.export');
    Route::post('/alternatif/import', [AlternatifController::class, 'import'])->name('alternatif.import');

    // SubKriteria
    Route::get('/subkriteria', [SubKriteriaController::class, 'index'])->name('subkriteria');
    Route::post('/subkriteria/store', [SubKriteriaController::class, 'store'])->name('subkriteria.store');
    Route::post('/subkriteria/edit', [SubKriteriaController::class, 'edit'])->name('subkriteria.edit');
    Route::post('/subkriteria/{id}/update', [SubKriteriaController::class, 'update'])->name('subkriteria.update');
    Route::post('/subkriteria/{id}/delete', [SubKriteriaController::class, 'delete'])->name('subkriteria.delete');

    // Penilaian
    Route::get('/penilaian', [PenilaianController::class, 'index'])->name('penilaian');
    Route::post('/penilaian/store', [PenilaianController::class, 'store'])->name('penilaian.store');
    Route::post('/penilaian/edit', [PenilaianController::class, 'edit'])->name('penilaian.edit');
    Route::put('/penilaian/{id}/update', [PenilaianController::class, 'update'])->name('penilaian.update');

    // Perhitungan
    Route::get('/perhitungan', [PerhitunganController::class, 'index'])->name('perhitungan');

    // Perangkingan
    Route::get('/perangkingan', [PerhitunganController::class, 'perankingan'])->name('perangkingan');
    Route::get('/perangkingan/cetak', [PerhitunganController::class, 'cetak'])->name('perangkingan.cetak');

    // User
    Route::get('/user', [UserController::class, 'index'])->name('user');
    Route::post('/user/store', [UserController::class, 'store'])->name('user.store');
    Route::post('/user/edit', [UserController::class, 'edit'])->name('user.edit');
    Route::post('/user/{id}/update', [UserController::class, 'update'])->name('user.update');
    Route::post('/user/{id}/delete', [UserController::class, 'delete'])->name('user.delete');
    Route::post('/user/{id}/resetpassword', [UserController::class, 'resetpassword'])->name('user.resetpassword');
});
