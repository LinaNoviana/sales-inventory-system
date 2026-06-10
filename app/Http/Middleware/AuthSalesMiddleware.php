<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Session;

class AuthSalesMiddleware
{
    /**
     * Handle an incoming request.
     *
     * @param  \Illuminate\Http\Request  $request
     * @param  \Closure(\Illuminate\Http\Request): (\Illuminate\Http\Response|\Illuminate\Http\RedirectResponse)  $next
     * @return \Illuminate\Http\Response|\Illuminate\Http\RedirectResponse
     */
    public function handle(Request $request, Closure $next)
    {
        // Check if user is logged in as sales
        if (!Session::get('role') || Session::get('role') !== 'sales') {
            return redirect('/login')->with('error', 'Please login as sales to access this page.');
        }
        
        // Check if the login date is still today
        if (Session::get('login_date') !== date('Y-m-d')) {
            Session::flush();
            return redirect('/login')->with('error', 'Sesi Anda telah habis karena pergantian hari. Silakan login kembali.');
        }

        return $next($request);
    }
}
