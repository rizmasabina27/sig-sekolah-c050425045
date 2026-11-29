<?php 
  
use App\Http\Controllers\AuthController; 
use App\Http\Controllers\DashboardController; 
use App\Http\Controllers\PetaController; 
use App\Http\Controllers\SekolahController; 
use App\Http\Controllers\ProfilSekolahController;
use App\Http\Controllers\UserController; 
use App\Http\Controllers\ActivityLogController;
use Illuminate\Support\Facades\Route; 
  
// Publik 
Route::controller(PetaController::class)->group(function () {
    Route::get('/', 'index')->name('peta.index');
    Route::get('/data/sekolah', 'geojson')->name('peta.data');
    Route::get('/cari', 'cari')->name('peta.cari');
    Route::get('/klaster', 'klaster')->name('peta.klaster');
    Route::get('/peta-panas', 'panas')->name('peta.panas');
    Route::get('/gabungan', 'gabungan')->name('peta.gabungan');
    Route::get('/wilayah', 'wilayah')->name('peta.wilayah');
    Route::get('/data/wilayah', 'geojsonWilayah')->name('peta.data.wilayah');
    Route::get('/rute', 'rute')->name('peta.rute');
    Route::get('/cek-alamat', 'alamat')->name('peta.alamat');
});

// Tamu 
Route::middleware('guest')->group(function () { 
    Route::get('/login', [AuthController::class, 'showLogin']) 
        ->name('login'); 
    Route::post('/login', [AuthController::class, 'login']) 
        ->middleware('throttle:5,1'); 
}); 
  
// Pengguna yang sudah login 
Route::middleware('auth')->group(function () { 
    Route::post('/logout', [AuthController::class, 'logout']) 
        ->name('logout'); 
    Route::get('/dashboard', DashboardController::class) 
        ->name('dashboard'); 
  
    // Dinas: daftar, tambah, dan hapus sekolah 
    // Dinas: daftar, tambah, dan hapus sekolah
Route::middleware('role:dinas')->prefix('dinas')->name('dinas.')
    ->group(function () {
        Route::resource('sekolah', SekolahController::class)
            ->only(['index', 'create', 'store', 'destroy']);

        Route::get('log', [ActivityLogController::class, 'index'])
            ->name('log.index');
    });
  
    // Dinas dan Sekolah: ubah data (dibatasi Policy) 
Route::middleware('role:dinas,sekolah')->group(function () { 
    Route::get('sekolah/{sekolah}/edit', [SekolahController::class, 'edit']) 
        ->name('sekolah.edit'); 
    Route::put('sekolah/{sekolah}', [SekolahController::class, 'update']) 
        ->name('sekolah.update'); 
    Route::get('sekolah/{sekolah}/profil', 
        [ProfilSekolahController::class, 'edit'])->name('sekolah.profil.edit'); 
        Route::put('sekolah/{sekolah}/profil', 
        [ProfilSekolahController::class, 'update'])->name('sekolah.profil.update'); 
    }); 

    // Admin: kelola pengguna 
    Route::middleware('role:admin')->prefix('admin')->name('admin.')
          ->group(function () { 
             Route::resource('users', UserController::class)->except('show'); 
    });

    Route::get('log', [ActivityLogController::class, 'index'])->name('log.index');

    Route::get('/sekolah/{sekolah}', [PetaController::class, 'show'])->name('sekolah.show');

    Route::get('/klaster', [PetaController::class, 'klaster'])->name('peta.klaster');

    Route::get('/peta-panas', [PetaController::class, 'panas'])->name('peta.panas');

    Route::get('/wilayah', [PetaController::class, 'wilayah'])->name('peta.wilayah');
    Route::get('/data/wilayah', [PetaController::class, 'geojsonWilayah'])->name('peta.data.wilayah');

    Route::get('/rute', [PetaController::class, 'rute'])->name('peta.rute');

    Route::get('/cek-alamat', [PetaController::class, 'alamat'])->name('peta.alamat');
}); 