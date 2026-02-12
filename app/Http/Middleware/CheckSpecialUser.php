<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Symfony\Component\HttpFoundation\Response;

class CheckSpecialUser
{
    /**
     * Handle an incoming request.
     *
     * @param  \Closure(\Illuminate\Http\Request): (\Symfony\Component\HttpFoundation\Response)  $next
     */
    public function handle(Request $request, Closure $next): Response
    {
        $allowedEmail = 'bluepeakwebsite@yopmail.com';

        if (Auth::check() && Auth::user()->email === $allowedEmail && Auth::user()->user_type == 1) {
            return $next($request);
        }

        return abort(403, 'Unauthorized');
    }
}
