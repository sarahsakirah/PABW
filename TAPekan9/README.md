# SiPustaka HMVC React

Aplikasi perpustakaan kampus dengan Laravel 12, React, Inertia, dan modul HMVC.

## Menjalankan di XAMPP

1. Aktifkan Apache dan MySQL dari XAMPP Control Panel. Konfigurasi XAMPP saat ini memakai MySQL port `8111`; `.env` proyek sudah diarahkan ke `db_sipustaka_ta9` pada port tersebut.
2. Buka `http://localhost/PABW04/TAPekan9/public`.
3. Jika tabel proyek baru perlu dibuat, jalankan dari terminal pada folder ini:

   ```powershell
   php artisan migrate --seed
   php artisan storage:link
   ```

   Untuk memperbarui aset React setelah mengubah halaman:

   ```powershell
   npm run build
   ```

Database `db_sipustaka_ta9` dipakai khusus untuk TApekan9; migrasi dan seeder telah dijalankan. Salinan database sebelumnya tersimpan di `database/db_sipustaka_before_rebuild.sql`.

## Akun awal

| Role | Email | Password |
| --- | --- | --- |
| Admin | `admin@sipustaka.test` | `password` |
| Anggota | `user@sipustaka.test` | `password` |

Seeder membuat lima contoh buku. Pendaftaran mandiri selalu membuat akun dengan role `user`.

## Modul

- **Buku**: Inertia CRUD untuk admin, daftar baca saja untuk anggota, pencarian, dan pagination.
- **Peminjaman**: CRUD memakai `fetch()` dan FormData tanpa navigasi halaman; lampiran JPG, PNG, atau PDF maksimal 2 MB disimpan di `storage/app/public/bukti-peminjaman` dan kolom `peminjamans.bukti_path`.
- **Manajemen pengguna**: hanya admin; admin tidak dapat menghapus atau menurunkan role akunnya sendiri.
- Semua halaman data memerlukan login. Route admin memakai middleware `role:admin`.

## Bukti untuk laporan

- Untuk bukti AJAX, login lalu buka Peminjaman, lakukan tambah atau ubah, dan ambil tangkapan layar DevTools **Network → Fetch/XHR**.
- Untuk bukti upload, simpan lampiran lalu tampilkan isi `storage/app/public/bukti-peminjaman` dan nilai `bukti_path` pada tabel `peminjamans` di phpMyAdmin.
- Login sebagai anggota lalu buka `/pengguna` untuk menunjukkan halaman khusus admin menghasilkan HTTP 403.
