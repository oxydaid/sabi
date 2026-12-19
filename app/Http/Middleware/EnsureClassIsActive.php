<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Symfony\Component\HttpFoundation\Response;

class EnsureClassIsActive
{
    public function handle(Request $request, Closure $next): Response
    {
        $class = Auth::user()?->schoolClass;

        if (! $class || $class->is_active) {
            return $next($request);
        }

        Auth::logout();
        $request->session()->invalidate();
        $request->session()->regenerateToken();

        $message = 'Kelasmu sedang ditutup. Tanyakan kepada gurumu.';

        // wantsJson, bukan expectsJson: navigasi halaman di app.js juga terbaca sebagai AJAX.
        if ($request->wantsJson()) {
            return response()->json(['status' => 'error', 'success' => false, 'is_correct' => false, 'title' => 'Kelas Ditutup', 'message' => $message], 403);
        }

        return redirect('/?masuk=1')->withErrors(['kode_kelas' => $message]);
    }
}
