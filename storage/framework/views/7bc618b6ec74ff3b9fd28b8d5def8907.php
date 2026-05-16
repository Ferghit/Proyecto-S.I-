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
                <?php ($isAdmin = auth()->check() && auth()->user()->isAdmin()); ?>
                <?php ($inAdminArea = request()->routeIs('admin.*')); ?>
                <?php ($showAdminMenu = $isAdmin && $inAdminArea); ?>
                <?php ($sidebarHome = $isAdmin ? route('admin.dashboard') : route('home')); ?>
                <a href="<?php echo e($sidebarHome); ?>" class="mb-8 inline-flex items-center gap-3 text-white">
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
                <?php if($showAdminMenu): ?>
                <a href="<?php echo e(route('admin.dashboard')); ?>" class="flex items-center gap-3 rounded-3xl px-4 py-3 text-white transition hover:bg-slate-800/90 <?php echo e(request()->routeIs('admin.dashboard') ? 'bg-slate-800 text-white' : ''); ?>">
                    <span class="inline-flex h-10 w-10 items-center justify-center rounded-2xl bg-slate-800 text-sky-400">
                        <svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" fill="currentColor" class="h-5 w-5">
                            <path d="M11.47 3.84a.75.75 0 0 1 1.06 0l7.5 7.5a.75.75 0 1 1-1.06 1.06l-.97-.97v7.32a2.25 2.25 0 0 1-2.25 2.25h-3.75a.75.75 0 0 1-.75-.75v-4.5a.75.75 0 0 0-.75-.75h-1.5a.75.75 0 0 0-.75.75v4.5a.75.75 0 0 1-.75.75H8.25A2.25 2.25 0 0 1 6 18.75v-7.32l-.97.97a.75.75 0 0 1-1.06-1.06l7.5-7.5Z" />
                        </svg>
                    </span>
                    Dashboard
                </a>
                <a href="<?php echo e(route('admin.videojuegos.index')); ?>" class="flex items-center gap-3 rounded-3xl px-4 py-3 transition hover:bg-slate-800/90 <?php echo e(request()->routeIs('admin.videojuegos.*') ? 'bg-slate-800 text-white' : 'text-slate-300'); ?>">
                    <span class="inline-flex h-10 w-10 items-center justify-center rounded-2xl bg-slate-800 text-sky-400">
                        <svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" fill="currentColor" class="h-5 w-5">
                            <path fill-rule="evenodd" d="M7.5 3.75A3.75 3.75 0 0 0 3.75 7.5v9A3.75 3.75 0 0 0 7.5 20.25h9A3.75 3.75 0 0 0 20.25 16.5v-9A3.75 3.75 0 0 0 16.5 3.75h-9ZM9 9a.75.75 0 0 1 .75-.75h.5V7.5a.75.75 0 0 1 1.5 0v.75h.5V7.5a.75.75 0 0 1 1.5 0v.75h.5A.75.75 0 0 1 15 9v.5h.75a.75.75 0 0 1 0 1.5H15v.5a.75.75 0 0 1-.75.75h-.5v.75a.75.75 0 0 1-1.5 0v-.75h-.5v.75a.75.75 0 0 1-1.5 0v-.75h-.5A.75.75 0 0 1 9 11.5V11H8.25a.75.75 0 0 1 0-1.5H9V9Z" clip-rule="evenodd" />
                        </svg>
                    </span>
                    Videojuegos
                </a>
                <a href="<?php echo e(route('admin.plataformas.index')); ?>" class="flex items-center gap-3 rounded-3xl px-4 py-3 transition hover:bg-slate-800/90 <?php echo e(request()->routeIs('admin.plataformas.*') ? 'bg-slate-800 text-white' : 'text-slate-300'); ?>">
                    <span class="inline-flex h-10 w-10 items-center justify-center rounded-2xl bg-slate-800 text-sky-400">
                        <svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" fill="currentColor" class="h-5 w-5">
                            <path fill-rule="evenodd" d="M2.25 6.75A3.75 3.75 0 0 1 6 3h12a3.75 3.75 0 0 1 3.75 3.75v7.5A3.75 3.75 0 0 1 18 18H6a3.75 3.75 0 0 1-3.75-3.75v-7.5ZM6 4.5A2.25 2.25 0 0 0 3.75 6.75v7.5A2.25 2.25 0 0 0 6 16.5h12a2.25 2.25 0 0 0 2.25-2.25v-7.5A2.25 2.25 0 0 0 18 4.5H6Z" clip-rule="evenodd" />
                            <path d="M6.75 19.5a.75.75 0 0 1 .75-.75h9a.75.75 0 0 1 0 1.5h-9a.75.75 0 0 1-.75-.75Z" />
                        </svg>
                    </span>
                    Plataformas
                </a>
                <a href="<?php echo e(route('admin.categorias.index')); ?>" class="flex items-center gap-3 rounded-3xl px-4 py-3 transition hover:bg-slate-800/90 <?php echo e(request()->routeIs('admin.categorias.*') ? 'bg-slate-800 text-white' : 'text-slate-300'); ?>">
                    <span class="inline-flex h-10 w-10 items-center justify-center rounded-2xl bg-slate-800 text-sky-400">
                        <svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" fill="currentColor" class="h-5 w-5">
                            <path fill-rule="evenodd" d="M5.25 2.25A3 3 0 0 0 2.25 5.25v5.379a3 3 0 0 0 .879 2.121l8.25 8.25a3 3 0 0 0 4.242 0l5.379-5.379a3 3 0 0 0 0-4.242l-8.25-8.25a3 3 0 0 0-2.121-.879H5.25Zm1.5 5.25a1.5 1.5 0 1 0 0-3 1.5 1.5 0 0 0 0 3Z" clip-rule="evenodd" />
                        </svg>
                    </span>
                    Categorías
                </a>
                <a href="<?php echo e(route('admin.pedidos.index')); ?>" class="flex items-center gap-3 rounded-3xl px-4 py-3 transition hover:bg-slate-800/90 <?php echo e(request()->routeIs('admin.pedidos.*') ? 'bg-slate-800 text-white' : 'text-slate-300'); ?>">
                    <span class="inline-flex h-10 w-10 items-center justify-center rounded-2xl bg-slate-800 text-sky-400">
                        <svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" fill="currentColor" class="h-5 w-5">
                            <path fill-rule="evenodd" d="M6 2.25A3.75 3.75 0 0 0 2.25 6v1.5A3.75 3.75 0 0 0 6 11.25h12A3.75 3.75 0 0 0 21.75 7.5V6A3.75 3.75 0 0 0 18 2.25H6ZM6 12.75A3.75 3.75 0 0 0 2.25 16.5V18A3.75 3.75 0 0 0 6 21.75h12A3.75 3.75 0 0 0 21.75 18v-1.5A3.75 3.75 0 0 0 18 12.75H6Z" clip-rule="evenodd" />
                        </svg>
                    </span>
                    Pedidos
                </a>
                <a href="<?php echo e(route('admin.usuarios.index')); ?>" class="flex items-center gap-3 rounded-3xl px-4 py-3 transition hover:bg-slate-800/90 <?php echo e(request()->routeIs('admin.usuarios.*') ? 'bg-slate-800 text-white' : 'text-slate-300'); ?>">
                    <span class="inline-flex h-10 w-10 items-center justify-center rounded-2xl bg-slate-800 text-sky-400">
                        <svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" fill="currentColor" class="h-5 w-5">
                            <path d="M16.5 7.5a4.5 4.5 0 1 1-9 0 4.5 4.5 0 0 1 9 0Z" />
                            <path fill-rule="evenodd" d="M3 20.25a6.75 6.75 0 0 1 13.5 0 .75.75 0 0 1-.75.75h-12a.75.75 0 0 1-.75-.75Z" clip-rule="evenodd" />
                            <path d="M19.5 8.25a3 3 0 1 1-6 0 3 3 0 0 1 6 0Z" />
                            <path fill-rule="evenodd" d="M13.5 20.25c0-1.192.292-2.316.81-3.304a5.25 5.25 0 0 1 9.44 3.304.75.75 0 0 1-.75.75h-8.75a.75.75 0 0 1-.75-.75Z" clip-rule="evenodd" />
                        </svg>
                    </span>
                    Usuarios
                </a>
                <a href="<?php echo e(route('admin.reportes.index')); ?>" class="flex items-center gap-3 rounded-3xl px-4 py-3 transition hover:bg-slate-800/90 <?php echo e(request()->routeIs('admin.reportes.*') ? 'bg-slate-800 text-white' : 'text-slate-300'); ?>">
                    <span class="inline-flex h-10 w-10 items-center justify-center rounded-2xl bg-slate-800 text-sky-400">
                        <svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" fill="currentColor" class="h-5 w-5">
                            <path fill-rule="evenodd" d="M3 3.75A.75.75 0 0 1 3.75 3h16.5a.75.75 0 0 1 0 1.5H19.5v14.25a.75.75 0 0 1-1.5 0V4.5h-3v6.75a.75.75 0 0 1-1.5 0V4.5h-3v9.75a.75.75 0 0 1-1.5 0V4.5h-3v12a.75.75 0 0 1-1.5 0V4.5H3.75A.75.75 0 0 1 3 3.75Z" clip-rule="evenodd" />
                        </svg>
                    </span>
                    Reportes
                </a>
                <a href="<?php echo e(route('admin.configuracion.index')); ?>" class="flex items-center gap-3 rounded-3xl px-4 py-3 transition hover:bg-slate-800/90 <?php echo e(request()->routeIs('admin.configuracion.*') ? 'bg-slate-800 text-white' : 'text-slate-300'); ?>">
                    <span class="inline-flex h-10 w-10 items-center justify-center rounded-2xl bg-slate-800 text-sky-400">
                        <svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" fill="currentColor" class="h-5 w-5">
                            <path fill-rule="evenodd" d="M11.078 2.25c-.217 0-.424.088-.577.245L8.38 4.764a.75.75 0 0 1-.53.22H6.75a.75.75 0 0 0-.75.75v1.1a.75.75 0 0 1-.22.53L3.495 9.501a.75.75 0 0 0-.245.577v3.844c0 .217.088.424.245.577l2.285 2.137a.75.75 0 0 1 .22.53v1.1c0 .414.336.75.75.75h1.1a.75.75 0 0 1 .53.22l2.121 2.269c.153.157.36.245.577.245h1.844c.217 0 .424-.088.577-.245l2.121-2.269a.75.75 0 0 1 .53-.22h1.1c.414 0 .75-.336.75-.75v-1.1a.75.75 0 0 1 .22-.53l2.285-2.137a.75.75 0 0 0 .245-.577v-3.844a.75.75 0 0 0-.245-.577l-2.285-2.137a.75.75 0 0 1-.22-.53v-1.1a.75.75 0 0 0-.75-.75h-1.1a.75.75 0 0 1-.53-.22l-2.121-2.269a.75.75 0 0 0-.577-.245h-1.844Zm.922 6.75a3 3 0 1 0 0 6 3 3 0 0 0 0-6Z" clip-rule="evenodd" />
                        </svg>
                    </span>
                    Configuración
                </a>
                <?php else: ?>
                <?php if($isAdmin): ?>
                <a href="<?php echo e(route('admin.dashboard')); ?>" class="flex items-center gap-3 rounded-3xl px-4 py-3 transition hover:bg-slate-800/90 <?php echo e(request()->routeIs('admin.*') ? 'bg-slate-800 text-white' : 'text-slate-300'); ?>">
                    <span class="inline-flex h-10 w-10 items-center justify-center rounded-2xl bg-slate-800 text-sky-400">
                        <svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" fill="currentColor" class="h-5 w-5">
                            <path d="M11.47 3.84a.75.75 0 0 1 1.06 0l7.5 7.5a.75.75 0 1 1-1.06 1.06l-.97-.97v7.32a2.25 2.25 0 0 1-2.25 2.25h-3.75a.75.75 0 0 1-.75-.75v-4.5a.75.75 0 0 0-.75-.75h-1.5a.75.75 0 0 0-.75.75v4.5a.75.75 0 0 1-.75.75H8.25A2.25 2.25 0 0 1 6 18.75v-7.32l-.97.97a.75.75 0 0 1-1.06-1.06l7.5-7.5Z" />
                        </svg>
                    </span>
                    Panel admin
                </a>
                <?php endif; ?>
                <a href="<?php echo e(route('home')); ?>" class="flex items-center gap-3 rounded-3xl px-4 py-3 transition hover:bg-slate-800/90 <?php echo e(request()->routeIs('home') ? 'bg-slate-800 text-white' : 'text-slate-300'); ?>">
                    <span class="inline-flex h-10 w-10 items-center justify-center rounded-2xl bg-slate-800 text-sky-400">
                        <svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" fill="currentColor" class="h-5 w-5">
                            <path d="M11.47 3.84a.75.75 0 0 1 1.06 0l7.5 7.5a.75.75 0 1 1-1.06 1.06l-.97-.97v7.32a2.25 2.25 0 0 1-2.25 2.25h-3.75a.75.75 0 0 1-.75-.75v-4.5a.75.75 0 0 0-.75-.75h-1.5a.75.75 0 0 0-.75.75v4.5a.75.75 0 0 1-.75.75H8.25A2.25 2.25 0 0 1 6 18.75v-7.32l-.97.97a.75.75 0 0 1-1.06-1.06l7.5-7.5Z" />
                        </svg>
                    </span>
                    Inicio
                </a>
                <a href="<?php echo e(route('videojuegos.index')); ?>" class="flex items-center gap-3 rounded-3xl px-4 py-3 transition hover:bg-slate-800/90 <?php echo e(request()->routeIs('videojuegos.*') ? 'bg-slate-800 text-white' : 'text-slate-300'); ?>">
                    <span class="inline-flex h-10 w-10 items-center justify-center rounded-2xl bg-slate-800 text-sky-400">
                        <svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" fill="currentColor" class="h-5 w-5">
                            <path fill-rule="evenodd" d="M7.5 3.75A3.75 3.75 0 0 0 3.75 7.5v9A3.75 3.75 0 0 0 7.5 20.25h9A3.75 3.75 0 0 0 20.25 16.5v-9A3.75 3.75 0 0 0 16.5 3.75h-9ZM9 9a.75.75 0 0 1 .75-.75h.5V7.5a.75.75 0 0 1 1.5 0v.75h.5V7.5a.75.75 0 0 1 1.5 0v.75h.5A.75.75 0 0 1 15 9v.5h.75a.75.75 0 0 1 0 1.5H15v.5a.75.75 0 0 1-.75.75h-.5v.75a.75.75 0 0 1-1.5 0v-.75h-.5v.75a.75.75 0 0 1-1.5 0v-.75h-.5A.75.75 0 0 1 9 11.5V11H8.25a.75.75 0 0 1 0-1.5H9V9Z" clip-rule="evenodd" />
                        </svg>
                    </span>
                    Videojuegos
                </a>
                <a href="<?php echo e(route('carrito.index')); ?>" class="flex items-center gap-3 rounded-3xl px-4 py-3 transition hover:bg-slate-800/90 <?php echo e(request()->routeIs('carrito.*') ? 'bg-slate-800 text-white' : 'text-slate-300'); ?>">
                    <span class="inline-flex h-10 w-10 items-center justify-center rounded-2xl bg-slate-800 text-sky-400">
                        <svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" fill="currentColor" class="h-5 w-5">
                            <path fill-rule="evenodd" d="M7.5 5.25a.75.75 0 0 1 .75-.75h.995a.75.75 0 0 1 .728.568l.24.96h9.037a.75.75 0 0 1 .73.938l-1.5 6a.75.75 0 0 1-.73.562H9.443l.145.58a.75.75 0 0 0 .728.57h7.434a.75.75 0 0 1 0 1.5h-7.434a2.25 2.25 0 0 1-2.184-1.706L6.27 6.75H5.25a.75.75 0 0 1-.75-.75Zm4.5 13.5a1.5 1.5 0 1 0 0 3 1.5 1.5 0 0 0 0-3Zm6 0a1.5 1.5 0 1 0 0 3 1.5 1.5 0 0 0 0-3Z" clip-rule="evenodd" />
                        </svg>
                    </span>
                    Carrito
                </a>
                <?php endif; ?>
            </nav>
        </aside>

        <div class="flex-1">
            <header class="sticky top-0 z-20 border-b border-slate-800 bg-slate-950/95 px-4 py-4 backdrop-blur-sm md:px-6">
                <div class="flex flex-col gap-4 md:flex-row md:items-center md:justify-between">
                    <div>
                        <p class="text-sm uppercase tracking-[0.3em] text-sky-400"><?php echo e($showAdminMenu ? 'Panel administrativo' : 'Tienda'); ?></p>
                        <h1 class="text-3xl font-semibold text-white">Bienvenido de nuevo, <?php echo e(auth()->user()?->name ?? 'Invitado'); ?></h1>
                    </div>
                    <div class="flex flex-col gap-3 sm:flex-row sm:items-center">
                        <form action="<?php echo e($showAdminMenu ? route('admin.videojuegos.index') : route('home')); ?>" method="GET" class="flex w-full max-w-xl items-center gap-2 rounded-3xl border border-slate-800 bg-slate-900/90 px-3 py-2 shadow-sm shadow-slate-950/20 sm:w-auto">
                            <input name="buscar" type="search" placeholder="<?php echo e($showAdminMenu ? 'Buscar videojuegos...' : 'Buscar en la tienda...'); ?>" value="<?php echo e(request('buscar')); ?>" class="w-full bg-transparent text-sm text-slate-100 outline-none placeholder:text-slate-500" />
                            <button type="submit" class="rounded-2xl bg-sky-500 px-4 py-2 text-sm font-semibold text-slate-950 transition hover:bg-sky-400">Buscar</button>
                        </form>

                        <?php if(auth()->check()): ?>
                            <div class="flex items-center gap-3 rounded-3xl border border-slate-800 bg-slate-900/90 px-4 py-2">
                                <div class="flex h-11 w-11 items-center justify-center rounded-full bg-slate-800 text-sm font-semibold uppercase text-sky-300">
                                    <?php echo e(auth()->user()?->name ? substr(auth()->user()->name, 0, 1) : 'U'); ?>

                                </div>
                                <div class="min-w-0">
                                    <p class="text-sm font-medium text-white"><?php echo e(auth()->user()?->name); ?></p>
                                    <p class="text-xs text-slate-500"><?php echo e($showAdminMenu ? 'Administrador' : 'Cliente'); ?></p>
                                </div>
                                <form method="POST" action="<?php echo e(route('logout')); ?>" class="ml-auto">
                                    <?php echo csrf_field(); ?>
                                    <button type="submit" class="rounded-2xl bg-rose-500 px-3 py-2 text-xs font-semibold uppercase tracking-[0.2em] text-white transition hover:bg-rose-400">Salir</button>
                                </form>
                            </div>
                        <?php endif; ?>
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
<?php /**PATH C:\Users\ASUS\Desktop\paraange\Proyecto-S.I-\resources\views/layouts/app.blade.php ENDPATH**/ ?>