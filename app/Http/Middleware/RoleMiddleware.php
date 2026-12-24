<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;

class RoleMiddleware
{
    /**
     * Izinkan akses hanya untuk role tertentu.
     * Contoh pemakaian: middleware('role:teacher') atau middleware('role:teacher,admin')
     */
    public function handle(Request $request, Closure $next, string ...$roles): Response
    {
        if (!auth()->check()) {
            return redirect()->route('login');
        }

        $user = auth()->user();
        if ($user->status !== 'active') {
            auth()->logout();
            $request->session()->invalidate();
            $request->session()->regenerateToken();

            return redirect()->route('login')
                ->withErrors(['email' => 'Akun Anda tidak aktif. Hubungi administrator.']);
        }

        $userRole = $user->role;

        if (!in_array($userRole, $roles)) {
            // Redirect ke dashboard sesuai role
            $dashboardMap = [
                'admin'   => 'admin.dashboard',
                'teacher' => 'guru.dashboard',
                'student' => 'murid.dashboard',
            ];

            $route = $dashboardMap[$userRole] ?? 'login';

            return redirect()->route($route)
                ->with('error', 'Anda tidak memiliki akses ke halaman tersebut.');
        }

        return $next($request);
    }
}
