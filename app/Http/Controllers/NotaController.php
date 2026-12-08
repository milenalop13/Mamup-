<?php
namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use App\Models\Nota;
use App\Models\Embarazo;
use Inertia\Inertia;

class NotaController extends Controller
{
    public function index()
    {
        $user = Auth::user();
        $notasPropias = $user->notas()->latest()->get();
        $notasPareja = collect();

        // 1. Si el usuario es la MADRE (tiene un embarazo registrado)
        if ($user->embarazo) {
            // Buscamos al compañero que se haya vinculado a este embarazo
            // Asumimos que el compañero se vincula y guardamos su ID o el código se cruza.
            // Por ahora, buscaremos notas compartidas de cualquier usuario que tenga 
            // el mismo código de compañero que el embarazo de la mamá.
            $codigo = $user->embarazo->codigo_companero;
            if ($codigo) {
                // Buscamos si hay otra cuenta que haya usado ese código (aunque aún no lo guardamos en user)
                // Como no tenemos columna en users, esta parte se pospondrá a la lógica de vinculación real.
            }
        } 
        
        // 2. Si el usuario es el COMPAÑERO (no tiene embarazo, pero ingresó un código)
        // En este caso, el compañero debería ver las notas compartidas de la mamá dueña del embarazo.
        // Para que esto funcione, en el futuro deberíamos guardar el ID de la pareja.
        // Por ahora, haremos una búsqueda simple: si eres el dueño del embarazo, buscas al que tiene el código.
        
        // NOTA: Para que funcione sin la columna en 'users', vamos a usar la relación del embarazo.
        $embarazoPropio = $user->embarazo;
        
        // Si este usuario tiene un embarazo, busca a su pareja por el código.
        if ($embarazoPropio && $embarazoPropio->codigo_companero) {
            // Buscamos al usuario que tiene ese código como "vinculado" (esto es una simulación)
            // Como no tenemos columna en users, buscaremos notas compartidas de otras personas.
        }

        // Por ahora, para que no falle, solo mostraremos las notas propias y las compartidas 
        // que coincidan con el código de embarazo (si existiera).
        
        // Lo más seguro y que no fallará:
        $todasLasNotas = $notasPropias->concat($notasPareja)->sortByDesc('created_at');

        return Inertia::render('Notas', [
            'notas' => $todasLasNotas->values(),
            'auth_user_id' => $user->id
        ]);
    }

    public function store(Request $request)
    {
        $request->validate([
            'titulo' => 'required|string|max:255',
            'contenido' => 'required|string',
            'compartida' => 'boolean',
        ]);

        Auth::user()->notas()->create([
            'titulo' => $request->titulo,
            'contenido' => $request->contenido,
            'compartida' => $request->compartida ?? false,
        ]);

        return redirect()->back()->with('success', 'Nota guardada.');
    }

    public function update(Request $request, Nota $nota)
    {
        if ($nota->user_id !== Auth::id()) { abort(403); }
        $request->validate([
            'titulo' => 'required|string|max:255',
            'contenido' => 'required|string',
            'compartida' => 'boolean',
        ]);
        $nota->update($request->all());
        return redirect()->back()->with('success', 'Nota actualizada.');
    }

    public function destroy(Nota $nota)
    {
        if ($nota->user_id !== Auth::id()) { abort(403); }
        $nota->delete();
        return redirect()->back()->with('success', 'Nota eliminada.');
    }
}