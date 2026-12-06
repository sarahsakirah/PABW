<?php

namespace Database\Seeders;

// use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

class DatabaseSeeder extends Seeder
{
    /**
     * Seed the application's database.
     */
    public function run(): void
    {
        \App\Models\User::updateOrCreate(['email' => 'admin@sipustaka.test'], ['name' => 'Admin SiPustaka', 'password' => 'password', 'role' => 'admin']);
        \App\Models\User::updateOrCreate(['email' => 'user@sipustaka.test'], ['name' => 'Anggota SiPustaka', 'password' => 'password', 'role' => 'user']);
        foreach ([['Laskar Pelangi','Andrea Hirata','Bentang Pustaka',2005,8],['Bumi','Tere Liye','Gramedia Pustaka Utama',2014,5],['Negeri 5 Menara','Ahmad Fuadi','Gramedia Pustaka Utama',2009,6],['Laut Bercerita','Leila S. Chudori','Kepustakaan Populer Gramedia',2017,4],['Atomic Habits','James Clear','Gramedia Pustaka Utama',2018,7]] as [$judul,$penulis,$penerbit,$tahun,$stok]) { \Modules\Buku\Models\Book::firstOrCreate(['judul'=>$judul],['penulis'=>$penulis,'penerbit'=>$penerbit,'tahun_terbit'=>$tahun,'stok'=>$stok]); }

    }
}
