<?php
namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use App\Models\Historia;
use Inertia\Inertia;

class HistoriaController extends Controller
{
    public function index() {
        $historias = Historia::with('user')->latest()->get();
        return Inertia::render('Historias', ['historias' => $historias]);
    }

    public function store(Request $request) {
        $request->validate(['titulo' => 'required|string|max:255', 'contenido' => 'required|string']);
        Auth::user()->historias()->create($request->all() + ['semana' => 0]);
        return redirect()->back()->with('success', '¡Historia publicada!');
    }

    public function update(Request $request, Historia $historia) {
        if ($historia->user_id !== Auth::id()) { abort(403); }
        $request->validate(['titulo' => 'required|string|max:255', 'contenido' => 'required|string']);
        $historia->update($request->all());
        return redirect()->back()->with('success', 'Historia actualizada.');
    }

    public function destroy(Historia $historia) {
        if ($historia->user_id !== Auth::id()) { abort(403); }
        $historia->delete();
        return redirect()->back()->with('success', 'Historia eliminada.');
    }

    public function darLike(Historia $historia) {
        $historia->increment('me_gusta');
        return redirect()->back();
    }
}