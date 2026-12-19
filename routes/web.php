<?php
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\{LoginController,BerandaController,UserController,KategoriController,ProdukController,LaporanController,KatalogController};
Route::get('/',[KatalogController::class,'index'])->name('katalog');
Route::get('/produk/{produk}',[KatalogController::class,'show'])->name('katalog.show');
Route::redirect('/login','/backend/login');
Route::get('/backend/login',[LoginController::class,'index'])->middleware('guest')->name('login');
Route::post('/backend/login',[LoginController::class,'authenticate'])->middleware(['guest','throttle:10,1'])->name('login.process');
Route::prefix('backend')->name('backend.')->middleware(['auth',\App\Http\Middleware\BackendAccess::class])->group(function(){
    Route::get('/beranda',[BerandaController::class,'index'])->name('beranda');
    Route::post('/logout',[LoginController::class,'logout'])->name('logout');
    Route::resource('user',UserController::class)->except('show');
    Route::resource('kategori',KategoriController::class)->except('show')->parameters(['kategori'=>'kategori']);
    Route::resource('produk',ProdukController::class)->parameters(['produk'=>'produk']);
    Route::post('/produk/{produk}/foto',[ProdukController::class,'storeFoto'])->name('produk.foto.store');
    Route::delete('/produk/{produk}/foto/{foto}',[ProdukController::class,'destroyFoto'])->name('produk.foto.destroy');
    Route::get('/laporan/formuser',[LaporanController::class,'formUser'])->name('laporan.formuser');
    Route::get('/laporan/cetakuser',[LaporanController::class,'cetakUser'])->name('laporan.cetakuser');
    Route::get('/laporan/formproduk',[LaporanController::class,'formProduk'])->name('laporan.formproduk');
    Route::get('/laporan/cetakproduk',[LaporanController::class,'cetakProduk'])->name('laporan.cetakproduk');
});
