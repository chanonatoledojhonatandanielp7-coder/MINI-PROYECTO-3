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
    public function showLogin(): View
    {
        return view('auth.login');
    }

    public function login(LoginRequest $request): RedirectResponse
    {
        $user = User::where('email', $request->email)->first();

        if (!$user || !Hash::check($request->password, $user->password)) {
            Log::warning(
                $user ? 'Contraseña incorrecta' : 'Usuario no encontrado',
                ['email' => $request->email, 'ip' => $request->ip()]
            );

            return back()
                ->withErrors(['email' => 'El correo o la contraseña son incorrectos.'])
                ->onlyInput('email');
        }

        $code = (string) random_int(100000, 999999);

        $request->session()->regenerate();
        $request->session()->put('pending_user_id', $user->id);

        Log::info('DIAGNOSTICO OTP - Sesion creada', [
    'session_id' => $request->session()->getId(),
    'pending_user_id_exists' => $request->session()->has('pending_user_id'),
]);

        VerificationCode::updateOrCreate(
            ['user_id' => $user->id],
            [
                'code_hash' => Hash::make($code),
                'expires_at' => now()->addMinutes(5),
            ]
        );

        Mail::to($user->email)->send(new OtpMail($code));

        return redirect()->route('otp.form')
            ->with('success', 'Se ha enviado un código de verificación.');
    }

    public function showOtp(): View|RedirectResponse
{
    Log::info('DIAGNOSTICO OTP - Entrada a verify-otp', [
        'session_id' => session()->getId(),
        'pending_user_id_exists' => session()->has('pending_user_id'),
    ]);

    if (!session()->has('pending_user_id')) {
        return redirect()->route('login');
    }

    return view('auth.verify-otp');
}

    public function verifyOtp(VerifyOtpRequest $request): RedirectResponse
    {
        $userId = $request->session()->get('pending_user_id');

        if (!$userId) {
            return redirect()->route('login');
        }

        $user = User::find($userId);
        $verification = $user?->verificationCode;

        if (!$user || !$verification) {
            $request->session()->forget('pending_user_id');

            return redirect()->route('login')
                ->withErrors(['email' => 'Inicia sesión nuevamente para recibir otro código.']);
        }

        if (now()->greaterThanOrEqualTo($verification->expires_at)) {
            $verification->delete();
            $request->session()->forget('pending_user_id');
            Log::warning('Código OTP expirado', ['user_id' => $user->id, 'ip' => $request->ip()]);

            return redirect()->route('login')
                ->withErrors(['email' => 'El código expiró. Inicia sesión nuevamente.']);
        }

        if (!Hash::check($request->code, $verification->code_hash)) {
            Log::warning('Código OTP incorrecto', ['user_id' => $user->id, 'ip' => $request->ip()]);

            return back()->withErrors(['code' => 'El código ingresado es incorrecto.']);
        }

        $verification->delete();
        Auth::login($user);
        $request->session()->regenerate();
        $request->session()->forget('pending_user_id');

        Log::info('Inicio de sesión correcto', [
            'user_id' => $user->id,
            'role' => $user->role,
            'ip' => $request->ip(),
        ]);

        $destination = $user->isAdmin() ? route('dashboard') : route('catalogo.panel');

        return redirect($destination);
    }

    public function logout(): RedirectResponse
    {
        Auth::logout();
        request()->session()->invalidate();
        request()->session()->regenerateToken();

        return redirect()->route('login');
    }
}
