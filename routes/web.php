<?php

use App\Http\Controllers\ProfileController;
use App\Http\Controllers\DashboardController;
use App\Http\Controllers\EmbarazoController;
use App\Http\Controllers\PospartoController;
use App\Http\Controllers\CitaMedicaController;
use App\Http\Controllers\NotaController;
use App\Http\Controllers\VacunaController;
use App\Http\Controllers\HistoriaController;
use App\Http\Controllers\NotificacionController; // <-- Agregado
use App\Http\Controllers\CompaneroController; // <-- Agregado
use App\Http\Controllers\CuidadoController; // <-- Agregado
use App\Http\Controllers\ConsejoController; // <-- Agregado
use App\Http\Controllers\BebeGuiaController; // <-- Agregado
use App\Http\Controllers\BebeController; // <-- Agregado
use App\Http\Controllers\GoogleController;

use Illuminate\Foundation\Application;
use Illuminate\Support\Facades\Route;
use Inertia\Inertia;

// Redirigir la raíz al dashboard (si no está logueado, el middleware lo manda al login)
Route::get('/', function () {
    return redirect()->route('dashboard'); // <-- Corregido a minúscula
});

// Todas las rutas protegidas por autenticación
Route::middleware(['auth', 'verified'])->group(function () {
    
    // 1. Dashboard principal (Dinámico)
    Route::get('/dashboard', [DashboardController::class, 'index'])->name('dashboard'); // <-- Corregido a minúscula
    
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


    // 7. Vistas estáticas
    Route::get('/consejos', function () { return Inertia::render('Consejos'); })->name('consejos');
    
    // 8. Notificaciones
    
    Route::get('/notificaciones', [NotificacionController::class, 'index'])->name('notificaciones');
    Route::patch('/notificaciones/{notificacion}/leer', [NotificacionController::class, 'marcarLeida'])->name('notificaciones.leer');
    Route::delete('/notificaciones/{notificacion}', [NotificacionController::class, 'destroy'])->name('notificaciones.destroy');

    // 9. Compañero
    Route::get('/companero', [CompaneroController::class, 'index'])->name('companero');
    Route::post('/companero', [CompaneroController::class, 'vincular'])->name('companero.vincular');

    // 10. Rutas de Perfil de Breeze (por defecto)
    Route::get('/profile', [ProfileController::class, 'edit'])->name('profile.edit');
    Route::patch('/profile', [ProfileController::class, 'update'])->name('profile.update');
    Route::delete('/profile', [ProfileController::class, 'destroy'])->name('profile.destroy');

    // 11. Autocuidado
    Route::get('/autocuidado', [CuidadoController::class, 'index'])->name('autocuidado');
    Route::post('/autocuidado', [CuidadoController::class, 'store'])->name('autocuidado.store');

    // 12. Consejos
    Route::get('/consejos', [ConsejoController::class, 'index'])->name('consejos');

    // 13. BebeGuia
    Route::post('/bebe-guia', [BebeGuiaController::class, 'responder'])->name('bebe-guia');

    //14. Nuevas rutas de la Parte 5
    Route::get('/bebe', [BebeController::class, 'index'])->name('bebe');
    Route::get('/faq', function () { return Inertia::render('Faq'); })->name('faq');

    // 15. Rutas de Administrador
    Route::middleware(['admin'])->group(function () {
        Route::get('/admin', [AdminController::class, 'index'])->name('admin.dashboard');
    });

    // 16. Rutas de Google OAuth
    Route::get('/auth/google/redirect', [GoogleController::class, 'redirect'])->name('google.redirect');
Route::get('/auth/google/callback', [GoogleController::class, 'callback']);
});

require __DIR__.'/auth.php';