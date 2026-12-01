<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;

class RoleMiddleware
{
    public function handle(Request $request, Closure $next, string $role): Response
    {
        $user = $request->user();

        abort_unless($user && $user->role === $role, 403);

        if ($role === 'penyewa' && $user->account_status !== 'approved') {
            return redirect()->route('penyewa.status')
                ->with('error', 'Akun Anda belum disetujui admin.');
        }

        return $next($request);
    }
}
