<?php $__env->startSection('title', 'Categorías | Admin'); ?>

<?php $__env->startSection('content'); ?>
<div class="space-y-6">
    <div class="flex items-center justify-between">
        <h2 class="text-3xl font-semibold text-white">Categorías</h2>
        <a href="<?php echo e(route('admin.categorias.create')); ?>" class="rounded-3xl bg-sky-500 px-5 py-3 text-sm font-semibold text-slate-950 transition hover:bg-sky-400">
            Nueva Categoría
        </a>
    </div>

    <div class="rounded-3xl border border-slate-800 bg-slate-900/95 p-6">
        <form action="<?php echo e(route('admin.categorias.index')); ?>" method="GET" class="mb-6 flex gap-4">
            <input type="text" name="buscar" value="<?php echo e(request('buscar')); ?>" placeholder="Buscar categoría..." class="w-full max-w-xs rounded-2xl border border-slate-800 bg-slate-950 px-4 py-2 text-sm text-white focus:border-sky-500 outline-none">
            <button type="submit" class="rounded-2xl bg-slate-800 px-6 py-2 text-sm font-semibold text-white hover:bg-slate-700">Filtrar</button>
        </form>

        <div class="overflow-x-auto">
            <table class="w-full text-left text-sm text-slate-300">
                <thead class="bg-slate-950 text-slate-400 uppercase text-xs tracking-wider">
                    <tr>
                        <th class="px-6 py-4">ID</th>
                        <th class="px-6 py-4">Nombre</th>
                        <th class="px-6 py-4">Slug</th>
                        <th class="px-6 py-4">Acciones</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-slate-800">
                    <?php $__currentLoopData = $categorias; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $categoria): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                    <tr class="hover:bg-slate-800/50 transition">
                        <td class="px-6 py-4"><?php echo e($categoria->id); ?></td>
                        <td class="px-6 py-4 text-white font-medium"><?php echo e($categoria->nombre); ?></td>
                        <td class="px-6 py-4 text-slate-500"><?php echo e($categoria->slug); ?></td>
                        <td class="px-6 py-4">
                            <div class="flex gap-3">
                                <a href="<?php echo e(route('admin.categorias.edit', $categoria)); ?>" class="text-sky-400 hover:text-sky-300">Editar</a>
                                <form action="<?php echo e(route('admin.categorias.destroy', $categoria)); ?>" method="POST" onsubmit="return confirm('¿Seguro?')">
                                    <?php echo csrf_field(); ?> <?php echo method_field('DELETE'); ?>
                                    <button type="submit" class="text-rose-400 hover:text-rose-300">Eliminar</button>
                                </form>
                            </div>
                        </td>
                    </tr>
                    <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                </tbody>
            </table>
        </div>
        <div class="mt-6">
            <?php echo e($categorias->links()); ?>

        </div>
    </div>
</div>
<?php $__env->stopSection(); ?>

<?php echo $__env->make('layouts.app', \Illuminate\Support\Arr::except(get_defined_vars(), ['__data', '__path']))->render(); ?><?php /**PATH C:\Users\Usuario\OneDrive\Documentos\nexusgaming(1)\resources\views/admin/categorias/index.blade.php ENDPATH**/ ?>