<?php $__env->startSection('title', 'Configuración | Admin'); ?>

<?php $__env->startSection('content'); ?>
<div class="max-w-4xl mx-auto">
    <div class="mb-6">
        <h2 class="text-3xl font-semibold text-white">Configuración del Sitio</h2>
        <p class="text-slate-400">Administra las opciones globales de la plataforma.</p>
    </div>

    <form action="<?php echo e(route('admin.configuracion.store')); ?>" method="POST" class="space-y-6">
        <?php echo csrf_field(); ?>
        <div class="rounded-3xl border border-slate-800 bg-slate-900/95 p-8 space-y-6 shadow-xl">
            <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                <div>
                    <label class="block text-sm font-medium text-slate-400 mb-2">Nombre del Sitio</label>
                    <input type="text" name="site_name" value="<?php echo e($settings['site_name'] ?? 'NexusGaming'); ?>" class="w-full rounded-2xl border border-slate-800 bg-slate-950 px-4 py-3 text-white focus:border-sky-500 outline-none">
                </div>
                <div>
                    <label class="block text-sm font-medium text-slate-400 mb-2">Email de Contacto</label>
                    <input type="email" name="contact_email" value="<?php echo e($settings['contact_email'] ?? 'admin@nexusgaming.com'); ?>" class="w-full rounded-2xl border border-slate-800 bg-slate-950 px-4 py-3 text-white focus:border-sky-500 outline-none">
                </div>
                <div>
                    <label class="block text-sm font-medium text-slate-400 mb-2">Impuesto (%)</label>
                    <input type="number" step="0.01" name="tax_rate" value="<?php echo e($settings['tax_rate'] ?? '18'); ?>" class="w-full rounded-2xl border border-slate-800 bg-slate-950 px-4 py-3 text-white focus:border-sky-500 outline-none">
                </div>
                <div>
                    <label class="block text-sm font-medium text-slate-400 mb-2">Moneda</label>
                    <input type="text" name="currency" value="<?php echo e($settings['currency'] ?? 'S/'); ?>" class="w-full rounded-2xl border border-slate-800 bg-slate-950 px-4 py-3 text-white focus:border-sky-500 outline-none">
                </div>
            </div>

            <div class="pt-6 border-t border-slate-800">
                <label class="flex items-center gap-3 cursor-pointer">
                    <input type="hidden" name="maintenance_mode" value="0">
                    <input type="checkbox" name="maintenance_mode" value="1" <?php echo e(($settings['maintenance_mode'] ?? '0') == '1' ? 'checked' : ''); ?> class="rounded border-slate-800 bg-slate-950 text-rose-500 focus:ring-rose-500 h-5 w-5">
                    <div>
                        <span class="text-white font-semibold">Modo Mantenimiento</span>
                        <p class="text-xs text-slate-500">Activa esta opción para mostrar un mensaje de mantenimiento a los usuarios.</p>
                    </div>
                </label>
            </div>

            <div class="flex justify-end pt-4">
                <button type="submit" class="rounded-2xl bg-sky-500 px-10 py-3 font-semibold text-slate-950 hover:bg-sky-400 transition shadow-lg shadow-sky-500/20">Guardar Cambios</button>
            </div>
        </div>
    </form>
</div>
<?php $__env->stopSection(); ?>

<?php echo $__env->make('layouts.app', \Illuminate\Support\Arr::except(get_defined_vars(), ['__data', '__path']))->render(); ?><?php /**PATH C:\Users\Usuario\OneDrive\Documentos\nexusgaming(1)\resources\views/admin/configuracion/index.blade.php ENDPATH**/ ?>