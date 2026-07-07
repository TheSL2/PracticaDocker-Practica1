<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\ComentarioController;

Route::get('/comentarios', [ComentarioController::class, 'index']);
Route::post('/comentarios', [ComentarioController::class, 'store']);
Route::get('/', function () {
    return view('welcome');
});

Route::get('/comentarios/inseguro', function() {
    $comentarioInseguro = "Hola, te hackee <script>alert('XSS Almacenado');</script>";
    return "Diciendo el comentario sin protección: {!! $comentarioInseguro !!}";
});