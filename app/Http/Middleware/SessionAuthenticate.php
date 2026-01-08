<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Support\Facades\Auth;
use App\Models\Signup;

class SessionAuthenticate
{
    /**
     * Handle an incoming request.
     * If session contains a user id, log that user in for the request lifecycle.
     */
    public function handle($request, Closure $next)
    {
        $userId = session()->get('usersl');

        if ($userId && Auth::guest()) {
            // loginUsingId assumes the user provider is configured to use Signup model
            Auth::loginUsingId($userId);
        }

        return $next($request);
    }
}
