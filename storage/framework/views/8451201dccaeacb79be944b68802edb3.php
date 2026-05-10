<?php $__env->startSection('title', 'Editar Categoría | Admin'); ?>

<?php $__env->startSection('content'); ?>
<div class="max-w-2xl mx-auto">
    <div class="mb-6">
        <h2 class="text-3xl font-semibold text-white">Editar Categoría: <?php echo e($categoria->nombre); ?></h2>
    </div>

    <form action="<?php echo e(route('admin.categorias.update', $categoria)); ?>" method="POST" class="rounded-3xl border border-slate-800 bg-slate-900/95 p-8 space-y-6">
        <?php echo csrf_field(); ?> <?php echo method_field('PUT'); ?>
        <div>
            <label class="block text-sm font-medium text-slate-400 mb-2">Nombre</label>
            <input type="text" name="nombre" value="<?php echo e(old('nombre', $categoria->nombre)); ?>" class="w-full rounded-2xl border border-slate-800 bg-slate-950 px-4 py-3 text-white focus:border-sky-500 outline-none <?php $__errorArgs = ['nombre'];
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
            <label class="block text-sm font-medium text-slate-400 mb-2">Slug</label>
            <input type="text" name="slug" value="<?php echo e(old('slug', $categoria->slug)); ?>" class="w-full rounded-2xl border border-slate-800 bg-slate-950 px-4 py-3 text-white focus:border-sky-500 outline-none <?php $__errorArgs = ['slug'];
$__bag = $errors->getBag($__errorArgs[1] ?? 'default');
if ($__bag->has($__errorArgs[0])) :
if (isset($message)) { $__messageOriginal = $message; }
$message = $__bag->first($__errorArgs[0]); ?> border-rose-500 <?php unset($message);
if (isset($__messageOriginal)) { $message = $__messageOriginal; }
endif;
unset($__errorArgs, $__bag); ?>" required>
            <?php $__errorArgs = ['slug'];
$__bag = $errors->getBag($__errorArgs[1] ?? 'default');
if ($__bag->has($__errorArgs[0])) :
if (isset($message)) { $__messageOriginal = $message; }
$message = $__bag->first($__errorArgs[0]); ?> <p class="mt-1 text-xs text-rose-500"><?php echo e($message); ?></p> <?php unset($message);
if (isset($__messageOriginal)) { $message = $__messageOriginal; }
endif;
unset($__errorArgs, $__bag); ?>
        </div>

        <div>
            <label class="block text-sm font-medium text-slate-400 mb-2">Descripción</label>
            <textarea name="descripcion" rows="4" class="w-full rounded-2xl border border-slate-800 bg-slate-950 px-4 py-3 text-white focus:border-sky-500 outline-none"><?php echo e(old('descripcion', $categoria->descripcion)); ?></textarea>
        </div>

        <div class="flex gap-4">
            <button type="submit" class="flex-1 rounded-2xl bg-sky-500 py-3 font-semibold text-slate-950 hover:bg-sky-400 transition">Actualizar</button>
            <a href="<?php echo e(route('admin.categorias.index')); ?>" class="flex-1 rounded-2xl bg-slate-800 py-3 text-center font-semibold text-white hover:bg-slate-700 transition">Cancelar</a>
        </div>
    </form>
</div>
<?php $__env->stopSection(); ?>

<?php echo $__env->make('layouts.app', \Illuminate\Support\Arr::except(get_defined_vars(), ['__data', '__path']))->render(); ?><?php /**PATH C:\Users\Usuario\Downloads\nexusgaming(1)\resources\views/admin/categorias/edit.blade.php ENDPATH**/ ?>