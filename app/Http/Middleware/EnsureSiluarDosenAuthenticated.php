<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Symfony\Component\HttpFoundation\Response;

class EnsureSiluarDosenAuthenticated
{
    public function handle(Request $request, Closure $next): Response
    {
        if (! Auth::check()) {
            return redirect()->route('siluar.login');
        }

        $user = Auth::user();

        if (! $user->is_active) {
            Auth::logout();
            $request->session()->invalidate();
            $request->session()->regenerateToken();

            return redirect()->route('siluar.login')
                ->withErrors(['nidn' => 'Akun Anda sedang dinonaktifkan. Silakan hubungi pengelola SILUAR.']);
        }

        if ($user->isAdminSiluar() || $user->isAdminLppm()) {
            return redirect('/siluar-admin');
        }

        if (! $user->isDosen()) {
            abort(403, 'Akses khusus portal dosen SILUAR.');
        }

        if ($user->must_setup_account || blank($user->email)) {
            $request->session()->put('siluar_pending_activation', [
                'nidn' => $user->nidn,
                'nama' => $user->name,
                'fakultas' => $user->faculty ?? '',
                'prodi' => $user->study_program ?? '',
                'user_id' => $user->id,
                'verified_at' => now()->timestamp,
            ]);

            return redirect()->route('siluar.activate');
        }

        return $next($request);
    }
}
