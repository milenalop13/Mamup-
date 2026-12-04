<?php
namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use App\Models\Nota;
use Inertia\Inertia;

class NotaController extends Controller
{
    public function index()
    {
        $notas = Auth::user()->notas()->latest()->get();
        return Inertia::render('Notas', ['notas' => $notas]);
    }

    public function store(Request $request)
    {
        $request->validate([
            'titulo' => 'required|string|max:255',
            'contenido' => 'required|string',
        ]);

        Auth::user()->notas()->create($request->all());

        return redirect()->back()->with('success', 'Nota guardada.');
    }

    public function destroy(Nota $nota)
    {
        if ($nota->user_id !== Auth::id()) { abort(403); }
        $nota->delete();
        return redirect()->back()->with('success', 'Nota eliminada.');
    }
}