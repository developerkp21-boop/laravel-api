<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;

class CorsMiddleware
{
    public function handle(Request $request, Closure $next): Response
    {
        // 1️⃣ pehle request ko aage bhejo
        $response = $next($request);

        // 2️⃣ ab response me CORS headers add karo
        $response->headers->set(
            'Access-Control-Allow-Origin',
            'http://localhost:3000'
        );

        $response->headers->set(
            'Access-Control-Allow-Methods',
            'GET, POST, PUT, DELETE, OPTIONS'
        );

        $response->headers->set(
            'Access-Control-Allow-Headers',
            'Content-Type, Authorization'
        );

        $response->headers->set(
            'Access-Control-Allow-Credentials',
            'true'
        );

        // 3️⃣ final response return karo
        return $response;
    }
}
