<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Redirect;
use Symfony\Component\HttpFoundation\Response;

class AdminMiddleware
{
    /**
     * Handle an incoming request.
     *
     * @param  \Closure(\Illuminate\Http\Request): (\Symfony\Component\HttpFoundation\Response)  $next
     */
    public function handle(Request $request, Closure $next): Response
    {
        // dd(Auth::user());
        if (Auth::check()) {
            if (Auth::user()->utype === 0) {
                return $next($request);
            } else {
                return Redirect::guest('login');
                return redirect()->route('home');
            }
        } else {
            return Redirect::guest('login');
            // return redirect()->route('home');
        }
    }
}
