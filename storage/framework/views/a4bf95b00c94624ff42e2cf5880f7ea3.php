

<?php $__env->startSection('title', 'NexusGaming - Tu tienda de videojuegos'); ?>

<?php $__env->startSection('content'); ?>

    
    <header class="header">
        <div class="header-txt">
            <h1>Compra tu <span>juego</span><br>favorito aquí</h1>
            <p class="textito">
                ¡Bienvenido a Nexus Gaming! Descubre los últimos y mejores videojuegos
                para todas las consolas en un solo lugar. Con ofertas exclusivas y un
                catálogo en constante expansión, siempre encontrarás algo que te apasione.
                Únete a la comunidad de gamers más entusiasta y lleva tu experiencia de
                juego al siguiente nivel. ¡Tu aventura comienza aquí!
            </p>
            <div class="butons">
                <a href="#todos-los-juegos" class="btn-1">Juegos</a>
                <a href="#correo" class="btn-1">Contacto</a>
            </div>
        </div>
    </header>

    
    <main class="product container" id="main">

        
        <section id="juegos-del-momento">
            <div>
                <h2 class="mejoresJuegos">🎮 JUEGOS DEL MOMENTO 🎮</h2>
            </div>

            <div id="carouselExampleIndicators" class="carousel slide">
                <div class="carousel-indicators">
                    <?php $__currentLoopData = $destacados; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $i => $juego): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                        <button type="button" data-bs-target="#carouselExampleIndicators"
                                data-bs-slide-to="<?php echo e($i); ?>"
                                class="<?php echo e($i === 0 ? 'active' : ''); ?>"
                                aria-label="Slide <?php echo e($i + 1); ?>"></button>
                    <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                </div>

                <div class="popular-content carousel-inner overflow-hidden rounded-4" id="carousel" style="border-radius:24px; box-shadow: 0 18px 45px rgba(0,0,0,0.45);">
                    <?php $__currentLoopData = $destacados; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $i => $juego): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                        <div class="carousel-item <?php echo e($i === 0 ? 'active' : ''); ?>">
                            <img src="<?php echo e($juego->imagen_url); ?>"
                                 class="d-block w-100"
                                 alt="<?php echo e($juego->nombre); ?>"
                                 style="height:420px; object-fit:cover;">
                        </div>
                    <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>

                    
                    <?php if($destacados->isEmpty()): ?>
                        <div class="carousel-item active">
                            <img src="<?php echo e(asset('imagenes/g4.jpg')); ?>" class="d-block w-100" alt="Juego destacado" style="height:420px; object-fit:cover;">
                        </div>
                    <?php endif; ?>
                </div>

                <button class="carousel-control-prev" type="button"
                        data-bs-target="#carouselExampleIndicators" data-bs-slide="prev">
                    <span class="carousel-control-prev-icon" aria-hidden="true"></span>
                    <span class="visually-hidden">Anterior</span>
                </button>
                <button class="carousel-control-next" type="button"
                        data-bs-target="#carouselExampleIndicators" data-bs-slide="next">
                    <span class="carousel-control-next-icon" aria-hidden="true"></span>
                    <span class="visually-hidden">Siguiente</span>
                </button>
            </div>
        </section>

        
        <h2 class="titulo" style="color:#1a1a1a; margin-top:40px; margin-bottom:20px;">Todos los juegos</h2>

        <?php if(request('buscar')): ?>
            <p class="text-muted mb-3">
                Resultados para: <strong><?php echo e(request('buscar')); ?></strong>
                <a href="<?php echo e(route('home')); ?>" class="ms-2 text-decoration-underline">Limpiar</a>
            </p>
        <?php endif; ?>

        <div class="row g-4" id="todos-los-juegos">
            <?php $__empty_1 = true; $__currentLoopData = $juegos; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $juego): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); $__empty_1 = false; ?>
                <div class="col-md-4 col-sm-6 col-12 mb-4">
                    <div class="card border-0 shadow-sm overflow-hidden" style="height: 100%; border-radius:22px; background: rgba(15, 23, 42, 0.85);">
                        <div style="height:190px; overflow:hidden;">
                            <img src="<?php echo e($juego->imagen_url); ?>" class="w-100 h-100"
                                 alt="<?php echo e($juego->nombre); ?>" style="object-fit:cover;">
                        </div>
                        <div class="card-body d-flex flex-column" style="padding:18px;">
                            <h5 class="card-title text-white mb-1" style="font-weight:700; line-height:1.2;"><?php echo e($juego->nombre); ?></h5>
                            <?php if($juego->genero): ?>
                                <div class="d-flex flex-wrap gap-2 mt-2">
                                    <span class="badge" style="background: rgba(56, 189, 248, 0.18); color:#7dd3fc; border:1px solid rgba(56,189,248,0.25); border-radius:999px; padding:6px 10px;">
                                        <?php echo e($juego->genero); ?>

                                    </span>
                                    <?php if($juego->categoria?->nombre): ?>
                                        <span class="badge" style="background: rgba(148, 163, 184, 0.12); color:#cbd5e1; border:1px solid rgba(148,163,184,0.2); border-radius:999px; padding:6px 10px;">
                                            <?php echo e($juego->categoria->nombre); ?>

                                        </span>
                                    <?php endif; ?>
                                </div>
                            <?php endif; ?>
                            <div class="mt-auto pt-3 d-flex align-items-center justify-content-between">
                                <div class="price">
                                    <p class="mb-0" style="color:#38bdf8; font-weight:800; font-size:18px;">S/<?php echo e(number_format($juego->precio, 2)); ?></p>
                                </div>
                                <span class="badge" style="background: rgba(34, 197, 94, 0.12); color:#86efac; border:1px solid rgba(34,197,94,0.18); border-radius:999px; padding:6px 10px;">
                                    Stock: <?php echo e($juego->stock); ?>

                                </span>
                            </div>
                            <form action="<?php echo e(route('carrito.agregar')); ?>" method="POST" class="mt-2">
                                <?php echo csrf_field(); ?>
                                <input type="hidden" name="videojuego_id" value="<?php echo e($juego->id); ?>">
                                <input type="hidden" name="cantidad" value="1">
                                <button type="submit" class="btn w-100" style="background:#38bdf8; color:#0b1220; border-radius:14px; font-weight:800; padding:10px 14px;">
                                    Agregar al carrito
                                </button>
                            </form>
                        </div>
                    </div>
                </div>
            <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); if ($__empty_1): ?>
                <div class="col-12 text-center py-5">
                    <p class="text-muted">No se encontraron juegos.</p>
                </div>
            <?php endif; ?>
        </div>

        <!-- Paginación -->
        <?php echo e($juegos->links()); ?>


    </main>

    
    <section class="contact container" id="correo">
        <div class="contact-contect">
            <h3>SUSCRÍBETE A NUESTRO BLOG</h3>
            <form action="<?php echo e(route('suscribir')); ?>" method="POST">
                <?php echo csrf_field(); ?>
                <input type="email" name="email" placeholder="Escribe tu correo"
                       value="<?php echo e(old('email')); ?>" required>
                <?php $__errorArgs = ['email'];
$__bag = $errors->getBag($__errorArgs[1] ?? 'default');
if ($__bag->has($__errorArgs[0])) :
if (isset($message)) { $__messageOriginal = $message; }
$message = $__bag->first($__errorArgs[0]); ?>
                    <span style="color:red; font-size:13px;"><?php echo e($message); ?></span>
                <?php unset($message);
if (isset($__messageOriginal)) { $message = $__messageOriginal; }
endif;
unset($__errorArgs, $__bag); ?>
                <input type="submit" class="btn-3" value="Enviar">
            </form>
        </div>
    </section>

<?php $__env->stopSection(); ?>

<?php echo $__env->make('layouts.app', \Illuminate\Support\Arr::except(get_defined_vars(), ['__data', '__path']))->render(); ?><?php /**PATH C:\Users\ASUS\Desktop\paraange\Proyecto-S.I-\resources\views/home.blade.php ENDPATH**/ ?>