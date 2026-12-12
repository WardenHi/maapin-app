<?php
use App\Http\Controllers\{CrudController as C, PageController as P};
use Illuminate\Support\Facades\Route;

Route::get('/', fn () => auth()->check() ? redirect('/dashboard') : view('public.landing'));
Route::get('/dashboard', [P::class,'dashboard'])->name('dashboard');
Route::get('/bukti', [P::class,'bukti']);
Route::get('/profil-dosen', [P::class,'dosen']);
Route::get('/profil-dosen/{dosen}', [P::class,'profil']);
Route::get('/dokumen/{dokumen}', [P::class,'dokumen']);
Route::get('/unduh/{dokumen}', [P::class,'unduh']);
Route::view('/login', 'public.login')->middleware('guest')->name('login');
Route::post('/login', [P::class,'login'])->middleware('throttle:5,1');
Route::middleware('auth')->group(function () {
    Route::post('/logout', [P::class,'logout']);
    Route::get('/laporan', [P::class,'laporan']);
    Route::get('/kelola/{m}', [C::class,'index'])->name('crud.index');
    Route::get('/kelola/{m}/tambah', [C::class,'create']);
    Route::post('/kelola/{m}', [C::class,'store']);
    Route::get('/kelola/{m}/{id}/ubah', [C::class,'edit']);
    Route::put('/kelola/{m}/{id}', [C::class,'update']);
    Route::delete('/kelola/{m}/{id}', [C::class,'destroy']);
});
