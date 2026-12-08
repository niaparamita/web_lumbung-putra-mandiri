<?php

use App\Http\Controllers\Admin;
use App\Http\Controllers\PageController;
use Illuminate\Support\Facades\Route;

// Halaman publik
Route::controller(PageController::class)->group(function () {
    Route::get('/', 'home')->name('home');
    Route::get('/kurs', 'rates')->name('rates');
    Route::get('/layanan', 'services')->name('services');
    Route::get('/tentang-kami', 'about')->name('about');
    Route::get('/lokasi', 'location')->name('location');
    Route::get('/kontak', 'contact')->name('contact');
});

// Admin
Route::prefix('admin')->name('admin.')->group(function () {
    Route::middleware('guest')->group(function () {
        Route::get('login', [Admin\AuthController::class, 'showLogin'])->name('login');
        Route::post('login', [Admin\AuthController::class, 'login'])->middleware('throttle:5,1')->name('login.submit');
    });

    Route::middleware('auth')->group(function () {
        Route::post('logout', [Admin\AuthController::class, 'logout'])->name('logout');
        Route::get('/', Admin\DashboardController::class)->name('dashboard');
        Route::put('kurs', [Admin\CurrencyController::class, 'updateRates'])->name('rates.update');
        Route::resource('mata-uang', Admin\CurrencyController::class)
            ->except('show')->names('currencies')->parameters(['mata-uang' => 'currency']);
        Route::resource('layanan', Admin\ServiceController::class)
            ->except('show')->names('services')->parameters(['layanan' => 'service']);
        Route::get('konten', [Admin\SettingController::class, 'edit'])->name('settings.edit');
        Route::put('konten', [Admin\SettingController::class, 'update'])->name('settings.update');
    });
});
