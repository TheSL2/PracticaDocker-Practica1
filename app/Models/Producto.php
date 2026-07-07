<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Producto extends Model
{
    protected $fillable = ['nombre', 'descripcion', 'precio', 'stock'];

    protected $hidden = ['deleted_at'];

    protected $casts = [
        'precio' => 'decimal:2',
        'active' => 'boolean',
    ];
}