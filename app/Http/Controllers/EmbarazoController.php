<?php
namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use App\Models\Embarazo;
use Inertia\Inertia;
use Carbon\Carbon;

class EmbarazoController extends Controller
{
    public function index()
    {
        $user = Auth::user();
        $embarazo = $user->embarazo;

        $semanaActual = 0;
        if ($embarazo) {
            $fechaMenstruacion = Carbon::parse($embarazo->fecha_ultima_menstruacion);
            // Calculamos las semanas de diferencia
            $semanaActual = $fechaMenstruacion->diffInWeeks(Carbon::now());
        }

        return Inertia::render('PerfilEmbarazo', [
            'embarazo' => $embarazo,
            'semanaActual' => $semanaActual
        ]);
    }

    public function store(Request $request)
    {
        $request->validate([
            'nombre_bebe' => 'nullable|string|max:255',
            'fecha_ultima_menstruacion' => 'required|date',
            'fecha_probable_parto' => 'required|date',
            'genero_bebe' => 'required|in:niña,niño,sorpresa',
        ]);

        $user = Auth::user();
        
        // Generar código de compañero aleatorio (Ej: ABC123)
        $codigoCompanero = strtoupper(substr(md5(uniqid()), 0, 6));

        $user->embarazo()->updateOrCreate(
            ['user_id' => $user->id],
            [
                'nombre_bebe' => $request->nombre_bebe,
                'fecha_ultima_menstruacion' => $request->fecha_ultima_menstruacion,
                'fecha_probable_parto' => $request->fecha_probable_parto,
                'genero_bebe' => $request->genero_bebe,
                'codigo_companero' => $user->embarazo->codigo_companero ?? $codigoCompanero,
            ]
        );

        return redirect()->back()->with('success', 'Datos del embarazo guardados correctamente.');
    }
}