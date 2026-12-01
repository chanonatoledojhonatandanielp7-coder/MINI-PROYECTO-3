<?php

namespace App\Http\Controllers;

use App\Http\Requests\LoginRequest;
use App\Http\Requests\VerifyOtpRequest;
use App\Mail\OtpMail;
use App\Models\User;
use App\Models\VerificationCode;
use Illuminate\Http\RedirectResponse;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\Mail;
use Illuminate\View\View;

class AuthController extends Controller
{
    // Mostrar formulario de login
    public function showLogin(): View
    {
        return view('auth.login');
    }

    // Comprobar correo y contraseña
    public function login(LoginRequest $request): RedirectResponse
    {
        $user = User::where('email', $request->email)->first();

        // Usuario inexistente
        if (!$user) {
            Log::warning('Login fallido: usuario no encontrado', [
                'email' => $request->email,
                'ip' => $request->ip(),
            ]);

            return back()
                ->withErrors(['email' => 'Credenciales incorrectas.'])
                ->onlyInput('email');
        }

        // Contraseña incorrecta
        if (!Hash::check($request->password, $user->password)) {
            Log::warning('Login fallido: contraseña incorrecta', [
                'user_id' => $user->id,
                'ip' => $request->ip(),
            ]);

            return back()
                ->withErrors(['email' => 'Credenciales incorrectas.'])
                ->onlyInput('email');
        }

        // Generar código numérico de seis dígitos
        $code = (string) random_int(100000, 999999);

        // Regenerar identificador de sesión
        $request->session()->regenerate();

        // Guardar el usuario pendiente de verificar
        $request->session()->put('pending_user_id', $user->id);

        // Crear o actualizar el código OTP
        VerificationCode::updateOrCreate(
            ['user_id' => $user->id],
            [
                'code_hash' => Hash::make($code),
                'expires_at' => now()->addMinutes(5),
            ]
        );

        // Enviar el correo
        Mail::to($user->email)->send(new OtpMail($code));

        return redirect()->route('otp.form')
            ->with('success', 'Se ha enviado un código de verificación.');
    }

    // Mostrar formulario OTP
    public function showOtp(): View|RedirectResponse
    {
        if (!session()->has('pending_user_id')) {
            return redirect()->route('login');
        }

        return view('auth.verify-otp');
    }

    // Comprobar código OTP
    public function verifyOtp(
        VerifyOtpRequest $request
    ): RedirectResponse {

        $userId = $request->session()->get('pending_user_id');

        if (!$userId) {
            return redirect()->route('login');
        }

        $user = User::find($userId);

        if (!$user) {
            $request->session()->forget('pending_user_id');

            return redirect()->route('login');
        }

        $verification = VerificationCode::where(
            'user_id',
            $user->id
        )->first();

        // Código inexistente
        if (!$verification) {
            Log::warning('Login fallido: token inválido', [
                'user_id' => $user->id,
                'ip' => $request->ip(),
            ]);

            return back()->withErrors([
                'code' => 'El código no es válido.',
            ]);
        }

        // Código expirado
        if (now()->greaterThanOrEqualTo($verification->expires_at)) {

            Log::warning('Login fallido: token expirado', [
                'user_id' => $user->id,
                'ip' => $request->ip(),
            ]);

            $verification->delete();

            return redirect()->route('login')
                ->withErrors([
                    'email' => 'El código ha expirado. Inicia sesión nuevamente.',
                ]);
        }

        // Código incorrecto
        if (!Hash::check($request->code, $verification->code_hash)) {

            Log::warning('Login fallido: token incorrecto', [
                'user_id' => $user->id,
                'ip' => $request->ip(),
            ]);

            return back()->withErrors([
                'code' => 'El código ingresado es incorrecto.',
            ]);
        }

        // Código correcto: eliminar OTP
        $verification->delete();

        // Crear sesión autenticada
        Auth::login($user);

        // Renovar identificador de sesión
        $request->session()->regenerate();

        $request->session()->forget('pending_user_id');

        Log::info('Login correcto', [
            'user_id' => $user->id,
            'role' => $user->role,
            'ip' => $request->ip(),
        ]);

        return redirect()->route('dashboard');
    }

    // Cerrar sesión
    public function logout(): RedirectResponse
    {
        Auth::logout();

        request()->session()->invalidate();
        request()->session()->regenerateToken();

        return redirect()->route('login');
    }
}
