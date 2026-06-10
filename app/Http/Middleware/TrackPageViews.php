<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use App\Models\PageView;
use Illuminate\Support\Facades\Log;

class TrackPageViews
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
        try {
            // Track only standard GET requests, excluding AJAX, admin, sales, api, and system debug routes
            if ($request->isMethod('GET') && !$request->ajax()) {
                $path = $request->path();
                
                // Exclude administrative/system routes and assets
                if (!str_starts_with($path, 'admin') && 
                    !str_starts_with($path, 'sales') && 
                    !str_starts_with($path, 'api') && 
                    !str_starts_with($path, '_debugbar') &&
                    !str_starts_with($path, 'sanctum')) {
                    
                    $pageName = $request->route() ? $request->route()->getName() : $path;
                    if (empty($pageName) || $pageName === '/') {
                        $pageName = 'home';
                    }

                    PageView::create([
                        'page' => substr($pageName, 0, 100),
                        'ip_address' => $request->ip(),
                        'session_id' => $request->session() ? $request->session()->getId() : null,
                    ]);
                }
            }
        } catch (\Exception $e) {
            // Fail silently so it doesn't disrupt user navigation
            Log::error('PageView tracking failed: ' . $e->getMessage());
        }

        return $next($request);
    }
}
