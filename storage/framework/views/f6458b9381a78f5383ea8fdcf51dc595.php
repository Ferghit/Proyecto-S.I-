

<?php $__env->startSection('title', $videojuego->nombre); ?>

<?php $__env->startSection('content'); ?>
    <div class="max-w-5xl mx-auto space-y-8">
        <div class="flex items-center justify-between">
            <h2 class="text-3xl font-semibold text-white"><?php echo e($videojuego->nombre); ?></h2>
            <a href="<?php echo e(route('videojuegos.index')); ?>" class="text-sky-400 hover:text-sky-300">&larr; Volver</a>
        </div>

        <div class="grid gap-12 lg:grid-cols-2">
            <div class="overflow-hidden rounded-3xl border border-slate-800 bg-slate-900/95 p-3">
                <img src="<?php echo e($videojuego->imagen_url); ?>" alt="<?php echo e($videojuego->nombre); ?>" class="aspect-[4/3] w-full rounded-2xl object-cover" />
            </div>
            <div class="rounded-3xl border border-slate-800 bg-slate-900/95 p-8 space-y-4">
                <p class="text-slate-300"><?php echo e($videojuego->descripcion); ?></p>
                <div class="flex items-center justify-between border-t border-slate-800 pt-4">
                    <p class="text-2xl font-bold text-sky-400">S/ <?php echo e(number_format($videojuego->precio, 2)); ?></p>
                    <span class="text-sm text-slate-500">Stock: <?php echo e($videojuego->stock); ?></span>
                </div>

                <div class="pt-2">
                    <div class="flex flex-col gap-3 sm:flex-row sm:items-center sm:justify-between">
                        <form action="<?php echo e(route('carrito.agregar')); ?>" method="POST" class="flex flex-1 items-center gap-3">
                        <?php echo csrf_field(); ?>
                        <input type="hidden" name="videojuego_id" value="<?php echo e($videojuego->id); ?>">
                        <input type="number" name="cantidad" value="1" min="1" max="<?php echo e(max(1, (int) $videojuego->stock)); ?>" class="w-24 rounded-2xl border border-slate-800 bg-slate-950 px-3 py-2 text-sm text-white focus:border-sky-500 outline-none" />
                        <button type="submit" class="flex-1 rounded-2xl bg-sky-500 px-6 py-3 text-sm font-semibold text-slate-950 hover:bg-sky-400 transition disabled:cursor-not-allowed disabled:opacity-60" <?php echo e($videojuego->stock > 0 ? '' : 'disabled'); ?>>
                            Agregar al carrito
                        </button>
                        </form>
                        <a href="<?php echo e(route('carrito.index')); ?>" class="rounded-2xl bg-slate-800 px-6 py-3 text-center text-sm font-semibold text-white hover:bg-slate-700 transition">
                            Ver carrito
                        </a>
                    </div>
                </div>
            </div>
        </div>
    </div>
<?php $__env->stopSection(); ?>

<?php echo $__env->make('layouts.app', \Illuminate\Support\Arr::except(get_defined_vars(), ['__data', '__path']))->render(); ?><?php /**PATH C:\Users\ASUS\Desktop\paraange\Proyecto-S.I-\resources\views/videojuegos/show.blade.php ENDPATH**/ ?>