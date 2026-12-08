<?php
namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Inertia\Inertia;

class AjustesController extends Controller
{
    public function index()
    {
        return Inertia::render('Ajustes', ['user' => Auth::user()]);
    }

    public function actualizarAvatar(Request $request)
    {
        $request->validate(['avatar' => 'required|string']);
        Auth::user()->update(['avatar' => $request->avatar]);
        return redirect()->back()->with('success', 'Avatar actualizado');
    }

    // --- ESTOS SON LOS DOS MÉTODOS QUE FALTABAN ---

    public function temas()
    {
        return Inertia::render('Ajustes/Temas', [
            'user' => Auth::user()
        ]);
    }

        public function guardarTema(Request $request)
    {
        // Aceptamos tanto 'tema_color' como 'color' por si acaso
        $color = $request->tema_color ?? $request->color;

        if ($color) {
            Auth::user()->update(['tema_color' => $color]);
        }

        return redirect()->back()->with('success', '¡Tema actualizado!');
    }
}