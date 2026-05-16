

<?php $__env->startSection('title', 'Videojuegos | Admin'); ?>

<?php $__env->startSection('content'); ?>
<div class="space-y-6">
    <div class="flex items-center justify-between">
        <h2 class="text-3xl font-semibold text-white">Videojuegos</h2>
        <a href="<?php echo e(route('admin.videojuegos.create')); ?>" class="rounded-3xl bg-sky-500 px-5 py-3 text-sm font-semibold text-slate-950 transition hover:bg-sky-400">
            Nuevo Videojuego
        </a>
    </div>

    <div class="rounded-3xl border border-slate-800 bg-slate-900/95 p-6">
        <form action="<?php echo e(route('admin.videojuegos.index')); ?>" method="GET" class="mb-6 grid grid-cols-1 md:grid-cols-4 gap-4">
            <input type="text" name="buscar" value="<?php echo e(request('buscar')); ?>" placeholder="Buscar por nombre..." class="rounded-2xl border border-slate-800 bg-slate-950 px-4 py-2 text-sm text-white focus:border-sky-500 outline-none">
            
            <select name="categoria_id" class="rounded-2xl border border-slate-800 bg-slate-950 px-4 py-2 text-sm text-white focus:border-sky-500 outline-none">
                <option value="">Todas las categorías</option>
                <?php $__currentLoopData = $categorias; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $cat): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                    <option value="<?php echo e($cat->id); ?>" <?php echo e(request('categoria_id') == $cat->id ? 'selected' : ''); ?>><?php echo e($cat->nombre); ?></option>
                <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
            </select>

            <select name="plataforma_id" class="rounded-2xl border border-slate-800 bg-slate-950 px-4 py-2 text-sm text-white focus:border-sky-500 outline-none">
                <option value="">Todas las plataformas</option>
                <?php $__currentLoopData = $plataformas; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $plataforma): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                    <option value="<?php echo e($plataforma->id); ?>" <?php echo e(request('plataforma_id') == $plataforma->id ? 'selected' : ''); ?>>
                        <?php echo e($plataforma->nombre); ?>

                    </option>
                <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
            </select>

            <button type="submit" class="rounded-2xl bg-slate-800 px-6 py-2 text-sm font-semibold text-white hover:bg-slate-700 transition">Filtrar</button>
        </form>

        <div class="overflow-x-auto">
            <table class="w-full text-left text-sm text-slate-300">
                <thead class="bg-slate-950 text-slate-400 uppercase text-xs tracking-wider">
                    <tr>
                        <th class="px-6 py-4">Imagen</th>
                        <th class="px-6 py-4">Nombre</th>
                        <th class="px-6 py-4">Categoría</th>
                        <th class="px-6 py-4">Plataforma</th>
                        <th class="px-6 py-4">Precio</th>
                        <th class="px-6 py-4">Stock</th>
                        <th class="px-6 py-4">Estado</th>
                        <th class="px-6 py-4">Acciones</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-slate-800">
                    <?php $__currentLoopData = $videojuegos; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $juego): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                    <tr class="hover:bg-slate-800/50 transition">
                        <td class="px-6 py-4">
                            <img src="<?php echo e($juego->imagen_url); ?>" class="h-12 w-12 rounded-xl object-cover">
                        </td>
                        <td class="px-6 py-4 text-white font-medium"><?php echo e($juego->nombre); ?></td>
                        <td class="px-6 py-4"><?php echo e($juego->categoria?->nombre ?? 'N/A'); ?></td>
                        <td class="px-6 py-4 text-slate-400"><?php echo e($juego->plataforma?->abreviatura ?? '—'); ?></td>
                        <td class="px-6 py-4 text-white">S/ <?php echo e(number_format($juego->precio, 2)); ?></td>
                        <td class="px-6 py-4"><?php echo e($juego->stock); ?></td>
                        <td class="px-6 py-4">
                            <span class="px-2 py-1 rounded-full text-xs font-semibold <?php echo e($juego->activo ? 'bg-emerald-500/10 text-emerald-500' : 'bg-rose-500/10 text-rose-500'); ?>">
                                <?php echo e($juego->activo ? 'Activo' : 'Inactivo'); ?>

                            </span>
                        </td>
                        <td class="px-6 py-4">
                            <div class="flex gap-3">
                                <a href="<?php echo e(route('admin.videojuegos.edit', $juego)); ?>" class="text-sky-400 hover:text-sky-300">Editar</a>
                                <form action="<?php echo e(route('admin.videojuegos.destroy', $juego)); ?>" method="POST" onsubmit="return confirm('¿Seguro?')">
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
            <?php echo e($videojuegos->links()); ?>

        </div>
    </div>
</div>
<?php $__env->stopSection(); ?>

<?php echo $__env->make('layouts.app', \Illuminate\Support\Arr::except(get_defined_vars(), ['__data', '__path']))->render(); ?><?php /**PATH C:\Users\ASUS\Desktop\paraange\Proyecto-S.I-\resources\views/admin/videojuegos/index.blade.php ENDPATH**/ ?>