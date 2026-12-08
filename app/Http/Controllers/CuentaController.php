<?php
namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Redirect;

class CuentaController extends Controller
{
    public function desactivar(Request $request)
    {
        $request->user()->update(['desactivado' => true]);
        Auth::logout();
        $request->session()->invalidate();
        $request->session()->regenerateToken();
        return Redirect::to('/')->with('success', 'Tu cuenta ha sido desactivada temporalmente.');
    }

    public function eliminar(Request $request)
    {
        $request->validate(['password' => ['required', 'current_password']]);
        $user = $request->user();
        Auth::logout();
        $user->delete();
        $request->session()->invalidate();
        $request->session()->regenerateToken();
        return Redirect::to('/')->with('success', 'Tu cuenta ha sido eliminada permanentemente.');
    }
}