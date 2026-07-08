<?php

namespace App\Providers;

use Illuminate\Support\ServiceProvider;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Log;
use Illuminate\Cache\RateLimiting\Limit;
use Illuminate\Support\Facades\RateLimiter;


class AppServiceProvider extends ServiceProvider
{
    public function register(): void
    {
    }

    public function boot(): void
    {
        if (config('app.debug')) {
            DB::listen(function ($query) {
                Log::channel('daily')->info('SQL Query', [
                    'sql'      => $query->sql,
                    'bindings' => $query->bindings,
                    'time'     => $query->time . 'ms',
                ]);
            });
        }

        RateLimiter::for('login', function ($request) {
        return Limit::perMinute(5)->by($request->input('email'))
            ->response(function () {
                return response()->json([
                    'mensaje' => 'Demasiados intentos. Espera 1 minuto.'
                ], 429);
            });
        });

        RateLimiter::for('api', function ($request) {
            return $request->user()
                ? Limit::perMinute(60)->by($request->user()->id)
                : Limit::perMinute(10)->by($request->ip());
        });

        RateLimiter::for('sensible', function ($request) {
            return Limit::perHour(3)->by($request->ip());
        });
    }
}