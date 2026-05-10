<?php $__env->startSection('title', 'Compras | Admin'); ?>

<?php $__env->startSection('content'); ?>
<div class="space-y-6">
    <div class="flex items-center justify-between">
        <h2 class="text-3xl font-semibold text-white">Historial de Compras</h2>
        <div class="rounded-2xl bg-sky-500/10 border border-sky-500/20 px-6 py-3">
            <p class="text-xs text-sky-400 uppercase tracking-wider font-semibold">Total Recaudado</p>
            <p class="text-2xl font-bold text-white">S/ <?php echo e(number_format($totalRecaudado, 2)); ?></p>
        </div>
    </div>

    <div class="rounded-3xl border border-slate-800 bg-slate-900/95 p-6">
        <form action="<?php echo e(route('admin.compras.index')); ?>" method="GET" class="mb-6 flex gap-4">
            <input type="text" name="buscar" value="<?php echo e(request('buscar')); ?>" placeholder="Buscar por usuario o juego..." class="w-full max-w-xs rounded-2xl border border-slate-800 bg-slate-950 px-4 py-2 text-sm text-white focus:border-sky-500 outline-none">
            <button type="submit" class="rounded-2xl bg-slate-800 px-6 py-2 text-sm font-semibold text-white hover:bg-slate-700">Filtrar</button>
        </form>

        <div class="overflow-x-auto">
            <table class="w-full text-left text-sm text-slate-300">
                <thead class="bg-slate-950 text-slate-400 uppercase text-xs tracking-wider">
                    <tr>
                        <th class="px-6 py-4">Usuario</th>
                        <th class="px-6 py-4">Videojuego</th>
                        <th class="px-6 py-4">Total</th>
                        <th class="px-6 py-4">Fecha</th>
                        <th class="px-6 py-4">Estado</th>
                        <th class="px-6 py-4">Acciones</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-slate-800">
                    <?php $__currentLoopData = $compras; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $compra): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                    <tr class="hover:bg-slate-800/50 transition">
                        <td class="px-6 py-4">
                            <p class="text-white font-medium"><?php echo e($compra->user?->name); ?></p>
                            <p class="text-xs text-slate-500"><?php echo e($compra->user?->email); ?></p>
                        </td>
                        <td class="px-6 py-4 text-white"><?php echo e($compra->videojuego?->nombre); ?></td>
                        <td class="px-6 py-4 text-white font-bold">S/ <?php echo e(number_format($compra->total, 2)); ?></td>
                        <td class="px-6 py-4 text-slate-500 text-xs"><?php echo e($compra->created_at->format('d/m/Y H:i')); ?></td>
                        <td class="px-6 py-4">
                            <span class="px-2 py-1 rounded-full text-xs font-semibold 
                                <?php if($compra->estado === 'completado'): ?> bg-emerald-500/10 text-emerald-500 
                                <?php elseif($compra->estado === 'pendiente'): ?> bg-amber-500/10 text-amber-500
                                <?php else: ?> bg-rose-500/10 text-rose-500 <?php endif; ?>">
                                <?php echo e(ucfirst($compra->estado)); ?>

                            </span>
                        </td>
                        <td class="px-6 py-4">
                            <a href="<?php echo e(route('admin.compras.show', $compra)); ?>" class="text-sky-400 hover:text-sky-300 font-medium">Ver Detalle</a>
                        </td>
                    </tr>
                    <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                </tbody>
            </table>
        </div>
        <div class="mt-6">
            <?php echo e($compras->links()); ?>

        </div>
    </div>
</div>
<?php $__env->stopSection(); ?>

<?php echo $__env->make('layouts.app', \Illuminate\Support\Arr::except(get_defined_vars(), ['__data', '__path']))->render(); ?><?php /**PATH C:\Users\Usuario\OneDrive\Documentos\nexusgaming(1)\resources\views/admin/compras/index.blade.php ENDPATH**/ ?>