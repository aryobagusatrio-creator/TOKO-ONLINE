<?php
namespace App\Http\Controllers;
use App\Models\{User,LogAktivitas};
use App\Helpers\ImageHelper;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;
class UserController extends Controller {
    public function index() { return view('backend.v_user.index',['rows'=>User::latest()->get()]); }
    public function create() { $this->onlySuperAdmin(); return view('backend.v_user.form',['row'=>new User]); }
    public function edit(User $user) { $this->onlySuperAdmin(); return view('backend.v_user.form',['row'=>$user]); }
    private function onlySuperAdmin(): void { abort_unless((string)auth()->user()->role==='1',403,'Hanya Super Admin yang dapat mengelola data user.'); }
    private function data(Request $request, ?User $user=null): array {
        $roles=['0','1','2'];
        $targetRole=(string)$request->input('role',$user?->role??'0');
        $isPetugas=in_array($targetRole,['0','1'],true);
        $fotoRequired=$isPetugas && (!$user || !$user->foto);
        $data=$request->validate(['nama'=>'required|string|max:255','email'=>['required','email','max:255',Rule::unique('user','email')->ignore($user?->id)],'role'=>['required',Rule::in($roles)],'status'=>'required|boolean','hp'=>'required|regex:/^[0-9]{10,13}$/','alamat'=>'nullable|string|max:500','password'=>[$user?'nullable':'required','string','min:8','confirmed'],'foto'=>[$fotoRequired?'required':'nullable','image','mimes:jpeg,png,webp','max:4096','dimensions:max_width=5000,max_height=5000']]);
        if ($user && $user->id===auth()->id() && (!$data['status'] || (string)$data['role']!==(string)$user->role)) abort(422,'Anda tidak dapat menonaktifkan atau mengubah role akun sendiri.');
        if (empty($data['password'])) unset($data['password']);
        unset($data['foto']); if ($request->hasFile('foto')) $data['foto']=ImageHelper::upload($request->file('foto'));
        return $data;
    }
    public function store(Request $request) {
        $this->onlySuperAdmin();
        $u=User::create($this->data($request));
        LogAktivitas::catat('User','Tambah User','Menambahkan user "'.$u->nama.'" ('.$u->email.', role: '.$u->role_label.').');
        return redirect()->route('backend.user.index')->with('success','User berhasil ditambahkan.');
    }
    public function update(Request $request,User $user) {
        $this->onlySuperAdmin(); $old=$user->foto; $data=$this->data($request,$user); $user->update($data);
        if (isset($data['foto'])) ImageHelper::delete($old);
        LogAktivitas::catat('User','Ubah User','Memperbarui user "'.$user->nama.'" ('.$user->email.', role: '.$user->role_label.').');
        return redirect()->route('backend.user.index')->with('success','User berhasil diperbarui.');
    }
    public function destroy(User $user) {
        $this->onlySuperAdmin(); if ($user->id===auth()->id() || $user->produk()->exists()) return back()->with('error','User tidak dapat dihapus karena sedang digunakan atau memiliki produk.');
        $nama=$user->nama; $email=$user->email; $photo=$user->foto; $user->delete(); ImageHelper::delete($photo);
        LogAktivitas::catat('User','Hapus User','Menghapus user "'.$nama.'" ('.$email.').');
        return back()->with('success','User berhasil dihapus.');
    }
}
