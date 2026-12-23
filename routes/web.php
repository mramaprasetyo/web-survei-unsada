<?php

use App\Http\Controllers\Anonim\AnonimSurveyController;
use App\Http\Controllers\GoogleAuthController;
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\Responden\ProfileController;
use App\Http\Controllers\AuthController;
use App\Http\Controllers\PasswordResetController;
use App\Http\Controllers\Admin\SurveyController;
use App\Http\Controllers\Admin\SurveyTemplateController;
use App\Http\Controllers\Responden\RespondenSurveyController;
use App\Http\Controllers\Admin\DataRespondenController;
use App\Http\Controllers\Admin\ManajemenAdminController;
use App\Http\Controllers\Admin\PengaturanSistemController;

/*
|--------------------------------------------------------------------------
| HALAMAN UTAMA
|--------------------------------------------------------------------------
*/

Route::get('/', function () {
    return redirect()->route('login');
});

/*
|--------------------------------------------------------------------------
| AUTENTIKASI: LOGIN DAN REGISTER
|--------------------------------------------------------------------------
*/

Route::middleware('guest')->group(function () {

    // Login
    Route::get('/login', [AuthController::class, 'showLogin'])
        ->name('login');

    Route::post('/login', [AuthController::class, 'login'])
        ->name('login.process');

    // Register
    Route::get('/register', [AuthController::class, 'showRegister'])
        ->name('register');

    Route::post('/register', [AuthController::class, 'register'])
        ->name('register.process');

    // Login menggunakan Google
    Route::get('/auth/google', [GoogleAuthController::class, 'redirect'])
        ->name('google.redirect');

    // Callback dari Google
    Route::get('/auth/google/callback', [GoogleAuthController::class, 'callback'])
        ->name('google.callback');

    // Form pemilihan status untuk pengguna Google baru
    Route::get('/auth/google/daftar', [GoogleAuthController::class, 'showRegister'])
        ->name('google.register');

    // Proses pendaftaran pengguna Google baru
    Route::post('/auth/google/daftar', [GoogleAuthController::class, 'register'])
        ->name('google.register.store');    

    /*
    |--------------------------------------------------------------------------
    | RESET PASSWORD
    |--------------------------------------------------------------------------
    */

    Route::get('/forgot-password', [PasswordResetController::class, 'showLinkRequestForm'])
        ->name('password.request');

    Route::post('/forgot-password', [PasswordResetController::class, 'sendResetLinkEmail'])
        ->name('password.email');

    Route::get('/reset-password/{token}', [PasswordResetController::class, 'showResetForm'])
        ->name('password.reset');

    Route::post('/reset-password', [PasswordResetController::class, 'reset'])
        ->name('password.update');
});

/*
|--------------------------------------------------------------------------
| HALAMAN RESPONDEN DAN ADMIN (WAJIB LOGIN)
|--------------------------------------------------------------------------
*/

