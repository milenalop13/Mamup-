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
        $user = Auth::user();
        $notificaciones = $user->notificaciones()->latest()->get();
        
        return Inertia::render('Notificaciones', [
            'notificaciones' => $notificaciones,
            // Forzamos a que sea un booleano real (true o false)
            'notificaciones_activas' => (bool) $user->notificaciones_activas 
        ]);
    }

    public function toggleNotificaciones(Request $request)
    {
        $user = Auth::user();
        // Invertimos el valor actual (si es true, lo pasa a false, y viceversa)
        $user->notificaciones_activas = !$user->notificaciones_activas;
        $user->save();
        
        return redirect()->back();
    }

    public function marcarTodasLeidas()
    {
        Auth::user()->notificaciones()->update(['leida' => true]);
        return redirect()->back();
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