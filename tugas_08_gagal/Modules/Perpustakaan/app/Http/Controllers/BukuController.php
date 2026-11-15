<?php

namespace Modules\Perpustakaan\Http\Controllers;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;
use Modules\Perpustakaan\Models\Buku;

class BukuController extends Controller
{
    public function index()
    {
        return view('perpustakaan::index', ['title' => 'Data Buku']);
    }

    public function data(Request $request)
    {
        $query = Buku::query()->orderBy('judul');
        if ($search = trim((string) $request->query('q'))) {
            $query->where(fn ($builder) => $builder
                ->where('kode_buku', 'like', '%'.$search.'%')
                ->orWhere('judul', 'like', '%'.$search.'%')
                ->orWhere('penulis', 'like', '%'.$search.'%')
                ->orWhere('kategori', 'like', '%'.$search.'%'));
        }

        return response()->json(['data' => $query->get()]);
    }

    public function store(Request $request)
    {
        $data = $this->validated($request);
        $book = Buku::create($data);
        return response()->json(['message' => 'Buku berhasil ditambahkan.', 'data' => $book], 201);
    }

    public function update(Request $request, Buku $buku)
    {
        abort_unless($request->user()->role === 'admin', 403, 'Hanya admin yang dapat mengubah buku.');
        $buku->update($this->validated($request, $buku));
        return response()->json(['message' => 'Data buku berhasil diperbarui.', 'data' => $buku]);
    }

    public function destroy(Request $request, Buku $buku)
    {
        abort_unless($request->user()->role === 'admin', 403, 'Hanya admin yang dapat menghapus buku.');
        $buku->delete();
        return response()->json(['message' => 'Buku berhasil dihapus.']);
    }

    private function validated(Request $request, ?Buku $buku = null): array
    {
        return $request->validate([
            'kode_buku' => ['required', 'string', 'max:20', Rule::unique('bukus', 'kode_buku')->ignore($buku?->id)],
            'judul' => ['required', 'string', 'max:150'],
            'penulis' => ['required', 'string', 'max:100'],
            'kategori' => ['required', 'string', 'max:50'],
            'stok' => ['required', 'integer', 'min:0'],
        ], [
            'kode_buku.unique' => 'Kode buku sudah digunakan.',
            'stok.min' => 'Stok tidak boleh negatif.',
        ]);
    }
}
