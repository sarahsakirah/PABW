<?php

namespace Modules\Perpustakaan\Database\Seeders;

use Illuminate\Database\Seeder;
use Modules\Perpustakaan\Models\Buku;

class PerpustakaanDatabaseSeeder extends Seeder
{
    public function run(): void
    {
        $books = [
            ['BK-001', 'Laskar Pelangi', 'Andrea Hirata', 'Novel', 8],
            ['BK-002', 'Bumi Manusia', 'Pramoedya Ananta Toer', 'Sastra', 5],
            ['BK-003', 'Pemrograman Web dengan Laravel', 'Eko Kurniawan Khannedy', 'Teknologi', 12],
            ['BK-004', 'Dasar-Dasar Basis Data', 'Abdul Kadir', 'Teknologi', 7],
            ['BK-005', 'Clean Code', 'Robert C. Martin', 'Teknologi', 4],
            ['BK-006', 'Filosofi Teras', 'Henry Manampiring', 'Filsafat', 9],
            ['BK-007', 'Pulang', 'Tere Liye', 'Novel', 6],
            ['BK-008', 'Pengantar Ilmu Perpustakaan', 'Sulistyo-Basuki', 'Pendidikan', 3],
            ['BK-009', 'Algoritma dan Pemrograman', 'Rinaldi Munir', 'Teknologi', 10],
            ['BK-010', 'Sejarah Indonesia Modern', 'M. C. Ricklefs', 'Sejarah', 2],
        ];

        foreach ($books as [$kode, $judul, $penulis, $kategori, $stok]) {
            Buku::updateOrCreate(['kode_buku' => $kode], [
                'judul' => $judul, 'penulis' => $penulis, 'kategori' => $kategori, 'stok' => $stok,
            ]);
        }
    }
}
