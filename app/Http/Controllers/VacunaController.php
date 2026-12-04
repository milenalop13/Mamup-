<?php
namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use App\Models\Vacuna;
use App\Models\Embarazo;
use Inertia\Inertia;

class VacunaController extends Controller
{
    public function index()
    {
        $user = Auth::user();
        $embarazo = $user->embarazo;
        // Si no hay embarazo, mostramos las de la madre por defecto
        $tipo = $embarazo && $embarazo->fecha_probable_parto < now() ? 'bebe' : 'madre'; 

        $vacunas = Vacuna::where('dirigido_a', $tipo)->get();
        $aplicadas = $user->vacunas()->pluck('vacuna_id')->toArray();

        return Inertia::render('Vacunas', [
            'vacunas' => $vacunas,
            'aplicadas' => $aplicadas,
            'tipo' => $tipo
        ]);
    }

    public function toggle(Request $request, Vacuna $vacuna)
    {
        $user = Auth::user();
        // Si ya la tiene, se la quitamos. Si no, se la agregamos.
        if ($user->vacunas()->where('vacuna_id', $vacuna->id)->exists()) {
            $user->vacunas()->detach($vacuna->id);
        } else {
            $user->vacunas()->attach($vacuna->id, ['fecha_aplicacion' => now()]);
        }

        return redirect()->back();
    }
}