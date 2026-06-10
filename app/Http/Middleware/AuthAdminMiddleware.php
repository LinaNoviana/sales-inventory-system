<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Session;

class AuthAdminMiddleware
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
        if (!Session::get('role') || Session::get('role') !== 'admin') {
            return redirect('/login')->with('error', 'Please login as admin to access this page.');
        }

        if (Session::get('login_date') !== date('Y-m-d')) {
            Session::flush();
            return redirect('/login')->with('error', 'Sesi Anda telah habis karena pergantian hari. Silakan login kembali.');
        }
        
        return $next($request);
    }
}
