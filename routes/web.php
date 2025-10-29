<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\DashboardController;
use App\Http\Controllers\DataController;
use App\Http\Controllers\AuthController;
use App\Http\Controllers\ProfileController;
use App\Http\Controllers\RegisterController;
use App\Http\Controllers\FakultasController;
use App\Http\Controllers\ProdiController;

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

Route::get('/', [DashboardController::class, 'index'])->name('home');

Route::get('/data', [DataController::class, 'index'])->name('data');

Route::middleware(['auth'])->group(function () {
    Route::get('/profile', [ProfileController::class, 'index'])->name('profile.index');
    Route::put('/profile/update', [ProfileController::class, 'update'])->name('profile.update');
    Route::put('/profile/update-password', [ProfileController::class, 'updatePassword'])->name('profile.updatePassword');
});

Route::get('/login', [AuthController::class, 'showLoginForm'])->name('auth.login');
Route::post('/login', [AuthController::class, 'login'])->name('auth.login.post');
Route::post('logout', [AuthController::class, 'logout'])->name('logout');

Route::get('/register', [RegisterController::class, 'create'])->name('auth.register');
Route::post('/register', [RegisterController::class, 'store'])->name('auth.register.store');

Route::middleware(['auth'])->group(function () {
    Route::get('/fakultas', [FakultasController::class, 'index'])->name('fakultas.index');
});
Route::get('/fakultas/edit/{id}', [FakultasController::class, 'edit'])->name('fakultas.edit');
Route::resource('fakultas', FakultasController::class);
Route::get('/fakultas/create', [FakultasController::class, 'create'])->name('fakultas.create');
Route::post('/fakultas/store', [FakultasController::class, 'store'])->name('fakultas.store');
Route::post('/update/namafakultas', [FakultasController::class, 'update'])->name('update.namafakultas');
Route::post('/update/kodefakultas', [FakultasController::class, 'update'])->name('update.kodefakultas');

Route::middleware(['auth'])->group(function () {
    Route::get('/prodi', [ProdiController::class, 'index'])->name('prodi.index');
});
Route::get('/prodi/create', [ProdiController::class, 'create'])->name('prodi.create');
Route::post('/prodi/post', [ProdiController::class, 'store'])->name('prodi.post');
Route::post('/update/prodi', [ProdiController::class, 'prodiupdate'])->name('prodi.prodiupdate');
Route::post('/update/kaprodi', [ProdiController::class, 'kaprodiupdate'])->name('prodi.kaprodiupdate');
Route::get('/prodi/edit', [ProdiController::class, 'edit'])->name('prodi.edit');
Route::resource('prodi', ProdiController::class);

Route::get('/get-kaprodi/{id}', [ProdiController::class, 'getKaprodi'])->name('getKaprodi');