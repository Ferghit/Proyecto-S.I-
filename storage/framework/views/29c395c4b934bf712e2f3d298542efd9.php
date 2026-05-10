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

                <div class="popular-content carousel-inner" id="carousel">
                    <?php $__currentLoopData = $destacados; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $i => $juego): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                        <div class="carousel-item <?php echo e($i === 0 ? 'active' : ''); ?>">
                            <img src="<?php echo e($juego->imagen_url); ?>"
                                 class=""
                                 alt="<?php echo e($juego->nombre); ?>">
                        </div>
                    <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>

                    
                    <?php if($destacados->isEmpty()): ?>
                        <div class="carousel-item active">
                            <img src="<?php echo e(asset('imagenes/g4.jpg')); ?>" alt="Juego destacado">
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

        <div class="row" id="todos-los-juegos">
            <?php $__empty_1 = true; $__currentLoopData = $juegos; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $juego): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); $__empty_1 = false; ?>
                <div class="col-md-4 col-sm-6 col-12 mb-4">
                    <div class="card" style="height: 100%;">
                        <img src="<?php echo e($juego->imagen_url); ?>" class="card-img-top"
                             alt="<?php echo e($juego->nombre); ?>" style="height:220px; object-fit:cover;">
                        <div class="card-body d-flex flex-column">
                            <h5 class="card-title"><?php echo e($juego->nombre); ?></h5>
                            <?php if($juego->genero): ?>
                                <span class="badge bg-secondary mb-2"><?php echo e($juego->genero); ?></span>
                            <?php endif; ?>
                            <div class="price mt-auto">
                                <p>S/<?php echo e(number_format($juego->precio, 2)); ?></p>
                            </div>
                            <a href="<?php echo e(route('pagos.index', $juego->id)); ?>" class="btn btn-dark mt-2">
                                Comprar
                            </a>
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

<?php echo $__env->make('layouts.app', \Illuminate\Support\Arr::except(get_defined_vars(), ['__data', '__path']))->render(); ?><?php /**PATH C:\Users\Usuario\OneDrive\Documentos\nexusgaming(1)\resources\views/home.blade.php ENDPATH**/ ?>