<?php
namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class CekPeran
{
    public function handle(Request $request, Closure $next, ...$perans)
    {
        // Jika user belum login atau perannya tidak ada dalam daftar yang diizinkan
        if (!Auth::check()) {
            abort(403, 'Anda tidak memiliki akses ke halaman ini.');
        }

        $peran = Auth::user()->peran;
        if ($peran !== 'superadmin' && !in_array($peran, $perans, true)) {
            abort(403, 'Anda tidak memiliki akses ke halaman ini.');
        }

        return $next($request);
    }
}