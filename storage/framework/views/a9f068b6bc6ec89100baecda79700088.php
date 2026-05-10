<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?php echo $__env->yieldContent('title', 'NexusGaming'); ?></title>

    <?php echo app('Illuminate\Foundation\Vite')(['resources/css/app.css', 'resources/js/app.js']); ?>
    <?php echo $__env->yieldPushContent('styles'); ?>
</head>
<body class="min-h-screen bg-slate-950 text-slate-100 antialiased">
    <div class="min-h-screen md:flex">
        <aside id="sidebar" class="fixed inset-y-0 left-0 z-30 w-full bg-slate-900/95 border-r border-slate-800 px-4 py-6 shadow-xl shadow-slate-950/30 md:static md:w-72 md:translate-x-0 md:px-5">
            <div class="flex items-center justify-between md:block">
                <a href="<?php echo e(route('admin.dashboard')); ?>" class="mb-8 inline-flex items-center gap-3 text-white">
                    <span class="inline-flex h-11 w-11 items-center justify-center rounded-2xl bg-sky-500 text-lg font-bold text-slate-950">N</span>
                    <div>
                        <p class="text-sm uppercase tracking-[0.3em] text-slate-400">Nexus</p>
                        <p class="text-xl font-semibold">Admin</p>
                    </div>
                </a>
                <button type="button" class="inline-flex items-center rounded-2xl border border-slate-700 bg-slate-950/90 px-3 py-2 text-sm text-slate-300 transition hover:border-slate-600 hover:text-white md:hidden" onclick="toggleSidebar()">
                    Menú
                </button>
            </div>

            <nav class="mt-8 space-y-2 text-sm text-slate-300 md:mt-10">
                <a href="<?php echo e(route('admin.dashboard')); ?>" class="flex items-center gap-3 rounded-3xl px-4 py-3 text-white transition hover:bg-slate-800/90 <?php echo e(request()->routeIs('admin.dashboard') ? 'bg-slate-800 text-white' : ''); ?>">
                    <span class="inline-flex h-10 w-10 items-center justify-center rounded-2xl bg-slate-800 text-sky-400">D</span>
                    Dashboard
                </a>
                <a href="<?php echo e(route('admin.videojuegos.index')); ?>" class="flex items-center gap-3 rounded-3xl px-4 py-3 transition hover:bg-slate-800/90 <?php echo e(request()->routeIs('admin.videojuegos.*') ? 'bg-slate-800 text-white' : 'text-slate-300'); ?>">
                    <span class="inline-flex h-10 w-10 items-center justify-center rounded-2xl bg-slate-800 text-sky-400">V</span>
                    Videojuegos
                </a>
                <a href="<?php echo e(route('admin.categorias.index')); ?>" class="flex items-center gap-3 rounded-3xl px-4 py-3 transition hover:bg-slate-800/90 <?php echo e(request()->routeIs('admin.categorias.*') ? 'bg-slate-800 text-white' : 'text-slate-300'); ?>">
                    <span class="inline-flex h-10 w-10 items-center justify-center rounded-2xl bg-slate-800 text-sky-400">C</span>
                    Categorías
                </a>
                <a href="<?php echo e(route('admin.usuarios.index')); ?>" class="flex items-center gap-3 rounded-3xl px-4 py-3 transition hover:bg-slate-800/90 <?php echo e(request()->routeIs('admin.usuarios.*') ? 'bg-slate-800 text-white' : 'text-slate-300'); ?>">
                    <span class="inline-flex h-10 w-10 items-center justify-center rounded-2xl bg-slate-800 text-sky-400">U</span>
                    Usuarios
                </a>
                <a href="<?php echo e(route('admin.compras.index')); ?>" class="flex items-center gap-3 rounded-3xl px-4 py-3 transition hover:bg-slate-800/90 <?php echo e(request()->routeIs('admin.compras.*') ? 'bg-slate-800 text-white' : 'text-slate-300'); ?>">
                    <span class="inline-flex h-10 w-10 items-center justify-center rounded-2xl bg-slate-800 text-sky-400">C</span>
                    Compras
                </a>
                <a href="<?php echo e(route('admin.reportes.index')); ?>" class="flex items-center gap-3 rounded-3xl px-4 py-3 transition hover:bg-slate-800/90 <?php echo e(request()->routeIs('admin.reportes.*') ? 'bg-slate-800 text-white' : 'text-slate-300'); ?>">
                    <span class="inline-flex h-10 w-10 items-center justify-center rounded-2xl bg-slate-800 text-sky-400">R</span>
                    Reportes
                </a>
                <a href="<?php echo e(route('admin.configuracion.index')); ?>" class="flex items-center gap-3 rounded-3xl px-4 py-3 transition hover:bg-slate-800/90 <?php echo e(request()->routeIs('admin.configuracion.*') ? 'bg-slate-800 text-white' : 'text-slate-300'); ?>">
                    <span class="inline-flex h-10 w-10 items-center justify-center rounded-2xl bg-slate-800 text-sky-400">S</span>
                    Configuración
                </a>
            </nav>
        </aside>

        <div class="flex-1 md:ml-72">
            <header class="sticky top-0 z-20 border-b border-slate-800 bg-slate-950/95 px-4 py-4 backdrop-blur-sm md:px-6">
                <div class="flex flex-col gap-4 md:flex-row md:items-center md:justify-between">
                    <div>
                        <p class="text-sm uppercase tracking-[0.3em] text-sky-400">Panel administrativo</p>
                        <h1 class="text-3xl font-semibold text-white">Bienvenido de nuevo, <?php echo e(auth()->user()?->name ?? 'Administrador'); ?></h1>
                    </div>
                    <div class="flex flex-col gap-3 sm:flex-row sm:items-center">
                        <form action="<?php echo e(route('admin.videojuegos.index')); ?>" method="GET" class="flex w-full max-w-xl items-center gap-2 rounded-3xl border border-slate-800 bg-slate-900/90 px-3 py-2 shadow-sm shadow-slate-950/20 sm:w-auto">
                            <input name="buscar" type="search" placeholder="Buscar videojuegos..." value="<?php echo e(request('buscar')); ?>" class="w-full bg-transparent text-sm text-slate-100 outline-none placeholder:text-slate-500" />
                            <button type="submit" class="rounded-2xl bg-sky-500 px-4 py-2 text-sm font-semibold text-slate-950 transition hover:bg-sky-400">Buscar</button>
                        </form>

                        <div class="flex items-center gap-3 rounded-3xl border border-slate-800 bg-slate-900/90 px-4 py-2">
                            <div class="flex h-11 w-11 items-center justify-center rounded-full bg-slate-800 text-sm font-semibold uppercase text-sky-300">
                                <?php echo e(auth()->user()?->name ? substr(auth()->user()->name, 0, 1) : 'A'); ?>

                            </div>
                            <div class="min-w-0">
                                <p class="text-sm font-medium text-white"><?php echo e(auth()->user()?->name ?? 'Administrador'); ?></p>
                                <p class="text-xs text-slate-500">Administrador</p>
                            </div>
                            <form method="POST" action="<?php echo e(route('logout')); ?>" class="ml-auto">
                                <?php echo csrf_field(); ?>
                                <button type="submit" class="rounded-2xl bg-rose-500 px-3 py-2 text-xs font-semibold uppercase tracking-[0.2em] text-white transition hover:bg-rose-400">Salir</button>
                            </form>
                        </div>
                    </div>
                </div>
            </header>

            <main class="px-4 py-6 sm:px-6 lg:px-8">
                <?php if(session('success')): ?>
                    <div class="mb-6 rounded-3xl border border-emerald-500/20 bg-emerald-500/10 px-5 py-4 text-sm text-emerald-100 shadow-sm shadow-emerald-500/10">
                        <?php echo e(session('success')); ?>

                    </div>
                <?php endif; ?>

                <?php echo $__env->yieldContent('content'); ?>
            </main>

            <footer class="border-t border-slate-800 bg-slate-950/95 px-4 py-4 text-center text-xs text-slate-500 sm:px-6">
                NexusGaming © <?php echo e(date('Y')); ?> — Panel administrativo moderno.
            </footer>
        </div>
    </div>

    <script>
        function toggleSidebar() {
            const sidebar = document.getElementById('sidebar');
            sidebar.classList.toggle('hidden');
        }
    </script>

    <?php echo $__env->yieldPushContent('scripts'); ?>
</body>
</html>
<?php /**PATH C:\Users\Usuario\OneDrive\Documentos\nexusgaming(1)\resources\views/layouts/app.blade.php ENDPATH**/ ?>