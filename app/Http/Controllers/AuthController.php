<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\RateLimiter;
use App\Models\User;
use App\Notifications\IntentosLoginSospechosos;

class AuthController extends Controller
{
    public function login(Request $request)
    {
        $key = 'login.' . $request->ip() . '.' . $request->email;

        if (RateLimiter::tooManyAttempts($key, 5)) {
            $seconds = RateLimiter::availableIn($key);
            return response()->json([
                'error' => "Acceso bloqueado. Intenta en $seconds segundos."
            ], 429);
        }
    
        if (!Auth::attempt($request->only('email', 'password'))) {
            RateLimiter::hit($key, 300);

            if (RateLimiter::attempts($key) >= 3) {
                $user = User::where('email', $request->email)->first();
                if ($user) {
                    $user->notify(new IntentosLoginSospechosos($request->ip()));
                }
            }

            return response()->json(['error' => 'Credenciales incorrectas'], 401);
        }

        RateLimiter::clear($key);
        return response()->json([
            'token' => $request->user()->createToken('api')->plainTextToken
        ]);
    }
}