<?php
// routes/web.php
use App\Http\Controllers\ProfileController;
use Illuminate\Support\Facades\Route;

use App\Http\Controllers\Master\BrandController;
use App\Http\Controllers\Master\SupplierController;
use App\Http\Controllers\Master\KategoriController;
use App\Http\Controllers\Master\LokasiController;
use App\Http\Controllers\Master\KondisiController;
use App\Http\Controllers\Master\TipeController;
use App\Http\Controllers\Master\DepartemenController;
use App\Http\Controllers\Master\PemilikAsetController;

use App\Http\Controllers\BarangTetapController;
use App\Http\Controllers\BarangConsumableController;
use App\Http\Controllers\BarangMasukController;
use App\Http\Controllers\BarangKeluarController;
use App\Http\Controllers\BarangKeluarAsetController;
use App\Http\Controllers\PerawatanController;
use App\Http\Controllers\MahasiswaController;
use App\Http\Controllers\HistoriStokController;

// use App\Http\Controllers\UserController;

Route::get('/', function () {
    // return view('welcome');
    return redirect()->route('login');
});

Route::get('/dashboard', function () {
    return view('dashboard');
// })->middleware(['auth', 'verified'])->name('dashboard');
})->middleware(['auth'])->name('dashboard');

Route::middleware('auth')->group(function () {
    Route::get('/profile', [ProfileController::class, 'edit'])->name('profile.edit');
    Route::patch('/profile', [ProfileController::class, 'update'])->name('profile.update');
    Route::delete('/profile', [ProfileController::class, 'destroy'])->name('profile.destroy');
});
// 

// master data
Route::middleware(['auth'])->prefix('master/brand')->name('brand.')->group(function () {
    Route::get('/', [BrandController::class, 'index'])->name('index');
    Route::get('/create', [BrandController::class, 'create'])->name('create');
    Route::post('/store', [BrandController::class, 'store'])->name('store');
    Route::get('/{id}/edit', [BrandController::class, 'edit'])->name('edit');
    Route::put('/{id}/update', [BrandController::class, 'update'])->name('update');
    Route::delete('/{id}/destroy', [BrandController::class, 'destroy'])->name('destroy');
});

Route::middleware(['auth'])->prefix('master/supplier')->name('supplier.')->group(function () {
    Route::get('/', [SupplierController::class, 'index'])->name('index');
    Route::get('/create', [SupplierController::class, 'create'])->name('create');
    Route::post('/store', [SupplierController::class, 'store'])->name('store');
    Route::get('/{id}/edit', [SupplierController::class, 'edit'])->name('edit');
    Route::put('/{id}/update', [SupplierController::class, 'update'])->name('update');
    Route::delete('/{id}/destroy', [SupplierController::class, 'destroy'])->name('destroy');
});

Route::middleware(['auth'])->prefix('master/kategori')->name('kategori.')->group(function () {
    Route::get('/', [KategoriController::class, 'index'])->name('index');
    Route::get('/create', [KategoriController::class, 'create'])->name('create');
    Route::post('/store', [KategoriController::class, 'store'])->name('store');
    Route::get('/{id}/edit', [KategoriController::class, 'edit'])->name('edit');
    Route::put('/{id}/update', [KategoriController::class, 'update'])->name('update');
    Route::delete('/{id}/destroy', [KategoriController::class, 'destroy'])->name('destroy');
});

Route::middleware(['auth'])->prefix('master/lokasi')->name('lokasi.')->group(function () {
    Route::get('/', [LokasiController::class, 'index'])->name('index');
    Route::get('/create', [LokasiController::class, 'create'])->name('create');
    Route::post('/store', [LokasiController::class, 'store'])->name('store');
    Route::get('/{id}/edit', [LokasiController::class, 'edit'])->name('edit');
    Route::put('/{id}/update', [LokasiController::class, 'update'])->name('update');
    Route::delete('/{id}/destroy', [LokasiController::class, 'destroy'])->name('destroy');
});

Route::middleware(['auth'])->prefix('master/kondisi')->name('kondisi.')->group(function () {
    Route::get('/', [KondisiController::class, 'index'])->name('index');
    Route::get('/create', [KondisiController::class, 'create'])->name('create');
    Route::post('/store', [KondisiController::class, 'store'])->name('store');
    Route::get('/{id}/edit', [KondisiController::class, 'edit'])->name('edit');
    Route::put('/{id}/update', [KondisiController::class, 'update'])->name('update');
    Route::delete('/{id}/destroy', [KondisiController::class, 'destroy'])->name('destroy');
});

Route::middleware(['auth'])->prefix('master/tipe')->name('tipe.')->group(function () {
    Route::get('/', [TipeController::class, 'index'])->name('index');
    Route::get('/create', [TipeController::class, 'create'])->name('create');
    Route::post('/store', [TipeController::class, 'store'])->name('store');
    Route::get('/{id}/edit', [TipeController::class, 'edit'])->name('edit');
    Route::put('/{id}/update', [TipeController::class, 'update'])->name('update');
    Route::delete('/{id}/destroy', [TipeController::class, 'destroy'])->name('destroy');
});

