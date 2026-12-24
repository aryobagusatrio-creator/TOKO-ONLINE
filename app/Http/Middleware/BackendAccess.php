<?php
namespace App\Http\Middleware;
use Closure;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use App\Models\Pesanan;
class BackendAccess {
    public function handle(Request $request, Closure $next) {
        if (!$request->user()->status) { Auth::logout(); $request->session()->invalidate(); $request->session()->regenerateToken(); return redirect()->route('login')->withErrors(['email'=>'Status user tidak aktif.']); }
        abort_unless(in_array((string)$request->user()->role,['0','1'],true),403);
        if ((string)$request->user()->role==='0') {
            $request->user()->forceFill(['last_seen_at'=>now()])->saveQuietly();
            Pesanan::whereNull('staff_id')->update(['staff_id'=>$request->user()->id]);
        }
        return $next($request);
    }
}
