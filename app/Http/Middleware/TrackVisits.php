<?php

namespace App\Http\Middleware;

use App\Models\Visit;
use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;

class TrackVisits
{
    public function handle(Request $request, Closure $next): Response
    {
        if (!$request->isMethod('GET') || $request->is('admin*') || $request->ajax()) {
            return $next($request);
        }

        Visit::create([
            'ip' => $request->ip(),
            'page' => $request->path(),
            'user_agent' => substr($request->userAgent() ?? '', 0, 255),
        ]);

        return $next($request);
    }
}
