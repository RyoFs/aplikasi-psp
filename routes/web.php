<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\DaftarController;
use App\Http\Controllers\ProsesController;
use App\Http\Controllers\StatusController;
use App\Http\Controllers\UserController;
use App\Http\Controllers\PenetapanController;
use App\Http\Controllers\PerubahanDataController;

/*
|--------------------------------------------------------------------------
| Web Routes
|--------------------------------------------------------------------------
|
| Here is where you can register web routes for your application. These
| routes are loaded by the RouteServiceProvider within a group which
| contains the "web" middleware group. Now create something great!
|
*/

Route::get('/', function () {
    return view('auth.login');
});

Auth::routes();

Route::get('/home', [App\Http\Controllers\HomeController::class, 'index'])->name('home');
Route::get('/daftar', [App\Http\Controllers\DaftarController::class, 'index'])->name('daftar.index')->middleware('auth'); // Menampilkan form daftar
Route::post('/daftar/create', [App\Http\Controllers\DaftarController::class, 'store'])->name('daftar.store')->middleware('auth'); // Menyimpan data form

Route::get('/proses', [App\Http\Controllers\ProsesController::class, 'index'])->name('proses.index');
Route::post('/proses/add-nopkr/{id}', [App\Http\Controllers\ProsesController::class, 'addNopkr'])->name('proses.addNopkr');
Route::post('/proses/approve/{nopkr}', [App\Http\Controllers\ProsesController::class, 'approve'])->name('perkara.approve');
Route::post('/proses/reject/{nopkr}', [App\Http\Controllers\ProsesController::class, 'reject'])->name('perkara.reject');

Route::get('/status', [App\Http\Controllers\ProsesController::class, 'statusPermohonan'])->name('status.permohonan');
Route::post('/status/tambah-tanggal/{id}', [App\Http\Controllers\ProsesController::class, 'addTanggal'])->name('status.addTanggal');
Route::get('/editprofil', [App\Http\Controllers\UserController::class, 'editProfil'])->name('edit.profil');
Route::post('/update-profil', [App\Http\Controllers\UserController::class, 'updateProfil'])->name('update.profil');

Route::get('/penetapan/tambah', [App\Http\Controllers\PenetapanController::class, 'penetapantambah'])->name('penetapan.tambah');
Route::post('/penetapan/tambah/store', [App\Http\Controllers\PenetapanController::class, 'penetapantambahstore'])->name('penetapan.tambahstore');

Route::get('/penetapan/proses', [App\Http\Controllers\PenetapanController::class, 'penetapanProses'])->name('penetapan.proses');
Route::get('/salinan/ajukan', [App\Http\Controllers\PenetapanController::class, 'salinanajukan'])->name('salinan.ajukan');
Route::post('/salinan/proses', [App\Http\Controllers\PenetapanController::class, 'salinanproses'])->name('salinan.proses');
Route::get('/salinan/prosesview', [App\Http\Controllers\PenetapanController::class, 'salinanprosesview'])->name('salinan.prosesview');
Route::post('/salinan/prosesupload', [App\Http\Controllers\PenetapanController::class, 'salinanprosesupload'])->name('salinan.prosesupload');

Route::get('/perubahan/Tambah', [App\Http\Controllers\PerubahanDataController::class, 'perubahantambah'])->name('perubahan.Tambah');
Route::post('/perubahan/tambah/store', [App\Http\Controllers\PerubahanDataController::class, 'perubahantambahstore'])->name('perubahan.tambahstore');
Route::get('/perubahan/Proses', [App\Http\Controllers\PerubahanDataController::class, 'perubahanproses'])->name('perubahan.Proses');
Route::get('/perubahan/Unduhdata', [App\Http\Controllers\PerubahanDataController::class, 'perubahanunduhdata'])->name('perubahan.Unduhdata');