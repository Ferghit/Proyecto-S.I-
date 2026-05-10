<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Pedido extends Model
{
    use HasFactory;

    protected $fillable = [
        'user_id',
        'numero_orden',
        'subtotal',
        'igv',
        'metodo_pago',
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

    public function items()
    {
        return $this->hasMany(PedidoItem::class);
    }

    public function generarNumeroOrden(): string
    {
        $year = ($this->created_at ?? now())->format('Y');
        return 'ORD-' . $year . '-' . str_pad((string) $this->id, 5, '0', STR_PAD_LEFT);
    }

    public function scopePorEstado($query, string $estado)
    {
        return $query->where('estado', $estado);
    }
}
