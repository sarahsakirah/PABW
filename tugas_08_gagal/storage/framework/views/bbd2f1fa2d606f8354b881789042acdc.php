<?php $__env->startSection('content'); ?>
<section class="overflow-hidden bg-white shadow-sm sm:rounded-lg">
    <div class="space-y-4 p-6 text-gray-900">
        <h2 class="text-lg font-medium">Selamat datang, <?php echo e(auth()->user()->name); ?></h2>
        <p>Role: <span class="font-medium"><?php echo e(ucfirst(auth()->user()->role)); ?></span></p>
        <div class="grid gap-4 sm:grid-cols-2">
            <div class="rounded-md border border-gray-200 p-4">
                <p class="text-sm text-gray-600">Jumlah judul buku</p>
                <p class="mt-1 text-2xl font-semibold"><?php echo e(number_format($jumlahBuku)); ?></p>
            </div>
            <div class="rounded-md border border-gray-200 p-4">
                <p class="text-sm text-gray-600">Total stok buku</p>
                <p class="mt-1 text-2xl font-semibold"><?php echo e(number_format($jumlahStok)); ?></p>
            </div>
        </div>
        <a href="<?php echo e(route('buku.index')); ?>" class="inline-flex rounded-md bg-gray-800 px-4 py-2 text-sm text-white hover:bg-gray-700">Kelola Data Buku</a>
    </div>
</section>
<?php $__env->stopSection(); ?>

<?php echo $__env->make('layouts.app', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?><?php /**PATH C:\xampp\htdocs\PABW04\tugas_08\resources\views\dashboard.blade.php ENDPATH**/ ?>