<?php
namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use App\Models\Historia;
use Inertia\Inertia;

class HistoriaController extends Controller
{
    public function index()
    {
        // Traemos todas las historias con el nombre del usuario que la creó
        $historias = Historia::with('user')->latest()->get();
        $user = Auth::user();
        $semana = 0;
        if ($user->embarazo) {
            $semana = \Carbon\Carbon::parse($user->embarazo->fecha_ultima_menstruacion)->diffInWeeks(now());
        }

        return Inertia::render('Historias', [
            'historias' => $historias,
            'semanaActual' => $semana
        ]);
    }

    public function store(Request $request)
    {
        $request->validate([
            'titulo' => 'required|string|max:255',
            'contenido' => 'required|string',
        ]);

        Auth::user()->historias()->create([
            'titulo' => $request->titulo,
            'contenido' => $request->contenido,
            'semana' => $request->semana ?? 0,
        ]);

        return redirect()->back()->with('success', '¡Historia publicada!');
    }
}