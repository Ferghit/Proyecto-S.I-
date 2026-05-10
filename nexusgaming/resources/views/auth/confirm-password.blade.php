@extends('layouts.app')
@section('title','Confirmar Contraseña')
@section('content')
<div style="min-height:60vh;display:flex;align-items:center;justify-content:center;background:#d0d0d0;">
<div style="background:#2c2f35;border-radius:20px;padding:50px;max-width:440px;width:100%;text-align:center;color:#fff;">
    <h2 style="color:#FF5A2C;margin-bottom:15px;">Confirmar Contraseña</h2>
    <p style="color:#aaa;margin-bottom:25px;font-size:14px;">Por seguridad, confirma tu contraseña para continuar.</p>
    @if($errors->any())
        <div class="alert alert-danger text-start">@foreach($errors->all() as $e)<div>{{$e}}</div>@endforeach</div>
    @endif
    <form method="POST" action="{{ route('password.confirm') }}" style="display:block;">
        @csrf
        <div style="background:#515966;border-radius:8px;margin-bottom:20px;">
            <input type="password" name="password" placeholder="Contraseña"
                   style="width:100%;background:transparent;border:0;outline:none;padding:14px 15px;color:#fff;font-size:15px;" required>
        </div>
        <button type="submit" style="width:100%;padding:13px;background:#FF5A2C;color:#fff;border:none;border-radius:10px;font-size:16px;font-weight:600;cursor:pointer;">
            Confirmar
        </button>
    </form>
</div>
</div>
@endsection
