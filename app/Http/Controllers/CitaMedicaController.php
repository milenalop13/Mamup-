<?php
namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use App\Models\CitaMedica;
use Inertia\Inertia;

class CitaMedicaController extends Controller
{
    public function index()
    {
        $citas = Auth::user()->citasMedicas()->orderBy('fecha_cita', 'asc')->get();
        return Inertia::render('Calendario', ['citas' => $citas]);
    }

    public function store(Request $request)
    {
        $request->validate([
            'titulo' => 'required|string|max:255',
            'fecha_cita' => 'required|date',
            'nombre_doctor' => 'nullable|string|max:255',
            'notas' => 'nullable|string',
        ]);

        Auth::user()->citasMedicas()->create($request->all());

        return redirect()->back()->with('success', 'Cita médica agendada.');
    }

    public function destroy(CitaMedica $cita)
    {
        if ($cita->user_id !== Auth::id()) { abort(403); }
        $cita->delete();
        return redirect()->back()->with('success', 'Cita eliminada.');
    }
}