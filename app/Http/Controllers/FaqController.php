<?php
namespace App\Http\Controllers;
use App\Models\Faq;
use Inertia\Inertia;

class FaqController extends Controller
{
    public function index()
    {
        $faqs = Faq::all();
        $categorias = $faqs->pluck('categoria')->unique()->values();
        return Inertia::render('Faq', ['faqs' => $faqs, 'categorias' => $categorias]);
    }
}