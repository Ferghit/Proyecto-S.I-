

<?php $__env->startSection('title', 'Dashboard | NexusGaming'); ?>

<?php $__env->startSection('content'); ?>
    <div class="space-y-6">
        <section class="rounded-3xl border border-slate-800 bg-slate-900/95 p-6 shadow-xl shadow-slate-950/30">
            <div class="flex flex-col gap-4 md:flex-row md:items-center md:justify-between">
                <div>
                    <p class="text-sm uppercase tracking-[0.3em] text-sky-400">Resumen</p>
                    <h2 class="text-3xl font-semibold text-white">Panel de control</h2>
                    <p class="mt-2 max-w-2xl text-sm text-slate-400">Supervisa tus videojuegos, ventas y usuarios desde un dashboard moderno, claro y responsivo.</p>
                </div>
                <a href="<?php echo e(route('admin.videojuegos.create')); ?>" class="inline-flex items-center justify-center rounded-3xl bg-sky-500 px-5 py-3 text-sm font-semibold text-slate-950 transition hover:bg-sky-400">
                    Agregar videojuego
                </a>
            </div>
        </section>

        <section class="grid gap-4 xl:grid-cols-4 lg:grid-cols-2">
            <article class="rounded-3xl border border-slate-800 bg-slate-900/95 p-6 shadow-xl shadow-slate-950/20">
                <p class="text-sm uppercase tracking-[0.3em] text-slate-400">Total de videojuegos</p>
                <p class="mt-6 text-4xl font-semibold text-white"><?php echo e($totalVideojuegos); ?></p>
                <p class="mt-3 text-sm text-slate-500">Juegos activos en catálogo</p>
            </article>
            <article class="rounded-3xl border border-slate-800 bg-slate-900/95 p-6 shadow-xl shadow-slate-950/20">
                <p class="text-sm uppercase tracking-[0.3em] text-slate-400">Juegos en oferta</p>
                <p class="mt-6 text-4xl font-semibold text-white"><?php echo e($juegosEnOferta); ?></p>
                <p class="mt-3 text-sm text-slate-500">Ofertas destacadas</p>
            </article>
            <article class="rounded-3xl border border-slate-800 bg-slate-900/95 p-6 shadow-xl shadow-slate-950/20">
                <p class="text-sm uppercase tracking-[0.3em] text-slate-400">Juegos vendidos</p>
                <p class="mt-6 text-4xl font-semibold text-white"><?php echo e($ventasTotales); ?></p>
                <p class="mt-3 text-sm text-slate-500">Pedidos registrados</p>
            </article>
            <article class="rounded-3xl border border-slate-800 bg-slate-900/95 p-6 shadow-xl shadow-slate-950/20">
                <p class="text-sm uppercase tracking-[0.3em] text-slate-400">Usuarios registrados</p>
                <p class="mt-6 text-4xl font-semibold text-white"><?php echo e($usuariosRegistrados); ?></p>
                <p class="mt-3 text-sm text-slate-500">Clientes y administradores</p>
            </article>
        </section>

        <section class="overflow-hidden rounded-3xl border border-slate-800 bg-slate-900/95 shadow-xl shadow-slate-950/20 p-8">
            <div class="text-center py-12">
                <h3 class="text-2xl font-semibold text-white">Bienvenido al Panel de Administración</h3>
                <p class="mt-4 text-slate-400">Utiliza el menú lateral para gestionar los diferentes módulos del sistema.</p>
            </div>
        </section>
    </div>
<?php $__env->stopSection(); ?>

<?php echo $__env->make('layouts.app', \Illuminate\Support\Arr::except(get_defined_vars(), ['__data', '__path']))->render(); ?><?php /**PATH C:\Users\Usuario\OneDrive\Documentos\nexusgaming(1)\resources\views/dashboard.blade.php ENDPATH**/ ?>