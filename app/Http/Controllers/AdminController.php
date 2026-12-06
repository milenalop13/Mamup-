<?php
namespace App\Http\Controllers;
use Inertia\Inertia;
use App\Models\Consejo;
use App\Models\Vacuna;

class AdminController extends Controller
{
    public function index()
    {
        return Inertia::render('Admin/Dashboard', [
            'totalConsejos' => Consejo::count(),
            'totalVacunas' => Vacuna::count(),
        ]);
    }
}