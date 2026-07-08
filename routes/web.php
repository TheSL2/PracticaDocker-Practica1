<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\ComentarioController;
use App\Http\Controllers\PerfilController;
use App\Http\Controllers\AuthController;


Route::get('/comentarios', [ComentarioController::class, 'index']);
Route::post('/comentarios', [ComentarioController::class, 'store']);
Route::get('/', function () {
    return view('welcome');
});

Route::get('/comentarios/inseguro', function() {
    $comentarioInseguro = "Hola, te hackee <script>alert('XSS Almacenado');</script>";
    return "Diciendo el comentario sin protección: {!! $comentarioInseguro !!}";
});

Route::middleware(['auth'])->group(function () {
    Route::get('/perfil', [PerfilController::class, 'index'])->name('perfil');
    Route::post('/perfil/2fa/enable', [PerfilController::class, 'enable'])->name('2fa.enable');
    Route::post('/perfil/2fa/disable', [PerfilController::class, 'disable'])->name('2fa.disable');
    Route::get('/perfil/2fa/qr', [PerfilController::class, 'qr'])->name('2fa.qr');
});

Route::middleware('throttle:login')->group(function () {
    Route::post('/login', [AuthController::class, 'login']);
});