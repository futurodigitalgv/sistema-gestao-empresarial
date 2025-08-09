<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Log;

class SessionLoggerMiddleware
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
        Log::info('=== SessionLoggerMiddleware::handle ===', [
            'url' => $request->url(),
            'method' => $request->method(),
            'session_id' => session()->getId(),
            'session_token' => session()->token(),
            'session_driver' => config('session.driver'),
            'session_lifetime' => config('session.lifetime'),
            'session_encrypt' => config('session.encrypt'),
            'session_files' => config('session.files'),
            'session_table' => config('session.table'),
            'session_connection' => config('session.connection'),
            'session_domain' => config('session.domain'),
            'session_secure' => config('session.secure'),
            'session_http_only' => config('session.http_only'),
            'session_same_site' => config('session.same_site'),
            'session_data' => session()->all(),
            'cookies' => $request->cookies->all(),
            'headers' => $request->headers->all()
        ]);

        $response = $next($request);

        Log::info('=== SessionLoggerMiddleware::response ===', [
            'url' => $request->url(),
            'status_code' => $response->getStatusCode(),
            'session_id_after' => session()->getId(),
            'session_token_after' => session()->token()
        ]);

        return $response;
    }
} 