<?php $__env->startSection('content'); ?>
    <div class="space-y-6">
        <div id="notice" class="notice" role="status"></div>
        <section class="overflow-hidden bg-white shadow-sm sm:rounded-lg">
            <div class="space-y-5 p-6 text-gray-900">
                <div class="flex flex-col gap-4 sm:flex-row sm:items-center sm:justify-between">
                    <div>
                        <h2 class="text-lg font-medium">Koleksi Buku</h2>
                        <p class="mt-1 text-sm text-gray-600">Cari dan kelola buku perpustakaan.</p>
                    </div>
                    <label class="flex items-center gap-2">
                        <span class="text-sm text-gray-600">Cari</span>
                        <input id="book-search" type="search" class="book-input" placeholder="Judul, penulis, kategori">
                    </label>
                </div>
                <div class="overflow-x-auto">
                    <table class="library-table">
                        <thead><tr><th>Kode</th><th>Judul buku</th><th>Penulis</th><th>Kategori</th><th>Stok</th><th>Aksi</th></tr></thead>
                        <tbody id="book-rows"><tr><td colspan="6" class="empty-state">Memuat koleksi buku...</td></tr></tbody>
                    </table>
                </div>
                <p class="text-sm text-gray-500">Jumlah buku: <span id="book-count">0</span></p>
            </div>
        </section>

        <section class="overflow-hidden bg-white shadow-sm sm:rounded-lg">
            <div class="p-6 text-gray-900">
                <h2 id="form-title" class="text-lg font-medium">Tambah Buku</h2>
                <p class="mt-1 text-sm text-gray-600">Petugas dapat menambahkan buku. Hanya Admin yang dapat mengubah dan menghapus.</p>
                <form id="book-form" class="mt-5 grid gap-4 sm:grid-cols-2" data-store-url="<?php echo e(route('buku.store')); ?>" data-update-base="<?php echo e(url('/buku')); ?>" data-role="<?php echo e(auth()->user()->role); ?>">
                    <input type="hidden" id="book-id">
                    <label class="field-label">Kode buku
                        <input class="book-input" id="kode_buku" name="kode_buku" maxlength="20" placeholder="Contoh: BK-011" required>
                    </label>
                    <label class="field-label">Judul
                        <input class="book-input" id="judul" name="judul" maxlength="150" placeholder="Judul buku" required>
                    </label>
                    <label class="field-label">Penulis
                        <input class="book-input" id="penulis" name="penulis" maxlength="100" placeholder="Nama penulis" required>
                    </label>
                    <label class="field-label">Kategori
                        <input class="book-input" id="kategori" name="kategori" maxlength="50" placeholder="Kategori buku" required>
                    </label>
                    <label class="field-label">Stok
                        <input class="book-input" id="stok" name="stok" type="number" min="0" step="1" placeholder="0" required>
                    </label>
                    <div class="flex items-end gap-2">
                        <button class="rounded-md bg-gray-800 px-4 py-2 text-sm text-white hover:bg-gray-700" id="save-book">Simpan Buku</button>
                        <button class="hidden rounded-md bg-gray-200 px-4 py-2 text-sm text-gray-800 hover:bg-gray-300" type="button" id="cancel-edit">Batal</button>
                    </div>
                </form>
            </div>
        </section>
    </div>
    <script src="<?php echo e(asset('js/books.js')); ?>" defer></script>
<?php $__env->stopSection(); ?>

<?php echo $__env->make('layouts.app', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?><?php /**PATH C:\xampp\htdocs\PABW04\tugas_08\Modules\Perpustakaan\resources\views\index.blade.php ENDPATH**/ ?>