<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Cookie;
use App\Models\Customer;

class CustomerRememberCookies
{
    /**
     * Handle an incoming request.
     *
     * @param  \Illuminate\Http\Request  $request
     * @param  \Closure  $next
     * @return mixed
     */
    public function handle(Request $request, Closure $next)
    {
        // Check if customer is not in session but has the remember me cookie
        if (!$request->session()->has('customer_user_id') && Cookie::has('customer_remember_token')) {
            $userId = Cookie::get('customer_remember_token');
            $user = Customer::where('customer_id', $userId)->first();

            if ($user) {
                session([
                    'customer_user_id'   => $user->customer_id,
                    'customer_role'      => $user->type,
                    'customer_name'      => $user->name,
                    'customer_business'  => $user->business_name,
                ]);
            }
        }

        return $next($request);
    }
}
