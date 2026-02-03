<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\ProfileController;
use App\Http\Controllers\DashboardController;
use App\Http\Controllers\JurusanController;
use App\Http\Controllers\Admin\BeritaController;
use App\Http\Controllers\Admin\GaleriController;
use App\Http\Controllers\Admin\GuruController;
use App\Http\Controllers\Admin\PrestasiController;
use App\Http\Controllers\Admin\BannerController;
use App\Http\Controllers\Admin\KontakController;
use App\Http\Controllers\Admin\ProfilSekolahController;
use App\Http\Controllers\Admin\PendaftaranController;
use App\Http\Controllers\Admin\SiswaAlumniController;
use App\Http\Controllers\PpdbController;
use App\Http\Controllers\Public\SiteController;
use App\Models\Banner;
use App\Models\Berita;
use App\Models\Kontak;
use App\Models\ProfilSekolah;
use App\Models\Pendaftaran;
use App\Models\Jurusan;

/*
|--------------------------------------------------------------------------
| PUBLIC ROUTES
|--------------------------------------------------------------------------
*/

Route::get('/', function () {
    $banners = Banner::where('aktif', true)->orderBy('urutan')->get();
    $beritas = Berita::orderByDesc('published_at')->orderByDesc('created_at')->take(3)->get();

    return view('pages.home', compact('banners', 'beritas'));
})->name('home');

Route::get('/profil', function () {
    $profil = ProfilSekolah::first();

    return view('pages.profil', compact('profil'));
})->name('profil');

Route::get('/jurusan', function () {
    $jurusans = Jurusan::all();

    return view('pages.jurusan', compact('jurusans'));
})->name('jurusan');

Route::get('/kontak', function () {
    $kontak = Kontak::first();

    return view('pages.kontak', compact('kontak'));
})->name('kontak');

/*
|--------------------------------------------------------------------------
| PPDB
|--------------------------------------------------------------------------
*/

Route::get('/ppdb', function () {
    $pendaftaran = Pendaftaran::first();

    return view('pages.ppdb', compact('pendaftaran'));
})->name('ppdb.form');

Route::post('/ppdb', [PpdbController::class, 'store'])->name('ppdb.store');

/*
|--------------------------------------------------------------------------
| PUBLIC CONTENT
|--------------------------------------------------------------------------
*/

Route::get('/berita', [SiteController::class, 'beritaIndex'])->name('berita.index');
Route::get('/berita/{slug}', [SiteController::class, 'beritaShow'])->name('berita.show');
Route::get('/galeri', [SiteController::class, 'galeriIndex'])->name('galeri.index');
Route::get('/guru', [SiteController::class, 'guruIndex'])->name('guru.index');
Route::get('/prestasi', [SiteController::class, 'prestasiIndex'])->name('prestasi.index');
Route::get('/alumni', [SiteController::class, 'alumniIndex'])->name('alumni.index');

/*
|--------------------------------------------------------------------------
| ADMIN ROUTES
|--------------------------------------------------------------------------
*/

Route::middleware(['auth', 'admin'])->prefix('admin')->name('admin.')->group(function () {

    Route::get('/dashboard', [DashboardController::class, 'index'])
        ->name('dashboard');

    Route::resource('/jurusan', JurusanController::class);

    Route::resource('/berita', BeritaController::class)->parameters(['berita' => 'berita']);
    Route::resource('/galeri', GaleriController::class)->parameters(['galeri' => 'galeri']);
    Route::resource('/guru', GuruController::class)->parameters(['guru' => 'guru']);
    Route::resource('/prestasi', PrestasiController::class)->parameters(['prestasi' => 'prestasi']);
    Route::resource('/banner', BannerController::class)->parameters(['banner' => 'banner']);
    Route::resource('/siswa-alumni', SiswaAlumniController::class)->parameters(['siswa-alumni' => 'siswa_alumni']);

    Route::get('/kontak', [KontakController::class, 'edit'])->name('kontak.edit');
    Route::put('/kontak', [KontakController::class, 'update'])->name('kontak.update');

    Route::get('/profil-sekolah', [ProfilSekolahController::class, 'edit'])->name('profil-sekolah.edit');
    Route::put('/profil-sekolah', [ProfilSekolahController::class, 'update'])->name('profil-sekolah.update');

    Route::get('/pendaftaran', [PendaftaranController::class, 'edit'])->name('pendaftaran.edit');
    Route::put('/pendaftaran', [PendaftaranController::class, 'update'])->name('pendaftaran.update');
});

/*
|--------------------------------------------------------------------------
| USER PROFILE (BREEZE)
|--------------------------------------------------------------------------
*/

Route::middleware('auth')->group(function () {
    Route::get('/profile', [ProfileController::class, 'edit'])->name('profile.edit');
    Route::patch('/profile', [ProfileController::class, 'update'])->name('profile.update');
    Route::delete('/profile', [ProfileController::class, 'destroy'])->name('profile.destroy');
});

require __DIR__.'/auth.php';
