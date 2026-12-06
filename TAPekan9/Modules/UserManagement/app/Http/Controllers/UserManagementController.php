<?php
namespace Modules\UserManagement\Http\Controllers;
use App\Http\Controllers\Controller;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;
use Inertia\Inertia;
use Modules\UserManagement\Http\Requests\StoreUserRequest;
use Modules\UserManagement\Http\Requests\UpdateUserRequest;
class UserManagementController extends Controller {
 public function index(Request $request){$users=User::query()->when($request->search,fn($q,$s)=>$q->where(fn($filter)=>$filter->where('name','like',"%$s%") ->orWhere('email','like',"%$s%")))->orderBy('name')->paginate(10)->withQueryString();return Inertia::render('UserManagement/Index',['users'=>$users,'filters'=>$request->only('search')]);}
 public function store(StoreUserRequest $request){$data=$request->validated();$data['password']=Hash::make($data['password']);User::create($data);return back()->with('success','Akun berhasil ditambahkan.');}
 public function update(UpdateUserRequest $request,User $user){$data=$request->validated();if(empty($data['password']))unset($data['password']);else $data['password']=Hash::make($data['password']);$user->update($data);return back()->with('success','Akun berhasil diperbarui.');}
 public function destroy(Request $request,User $user){abort_if($request->user()->is($user),403,'Anda tidak dapat menghapus akun sendiri.');$user->delete();return back()->with('success','Akun berhasil dihapus.');}
}
