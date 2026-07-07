<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

class PerfilController extends Controller
{
    /**
     * Muestra la vista del perfil con el estado del 2FA.
     */
    public function index(Request $request)
    {
        return view('perfil', [
            'user' => $request->user()
        ]);
    }

    /**
     * Activa las características de 2FA (Genera clave secreta y códigos de recuperación).
     */
    public function enable(Request $request)
    {
        // Activa internamente la autenticación de dos factores provista por Fortify
        app(\Laravel\Fortify\Actions\EnableTwoFactorAuthentication::class)($request->user());

        return redirect('/perfil')->with('status', '2FA activado de forma segura. Escanea el código QR.');
    }

    /**
     * Desactiva por completo el 2FA.
     */
    public function disable(Request $request)
    {
        app(\Laravel\Fortify\Actions\DisableTwoFactorAuthentication::class)($request->user());

        return redirect('/perfil')->with('status', '2FA Desactivado correctamente.');
    }

    /**
     * Renderiza la vista con el código QR SVG dinámico y la clave secreta descifrada.
     */
    public function qr(Request $request)
    {
        // Verificación de seguridad básica para evitar accesos directos vacíos
        if (is_null($request->user()->two_factor_secret)) {
            return redirect('/perfil')->with('error', 'Primero debes activar el 2FA.');
        }

        return view('auth.two-factor-qr', [
            'qrCode' => $request->user()->twoFactorQrCodeSvg(),
            'secretKey' => decrypt($request->user()->two_factor_secret),
        ]);
    }
}