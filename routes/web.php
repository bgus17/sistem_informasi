<?php

use Illuminate\Support\Facades\Route;

// FRONTEND CONTROLLERS
use App\Http\Controllers\Front\HomeController;
use App\Http\Controllers\BeritaController;

// ADMIN CONTROLLERS
use App\Http\Controllers\Admin\{
    SliderController,
    NewsController,
    ProgramController,
    GalleryController,
    StaffController,
    ContactController,
    PembangunanController
};

// USER PROFILE
use App\Http\Controllers\ProfileController;


/*
|--------------------------------------------------------------------------
| FRONTEND ROUTES
|--------------------------------------------------------------------------
*/

// Home
Route::get('/', [HomeController::class, 'index'])->name('home');

// Daftar berita
Route::get('/berita', [BeritaController::class, 'index'])->name('berita.index');

// Detail berita
Route::get('/berita/{slug}', [BeritaController::class, 'show'])->name('berita.show');

// Profil Dinas
Route::get('/profil-dinas', [HomeController::class, 'profil'])->name('profil.dinas');


/*
|--------------------------------------------------------------------------
| ADMIN ROUTES
|--------------------------------------------------------------------------
*/

Route::middleware(['auth'])->prefix('admin')->name('admin.')->group(function () {

    // Dashboard
    Route::get('/', function () {
        return view('admin.dashboard');
    })->name('dashboard');

    // CRUD Master Data
    Route::resource('sliders', SliderController::class);
    Route::resource('news', NewsController::class);
    Route::resource('programs', ProgramController::class);
    Route::resource('galleries', GalleryController::class);
    Route::resource('staff', StaffController::class);
    Route::resource('contacts', ContactController::class);

    // CRUD Pembangunan
    Route::resource('pembangunan', PembangunanController::class);
    Route::middleware(['auth'])->prefix('admin')->name('admin.')->group(function () {
    Route::resource('pembangunan', PembangunanController::class);
});

});


/*
|--------------------------------------------------------------------------
| USER PROFILE ROUTES
|--------------------------------------------------------------------------
*/
Route::middleware('auth')->group(function () {
    Route::get('/profile', [ProfileController::class, 'edit'])->name('profile.edit');
    Route::patch('/profile', [ProfileController::class, 'update'])->name('profile.update');
    Route::delete('/profile', [ProfileController::class, 'destroy'])->name('profile.destroy');
});

require __DIR__.'/auth.php';