Route::middleware(['auth'])->prefix('master/departemen')->name('departemen.')->group(function () {
    Route::get('/', [DepartemenController::class, 'index'])->name('index');
    Route::get('/create', [DepartemenController::class, 'create'])->name('create');
    Route::post('/store', [DepartemenController::class, 'store'])->name('store');
    Route::get('/{id}/edit', [DepartemenController::class, 'edit'])->name('edit');
    Route::put('/{id}/update', [DepartemenController::class, 'update'])->name('update');
    Route::delete('/{id}/destroy', [DepartemenController::class, 'destroy'])->name('destroy');
});

Route::middleware(['auth'])->prefix('master/pemilik-aset')->name('pemilikAset.')->group(function () {
    Route::get('/', [PemilikAsetController::class, 'index'])->name('index');
    Route::get('/create', [PemilikAsetController::class, 'create'])->name('create');
    Route::post('/store', [PemilikAsetController::class, 'store'])->name('store');
    Route::get('/{id}/edit', [PemilikAsetController::class, 'edit'])->name('edit');
    Route::put('/{id}/update', [PemilikAsetController::class, 'update'])->name('update');
    Route::delete('/{id}/destroy', [PemilikAsetController::class, 'destroy'])->name('destroy');
});

// kompleks
Route::middleware(['auth'])->prefix('barang-tetap')->name('barangTetap.')->group(function () {
    Route::get('/', [BarangTetapController::class, 'index'])->name('index');
    Route::get('/create', [BarangTetapController::class, 'create'])->name('create');
    Route::post('/store', [BarangTetapController::class, 'store'])->name('store');
    Route::get('/{id}/edit', [BarangTetapController::class, 'edit'])->name('edit');
    Route::put('/{id}/update', [BarangTetapController::class, 'update'])->name('update');
    Route::delete('/{id}/destroy', [BarangTetapController::class, 'destroy'])->name('destroy');
});

Route::middleware(['auth'])->prefix('barang-consumable')->name('barangConsumable.')->group(function () {
    Route::get('/', [BarangConsumableController::class, 'index'])->name('index');
    Route::get('/create', [BarangConsumableController::class, 'create'])->name('create');
    Route::post('/store', [BarangConsumableController::class, 'store'])->name('store');
    Route::get('/{id}/edit', [BarangConsumableController::class, 'edit'])->name('edit');
    Route::put('/{id}/update', [BarangConsumableController::class, 'update'])->name('update');
    Route::delete('/{id}/destroy', [BarangConsumableController::class, 'destroy'])->name('destroy');
});

Route::middleware(['auth'])->prefix('barang-masuk')->name('barangMasuk.')->group(function () {
    Route::get('/', [BarangMasukController::class, 'index'])->name('index');
    Route::get('/create', [BarangMasukController::class, 'create'])->name('create');
    Route::post('/store', [BarangMasukController::class, 'store'])->name('store');
    Route::delete('/{id}/destroy', [BarangMasukController::class, 'destroy'])->name('destroy');
});

Route::middleware(['auth'])->prefix('barang-keluar')->name('barangKeluar.')->group(function () {
    Route::get('/', [BarangKeluarController::class, 'index'])->name('index');
    Route::get('/create', [BarangKeluarController::class, 'create'])->name('create');
    Route::post('/store', [BarangKeluarController::class, 'store'])->name('store');
    Route::delete('/{id}/destroy', [BarangKeluarController::class, 'destroy'])->name('destroy');
});

Route::middleware(['auth'])->prefix('barang-keluar-aset')->name('barangKeluarAset.')->group(function () {
    Route::get('/', [BarangKeluarAsetController::class, 'index'])->name('index');
    Route::get('/create', [BarangKeluarAsetController::class, 'create'])->name('create');
    Route::post('/store', [BarangKeluarAsetController::class, 'store'])->name('store');
    Route::delete('/{id}/destroy', [BarangKeluarAsetController::class, 'destroy'])->name('destroy');
});

Route::middleware(['auth'])->prefix('perawatan')->name('perawatan.')->group(function () {
    Route::get('/', [PerawatanController::class, 'index'])->name('index');
    Route::get('/create', [PerawatanController::class, 'create'])->name('create');
    Route::post('/store', [PerawatanController::class, 'store'])->name('store');
    Route::delete('/{id}/destroy', [PerawatanController::class, 'destroy'])->name('destroy');
});

Route::middleware(['auth'])->prefix('mahasiswa')->name('mahasiswa.')->group(function () {
    Route::get('/', [MahasiswaController::class, 'index'])->name('index');
});

Route::middleware(['auth'])->prefix('stok-histori')->name('stokHistori.')->group(function () {
    Route::get('/', [HistoriStokController::class, 'index'])->name('index');
});

// auth role libary laravel permission
// Route::middleware(['auth', 'role:superadmin'])->group(function () {
//     Route::resource('user-management', App\Http\Controllers\UserController::class);
//     // Route::resource('user-management', [UserController::class]);
// });
// Route::middleware(['auth', 'role:superadmin|petugas'])->group(function () {
//     // menu barang, transaksi
// });


// 
require __DIR__.'/auth.php';
