<?php
namespace Modules\UserManagement\Http\Requests;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;
class UpdateUserRequest extends FormRequest {public function authorize():bool{return $this->user()?->role==='admin';}public function rules():array{$self=$this->user()?->is($this->route('user'));return ['name'=>['required','string','max:255'],'email'=>['required','email','max:255',Rule::unique('users')->ignore($this->route('user')->id)],'password'=>['nullable','string','min:8'],'role'=>['required',Rule::in(['admin','user']),$self&&$this->input('role')!=='admin'?'in:admin': 'in:admin,user']];}public function messages():array{return ['role.in'=>'Anda tidak dapat menurunkan role akun sendiri.'];}}
