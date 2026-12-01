<?php

use App\Http\Controllers\ProfileController;
use Illuminate\Foundation\Application;
use Illuminate\Support\Facades\Route;
use Inertia\Inertia;

Route::get('/', function () {
    return Inertia::render('Dashboard', [
        'canLogin' => Route::has('login'),
        'canRegister' => Route::has('register'),
        'laravelVersion' => Application::VERSION,
        'phpVersion' => PHP_VERSION,
    ]);
});

Route::get('/dashboard', function () {
    return Inertia::render('Dashboard');
})->middleware(['auth', 'verified'])->name('dashboard');

Route::middleware('auth')->group(function () {
    Route::get('/dashboard', function () { return Inertia::render('Dashboard'); })->name('dashboard');
    Route::get('/consejos', function () { return Inertia::render('Consejos'); })->name('consejos');
    Route::get('/notificaciones', function () { return Inertia::render('Notificaciones'); })->name('notificaciones');
    Route::get('/vacunas', function () { return Inertia::render('Vacunas'); })->name('vacunas');
    Route::get('/historias', function () { return Inertia::render('Historias'); })->name('historias');
    Route::get('/posparto', function () { return Inertia::render('Posparto'); })->name('posparto');
    Route::get('/companero', function () { return Inertia::render('Companero'); })->name('companero');
});

require __DIR__.'/auth.php';
