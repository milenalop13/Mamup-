<?php
namespace App\Http\Controllers;
use Inertia\Inertia;
use App\Models\ConsejoPosparto;

class PospartoController extends Controller
{
    public function index()
    {
        // Traemos los consejos agrupados por categoría
        $consejos = ConsejoPosparto::all()->groupBy('categoria');
        return Inertia::render('Posparto', ['consejos' => $consejos]);
    }
}