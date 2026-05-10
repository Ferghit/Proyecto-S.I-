<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Plataforma extends Model
{
    use HasFactory;

    protected $table = 'plataformas';

    protected $fillable = [
        'nombre',
        'slug',
        'abreviatura',
        'logo',
        'activo',
    ];

    protected $casts = [
        'activo' => 'boolean',
    ];

    public function videojuegos()
    {
        return $this->hasMany(Videojuego::class);
    }
}
