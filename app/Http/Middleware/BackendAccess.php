<?php
namespace App\Http\Middleware;
use Closure;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
class BackendAccess {
    public function handle(Request $request, Closure $next) {
        if (!$request->user()->status) { Auth::logout(); $request->session()->invalidate(); $request->session()->regenerateToken(); return redirect()->route('login')->withErrors(['email'=>'Status user tidak aktif.']); }
        abort_unless(in_array((string)$request->user()->role,['0','1'],true),403);
        return $next($request);
    }
}
