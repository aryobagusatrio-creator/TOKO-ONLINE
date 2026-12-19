<?php
namespace App\Http\Controllers;
use App\Models\User;
use App\Helpers\ImageHelper;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;
class UserController extends Controller {
    public function index() { return view('backend.v_user.index',['rows'=>User::latest()->get()]); }
    public function create() { return view('backend.v_user.form',['row'=>new User]); }
    public function edit(User $user) { $this->canManage($user); return view('backend.v_user.form',['row'=>$user]); }
    private function canManage(User $user): void { abort_if((string)auth()->user()->role!=='1' && (string)$user->role==='1',403); }
    private function data(Request $request, ?User $user=null): array {
        $roles=(string)auth()->user()->role==='1' ? ['0','1','2'] : ['0','2'];
        $data=$request->validate(['nama'=>'required|string|max:255','email'=>['required','email','max:255',Rule::unique('user','email')->ignore($user?->id)],'role'=>['required',Rule::in($roles)],'status'=>'required|boolean','hp'=>'required|regex:/^[0-9]{10,13}$/','password'=>[$user?'nullable':'required','string','min:8','confirmed'],'foto'=>'nullable|image|mimes:jpeg,png,webp|max:4096|dimensions:max_width=5000,max_height=5000']);
        if ($user && $user->id===auth()->id() && (!$data['status'] || (string)$data['role']!==(string)$user->role)) abort(422,'Anda tidak dapat menonaktifkan atau mengubah role akun sendiri.');
        if (empty($data['password'])) unset($data['password']);
        unset($data['foto']); if ($request->hasFile('foto')) $data['foto']=ImageHelper::upload($request->file('foto'));
        return $data;
    }
    public function store(Request $request) { User::create($this->data($request)); return redirect()->route('backend.user.index')->with('success','User berhasil ditambahkan.'); }
    public function update(Request $request,User $user) {
        $this->canManage($user); $old=$user->foto; $data=$this->data($request,$user); $user->update($data);
        if (isset($data['foto'])) ImageHelper::delete($old);
        return redirect()->route('backend.user.index')->with('success','User berhasil diperbarui.');
    }
    public function destroy(User $user) {
        $this->canManage($user); if ($user->id===auth()->id() || $user->produk()->exists()) return back()->with('error','User tidak dapat dihapus karena sedang digunakan atau memiliki produk.');
        $photo=$user->foto; $user->delete(); ImageHelper::delete($photo); return back()->with('success','User berhasil dihapus.');
    }
}
