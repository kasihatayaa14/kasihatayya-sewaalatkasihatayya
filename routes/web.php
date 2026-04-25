<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\Landing\LandingController;
use App\Http\Controllers\Auth\UserAuthController;
use App\Http\Controllers\Dashboard\DashboardController; // ✅ WAJIB ADA
use App\Http\Controllers\PenyewaController;
use App\Http\Controllers\Auth\PenyewaAuthController;
/*
|--------------------------------------------------------------------------
| LANDING (PUBLIC)
|--------------------------------------------------------------------------
*/

Route::controller(LandingController::class)->group(function () {

    Route::get('/', 'home')->name('home');

    Route::get('/artikel/{id}', 'detailArtikel')->name('artikel.detail');

    Route::get('/kategori', 'daftarKategori')->name('kategori.list');
    Route::get('/kategori/{id}', 'kategori')->name('kategori.detail');

    Route::get('/tag/{tag}', 'tag')->name('tag');

    Route::get('/tentang', 'tentang')->name('tentang');
    Route::get('/kontak', 'kontak')->name('kontak');
    Route::get('/daftar-isi', 'daftarIsi')->name('daftar.isi');

    // PENYEWA
    Route::get('/loginpenyewa', [PenyewaAuthController::class, 'showLoginForm'])->name('login.penyewa');
    Route::post('/loginpenyewa', [PenyewaAuthController::class, 'login'])->name('login.penyewa.post');
    Route::get('/logout-penyewa', [PenyewaAuthController::class, 'logout'])->name('logout.penyewa');
    Route::view('/register-penyewa', 'auth.registerpenyewa')->name('register.penyewa');
});

/*
|--------------------------------------------------------------------------
| AUTH USER (ADMIN & PETUGAS)
|--------------------------------------------------------------------------
*/
Route::prefix('user')->group(function () {

    Route::get('/login', [UserAuthController::class, 'loginForm'])->name('login.user');

    Route::post('/login', [UserAuthController::class, 'login'])->name('login.user.post');

    Route::get('/logout', [UserAuthController::class, 'logout'])->name('logout.user');
});

/*
|--------------------------------------------------------------------------
| DASHBOARD (SETELAH LOGIN)
|--------------------------------------------------------------------------
*/
Route::prefix('dashboard')->group(function () {

    Route::get('/admin', [DashboardController::class, 'admin'])
        ->name('dashboard.admin');

    Route::get('/petugas', [DashboardController::class, 'petugas'])
        ->name('dashboard.petugas');
});

use App\Http\Controllers\Master\MerkController;

/*
|--------------------------------------------------------------------------
| MERK (ADMIN & PETUGAS)
|--------------------------------------------------------------------------
*/



Route::prefix('merk')->group(function () {
    Route::get('/', [MerkController::class, 'index'])->name('merk.index');
    Route::get('/create', [MerkController::class, 'create'])->name('merk.create');
    Route::post('/store', [MerkController::class, 'store'])->name('merk.store');
    Route::get('/edit/{id}', [MerkController::class, 'edit'])->name('merk.edit');
    Route::post('/update/{id}', [MerkController::class, 'update'])->name('merk.update');
    Route::get('/delete/{id}', [MerkController::class, 'delete'])->name('merk.delete');
});

use App\Http\Controllers\Master\KondisiController;

Route::prefix('kondisi')->group(function () {
    Route::get('/', [KondisiController::class, 'index'])->name('kondisi.index');
    Route::get('/create', [KondisiController::class, 'create'])->name('kondisi.create');
    Route::post('/store', [KondisiController::class, 'store'])->name('kondisi.store');
    Route::get('/edit/{id}', [KondisiController::class, 'edit'])->name('kondisi.edit');
    Route::post('/update/{id}', [KondisiController::class, 'update'])->name('kondisi.update');
    Route::get('/delete/{id}', [KondisiController::class, 'delete'])->name('kondisi.delete');
});

use App\Http\Controllers\Master\AlatController;

Route::prefix('alat')->group(function () {
    Route::get('/', [AlatController::class, 'index'])->name('alat.index');
    Route::get('/create', [AlatController::class, 'create'])->name('alat.create');
    Route::post('/store', [AlatController::class, 'store'])->name('alat.store');
    Route::get('/delete/{id}', [AlatController::class, 'delete'])->name('alat.delete');
});

use App\Http\Controllers\Master\UserController;

/*
|------------------------------------------
| MASTER USER (ADMIN ONLY)
|------------------------------------------
*/

Route::middleware([])->group(function () {

    Route::get('/user', [UserController::class, 'index'])->name('user.index');
    Route::get('/user/create', [UserController::class, 'create'])->name('user.create');
    Route::post('/user/store', [UserController::class, 'store'])->name('user.store');
    Route::get('/user/edit/{id}', [UserController::class, 'edit'])->name('user.edit');
    Route::post('/user/update/{id}', [UserController::class, 'update'])->name('user.update');
    Route::get('/user/delete/{id}', [UserController::class, 'delete'])->name('user.delete');
    Route::get('/show/{id}', [UserController::class, 'show'])->name('user.show');
});
Route::prefix('penyewa')->group(function () {

    Route::get('/', [PenyewaController::class, 'index'])->name('penyewa.index');
    Route::get('/create', [PenyewaController::class, 'create'])->name('penyewa.create');
    Route::post('/store', [PenyewaController::class, 'store'])->name('penyewa.store');
    Route::get('/edit/{id}', [PenyewaController::class, 'edit'])->name('penyewa.edit');
    Route::post('/update/{id}', [PenyewaController::class, 'update'])->name('penyewa.update');
    Route::get('/delete/{id}', [PenyewaController::class, 'delete'])->name('penyewa.delete');
    Route::get('/show/{id}', [PenyewaController::class, 'show'])->name('penyewa.show');
});
