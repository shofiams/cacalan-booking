<?php

use App\Http\Controllers\DashboardController;
use App\Http\Controllers\homepageController;
use App\Http\Controllers\ProfileController;
use App\Http\Controllers\PromoController;
use App\Http\Controllers\ReservasiController;
use App\Http\Controllers\TempatController;
use App\Http\Controllers\ReportController;
use App\Http\Controllers\SearchController;
use App\Models\Reservasi;
use Illuminate\Support\Facades\Route;
use SebastianBergmann\CodeCoverage\Report\Xml\Report;

Route::get('/', [homepageController::class, 'index'])->name('homepage');
Route::get('/booking', [homepageController::class, 'booking']);
Route::get('/detail/{id}', [homepageController::class, 'detail'])->name('detail');
Route::post('order', [homepageController::class, 'order'])->name('order');
Route::post('updatestatus', [homepageController::class, 'updatestatus'])->name('updatestatus');
Route::get('/invoice/{inv}',[homepageController::class, 'invoice'])->name('invoice');
Route::get('/search', [SearchController::class, 'search'])->name('search');

Route::get('/dashboard', [DashboardController::class, 'index'])->middleware(['auth', 'verified'])->name('dashboard');
Route::resource('promo', PromoController::class)->middleware(['auth', 'verified']);
Route::resource('/reservasi', ReservasiController::class)->middleware(['auth', 'verified']);
Route::resource('tempat', TempatController::class)->middleware(['auth', 'verified']);
Route::resource('report', ReportController::class);

Route::middleware('auth')->group(function () {
    Route::get('/profile', [ProfileController::class, 'edit'])->name('profile.edit');
    Route::patch('/profile', [ProfileController::class, 'update'])->name('profile.update');
    Route::delete('/profile', [ProfileController::class, 'destroy'])->name('profile.destroy');

});

require __DIR__.'/auth.php';
