<?php
namespace App\Http\Controllers;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Inertia\Inertia;

class CalificacionController extends Controller
{
    public function index() {
        return Inertia::render('Calificacion');
    }
    public function store(Request $request) {
        $request->validate(['estrellas' => 'required|integer|min:1|max:5', 'observacion' => 'nullable|string']);
        Auth::user()->calificaciones()->create($request->all());
        return redirect()->back()->with('success', '¡Gracias por calificarnos!');
    }
}