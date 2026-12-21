<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Symfony\Component\HttpFoundation\Response;

class EnsureActiveAccount
{
    public function handle(Request $request, Closure $next): Response
    {
        if (Auth::check()) {
            $user = Auth::user();

            // Administrators are protected from accidental suspension.
            if (!$user->is_admin && $user->is_suspended) {
                Auth::logout();

                $request->session()->invalidate();
                $request->session()->regenerateToken();

                return redirect('/login')
                    ->withErrors([
                        'email' => 'Your account has been suspended. Contact the administrator.'
                    ]);
            }
        }

        return $next($request);
    }
}
