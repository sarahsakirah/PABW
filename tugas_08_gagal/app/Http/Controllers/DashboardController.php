<?php

namespace App\Http\Controllers;

use Modules\Perpustakaan\Models\Buku;

class DashboardController extends Controller
{
    public function __invoke()
    {
        return view('dashboard', [
            'title' => 'Dashboard',
            'jumlahBuku' => Buku::count(),
            'jumlahStok' => Buku::sum('stok'),
        ]);
    }
}
