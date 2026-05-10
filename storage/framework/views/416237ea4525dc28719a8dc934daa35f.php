<?php $__env->startSection('title', 'Editar Videojuego | Admin'); ?>

<?php $__env->startSection('content'); ?>
<div class="max-w-4xl mx-auto">
    <div class="mb-6">
        <h2 class="text-3xl font-semibold text-white">Editar: <?php echo e($videojuego->nombre); ?></h2>
    </div>

    <form action="<?php echo e(route('admin.videojuegos.update', $videojuego)); ?>" method="POST" enctype="multipart/form-data" class="rounded-3xl border border-slate-800 bg-slate-900/95 p-8 space-y-6">
        <?php echo csrf_field(); ?> <?php echo method_field('PUT'); ?>
        <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
            <div>
                <label class="block text-sm font-medium text-slate-400 mb-2">Nombre</label>
                <input type="text" name="nombre" value="<?php echo e(old('nombre', $videojuego->nombre)); ?>" class="w-full rounded-2xl border border-slate-800 bg-slate-950 px-4 py-3 text-white focus:border-sky-500 outline-none <?php $__errorArgs = ['nombre'];
$__bag = $errors->getBag($__errorArgs[1] ?? 'default');
if ($__bag->has($__errorArgs[0])) :
if (isset($message)) { $__messageOriginal = $message; }
$message = $__bag->first($__errorArgs[0]); ?> border-rose-500 <?php unset($message);
if (isset($__messageOriginal)) { $message = $__messageOriginal; }
endif;
unset($__errorArgs, $__bag); ?>" required>
                <?php $__errorArgs = ['nombre'];
$__bag = $errors->getBag($__errorArgs[1] ?? 'default');
if ($__bag->has($__errorArgs[0])) :
if (isset($message)) { $__messageOriginal = $message; }
$message = $__bag->first($__errorArgs[0]); ?> <p class="mt-1 text-xs text-rose-500"><?php echo e($message); ?></p> <?php unset($message);
if (isset($__messageOriginal)) { $message = $__messageOriginal; }
endif;
unset($__errorArgs, $__bag); ?>
            </div>

            <div>
                <label class="block text-sm font-medium text-slate-400 mb-2">Categoría</label>
                <select name="categoria_id" class="w-full rounded-2xl border border-slate-800 bg-slate-950 px-4 py-3 text-white focus:border-sky-500 outline-none" required>
                    <option value="">Seleccionar...</option>
                    <?php $__currentLoopData = $categorias; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $cat): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                        <option value="<?php echo e($cat->id); ?>" <?php echo e(old('categoria_id', $videojuego->categoria_id) == $cat->id ? 'selected' : ''); ?>><?php echo e($cat->nombre); ?></option>
                    <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                </select>
                <?php $__errorArgs = ['categoria_id'];
$__bag = $errors->getBag($__errorArgs[1] ?? 'default');
if ($__bag->has($__errorArgs[0])) :
if (isset($message)) { $__messageOriginal = $message; }
$message = $__bag->first($__errorArgs[0]); ?> <p class="mt-1 text-xs text-rose-500"><?php echo e($message); ?></p> <?php unset($message);
if (isset($__messageOriginal)) { $message = $__messageOriginal; }
endif;
unset($__errorArgs, $__bag); ?>
            </div>

            <div>
                <label class="block text-sm font-medium text-slate-400 mb-2">Precio</label>
                <input type="number" step="0.01" name="precio" value="<?php echo e(old('precio', $videojuego->precio)); ?>" class="w-full rounded-2xl border border-slate-800 bg-slate-950 px-4 py-3 text-white focus:border-sky-500 outline-none" required>
            </div>

            <div>
                <label class="block text-sm font-medium text-slate-400 mb-2">Stock</label>
                <input type="number" name="stock" value="<?php echo e(old('stock', $videojuego->stock)); ?>" class="w-full rounded-2xl border border-slate-800 bg-slate-950 px-4 py-3 text-white focus:border-sky-500 outline-none" required>
            </div>

            <div>
                <label class="block text-sm font-medium text-slate-400 mb-2">Plataforma</label>
                <select name="plataforma_id" class="w-full rounded-2xl border border-slate-800 bg-slate-950 px-4 py-3 text-white focus:border-sky-500 outline-none">
                    <option value="">Seleccionar...</option>
                    <?php $__currentLoopData = $plataformas; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $plataforma): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                        <option value="<?php echo e($plataforma->id); ?>" <?php echo e(old('plataforma_id', $videojuego->plataforma_id) == $plataforma->id ? 'selected' : ''); ?>>
                            <?php echo e($plataforma->nombre); ?>

                        </option>
                    <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                </select>
                <?php $__errorArgs = ['plataforma_id'];
