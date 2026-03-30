<?php

use Illuminate\Support\Facades\Route;

Route::get('/', function () {
    return view('home');
});

// AUTH ROUTES
Route::get('/login', [App\Http\Controllers\AuthController::class, 'showLogin'])->name('login');
Route::post('/login', [App\Http\Controllers\AuthController::class, 'login'])->name('login.post');
Route::post('/logout', [App\Http\Controllers\AuthController::class, 'logout'])->name('logout');
Route::get('/setup-admin', [App\Http\Controllers\AuthController::class, 'registerDefaultAdmin'])->name('setup.admin');

// PUBLIC ROUTES
Route::get('/publicaciones', [App\Http\Controllers\PublicationController::class, 'index'])->name('publicaciones');
Route::get('/organigrama', [App\Http\Controllers\OrganigramController::class, 'index'])->name('organigrama');
Route::get('/pilares', function () {
    return view('pilares');
})->name('pilares');
Route::get('/contactanos', function () {
    return view('contactanos');
})->name('contactanos');

// ADMIN ROUTES
Route::middleware(['auth'])->prefix('admin')->name('admin.')->group(function () {
    Route::get('/dashboard', [App\Http\Controllers\Admin\DashboardController::class, 'index'])->name('dashboard');
    Route::resource('publicaciones', App\Http\Controllers\Admin\PublicationController::class)
        ->parameters(['publicaciones' => 'publication'])
        ->except(['show']);
    Route::resource('organigrama', App\Http\Controllers\Admin\OrganigramController::class)->parameters(['organigrama' => 'organigram'])->except(['show']);
});

Route::get('/pilares', function () {
    return view('pilares');
})->name('pilares');

Route::get('/contactanos', function () {
    return view('contactanos');
})->name('contactanos');
Route::get('/login', function () {
    return view('auth.login');
})->name('login');