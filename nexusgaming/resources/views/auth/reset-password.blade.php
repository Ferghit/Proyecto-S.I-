<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8"><meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Nueva Contraseña - Nexus Gaming</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.5/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@400;600;700&display=swap" rel="stylesheet">
    <style>
        body{background:#d0d0d0;font-family:'Poppins',sans-serif;}
        .auth-wrapper{min-height:100vh;display:flex;align-items:center;justify-content:center;}
        .auth-card{background:#2c2f35;border-radius:20px;padding:50px;width:100%;max-width:440px;text-align:center;color:#fff;}
        .auth-card h1{font-size:24px;margin-bottom:30px;}
        .input-field{background:#515966;border-radius:8px;display:flex;align-items:center;margin:15px 0;}
        .input-field input{width:100%;background:transparent;border:0;outline:none;padding:14px 15px;color:#fff;font-size:15px;}
        .btn-save{width:100%;padding:13px;background:#FF5A2C;color:#fff;border:none;border-radius:10px;font-size:16px;font-weight:600;cursor:pointer;}
        .logo-top{color:#FF5A2C;font-size:28px;font-weight:800;margin-bottom:30px;display:block;text-decoration:none;}
    </style>
</head>
<body>
<div class="auth-wrapper"><div class="auth-card">
    <a href="{{ route('home') }}" class="logo-top">Nexus Gaming</a>
    <h1>Nueva Contraseña</h1>
    @if($errors->any())
        <div class="alert alert-danger text-start">@foreach($errors->all() as $e)<div>{{$e}}</div>@endforeach</div>
    @endif
    <form method="POST" action="{{ route('password.store') }}" style="display:block;">
        @csrf
        <input type="hidden" name="token" value="{{ request()->route('token') }}">
        <div class="input-field">
            <input type="email" name="email" placeholder="Correo" value="{{ old('email', request()->email) }}" required>
        </div>
        <div class="input-field">
            <input type="password" name="password" placeholder="Nueva contraseña" required>
        </div>
        <div class="input-field">
            <input type="password" name="password_confirmation" placeholder="Confirmar contraseña" required>
        </div>
        <button type="submit" class="btn-save">Guardar contraseña</button>
    </form>
</div></div>
</body>
</html>
