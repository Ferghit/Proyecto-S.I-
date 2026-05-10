{{-- resources/views/auth/forgot-password.blade.php --}}
<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Recuperar Contraseña - Nexus Gaming</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.5/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@400;600;700&display=swap" rel="stylesheet">
    <style>
        body { background:#d0d0d0; font-family:'Poppins',sans-serif; }
        .auth-wrapper { min-height:100vh; display:flex; align-items:center; justify-content:center; }
        .auth-card { background:#2c2f35; border-radius:20px; padding:50px 50px 60px; width:100%; max-width:440px; text-align:center; color:#fff; }
        .auth-card h1 { font-size:24px; margin-bottom:15px; }
        .auth-card p { color:#aaa; font-size:14px; margin-bottom:30px; }
        .input-field { background:#515966; border-radius:8px; display:flex; align-items:center; margin:15px 0; }
        .input-field input { width:100%; background:transparent; border:0; outline:none; padding:14px 15px; color:#fff; font-size:15px; }
        .btn-send { width:100%; padding:13px; background:#FF5A2C; color:#fff; border:none; border-radius:10px; font-size:16px; font-weight:600; cursor:pointer; }
        .logo-top { color:#FF5A2C; font-size:28px; font-weight:800; margin-bottom:30px; display:block; text-decoration:none; }
    </style>
</head>
<body>
<div class="auth-wrapper">
    <div class="auth-card">
        <a href="{{ route('home') }}" class="logo-top">Nexus Gaming</a>
        <h1>Recuperar Contraseña</h1>
        <p>Ingresa tu correo y te enviaremos un enlace para restablecer tu contraseña.</p>

        @if (session('status'))
            <div class="alert alert-success">{{ session('status') }}</div>
        @endif
        @if ($errors->any())
            <div class="alert alert-danger text-start">
                @foreach ($errors->all() as $error)<div>{{ $error }}</div>@endforeach
            </div>
        @endif

        <form method="POST" action="{{ route('password.email') }}" style="display:block;">
            @csrf
            <div class="input-field">
                <input type="email" name="email" placeholder="Correo electrónico"
                       value="{{ old('email') }}" required autofocus>
            </div>
            <button type="submit" class="btn-send">Enviar enlace</button>
        </form>
        <p style="margin-top:20px; font-size:13px;">
            <a href="{{ route('login') }}" style="color:#FF5A2C;">← Volver al login</a>
        </p>
    </div>
</div>
</body>
</html>
