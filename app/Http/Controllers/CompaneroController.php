<?php
namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use App\Models\Embarazo;
use Inertia\Inertia;

class CompaneroController extends Controller
{
    public function index()
    {
        $embarazo = Auth::user()->embarazo;
        return Inertia::render('Companero', ['codigo' => $embarazo?->codigo_companero]);
    }

    public function vincular(Request $request)
    {
        $request->validate(['codigo' => 'required|string']);
        
        $embarazo = Embarazo::where('codigo_companero', strtoupper($request->codigo))->first();

        if ($embarazo) {
            // Aquí podrías guardar la relación en una tabla pivote o simplemente actualizar un campo
            return redirect()->back()->with('success', '¡Te has vinculado exitosamente al embarazo!');
        }

        return redirect()->back()->withErrors(['codigo' => 'Código no válido. Verifica e intenta de nuevo.']);
    }
}