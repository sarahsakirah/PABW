<?php
namespace Modules\Buku\Http\Controllers;
use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Inertia\Inertia;
use Modules\Buku\Models\Book;
use Modules\Buku\Http\Requests\BookRequest;
class BukuController extends Controller {
 public function index(Request $request) { $books=Book::query()->when($request->search,fn($q,$s)=>$q->where(fn($q)=>$q->where('judul','like',"%$s%") ->orWhere('penulis','like',"%$s%") ->orWhere('penerbit','like',"%$s%")))->latest()->paginate(8)->withQueryString(); return Inertia::render('Buku/Index',['books'=>$books,'filters'=>$request->only('search')]); }
 public function store(BookRequest $request) { Book::create($request->validated()); return back()->with('success','Buku berhasil ditambahkan.'); }
 public function update(BookRequest $request,Book $book) { $book->update($request->validated()); return back()->with('success','Buku berhasil diperbarui.'); }
 public function destroy(Book $book) { $book->delete(); return back()->with('success','Buku berhasil dihapus.'); }
}
