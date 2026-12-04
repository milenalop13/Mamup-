<?php
namespace App\Http\Controllers;
use App\Models\Consejo;
use Inertia\Inertia;

class ConsejoController extends Controller
{
    public function index()
    {
        $consejos = Consejo::all();
        $categorias = $consejos->pluck('categoria')->unique()->values();
        return Inertia::render('Consejos', ['consejos' => $consejos, 'categorias' => $categorias]);
    }
}