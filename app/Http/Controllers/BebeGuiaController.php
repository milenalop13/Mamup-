<?php
namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Inertia\Inertia;
use Carbon\Carbon;

class BebeGuiaController extends Controller
{
    public function responder(Request $request)
    {
        $mensajeUsuario = strtolower($request->mensaje);
        $user = Auth::user();
        $embarazo = $user->embarazo;
        $semana = $embarazo ? Carbon::parse($embarazo->fecha_ultima_menstruacion)->diffInWeeks(now()) : 0;
        
        $respuesta = "¡Hola mamá! No entendí muy bien eso, pero recuerda que estoy aquí para acompañarte. 🥰";

        if (str_contains($mensajeUsuario, 'hola')) {
            $respuesta = "¡Hola, " . $user->name . "! ¿Cómo te sientes hoy? 😊";
        } elseif (str_contains($mensajeUsuario, 'cita') || str_contains($mensajeUsuario, 'doctor')) {
            $cita = $user->citasMedicas()->where('fecha_cita', '>=', now())->first();
            $respuesta = $cita ? "Tienes una cita próximamente: " . $cita->titulo . " 🏥" : "No tienes citas pendientes por ahora. ¡Recuerda agendar tu próximo control! 📅";
        } elseif (str_contains($mensajeUsuario, 'semana') || str_contains($mensajeUsuario, 'tiempo')) {
            $respuesta = "Actualmente tienes " . $semana . " semanas de embarazo. ¡Cada día estás más cerca de conocer a tu bebé! ✨";
        } elseif (str_contains($mensajeUsuario, 'duele') || str_contains($mensajeUsuario, 'dolor')) {
            $respuesta = "Lo siento mucho. Si el dolor es fuerte o persistente, por favor contacta a tu médico de inmediato. 🩺";
        } elseif (str_contains($mensajeUsuario, 'gracias')) {
            $respuesta = "¡De nada, mamá! Siempre estaré aquí para ti. 💕";
        }

        return response()->json(['respuesta' => $respuesta]);
    }
}