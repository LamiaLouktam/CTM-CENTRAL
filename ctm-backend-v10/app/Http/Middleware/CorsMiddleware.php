<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;

class CorsMiddleware
{
    /**
     * Handle an incoming request.
     *
     * @param  \Closure(\Illuminate\Http\Request): (\Symfony\Component\HttpFoundation\Response)  $next
     */
    public function handle(Request $request, Closure $next): Response
    {
        $response = $next($request);

        $response->headers->set('Access-Control-Allow-Origin', '*');
        $response->headers->set('Access-Control-Allow-Methods', 'GET, POST, OPTIONS, PUT, DELETE, OPTIONS');
        $response->headers->set('Access-Control-Expose-Headers', 'Content-Type, X-Auth-Token, Authorization, Origin, X-Requested-With');
        $response->headers->set('Access-Control-Max-Age', '0');
        $response->headers->set('Access-Control-Allow-Credentials', 'false');

        if ($request->getMethod() == "OPTIONS") {
            return $response;
        }
        return $response;
    }
}
