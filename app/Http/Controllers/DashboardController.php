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
    }
}