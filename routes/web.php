<?php

use App\Http\Controller\ProfileController;
use Illuminate\Foundation\Application;
use Illuminate\Support\Facades\Route;
use Inertia\Inertia;

Route::get('/', function () {
    return redirect()->route('dashboard');
});

Route::middleware(['auth', 'verified'])->group(function () {
    Route::get('/dashboard', function () { return Inertia::render('Dashboard'); })->name('dashboard');
    Route::get('/consejos', function () { return Inertia::render('Consejos'); })->name('consejos');
    Route::get('/notificaciones', function () { return Inertia::render('Notificaciones'); })->name('notificaciones');
    Route::get('/vacunas', function () { return Inertia::render('Vacunas'); })->name('vacunas');
    Route::get('/historias', function () { return Inertia::render('Historias'); })->name('historias');
    Route::get('/posparto', function () { return Inertia::render('Posparto'); })->name('posparto');
    Route::get('/companero', function () { return Inertia::render('Companero'); })->name('companero');
});

require __DIR__.'/auth.php';
