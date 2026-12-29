<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Cache;

class TrackUserActivity
{
    public function handle($request, Closure $next)
    {
        if (Auth::check()) {
            $expiresAt = now()->addMinutes(5); // Active duration threshold (5 minutes)
            Cache::put('user-is-online-' . Auth::id(), true, $expiresAt);
        }
        return $next($request);
    }
}

class TrackGuestActivity
{
    public function handle($request, Closure $next)
    {
        session(['guest_last_activity' => now()]);
        return $next($request);
    }
}
