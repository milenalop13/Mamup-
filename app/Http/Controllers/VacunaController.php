<?php
namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use App\Models\Vacuna;
use Inertia\Inertia;

class VacunaController extends Controller
{
    public function index()
    {
        $user = Auth::user();
        $embarazo = $user->embarazo;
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
        if ($user->vacunas()->where('vacuna_id', $vacuna->id)->exists()) {
            $user->vacunas()->detach($vacuna->id);
        } else {
            $user->vacunas()->attach($vacuna->id, ['fecha_aplicacion' => now()]);
        }
        return redirect()->back();
    }

    public function store(Request $request)
    {
        $request->validate([
            'nombre' => 'required|string|max:255',
            'edad_recomendada' => 'required|string',
            'descripcion' => 'nullable|string',
        ]);

        Vacuna::create([
            'nombre' => $request->nombre,
            'dirigido_a' => $request->tipo ?? 'madre',
            'edad_recomendada' => $request->edad_recomendada,
            'descripcion' => $request->descripcion,
        ]);

        return redirect()->back()->with('success', 'Vacuna agregada.');
    }

    public function update(Request $request, Vacuna $vacuna)
    {
        $request->validate([
            'nombre' => 'required|string|max:255',
            'edad_recomendada' => 'required|string',
            'descripcion' => 'nullable|string',
        ]);
        $vacuna->update($request->all());
        return redirect()->back()->with('success', 'Vacuna actualizada.');
    }

    public function destroy(Vacuna $vacuna)
    {
        $vacuna->delete();
        return redirect()->back()->with('success', 'Vacuna eliminada.');
    }
}