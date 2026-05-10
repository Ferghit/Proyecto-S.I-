<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Login - Nexus Gaming</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.5/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.6.0/css/all.min.css">
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@400;600;700&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="<?php echo e(asset('css/styles.css')); ?>">
    <style>
        body { background: #d0d0d0; font-family: 'Poppins', sans-serif; }
        .auth-wrapper { min-height: 100vh; display:flex; align-items:center; justify-content:center; }
        .auth-card {
            background: #2c2f35; border-radius: 20px;
            padding: 50px 60px 60px; width: 100%; max-width: 420px; text-align: center;
        }
        .auth-card h1 { font-size: 28px; color: #fff; margin-bottom: 40px; position: relative; }
        .auth-card h1::after {
            content:''; width:30px; height:4px; border-radius:3px;
            background:#FF5A2C; position:absolute; bottom:-12px; left:50%; transform:translateX(-50%);
        }
        .input-field {
            background: #515966; border-radius: 8px;
            display:flex; align-items:center; margin: 15px 0; overflow:hidden;
        }
        .input-field i { margin-left: 15px; color: #FF5A2C; }
        .input-field input {
            width:100%; background:transparent; border:0; outline:none;
            padding: 14px 15px; color:#fff; font-size:15px;
        }
        .input-field input::placeholder { color: #ccc; }
        .btn-login {
            width:100%; padding:13px; background:#FF5A2C; color:#fff;
            border:none; border-radius:10px; font-size:16px; font-weight:600;
            cursor:pointer; margin-top:10px; transition: background 0.3s;
        }
        .btn-login:hover { background: #e04b22; }
        .auth-card .links a { color: #FF5A2C; font-size:13px; }
        .logo-top { color:#FF5A2C; font-size:30px; font-weight:800; margin-bottom:30px; display:block; }
    </style>
</head>
<body>
<div class="auth-wrapper">
    <div class="auth-card">
        <a href="<?php echo e(route('home')); ?>" class="logo-top">Nexus Gaming</a>
        <h1>Iniciar Sesión</h1>

        <?php if($errors->any()): ?>
            <div class="alert alert-danger text-start mt-3">
                <?php $__currentLoopData = $errors->all(); $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $error): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                    <div><?php echo e($error); ?></div>
                <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
            </div>
        <?php endif; ?>

        <form method="POST" action="<?php echo e(route('login')); ?>" style="display:block; margin-top:30px;">
            <?php echo csrf_field(); ?>
            <div class="input-field">
                <i class="fa-solid fa-envelope"></i>
                <input type="email" name="email" placeholder="Correo electrónico"
                       value="<?php echo e(old('email')); ?>" required autofocus>
            </div>
            <div class="input-field">
                <i class="fa-solid fa-lock"></i>
                <input type="password" name="password" placeholder="Contraseña" required>
            </div>

            <div class="d-flex justify-content-between align-items-center my-3">
                <label style="color:#aaa; font-size:13px; cursor:pointer;">
                    <input type="checkbox" name="remember"> Recuérdame
                </label>
                <?php if(Route::has('password.request')): ?>
                    <a href="<?php echo e(route('password.request')); ?>" style="color:#FF5A2C; font-size:13px;">
                        ¿Olvidaste tu contraseña?
                    </a>
                <?php endif; ?>
            </div>

            <button type="submit" class="btn-login">Entrar</button>
        </form>

        <p style="color:#aaa; font-size:13px; margin-top:25px;">
            ¿No tienes cuenta?
            <a href="<?php echo e(route('register')); ?>" style="color:#FF5A2C;">Regístrate</a>
        </p>
    </div>
</div>
</body>
</html>
<?php /**PATH C:\Users\Usuario\Downloads\nexusgaming\nexusgaming\resources\views/auth/login.blade.php ENDPATH**/ ?>