$__bag = $errors->getBag($__errorArgs[1] ?? 'default');
if ($__bag->has($__errorArgs[0])) :
if (isset($message)) { $__messageOriginal = $message; }
$message = $__bag->first($__errorArgs[0]); ?> <p class="mt-1 text-xs text-rose-500"><?php echo e($message); ?></p> <?php unset($message);
if (isset($__messageOriginal)) { $message = $__messageOriginal; }
endif;
unset($__errorArgs, $__bag); ?>
            </div>

            <div>
                <label class="block text-sm font-medium text-slate-400 mb-2">Imagen Actual</label>
                <div class="flex items-center gap-4">
                    <img src="<?php echo e($videojuego->imagen_url); ?>" class="h-12 w-12 rounded-xl object-cover">
                    <input type="file" name="imagen" class="flex-1 text-slate-400 text-sm file:mr-4 file:py-2 file:px-4 file:rounded-full file:border-0 file:text-sm file:font-semibold file:bg-sky-500 file:text-slate-950 hover:file:bg-sky-400 transition">
                </div>
            </div>
        </div>

        <div>
            <label class="block text-sm font-medium text-slate-400 mb-2">Descripción</label>
            <textarea name="descripcion" rows="4" class="w-full rounded-2xl border border-slate-800 bg-slate-950 px-4 py-3 text-white focus:border-sky-500 outline-none" required><?php echo e(old('descripcion', $videojuego->descripcion)); ?></textarea>
        </div>

        <div class="flex gap-6">
            <label class="flex items-center gap-2 cursor-pointer">
                <input type="checkbox" name="destacado" value="1" <?php echo e(old('destacado', $videojuego->destacado) ? 'checked' : ''); ?> class="rounded border-slate-800 bg-slate-950 text-sky-500 focus:ring-sky-500">
                <span class="text-sm text-slate-400">Destacado</span>
            </label>
            <label class="flex items-center gap-2 cursor-pointer">
                <input type="checkbox" name="activo" value="1" <?php echo e(old('activo', $videojuego->activo) ? 'checked' : ''); ?> class="rounded border-slate-800 bg-slate-950 text-sky-500 focus:ring-sky-500">
                <span class="text-sm text-slate-400">Activo</span>
            </label>
        </div>

        <div class="flex gap-4 pt-4">
            <button type="submit" class="flex-1 rounded-2xl bg-sky-500 py-3 font-semibold text-slate-950 hover:bg-sky-400 transition">Actualizar Videojuego</button>
            <a href="<?php echo e(route('admin.videojuegos.index')); ?>" class="flex-1 rounded-2xl bg-slate-800 py-3 text-center font-semibold text-white hover:bg-slate-700 transition">Cancelar</a>
        </div>
    </form>
</div>
<?php $__env->stopSection(); ?>

<?php echo $__env->make('layouts.app', \Illuminate\Support\Arr::except(get_defined_vars(), ['__data', '__path']))->render(); ?><?php /**PATH C:\Users\Usuario\Downloads\nexusgaming(1)\resources\views/admin/videojuegos/edit.blade.php ENDPATH**/ ?>