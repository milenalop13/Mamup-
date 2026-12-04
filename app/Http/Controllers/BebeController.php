<?php
namespace App\Http\Controllers;
use Illuminate\Support\Facades\Auth;
use Inertia\Inertia;
use Carbon\Carbon;

class BebeController extends Controller
{
    public function index()
    {
        $user = Auth::user();
        $embarazo = $user->embarazo;
        $semana = 0;
        
        if ($embarazo) {
            $semana = Carbon::parse($embarazo->fecha_ultima_menstruacion)->diffInWeeks(now());
        }

        // Datos curiosos por trimestre
        $datos = [
            'tamano' => $semana < 12 ? 'Una semilla 🌱' : ($semana < 28 ? 'Un aguacate 🥑' : 'Una piña 🍍'),
            'peso' => $semana < 12 ? '5 gramos' : ($semana < 28 ? '500 gramos' : '2.5 kg'),
            'dato_curioso' => $semana < 12 
                ? '¡El corazón de tu bebé ya está latiendo!' 
                : ($semana < 28 
                    ? '¡Ya puede escuchar tu voz y reconocerla!' 
                    : '¡Está ganando peso rápidamente para el gran día!')
        ];

        return Inertia::render('DesarrolloBebe', [
            'semana' => $semana,
            'datos' => $datos,
            'nombreBebe' => $embarazo->nombre_bebe ?? 'Tu bebé'
        ]);
    }
}