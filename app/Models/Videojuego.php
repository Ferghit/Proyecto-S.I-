<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Videojuego extends Model
{
    use HasFactory;

    protected $fillable = [
        'nombre',
        'descripcion',
        'precio',
        'stock',
        'imagen',
        'genero',
        'plataforma_id',
        'categoria_id',
        'destacado',
        'activo',
    ];

    protected $casts = [
        'destacado' => 'boolean',
        'activo'    => 'boolean',
        'precio'    => 'decimal:2',
        'stock'     => 'integer',
    ];

    public function categoria()
    {
        return $this->belongsTo(Categoria::class);
    }

    public function plataforma()
    {
        return $this->belongsTo(Plataforma::class);
    }

    // Scope para juegos activos
    public function scopeActivos($query)
    {
        return $query->where('activo', true);
    }

    // Scope para juegos destacados (carrusel)
    public function scopeDestacados($query)
    {
        return $query->where('destacado', true);
    }

    // Devuelve la URL de la imagen
    public function getImagenUrlAttribute(): string
    {
        if ($this->imagen && file_exists(public_path('imagenes/' . $this->imagen))) {
            return asset('imagenes/' . $this->imagen);
        }
        return asset('imagenes/card_img.png');
    }

    public function pedidoItems()
    {
        return $this->hasMany(PedidoItem::class);
    }
}
