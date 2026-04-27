<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;

class EnsureRole
{
    /**
     * Izinkan satu atau beberapa role, dipisah dengan | (contoh: role:admin|kasir).
     */
    public function handle(Request $request, Closure $next, string ...$roleTokens): Response
    {
        $user = $request->user();
        if (! $user) {
            abort(403);
        }

        $allowed = [];
        foreach ($roleTokens as $token) {
            foreach (explode('|', $token) as $part) {
                $part = trim($part);
                if ($part !== '') {
                    $allowed[] = $part;
                }
            }
        }
        $allowed = array_values(array_unique($allowed));

        if ($allowed === []) {
            abort(500, 'Middleware role: daftar role kosong.');
        }

        if (! in_array($user->role, $allowed, true)) {
            if ($user->role === 'kasir') {
                return redirect()->route('kasir.dashboard')->with('error', 'Anda tidak memiliki akses ke area tersebut.');
            }

            abort(403, 'Akses tidak diizinkan. Role: '.$user->role);
        }

        return $next($request);
    }
}