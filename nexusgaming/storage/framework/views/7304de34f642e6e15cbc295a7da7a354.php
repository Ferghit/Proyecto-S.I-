<?php $__env->startSection('title', 'Pago - Nexus Gaming'); ?>

<?php $__env->startPush('styles'); ?>
<link rel="stylesheet" href="<?php echo e(asset('css/style2.css')); ?>">
<link rel="stylesheet" href="<?php echo e(asset('css/pagos.css')); ?>">
<?php $__env->stopPush(); ?>

<?php $__env->startSection('content'); ?>
<div class="pago-wrapper">
    <div class="pago-card">

        
        <?php if($videojuego): ?>
        <div class="resumen-juego">
            <img src="<?php echo e($videojuego->imagen_url); ?>" alt="<?php echo e($videojuego->nombre); ?>">
            <div>
                <h5><?php echo e($videojuego->nombre); ?></h5>
                <p>S/<?php echo e(number_format($videojuego->precio, 2)); ?></p>
            </div>
        </div>
        <?php endif; ?>

        <?php if($errors->any()): ?>
            <div class="alert alert-danger mb-3">
                <ul class="mb-0">
                    <?php $__currentLoopData = $errors->all(); $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $error): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                        <li><?php echo e($error); ?></li>
                    <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                </ul>
            </div>
        <?php endif; ?>

        <form action="<?php echo e(route('pagos.procesar')); ?>" method="POST">
            <?php echo csrf_field(); ?>
            <?php if($videojuego): ?>
                <input type="hidden" name="videojuego_id" value="<?php echo e($videojuego->id); ?>">
            <?php endif; ?>

            <div class="row g-4">
                
                <div class="col-md-6">
                    <h3 class="title">Información de Contacto</h3>

                    <div class="inputBox">
                        <span>Nombres :</span>
                        <input type="text" name="nombres" placeholder="John Doe"
                               value="<?php echo e(old('nombres', auth()->user()->name ?? '')); ?>" required>
                    </div>
                    <div class="inputBox">
                        <span>Correo :</span>
                        <input type="email" name="email" placeholder="example@example.com"
                               value="<?php echo e(old('email', auth()->user()->email ?? '')); ?>" required>
                    </div>
                    <div class="inputBox">
                        <span>Dirección :</span>
                        <input type="text" name="direccion" placeholder="Calle, número, piso"
                               value="<?php echo e(old('direccion')); ?>" required>
                    </div>
                    <div class="inputBox">
                        <span>Ciudad :</span>
                        <input type="text" name="ciudad" placeholder="Lima"
                               value="<?php echo e(old('ciudad')); ?>" required>
                    </div>
                    <div class="row g-2">
                        <div class="col-6">
                            <div class="inputBox">
                                <span>País :</span>
                                <input type="text" name="pais" placeholder="Perú"
                                       value="<?php echo e(old('pais')); ?>" required>
                            </div>
                        </div>
                        <div class="col-6">
                            <div class="inputBox">
                                <span>Código Postal :</span>
                                <input type="text" name="codigo_postal" placeholder="15001"
                                       value="<?php echo e(old('codigo_postal')); ?>" required>
                            </div>
                        </div>
                    </div>
                </div>

                
                <div class="col-md-6">
                    <h3 class="title">Datos de Pago</h3>

                    <div class="inputBox">
                        <span>Tarjetas Aceptadas :</span>
                        <img src="<?php echo e(asset('imagenes/card_img.png')); ?>" alt="Tarjetas aceptadas">
                    </div>
                    <div class="inputBox">
                        <span>Titular de la tarjeta :</span>
                        <input type="text" name="titular_tarjeta" placeholder="John Doe"
                               value="<?php echo e(old('titular_tarjeta')); ?>" required>
                    </div>
                    <div class="inputBox">
                        <span>Número de Tarjeta :</span>
                        <input type="number" name="numero_tarjeta"
                               placeholder="1111222233334444"
                               value="<?php echo e(old('numero_tarjeta')); ?>" required>
                    </div>
                    <div class="row g-2">
                        <div class="col-6">
                            <div class="inputBox">
                                <span>Mes de Expiración :</span>
                                <input type="number" name="mes_expiracion" placeholder="MM (01-12)" min="01" max="12"
                                       value="<?php echo e(old('mes_expiracion')); ?>" required>
                            </div>
                        </div>
                        <div class="col-6">
                            <div class="inputBox">
                                <span>Año de Expiración :</span>
                                <input type="number" name="anio_expiracion" placeholder="2027"
                                       value="<?php echo e(old('anio_expiracion')); ?>" required>
                            </div>
                        </div>
                    </div>
                    <div class="inputBox">
                        <span>CVV :</span>
                        <input type="number" name="cvv" placeholder="123"
                               value="<?php echo e(old('cvv')); ?>" required maxlength="4">
                    </div>
                </div>
            </div>

            <button type="submit" class="submit-btn">
                <i class="fa-solid fa-lock me-2"></i> Realizar Pago
            </button>
        </form>
    </div>
</div>
<?php $__env->stopSection(); ?>

<?php echo $__env->make('layouts.app', \Illuminate\Support\Arr::except(get_defined_vars(), ['__data', '__path']))->render(); ?><?php /**PATH C:\Users\Usuario\Downloads\nexusgaming\nexusgaming\resources\views/pagos.blade.php ENDPATH**/ ?>