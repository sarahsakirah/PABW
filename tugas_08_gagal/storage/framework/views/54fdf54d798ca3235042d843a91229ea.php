<!DOCTYPE html>
<html lang="<?php echo e(str_replace('_', '-', app()->getLocale())); ?>">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="csrf-token" content="<?php echo e(csrf_token()); ?>">
    <title><?php echo e($title ?? 'Perpustakaan Kampus'); ?> - <?php echo e(config('app.name', 'Laravel')); ?></title>
    <?php echo app('Illuminate\Foundation\Vite')(['resources/css/app.css', 'resources/js/app.js']); ?>
</head>
<body class="font-sans antialiased">
    <div class="min-h-screen bg-gray-100">
        <nav class="border-b border-gray-100 bg-white">
            <div class="mx-auto flex max-w-7xl flex-col gap-3 px-4 py-3 sm:flex-row sm:items-center sm:justify-between sm:px-6 lg:px-8">
                <div class="flex flex-wrap items-center gap-x-8 gap-y-2">
                    <a href="<?php echo e(route('dashboard')); ?>" class="text-lg font-semibold text-gray-800">Pustaka</a>
                    <a href="<?php echo e(route('dashboard')); ?>" class="text-sm text-gray-700 hover:text-gray-900">Dashboard</a>
                    <a href="<?php echo e(route('buku.index')); ?>" class="text-sm text-gray-700 hover:text-gray-900">Data Buku</a>
                </div>
                <div class="flex items-center gap-4 text-sm text-gray-600">
                    <span><?php echo e(auth()->user()->name); ?> <span class="role-chip">(<?php echo e(ucfirst(auth()->user()->role)); ?>)</span></span>
                    <form method="POST" action="<?php echo e(route('logout')); ?>">
                        <?php echo csrf_field(); ?>
                        <button class="rounded-md px-3 py-2 text-sm text-gray-700 hover:bg-gray-100">Log Out</button>
                    </form>
                </div>
            </div>
        </nav>
        <header class="bg-white shadow">
            <div class="mx-auto max-w-7xl px-4 py-6 sm:px-6 lg:px-8">
                <h1 class="text-xl font-semibold leading-tight text-gray-800"><?php echo e($title ?? 'Perpustakaan Kampus'); ?></h1>
            </div>
        </header>
        <main class="py-8 sm:py-12">
            <div class="mx-auto max-w-7xl space-y-6 px-4 sm:px-6 lg:px-8">
                <?php echo $__env->yieldContent('content'); ?>
            </div>
        </main>
    </div>
</body>
</html>
<?php /**PATH C:\xampp\htdocs\PABW04\tugas_08\resources\views\layouts\app.blade.php ENDPATH**/ ?>