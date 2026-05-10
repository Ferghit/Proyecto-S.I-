{{-- Guardar como: resources/views/auth/verify-email.blade.php --}}
@extends('layouts.app')
@section('title','Verificar Email')
@section('content')
<div style="min-height:60vh;display:flex;align-items:center;justify-content:center;background:#d0d0d0;">
<div style="background:#2c2f35;border-radius:20px;padding:50px;max-width:500px;text-align:center;color:#fff;">
    <h2 style="color:#FF5A2C;">Verifica tu correo</h2>
    <p style="color:#aaa;margin:20px 0;">Te hemos enviado un enlace de verificación a tu correo electrónico.</p>
    @if(session('status') === 'verification-link-sent')
        <div class="alert alert-success">¡Nuevo enlace enviado!</div>
    @endif
    <form method="POST" action="{{ route('verification.send') }}" style="display:inline;">
        @csrf
        <button type="submit" style="background:#FF5A2C;color:#fff;border:none;padding:12px 30px;border-radius:10px;cursor:pointer;font-size:15px;">
            Reenviar enlace
        </button>
    </form>
    <form method="POST" action="{{ route('logout') }}" style="display:inline;margin-left:15px;">
        @csrf
        <button type="submit" style="background:transparent;color:#aaa;border:1px solid #aaa;padding:12px 30px;border-radius:10px;cursor:pointer;font-size:15px;">
            Salir
        </button>
    </form>
</div>
</div>
@endsection
