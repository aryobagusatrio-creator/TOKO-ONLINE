<?php
namespace App\Http\Controllers;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;
use App\Models\User;
class LoginController extends Controller {
    public function index() { return view('backend.v_login.login'); }
    public function authenticate(Request $request) {
        $credentials=$request->validate(['email'=>'required|email','password'=>'required']);
        $user=User::where('email',$credentials['email'])->first();
        if (!$user || !Hash::check($credentials['password'],$user->password)) return back()->withErrors(['email'=>'Login gagal. Email atau password salah.'])->onlyInput('email');
        if (!$user->status) return back()->withErrors(['email'=>'Status user tidak aktif.'])->onlyInput('email');
        if (!in_array((string)$user->role,['0','1'],true)) return back()->withErrors(['email'=>'Akun ini tidak memiliki akses ke panel admin.'])->onlyInput('email');
        Auth::login($user); $request->session()->regenerate();
        return redirect()->intended(route('backend.beranda'));
    }
    public function logout(Request $request) {
        Auth::logout(); $request->session()->invalidate(); $request->session()->regenerateToken(); return redirect()->route('login');
    }
}
