<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Symfony\Component\HttpFoundation\Response;

class RedirectIfAuthenticated
{
    /**
     * Redirect user yang sudah login ke dashboard sesuai role-nya.
     * Override dari default Laravel agar tidak mencari route 'dashboard'
     * yang tidak ada.
     */
    public function handle(Request $request, Closure $next, string ...$guards): Response
    {
        $guards = empty($guards) ? [null] : $guards;

        foreach ($guards as $guard) {
            if (Auth::guard($guard)->check()) {
                return redirect($this->redirectTo());
            }
        }

        return $next($request);
    }

    protected function redirectTo(): string
    {
        $role = Auth::user()->role ?? null;

        return match ($role) {
            'admin'   => route('admin.dashboard'),
            'teacher' => route('guru.dashboard'),
            'student' => route('murid.dashboard'),
            default   => route('login'),
        };
    }
}
