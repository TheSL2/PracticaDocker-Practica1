<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

class ComentarioController extends Controller
{
    public function index()
    {
        return view('comentarios');
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'titulo'     => 'required|string|max:200|regex:/^[a-zA-Z0-9 .,!?-]+$/',
            'contenido'  => 'required|string|max:5000',
            'email'      => 'required|email:rfc,dns',
        ]);

        $validated['contenido'] = strip_tags($validated['contenido']);

        return back()->with([
            'success' => '¡Comentario procesado y sanitizado con éxito!',
            'titulo_limpio' => $validated['titulo'],
            'contenido_limpio' => $validated['contenido']
        ]);
    }
}