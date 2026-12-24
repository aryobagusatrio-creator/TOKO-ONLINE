<?php
namespace App\Http\Controllers;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;
use App\Models\{User,Pesanan,LogAktivitas};
class LoginController extends Controller {
    public function index() { return view('backend.v_login.login'); }
    public function showRegister() { return view('backend.v_login.register'); }
    public function register(Request $request) {
        $data=$request->validate([
            'nama'=>'required|string|max:255',
            'email'=>'required|email|max:255|unique:user,email',
            'password'=>'required|string|min:8',
            'hp'=>'required|regex:/^[0-9]{10,13}$/',
            'alamat'=>'required|string|max:500',
        ]);
        $data['role']='2';
        $data['status']=true;
        $user=User::create($data);
        LogAktivitas::catat('Auth','Register','Akun customer baru mendaftar: "'.$user->nama.'" ('.$user->email.').',$user->id);
        return redirect()->route('login')->with('success','Registrasi berhasil. Silakan masuk.');
    }
    public function authenticate(Request $request) {
        $credentials=$request->validate(['email'=>'required|email','password'=>'required']);
        $user=User::where('email',$credentials['email'])->first();
        if (!$user || !Hash::check($credentials['password'],$user->password)) return back()->withErrors(['email'=>'Login gagal. Email atau password salah.'])->onlyInput('email');
        if (!$user->status) return back()->withErrors(['email'=>'Status user tidak aktif.'])->onlyInput('email');
        Auth::login($user);
        $request->session()->regenerate();
        if ((string)$user->role==='0') {
            $user->forceFill(['last_seen_at'=>now()])->saveQuietly();
            Pesanan::whereNull('staff_id')->update(['staff_id'=>$user->id]);
        }
        LogAktivitas::catat('Auth','Login','"'.$user->nama.'" ('.$user->role_label.') masuk ke sistem.',$user->id);
        if (in_array((string)$user->role,['0','1'],true)) {
            return redirect()->intended(route('backend.beranda'));
        }
        $intended = $request->session()->pull('url.intended');
        if ($intended && !str_contains($intended, '/backend')) {
            return redirect()->to($intended);
        }
        return redirect()->route('katalog');
    }
    public function logout(Request $request) {
        $user=auth()->user();
        if ($user) {
            if ((string)$user->role==='0') {
                $user->forceFill(['last_seen_at'=>null])->saveQuietly();
            }
            LogAktivitas::catat('Auth','Logout','"'.$user->nama.'" ('.$user->role_label.') keluar dari sistem.',$user->id);
        }
        $isPetugas = $request->routeIs('backend.logout');
        Auth::logout(); $request->session()->invalidate(); $request->session()->regenerateToken();
        return redirect()->route($isPetugas ? 'login' : 'katalog');
    }
}
