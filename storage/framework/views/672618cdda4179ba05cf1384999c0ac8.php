<?php $__env->startSection('title', 'Editar Usuario | Admin'); ?>

<?php $__env->startSection('content'); ?>
<div class="max-w-2xl mx-auto">
    <div class="mb-6">
        <h2 class="text-3xl font-semibold text-white">Editar Usuario: <?php echo e($usuario->name); ?></h2>
    </div>

    <form action="<?php echo e(route('admin.usuarios.update', $usuario)); ?>" method="POST" class="rounded-3xl border border-slate-800 bg-slate-900/95 p-8 space-y-6">
        <?php echo csrf_field(); ?> <?php echo method_field('PUT'); ?>
        
        <div>
            <label class="block text-sm font-medium text-slate-400 mb-2">Rol</label>
            <select name="role" class="w-full rounded-2xl border border-slate-800 bg-slate-950 px-4 py-3 text-white focus:border-sky-500 outline-none">
                <option value="customer" <?php echo e(old('role', $usuario->role) === 'customer' ? 'selected' : ''); ?>>Cliente</option>
                <option value="admin" <?php echo e(old('role', $usuario->role) === 'admin' ? 'selected' : ''); ?>>Administrador</option>
            </select>
            <?php $__errorArgs = ['role'];
$__bag = $errors->getBag($__errorArgs[1] ?? 'default');
if ($__bag->has($__errorArgs[0])) :
if (isset($message)) { $__messageOriginal = $message; }
$message = $__bag->first($__errorArgs[0]); ?> <p class="mt-1 text-xs text-rose-500"><?php echo e($message); ?></p> <?php unset($message);
if (isset($__messageOriginal)) { $message = $__messageOriginal; }
endif;
unset($__errorArgs, $__bag); ?>
        </div>

        <div>
            <label class="block text-sm font-medium text-slate-400 mb-2">Estado</label>
            <select name="is_active" class="w-full rounded-2xl border border-slate-800 bg-slate-950 px-4 py-3 text-white focus:border-sky-500 outline-none">
                <option value="1" <?php echo e(old('is_active', $usuario->is_active) ? 'selected' : ''); ?>>Activo</option>
                <option value="0" <?php echo e(old('is_active', $usuario->is_active) ? '' : 'selected'); ?>>Bloqueado</option>
            </select>
            <?php $__errorArgs = ['is_active'];
$__bag = $errors->getBag($__errorArgs[1] ?? 'default');
if ($__bag->has($__errorArgs[0])) :
if (isset($message)) { $__messageOriginal = $message; }
$message = $__bag->first($__errorArgs[0]); ?> <p class="mt-1 text-xs text-rose-500"><?php echo e($message); ?></p> <?php unset($message);
if (isset($__messageOriginal)) { $message = $__messageOriginal; }
endif;
unset($__errorArgs, $__bag); ?>
        </div>

        <div class="flex gap-4 pt-4">
            <button type="submit" class="flex-1 rounded-2xl bg-sky-500 py-3 font-semibold text-slate-950 hover:bg-sky-400 transition">Actualizar Usuario</button>
            <a href="<?php echo e(route('admin.usuarios.index')); ?>" class="flex-1 rounded-2xl bg-slate-800 py-3 text-center font-semibold text-white hover:bg-slate-700 transition">Cancelar</a>
        </div>
    </form>
</div>
<?php $__env->stopSection(); ?>

<?php echo $__env->make('layouts.app', \Illuminate\Support\Arr::except(get_defined_vars(), ['__data', '__path']))->render(); ?><?php /**PATH C:\Users\Usuario\Downloads\nexusgaming(1)\resources\views/admin/usuarios/edit.blade.php ENDPATH**/ ?>