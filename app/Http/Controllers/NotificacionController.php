<?php
namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use App\Models\Notificacion;
use Inertia\Inertia;

class NotificacionController extends Controller
{
    public function index()
    {
        // Usamos la relación 'notificaciones' que creamos en el modelo User
        $notificaciones = Auth::user()->notificaciones()->latest()->get();
        return Inertia::render('Notificaciones', ['notificaciones' => $notificaciones]);
    }

    public function marcarLeida(Notificacion $notificacion)
    {
        if ($notificacion->user_id !== Auth::id()) { abort(403); }
        $notificacion->update(['leida' => true]);
        return redirect()->back();
    }

    public function destroy(Notificacion $notificacion)
    {
        if ($notificacion->user_id !== Auth::id()) { abort(403); }
        $notificacion->delete();
        return redirect()->back();
    }
}