<?php

use App\Http\Controllers\ProfileController;
use App\Http\Controllers\DashboardController;
use App\Http\Controllers\EmbarazoController;
use App\Http\Controllers\PospartoController;
use App\Http\Controllers\CitaMedicaController;
use App\Http\Controllers\NotaController;
use App\Http\Controllers\VacunaController;
use App\Http\Controllers\HistoriaController;
use App\Http\Controllers\NotificacionController;
use App\Http\Controllers\CompaneroController;
use App\Http\Controllers\CuidadoController;
use App\Http\Controllers\ConsejoController;
use App\Http\Controllers\BebeGuiaController;
use App\Http\Controllers\BebeController;
use App\Http\Controllers\GoogleController;
use App\Http\Controllers\AdminController;
use App\Http\Controllers\AjustesController;
use App\Http\Controllers\CuentaController;
use App\Http\Controllers\FaqController;
use App\Http\Controllers\CalificacionController;

use Illuminate\Foundation\Application;
use Illuminate\Support\Facades\Route;
use Illuminate\Support\Facades\Auth;
use Inertia\Inertia;

// Redirigir la raíz al dashboard
Route::get('/', function () {
    return redirect()->route('dashboard');
});

// Todas las rutas protegidas por autenticación
Route::middleware(['auth', 'verified'])->group(function () {
    
    // 1. Dashboard principal
    Route::get('/dashboard', [DashboardController::class, 'index'])->name('dashboard');
    
    // 2. Rutas del Embarazo (Perfil)
    Route::get('/perfil-embarazo', [EmbarazoController::class, 'index'])->name('perfil-embarazo');
    Route::post('/perfil-embarazo', [EmbarazoController::class, 'store'])->name('perfil-embarazo.store');

    // 3. Rutas de Citas Médicas (Calendario)
    Route::get('/calendario', [CitaMedicaController::class, 'index'])->name('calendario');
    Route::post('/calendario', [CitaMedicaController::class, 'store'])->name('calendario.store');
    Route::put('/calendario/{cita}', [CitaMedicaController::class, 'update'])->name('calendario.update');
    Route::delete('/calendario/{cita}', [CitaMedicaController::class, 'destroy'])->name('calendario.destroy');

        // 4. Rutas de Notas (Diario)
    Route::get('/notas', [NotaController::class, 'index'])->name('notas');
    Route::post('/notas', [NotaController::class, 'store'])->name('notas.store');
    Route::put('/notas/{nota}', [NotaController::class, 'update'])->name('notas.update'); // <-- AGREGADO
    Route::delete('/notas/{nota}', [NotaController::class, 'destroy'])->name('notas.destroy');

    // 5. Rutas de Vacunas
    Route::get('/vacunas', [VacunaController::class, 'index'])->name('vacunas');
    Route::post('/vacunas', [VacunaController::class, 'store'])->name('vacunas.store');
    Route::post('/vacunas/{vacuna}/toggle', [VacunaController::class, 'toggle'])->name('vacunas.toggle');
    Route::put('/vacunas/{vacuna}', [VacunaController::class, 'update'])->name('vacunas.update');
    Route::delete('/vacunas/{vacuna}', [VacunaController::class, 'destroy'])->name('vacunas.destroy');

    // 6. Rutas de Historias (Comunidad)
    Route::get('/historias', [HistoriaController::class, 'index'])->name('historias');
    Route::post('/historias', [HistoriaController::class, 'store'])->name('historias.store');
    Route::put('/historias/{historia}', [HistoriaController::class, 'update'])->name('historias.update');
    Route::delete('/historias/{historia}', [HistoriaController::class, 'destroy'])->name('historias.destroy');
    Route::post('/historias/{historia}/like', [HistoriaController::class, 'darLike'])->name('historias.like');

    // 7. Notificaciones
    Route::get('/notificaciones', [NotificacionController::class, 'index'])->name('notificaciones');
    Route::post('/notificaciones/toggle', [NotificacionController::class, 'toggleNotificaciones'])->name('notificaciones.toggle');
    Route::post('/notificaciones/leer-todas', [NotificacionController::class, 'marcarTodasLeidas'])->name('notificaciones.leer-todas');
    Route::patch('/notificaciones/{notificacion}/leer', [NotificacionController::class, 'marcarLeida'])->name('notificaciones.leer');
    Route::delete('/notificaciones/{notificacion}', [NotificacionController::class, 'destroy'])->name('notificaciones.destroy');

    // 8. Compañero
    Route::get('/companero', [CompaneroController::class, 'index'])->name('companero');
    Route::post('/companero', [CompaneroController::class, 'vincular'])->name('companero.vincular');

    // 9. Autocuidado
    Route::get('/autocuidado', [CuidadoController::class, 'index'])->name('autocuidado');
    Route::post('/autocuidado', [CuidadoController::class, 'store'])->name('autocuidado.store');

    // 10. Consejos
    Route::get('/consejos', [ConsejoController::class, 'index'])->name('consejos');

    // 11. BebeGuia
    Route::post('/bebe-guia', [BebeGuiaController::class, 'responder'])->name('bebe-guia');

    // 12. Desarrollo del Bebé
    Route::get('/bebe', [BebeController::class, 'index'])->name('bebe');

    // 13. FAQ
    Route::get('/faq', [FaqController::class, 'index'])->name('faq');

    // 14. Califícanos
    Route::get('/calificanos', [CalificacionController::class, 'index'])->name('calificanos');
    Route::post('/calificanos', [CalificacionController::class, 'store'])->name('calificanos.store');

    // 15. Posparto
    Route::get('/posparto', [PospartoController::class, 'index'])->name('posparto');

    // 16. Ajustes, Temas y Cuenta
    Route::get('/ajustes', [AjustesController::class, 'index'])->name('ajustes');
    Route::post('/ajustes/avatar', [AjustesController::class, 'actualizarAvatar'])->name('ajustes.avatar');
    Route::get('/ajustes/temas', [AjustesController::class, 'temas'])->name('ajustes.temas');
    Route::post('/ajustes/temas', [AjustesController::class, 'guardarTema'])->name('ajustes.temas.guardar');
    Route::post('/cuenta/desactivar', [CuentaController::class, 'desactivar'])->name('cuenta.desactivar');
    Route::delete('/cuenta/eliminar', [CuentaController::class, 'eliminar'])->name('cuenta.eliminar');

    // 17. Idiomas
    Route::get('/idiomas', function () { return Inertia::render('Idiomas'); })->name('idiomas');
    Route::get('/idioma/{locale}', function ($locale) {
        if (in_array($locale, ['es', 'en', 'fr', 'pt', 'it'])) {
            session(['locale' => $locale]);
            app()->setLocale($locale);
        }
        return redirect()->back();
    })->name('idioma');

    // 18. Rutas de Perfil de Breeze
    Route::get('/profile', [ProfileController::class, 'edit'])->name('profile.edit');
    Route::patch('/profile', [ProfileController::class, 'update'])->name('profile.update');
    Route::delete('/profile', [ProfileController::class, 'destroy'])->name('profile.destroy');

    // 19. Rutas de Administrador
    Route::middleware(['admin'])->group(function () {
    Route::get('/admin', [AdminController::class, 'index'])->name('admin.dashboard');
    });

    // rutas de health check para Kubernetes
    Route::get('/healthz', function () {
    return response('OK', 200);
});
});

    // 20. Rutas de Google OAuth (Fuera del middleware auth porque el usuario aún no está logueado)
    Route::get('/auth/google/redirect', [GoogleController::class, 'redirect'])->name('google.redirect');
    Route::get('/auth/google/callback', [GoogleController::class, 'callback']);

require __DIR__.'/auth.php';