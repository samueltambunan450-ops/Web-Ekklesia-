<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Symfony\Component\HttpFoundation\Response;

class TrackPublicVisitors
{
    public function handle(Request $request, Closure $next): Response
    {
        $response = $next($request);

        if (
            $request->isMethod('GET')
            && ! $request->routeIs('admin.*')
            && ! $request->routeIs('api.*')
            && $request->hasSession()
        ) {
            DB::table('visitor_logs')->insertOrIgnore([
                'session_hash' => hash('sha256', $request->session()->getId()),
                'visit_date' => now()->toDateString(),
                'created_at' => now(),
                'updated_at' => now(),
            ]);
        }

        return $response;
    }
}
