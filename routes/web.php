<?php
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\BukuController;
use App\Http\Controllers\Auth\LoginController;
use App\Http\Middleware\NoCache;

Route::get('/', function () { return view('welcome'); });

Route::get('/login', [LoginController::class,'show'])->name('login');
Route::post('/login', [LoginController::class,'login'])->name('login.proses');
Route::post('/logout', [LoginController::class,'logout'])->name('logout');

Route::middleware(['auth', NoCache::class])->group(function () {
    Route::resource('buku', BukuController::class)->except('show');
});