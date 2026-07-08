<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\RateLimiter;
use App\Models\User;
use App\Notifications\IntentosLoginSospechosos;
use App\Services\AuditoriaService;

class AuthController extends Controller
{
    public function login(Request $request)
    {
        $key = 'login.' . $request->ip() . '.' . $request->email;

        if (RateLimiter::tooManyAttempts($key, 5)) {
            $seconds = RateLimiter::availableIn($key);

            AuditoriaService::security('LOGIN_BLOQUEADO_REINTENTO', 'error', [
                'email_intento' => $request->email,
                'espera_segundos' => $seconds
            ]);

            return response()->json([
                'error' => "Acceso bloqueado. Intenta en $seconds segundos."
            ], 429);
        }
    
        if (!Auth::attempt($request->only('email', 'password'))) {
            RateLimiter::hit($key, 300);

            AuditoriaService::security('LOGIN_FALLIDO', 'warning', [
                'email_intento' => $request->email
            ]);

            if (RateLimiter::attempts($key) >= 3) {
                $user = User::where('email', $request->email)->first();
                if ($user) {
                    $user->notify(new IntentosLoginSospechosos($request->ip()));
                }
            }

            return response()->json(['error' => 'Credenciales incorrectas'], 401);
        }

    
        AuditoriaService::log('LOGIN_EXITOSO', ['email' => $request->email]);

        RateLimiter::clear($key);

        $user = Auth::user(); 
        return response()->json([
            'message' => 'Login exitoso',
            'token' => $user ? $user->createToken('api')->plainTextToken : null
        ]);
    }
}