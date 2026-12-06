<?php
namespace Modules\Buku\Http\Requests;
use Illuminate\Foundation\Http\FormRequest;
class BookRequest extends FormRequest {
 public function authorize(): bool { return $this->user()?->role==='admin'; }
 public function rules(): array { return ['judul'=>['required','string','max:255'],'penulis'=>['required','string','max:255'],'penerbit'=>['required','string','max:255'],'tahun_terbit'=>['required','integer','min:1000','max:'.(date('Y')+1)],'stok'=>['required','integer','min:0']]; }
 public function messages(): array { return ['required'=>':attribute wajib diisi.','integer'=>':attribute harus berupa angka.','min'=>':attribute minimal :min.','max'=>':attribute maksimal :max karakter.']; }
}
