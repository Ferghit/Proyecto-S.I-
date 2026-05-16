

<?php $__env->startSection('title', 'Videojuegos'); ?>

<?php $__env->startSection('content'); ?>
    <div class="space-y-6">
        <div class="flex items-center justify-between">
            <h2 class="text-3xl font-semibold text-white">Videojuegos</h2>
        </div>

        <div class="grid gap-x-14 gap-y-12 px-2 sm:grid-cols-2 sm:px-4 lg:grid-cols-3 xl:grid-cols-4">
            <?php $__currentLoopData = $juegos; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $juego): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                <a href="<?php echo e(route('videojuegos.show', $juego)); ?>" class="group mx-auto flex h-[320px] w-full max-w-xs flex-col overflow-hidden rounded-3xl border border-slate-800 bg-slate-900/95 transition hover:border-slate-700">
                    <div class="h-40 w-full flex-none overflow-hidden bg-slate-950">
                        <img src="<?php echo e($juego->imagen_url); ?>" alt="<?php echo e($juego->nombre); ?>" class="h-full w-full object-cover transition duration-300 group-hover:scale-[1.02]" />
                    </div>
                    <div class="flex min-h-0 flex-1 flex-col p-4">
                        <p class="truncate text-base font-semibold text-white"><?php echo e($juego->nombre); ?></p>
                        <p class="mt-2 max-h-10 overflow-hidden text-xs leading-relaxed text-slate-400"><?php echo e($juego->descripcion); ?></p>
                        <div class="mt-auto pt-3">
                            <p class="text-sky-400 font-bold">S/ <?php echo e(number_format($juego->precio, 2)); ?></p>
                        </div>
                    </div>
                </a>
            <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
        </div>

        <div>
            <?php echo e($juegos->links()); ?>

        </div>
    </div>
<?php $__env->stopSection(); ?>

<?php echo $__env->make('layouts.app', \Illuminate\Support\Arr::except(get_defined_vars(), ['__data', '__path']))->render(); ?><?php /**PATH C:\Users\ASUS\Desktop\paraange\Proyecto-S.I-\resources\views/videojuegos/index.blade.php ENDPATH**/ ?>