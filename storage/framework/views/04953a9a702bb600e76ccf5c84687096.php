<?php $__env->startSection('title', 'Reportes | Admin'); ?>

<?php $__env->startSection('content'); ?>
<div class="space-y-6">
    <h2 class="text-3xl font-semibold text-white">Reportes y Estadísticas</h2>

    <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-4 gap-6">
        <div class="rounded-3xl border border-slate-800 bg-slate-900/95 p-6 shadow-xl">
            <p class="text-xs text-slate-500 uppercase tracking-widest font-semibold mb-2">Videojuegos</p>
            <p class="text-4xl font-bold text-white"><?php echo e($totalVideojuegos); ?></p>
        </div>
        <div class="rounded-3xl border border-slate-800 bg-slate-900/95 p-6 shadow-xl">
            <p class="text-xs text-slate-500 uppercase tracking-widest font-semibold mb-2">Usuarios</p>
            <p class="text-4xl font-bold text-white"><?php echo e($totalUsuarios); ?></p>
        </div>
        <div class="rounded-3xl border border-slate-800 bg-slate-900/95 p-6 shadow-xl">
            <p class="text-xs text-slate-500 uppercase tracking-widest font-semibold mb-2">Compras</p>
            <p class="text-4xl font-bold text-white"><?php echo e($totalCompras); ?></p>
        </div>
        <div class="rounded-3xl border border-slate-800 bg-slate-900/95 p-6 shadow-xl border-sky-500/20 bg-sky-500/5">
            <p class="text-xs text-sky-400 uppercase tracking-widest font-semibold mb-2">Ingresos</p>
            <p class="text-4xl font-bold text-white">S/ <?php echo e(number_format($ingresosTotales, 2)); ?></p>
        </div>
    </div>

    <div class="grid grid-cols-1 lg:grid-cols-2 gap-6">
        <div class="rounded-3xl border border-slate-800 bg-slate-900/95 p-8 shadow-xl">
            <h3 class="text-xl font-semibold text-white mb-6">Top 5 Juegos Más Vendidos</h3>
            <div class="space-y-4">
                <?php $__currentLoopData = $topJuegos; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $juego): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                <div class="flex items-center justify-between p-4 rounded-2xl bg-slate-950 border border-slate-800">
                    <div class="flex items-center gap-4">
                        <img src="<?php echo e($juego->imagen_url); ?>" class="h-10 w-10 rounded-lg object-cover">
                        <span class="text-white font-medium"><?php echo e($juego->nombre); ?></span>
                    </div>
                    <span class="text-sky-400 font-bold"><?php echo e($juego->pedidos_count); ?> ventas</span>
                </div>
                <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
            </div>
        </div>

        <div class="rounded-3xl border border-slate-800 bg-slate-900/95 p-8 shadow-xl">
            <h3 class="text-xl font-semibold text-white mb-6">Ventas por Categoría</h3>
            <div class="space-y-4">
                <?php $__currentLoopData = $ventasPorCategoria; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $cat): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                <div class="space-y-2">
                    <div class="flex justify-between text-sm">
                        <span class="text-slate-400"><?php echo e($cat->nombre); ?></span>
                        <span class="text-white font-bold"><?php echo e($cat->videojuegos_count); ?> juegos</span>
                    </div>
                    <div class="h-2 w-full bg-slate-950 rounded-full overflow-hidden">
                        <div class="h-full bg-sky-500 rounded-full" style="width: <?php echo e($totalVideojuegos > 0 ? ($cat->videojuegos_count / $totalVideojuegos) * 100 : 0); ?>%"></div>
                    </div>
                </div>
                <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
            </div>
        </div>
    </div>
</div>
<?php $__env->stopSection(); ?>

<?php echo $__env->make('layouts.app', \Illuminate\Support\Arr::except(get_defined_vars(), ['__data', '__path']))->render(); ?><?php /**PATH C:\Users\Usuario\OneDrive\Documentos\nexusgaming(1)\resources\views/admin/reportes/index.blade.php ENDPATH**/ ?>