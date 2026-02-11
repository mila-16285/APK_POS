<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;

class RoleMiddleware
{
    public function handle(Request $request, Closure $next, ...$roles): Response
    {
        // cek user jika belum login
        if (!$request->user()) {
            return redirect()->route('login')
                ->withErrors(['message' => 'Silakan login terlebih dahulu.']);
        }

        // 🔧 FIX: samakan huruf kecil
        $userRole = strtolower($request->user()->role?->name);

        // Jika role user tidak sesuai route yang diminta
        $roles = array_map('strtolower', $roles);

        if (!in_array($userRole, $roles)) {
            abort(403, 'Unauthorized');
        }

        return $next($request);
    }
}
