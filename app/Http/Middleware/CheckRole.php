<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;

class CheckRole
{
    /**
     * Handle an incoming request.
     *
     * @param  Closure(Request): (Response)  $next
     */
   public function handle(Request $request, Closure $next, $role)
{
    // Cek apakah user sudah login DAN perannya sesuai
    if (auth()->check() && auth()->user()->role == $role) {
        return $next($request);
    }

    // Jika user biasa mencoba masuk ke admin, lempar ke katalog
    return redirect('/')->with('error', 'Anda tidak memiliki akses ke halaman tersebut.');
}
}
