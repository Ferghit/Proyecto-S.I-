@extends('layouts.app')
@section('title', '¡Pago Exitoso! - Nexus Gaming')
@section('content')
<div style="min-height:70vh; display:flex; align-items:center; justify-content:center; background:#d0d0d0;">
    <div style="background:#2c2f35; border-radius:20px; padding:60px 40px; text-align:center; max-width:500px; width:100%;">
        <div style="font-size:70px;">🎮</div>
        <h2 style="color:#FF5A2C; margin:20px 0 10px;">¡Pago Exitoso!</h2>
        @if(session('juego'))
            <p style="color:#fff; font-size:18px;">
                Gracias por comprar <strong>{{ session('juego') }}</strong>
            </p>
            <p style="color:#FF5A2C; font-size:22px; font-weight:700;">
                Total: S/{{ number_format(session('total'), 2) }}
            </p>
        @endif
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
