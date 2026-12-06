<?php
namespace Modules\Peminjaman\Http\Controllers;
use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;
use Modules\Peminjaman\Models\Peminjaman;
use Modules\Peminjaman\Http\Requests\PeminjamanRequest;
class PeminjamanController extends Controller {
 public function index(Request $request){$items=Peminjaman::query()->when($request->search,fn($q,$s)=>$q->where(fn($filter)=>$filter->where('nama_peminjam','like',"%$s%") ->orWhere('judul_buku','like',"%$s%")))->latest()->paginate(8);return response()->json($items);}
 public function store(PeminjamanRequest $request){$data=$request->validated();if($request->hasFile('bukti'))$data['bukti_path']=$request->file('bukti')->store('bukti-peminjaman','public');unset($data['bukti']);$item=Peminjaman::create($data);return response()->json(['message'=>'Peminjaman berhasil ditambahkan.','item'=>$item],201);}
 public function update(PeminjamanRequest $request,Peminjaman $peminjaman){$data=$request->validated();$oldPath=$peminjaman->bukti_path;if($request->hasFile('bukti'))$data['bukti_path']=$request->file('bukti')->store('bukti-peminjaman','public');unset($data['bukti']);$peminjaman->update($data);if(isset($data['bukti_path'])&&$oldPath)Storage::disk('public')->delete($oldPath);return response()->json(['message'=>'Peminjaman berhasil diperbarui.','item'=>$peminjaman]);}
 public function destroy(Peminjaman $peminjaman){if($peminjaman->bukti_path)Storage::disk('public')->delete($peminjaman->bukti_path);$peminjaman->delete();return response()->json(['message'=>'Peminjaman berhasil dihapus.']);}
}
