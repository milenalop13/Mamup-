<?php

use App\Http\Controllers\ProfileController;
use App\Http\Controllers\DashboardController;
use App\Http\Controllers\EmbarazoController;
use App\Http\Controllers\PospartoController;
use App\Http\Controllers\CitaMedicaController;
use App\Http\Controllers\NotaController;
use App\Http\Controllers\VacunaController;
use App\Http\Controllers\HistoriaController;
use Illuminate\Foundation\Application;
use Illuminate\Support\Facades\Route;
use Inertia\Inertia;

// Redirigir la raíz al dashboard (si no está logueado, el middleware lo manda al login)
Route::get('/', function () {
    return redirect()->route('Dashboard');
});

// Todas las rutas protegidas por autenticación
Route::middleware(['auth', 'verified'])->group(function () {
    
    // 1. Dashboard principal (Dinámico)
    Route::get('/Dashboard', [DashboardController::class, 'index'])->name('Dashboard');
    
    // 2. Rutas del Embarazo (Perfil)
    Route::get('/perfil-embarazo', [EmbarazoController::class, 'index'])->name('perfil-embarazo');
    Route::post('/perfil-embarazo', [EmbarazoController::class, 'store'])->name('perfil-embarazo.store');

    // 3. Rutas de Citas Médicas (Calendario)
    Route::get('/calendario', [CitaMedicaController::class, 'index'])->name('calendario');
    Route::post('/calendario', [CitaMedicaController::class, 'store'])->name('calendario.store');
    Route::delete('/calendario/{cita}', [CitaMedicaController::class, 'destroy'])->name('calendario.destroy');

    // 4. Rutas de Notas (Diario)
    Route::get('/notas', [NotaController::class, 'index'])->name('notas');
    Route::post('/notas', [NotaController::class, 'store'])->name('notas.store');
    Route::delete('/notas/{nota}', [NotaController::class, 'destroy'])->name('notas.destroy');

    // 5. Rutas de Vacunas
    Route::get('/vacunas', [VacunaController::class, 'index'])->name('vacunas');
    Route::post('/vacunas/{vacuna}/toggle', [VacunaController::class, 'toggle'])->name('vacunas.toggle');

    // 6. Rutas de Historias (Comunidad)
    Route::get('/historias', [HistoriaController::class, 'index'])->name('historias');
    Route::post('/historias', [HistoriaController::class, 'store'])->name('historias.store');

    // 7. Ruta de Posparto
    Route::get('/posparto', [PospartoController::class, 'index'])->name('posparto');

    // 8. Vistas estáticas (que aún no tienen controlador o base de datos)
    Route::get('/consejos', function () { return Inertia::render('Consejos'); })->name('consejos');
    Route::get('/notificaciones', function () { return Inertia::render('Notificaciones'); })->name('notificaciones');
    Route::get('/companero', function () { return Inertia::render('Companero'); })->name('companero');

    // 9. Rutas de Perfil de Breeze (por defecto)
    Route::get('/profile', [ProfileController::class, 'edit'])->name('profile.edit');
    Route::patch('/profile', [ProfileController::class, 'update'])->name('profile.update');
    Route::delete('/profile', [ProfileController::class, 'destroy'])->name('profile.destroy');
});

require __DIR__.'/auth.php';