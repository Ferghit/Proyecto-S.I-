@extends('layouts.app')
@section('title', '¡Pago Exitoso! - Nexus Gaming')
@section('content')
<div style="min-height:70vh; display:flex; align-items:center; justify-content:center; background:#d0d0d0;">
    <div style="background:#2c2f35; border-radius:20px; padding:60px 40px; text-align:center; max-width:500px; width:100%;">
        <div style="font-size:70px;">🎮</div>
        <h2 style="color:#FF5A2C; margin:20px 0 10px;">¡Pago Exitoso!</h2>
        <p style="color:#fff; font-size:18px;">
            Pedido <strong>{{ $pedido->numero_orden ?? ('#' . $pedido->id) }}</strong> confirmado.
        </p>
        <p style="color:#FF5A2C; font-size:22px; font-weight:700;">
            Total: S/{{ number_format($pedido->total, 2) }}
        </p>
        <div style="margin-top:18px; text-align:left; color:#fff;">
            @foreach($pedido->items as $item)
                <div style="display:flex; justify-content:space-between; gap:12px; padding:6px 0; border-bottom:1px solid rgba(255,255,255,0.08);">
                    <span>{{ $item->videojuego?->nombre ?? '—' }} x {{ $item->cantidad }}</span>
                    <strong>S/{{ number_format($item->subtotal, 2) }}</strong>
                </div>
            @endforeach
        </div>
        <p style="color:#aaa; margin-top:10px;">Recibirás tu juego por correo electrónico.</p>
        <a href="{{ route('home') }}"
           style="display:inline-block; margin-top:25px; padding:12px 35px;
                  background:#FF5A2C; color:#fff; border-radius:25px;
                  font-size:16px; font-weight:600; text-decoration:none;">
            Volver al inicio
        </a>
    </div>
</div>
@endsection
