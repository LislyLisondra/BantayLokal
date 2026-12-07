<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;

class EnsureRole
{
    public function handle(Request $request, Closure $next, string $role): Response
    {
        $user = $request->user();

        if (! $user) {
            return redirect()->route('login');
        }

        // Wrong role: send them to their own home instead of showing the page.
        if ($user->role !== $role) {
            return redirect()->to(self::homeFor($user));
        }

        return $next($request);
    }

    public static function homeFor($user): string
    {
        return $user->role === 'admin' ? route('dashboard') : route('portal.incidents');
    }
}