Route::middleware(['auth', 'adminunit.password'])->group(function () {
    // Konfirmasi penghapusan akun melalui Google
Route::get('/auth/google/hapus-akun', [GoogleAuthController::class, 'redirectForDelete'])
    ->name('google.delete.redirect');

Route::get('/auth/google/hapus-akun/callback', [GoogleAuthController::class, 'deleteCallback'])
    ->name('google.delete.callback');

    // Data Responden
Route::get('/admin/data-responden', [DataRespondenController::class, 'index'])
    ->name('admin.data-responden');

Route::get('/admin/data-responden/{id}', [DataRespondenController::class, 'show'])
    ->whereNumber('id')
    ->name('admin.data-responden.show');    

    /*
    |--------------------------------------------------------------------------
    | DASHBOARD
    |--------------------------------------------------------------------------
    */

    // Dashboard Responden
    Route::get('/dashboard', [AuthController::class, 'dashboard'])
        ->name('dashboard');

    // Halaman Survei Tersedia untuk Responden
    Route::get('/responden/survei', [RespondenSurveyController::class, 'index'])
    ->name('responden.survei.index');

    // Riwayat Pengisian Survei Responden
    Route::get('/responden/riwayat', [RespondenSurveyController::class, 'history'])
    ->name('responden.riwayat');

    // Profil Saya - Responden
    Route::get('/responden/profil', [ProfileController::class, 'edit'])
    ->name('responden.profil.edit');

    Route::put('/responden/profil', [ProfileController::class, 'update'])
    ->name('responden.profil.update');

    Route::delete('/responden/profil', [ProfileController::class, 'destroy'])
    ->name('responden.profil.destroy');

    // Formulir Pengisian Survei
    Route::get('/responden/survei/{survey}', [RespondenSurveyController::class, 'show'])
    ->whereNumber('survey')
    ->name('responden.survei.show');

    // Proses Pengiriman Survei
    Route::post('/responden/survei/{survey}/kirim', [RespondenSurveyController::class, 'store'])
    ->whereNumber('survey')
    ->name('responden.survei.store');
    
    // Dashboard Admin
    Route::get('/admin/dashboard', [AuthController::class, 'adminDashboard'])
        ->name('admin.dashboard');

    // Pengaturan Sistem - Khusus Admin Utama
    Route::get('/admin/pengaturan-sistem', [PengaturanSistemController::class, 'index'])
    ->name('admin.pengaturan-sistem');

    Route::put('/admin/pengaturan-sistem/profil', [PengaturanSistemController::class, 'updateProfile'])
    ->name('admin.pengaturan-sistem.profil');

    Route::put('/admin/pengaturan-sistem/password', [PengaturanSistemController::class, 'updatePassword'])
    ->name('admin.pengaturan-sistem.password');    

    // Ganti password sementara Admin Unit
    Route::get('/admin-unit/ganti-password', [AuthController::class, 'showAdminUnitChangePassword'])
    ->name('admin-unit.password.change');

    Route::put('/admin-unit/ganti-password', [AuthController::class, 'updateAdminUnitPassword'])
    ->name('admin-unit.password.update');

    // Dashboard Admin Unit    
    Route::get('/admin-unit/dashboard', [AuthController::class, 'adminUnitDashboard'])
    ->name('admin-unit.dashboard');    

/*
|--------------------------------------------------------------------------
| MANAJEMEN ADMIN DAN UNIT
|--------------------------------------------------------------------------
*/

Route::get('/admin/manajemen-admin', [ManajemenAdminController::class, 'index'])
    ->name('admin.manajemen-admin');

Route::get('/admin/manajemen-admin/tambah', [ManajemenAdminController::class, 'create'])
    ->name('admin.manajemen-admin.create');

Route::post('/admin/manajemen-admin', [ManajemenAdminController::class, 'store'])
    ->name('admin.manajemen-admin.store');    

Route::patch('/admin/manajemen-admin/admin-unit/{adminUnit}/status',[ManajemenAdminController::class, 'toggleStatus'])
->name('admin.manajemen-admin.toggle-status');    

// Detail Admin Unit
Route::get('/admin/manajemen-admin/admin-unit/{adminUnit}', [ManajemenAdminController::class, 'show'])
    ->name('admin.manajemen-admin.detail');

Route::get('/admin/manajemen-admin/admin-unit/{adminUnit}/edit', [ManajemenAdminController::class, 'edit'])
    ->name('admin.manajemen-admin.edit');

Route::put('/admin/manajemen-admin/admin-unit/{adminUnit}', [ManajemenAdminController::class, 'update'])
    ->name('admin.manajemen-admin.update');
    
Route::delete('/admin/manajemen-admin/admin-unit/{adminUnit}', [ManajemenAdminController::class, 'destroy'])
    ->name('admin.manajemen-admin.destroy');

// Reset password Admin Unit
Route::put('/admin/manajemen-admin/admin-unit/{adminUnit}/reset-password', [ManajemenAdminController::class, 'resetPassword'])
    ->name('admin.manajemen-admin.reset-password');

Route::post('/admin/manajemen-unit', [ManajemenAdminController::class, 'storeUnit'])
    ->name('admin.manajemen-unit.store');

Route::put('/admin/manajemen-unit/{unit}', [ManajemenAdminController::class, 'updateUnit'])
    ->name('admin.manajemen-unit.update');

Route::delete('/admin/manajemen-unit/{unit}', [ManajemenAdminController::class, 'destroyUnit'])
    ->name('admin.manajemen-unit.destroy');

    /*
    |--------------------------------------------------------------------------
    | KELOLA SURVEI ADMIN
    |--------------------------------------------------------------------------
    */

    // Daftar Survei
    Route::get('/admin/survei', [SurveyController::class, 'index'])
        ->name('admin.survei');

    // Form Buat Survei
    Route::get('/admin/survei/buat', [SurveyController::class, 'create'])
        ->name('admin.survei.create');

    // Simpan Survei Baru
    Route::post('/admin/survei/simpan', [SurveyController::class, 'store'])
        ->name('admin.survei.store');

    // Ekspor Data Survei
    Route::get('/admin/survei/export', [SurveyController::class, 'export'])
        ->name('admin.survei.export');

    // Tempat Sampah Survei
    Route::get('/admin/survei/tempat-sampah', [SurveyController::class, 'trashed'])
    ->name('admin.survei.trashed');

    // Pulihkan Survei
    Route::patch('/admin/survei/{id}/restore', [SurveyController::class, 'restore'])
    ->whereNumber('id')
    ->name('admin.survei.restore');

    // Hapus Survei Permanen
    Route::delete('/admin/survei/{id}/force-delete', [SurveyController::class, 'forceDelete'])
    ->whereNumber('id')
    ->name('admin.survei.force-delete');    

    // Detail Survei
    Route::get('/admin/survei/{survey}', [SurveyController::class, 'show'])
        ->whereNumber('survey')
        ->name('admin.survei.show');

    // Form Edit Survei
    Route::get('/admin/survei/{survey}/edit', [SurveyController::class, 'edit'])
        ->whereNumber('survey')
        ->name('admin.survei.edit');

    // Simpan Perubahan Survei
    Route::put('/admin/survei/{survey}', [SurveyController::class, 'update'])
        ->whereNumber('survey')
        ->name('admin.survei.update');

    // Hapus Survei
    Route::delete('/admin/survei/{survey}', [SurveyController::class, 'destroy'])
        ->whereNumber('survey')
        ->name('admin.survei.destroy');

    // Hasil Survei
    Route::get('/admin/survei/{survey}/hasil', [SurveyController::class, 'hasil'])
        ->whereNumber('survey')
        ->name('admin.survei.hasil');

    // Publikasikan Survei
    Route::post('/admin/survei/{survey}/publish', [SurveyController::class, 'publish'])
        ->whereNumber('survey')
        ->name('admin.survei.publish');

    // Simpan Survei sebagai Template
    Route::post('/admin/survei/{survey}/simpan-template', [SurveyController::class, 'saveAsTemplate'])
        ->whereNumber('survey')
        ->name('admin.survei.save-template');

    /*
    |--------------------------------------------------------------------------
    | BANK SURVEI / TEMPLATE
    |--------------------------------------------------------------------------
    */

    // Halaman Bank Survei
    Route::get('/admin/bank-survei', [SurveyTemplateController::class, 'index'])
        ->name('admin.bank-survei');

    // Form Membuat Template Baru
    // Harus berada sebelum route /{template}
    Route::get('/admin/bank-survei/buat', [SurveyTemplateController::class, 'create'])
        ->name('admin.bank-survei.create');

    // Simpan Template Baru
    Route::post('/admin/bank-survei/simpan', [SurveyTemplateController::class, 'store'])
        ->name('admin.bank-survei.store');

    // Menampilkan penyusunan template sementara
    Route::get('/admin/bank-survei/susun-sementara', [SurveyTemplateController::class, 'editDraft'])
    ->name('admin.bank-survei.draft.edit');

    // Menyimpan kerangka template baru ke database
    Route::post('/admin/bank-survei/simpan-template', [SurveyTemplateController::class, 'saveDraft'])
    ->name('admin.bank-survei.draft.save');

    // Membatalkan pembuatan template baru
    Route::post('/admin/bank-survei/batal', [SurveyTemplateController::class, 'cancelDraft'])
    ->name('admin.bank-survei.draft.cancel');    

    // Halaman Penyusun Kerangka Template
    Route::get('/admin/bank-survei/{template}/susun', [SurveyTemplateController::class, 'edit'])
    ->whereNumber('template')
    ->name('admin.bank-survei.edit');

    // Simpan Kerangka Template
    Route::put('/admin/bank-survei/{template}/susun', [SurveyTemplateController::class, 'update'])
    ->whereNumber('template')
    ->name('admin.bank-survei.update');    

    // Gunakan Template Survei
    Route::get('/admin/bank-survei/{template}/gunakan', [SurveyController::class, 'createFromTemplate'])
        ->whereNumber('template')
        ->name('admin.bank-survei.use');

    // Detail Template Survei
    Route::get('/admin/bank-survei/{template}', [SurveyTemplateController::class, 'show'])
        ->whereNumber('template')
        ->name('admin.bank-survei.show');

    // Hapus Template Survei
    Route::delete('/admin/bank-survei/{template}', [SurveyTemplateController::class, 'destroy'])
        ->whereNumber('template')
        ->name('admin.bank-survei.destroy');
        

    /*
    |--------------------------------------------------------------------------
    | LOGOUT
    |--------------------------------------------------------------------------
    */

    Route::post('/logout', [AuthController::class, 'logout'])
        ->name('logout');
});

/*
|--------------------------------------------------------------------------
| SURVEI ANONIM
|--------------------------------------------------------------------------
*/

// Daftar survei anonim
Route::get('/survei/anonim', [AnonimSurveyController::class, 'index'])
    ->name('survei.anonim');

// Formulir survei anonim
Route::get('/survei/anonim/{survey}', [AnonimSurveyController::class, 'show'])
    ->whereNumber('survey')
    ->name('survei.anonim.show');

// Proses pengiriman jawaban anonim
Route::post('/survei/anonim/{survey}/kirim', [AnonimSurveyController::class, 'store'])
    ->whereNumber('survey')
    ->name('survei.anonim.store');