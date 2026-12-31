<?php

use App\Http\Controllers\Auth\LoginController;
use App\Http\Controllers\RuangController;
use Illuminate\Support\Facades\Route;

Route::get('/', fn () => redirect()->route('login'));

Route::get('/login', [LoginController::class, 'show'])->name('login');
Route::post('/login', [LoginController::class, 'login'])->name('login.proses');
Route::post('/logout', [LoginController::class, 'logout'])->name('logout');

Route::middleware('auth')->group(function (): void {
    Route::get('/ruang', [RuangController::class, 'index'])->name('ruang.index');

    Route::middleware('can:kelola-ruang')->group(function (): void {
        Route::resource('ruang', RuangController::class)
            ->parameters(['ruang' => 'ruang'])
            ->except(['index', 'show']);
    });
});
