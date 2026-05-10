<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Pedido extends Model
{
    use HasFactory;

    protected $fillable = [
        'user_id',
        'videojuego_id',
        'total',
        'nombres',
        'email',
        'direccion',
        'ciudad',
        'pais',
        'codigo_postal',
        'titular_tarjeta',
        'numero_tarjeta_mask',
        'estado',
    ];

    public function user()
    {
        return $this->belongsTo(User::class);
    }

    public function videojuego()
    {
        return $this->belongsTo(Videojuego::class);
    }
}
