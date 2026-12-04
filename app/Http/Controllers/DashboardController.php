<?php
namespace App\Http\Controllers;

use Illuminate\Support\Facades\Auth;
use Inertia\Inertia;
use Carbon\Carbon;

class DashboardController extends Controller
{
    public function index()
    {
        // Obtenemos el usuario logueado
        $user = Auth::user();
        $embarazo = $user->embarazo;
        $semanaActual = 0;
        $nombreBebe = 'Bebé';

        if ($embarazo) {
            $fechaMenstruacion = Carbon::parse($embarazo->fecha_ultima_menstruacion);
            $semanaActual = $fechaMenstruacion->diffInWeeks(Carbon::now());
            $nombreBebe = $embarazo->nombre_bebe ?? 'Bebé';
        }

        return Inertia::render('Dashboard', [
            'semanaActual' => $semanaActual,
            'nombreBebe' => $nombreBebe
        ]);

        // Lógica del Bebé Guía
        $mensajeGuia = "¡Hola mamá! ¿Cómo te sientes hoy? 😊";
        
        $citaPendiente = $user->citasMedicas()->where('fecha_cita', '>=', now())->first();
        if ($citaPendiente) {
            $mensajeGuia = "Recuerda que tienes una cita: " . $citaPendiente->titulo . " 🏥";
        } elseif ($user->notas()->count() == 0) {
            $mensajeGuia = "¿Por qué no escribes tu primera nota en el diario? 📖";
        } elseif ($semanaActual >= 28) {
            $mensajeGuia = "¡Ya estás en el tercer trimestre! Descansa de lado izquierdo 😴";
        }

        return Inertia::render('Dashboard', [
            'semanaActual' => $semanaActual,
            'nombreBebe' => $nombreBebe,
            'mensajeGuia' => $mensajeGuia
        ]);

                // Cálculo del tamaño del bebé
        $tamanos = [
            8 => 'Frambuesa', 12 => 'Lima', 16 => 'Aguacate', 20 => 'Plátano', 
            24 => 'Mazorca', 28 => 'Berenjena', 32 => 'Piña', 36 => 'Melón', 40 => 'Sandía'
        ];
        $tamanoBebe = 'Semilla';
        foreach ($tamanos as $semana => $tamano) {
            if ($semanaActual >= $semana) $tamanoBebe = $tamano;
        }
    }
}