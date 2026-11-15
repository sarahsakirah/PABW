<?php

namespace Database\Seeders;

use App\Models\User;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

class DatabaseSeeder extends Seeder
{
    use WithoutModelEvents;

    /**
     * Seed the application's database.
     */
    public function run(): void
    {
        // User::factory(10)->create();

        User::updateOrCreate(['email' => 'admin@perpustakaan.test'], [
            'name' => 'Administrator', 'role' => 'admin', 'password' => 'password',
        ]);

        User::updateOrCreate(['email' => 'petugas@perpustakaan.test'], [
            'name' => 'Petugas Perpustakaan', 'role' => 'petugas', 'password' => 'password',
        ]);

        $this->call(\Modules\Perpustakaan\Database\Seeders\PerpustakaanDatabaseSeeder::class);
    }
}
