<?php
namespace App\Http\Controllers;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use App\Models\RegistroCuidado;
use Inertia\Inertia;

class CuidadoController extends Controller
{
    public function index()
    {
        $registros = Auth::user()->registrosCuidado()->latest()->get();
        return Inertia::render('Autocuidado', ['registros' => $registros]);
    }

    public function store(Request $request)
    {
         $request->validate([
            'peso' => 'nullable|numeric',
            'estado_animo' => 'required|string',
            'nivel_energia' => 'required|integer|min:1|max:5',
            'sintomas' => 'nullable|array',
            'vasos_agua' => 'required|integer',
            'fecha' => 'required|date',
        ]);

        Auth::user()->registrosCuidado()->create($request->all());

        return redirect()->back()->with('success', 'Registro guardado.');
    }
}