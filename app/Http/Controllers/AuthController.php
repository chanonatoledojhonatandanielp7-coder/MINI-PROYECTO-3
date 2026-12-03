<?php
namespace App\Http\Controllers;

use App\Http\Requests\LoginRequest;
use Illuminate\Http\RedirectResponse;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Log;
use Illuminate\View\View;

class AuthController extends Controller
{
    // Mostrar formulario de inicio de sesión.
    public function showLogin(): View
    {
        return view('auth.login');
    }

    // Iniciar sesión directamente con correo y contraseña.
    public function login(LoginRequest $request): RedirectResponse
    {
        $credentials = $request->only('email', 'password');

        if (!Auth::attempt($credentials)) {

            Log::warning('Inicio de sesión fallido', [
                'email' => $request->email,
                'ip' => $request->ip(),
            ]);

            return back()
                ->withErrors([
                    'email' => 'El correo o la contraseña son incorrectos.',
                ])
                ->onlyInput('email');
        }

        // Renovar la sesión por seguridad.
        $request->session()->regenerate();

        $user = $request->user();

        Log::info('Inicio de sesión correcto', [
            'user_id' => $user->id,
            'role' => $user->role,
            'ip' => $request->ip(),
        ]);

        return redirect()->route('dashboard');
    }

    // Cerrar sesión.
    public function logout(): RedirectResponse
    {
        Auth::logout();

        request()->session()->invalidate();
        request()->session()->regenerateToken();

        return redirect()->route('login');
    }
}
