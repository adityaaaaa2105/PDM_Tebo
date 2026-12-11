<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\BerandaController;
use App\Http\Controllers\ProfilController;
use App\Http\Controllers\PimpinanPublikController;
use App\Http\Controllers\MajelisPublikController;
use App\Http\Controllers\AmalUsahaPublikController;
use App\Http\Controllers\BeritaPublikController;
use App\Http\Controllers\AgendaPublikController;
use App\Http\Controllers\KontakController;
use App\Http\Controllers\Admin\DashboardController;
use App\Http\Controllers\Admin\PimpinanController;
use App\Http\Controllers\Admin\CabangController;
use App\Http\Controllers\Admin\RantingController;
use App\Http\Controllers\Admin\AnggotaController;
use App\Http\Controllers\Admin\MajelisController;
use App\Http\Controllers\Admin\AmalUsahaController;
use App\Http\Controllers\Admin\KegiatanController;
use App\Http\Controllers\Admin\SuratController;
use App\Http\Controllers\Admin\BeritaController;
use App\Http\Controllers\Admin\PesanController;
use App\Http\Controllers\Admin\PenggunaController;
use App\Http\Controllers\Admin\PengaturanController;
use App\Http\Controllers\Admin\LogController;

// ===== HALAMAN PUBLIK =====
Route::get('/', [BerandaController::class, 'index'])->name('beranda');
Route::get('/profil', [ProfilController::class, 'index'])->name('profil');
Route::get('/pimpinan', [PimpinanPublikController::class, 'index'])->name('pimpinan');
Route::get('/majelis', [MajelisPublikController::class, 'index'])->name('majelis');
Route::get('/amal-usaha', [AmalUsahaPublikController::class, 'index'])->name('amal-usaha');
Route::get('/berita', [BeritaPublikController::class, 'index'])->name('berita.index');
Route::get('/berita/{berita:slug}', [BeritaPublikController::class, 'show'])->name('berita.show');
Route::get('/agenda', [AgendaPublikController::class, 'index'])->name('agenda');
Route::get('/kontak', [KontakController::class, 'index'])->name('kontak');
Route::post('/kontak', [KontakController::class, 'store'])->middleware('throttle:5,1')->name('kontak.store');

// Redirect /dashboard bawaan Breeze ke /admin
Route::get('/dashboard', fn () => redirect()->route('admin.dashboard'))->middleware('auth')->name('dashboard');

// ===== PANEL ADMIN (/admin) =====
Route::middleware(['auth'])->prefix('admin')->name('admin.')->group(function () {
    // Semua peran: Dashboard & Pesan Masuk
    Route::get('/', [DashboardController::class, 'index'])->name('dashboard');
    Route::get('/pesan', [PesanController::class, 'index'])->name('pesan.index');
    Route::patch('/pesan/{pesan}/baca', [PesanController::class, 'tandaiBaca'])->name('pesan.baca');
    Route::delete('/pesan/{pesan}', [PesanController::class, 'destroy'])->name('pesan.destroy');

    // Khusus Admin: Pimpinan, Pengguna, Pengaturan, Log Aktivitas
    Route::middleware('role:admin')->group(function () {
        Route::resource('pimpinan', PimpinanController::class)->except(['show']);
        Route::resource('pengguna', PenggunaController::class)->except(['show']);
        Route::get('/pengaturan', [PengaturanController::class, 'index'])->name('pengaturan.index');
        Route::put('/pengaturan', [PengaturanController::class, 'update'])->name('pengaturan.update');
        Route::get('/log', [LogController::class, 'index'])->name('log.index');
    });

    // Admin & Sekretaris: Anggota, Kegiatan, Surat
    Route::middleware('role:admin,sekretaris')->group(function () {
        Route::post('/anggota/import', [AnggotaController::class, 'import'])->name('anggota.import');
        Route::resource('anggota', AnggotaController::class)->except(['show']);
        Route::resource('kegiatan', KegiatanController::class)->except(['show']);
        Route::delete('/kegiatan-lampiran/{lampiran}', [KegiatanController::class, 'hapusLampiran'])->name('kegiatan.hapus-lampiran');
        Route::get('/surat/{surat}/cetak', [SuratController::class, 'cetak'])->name('surat.cetak');
        Route::resource('surat', SuratController::class)->except(['show']);
    });

    // Admin & Operator: Cabang, Ranting, Majelis, Amal Usaha, Berita
    Route::middleware('role:admin,operator')->group(function () {
        Route::resource('cabang', CabangController::class)->except(['show']);
        Route::resource('ranting', RantingController::class)->except(['show']);
        Route::resource('majelis', MajelisController::class)->except(['show']);
        Route::resource('amal-usaha', AmalUsahaController::class)->except(['show']);
        Route::resource('berita', BeritaController::class)->except(['show']);
    });
});

require __DIR__.'/auth.php';
