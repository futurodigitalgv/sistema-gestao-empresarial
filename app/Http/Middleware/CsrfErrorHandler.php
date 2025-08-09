<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Log;
use Illuminate\Session\TokenMismatchException;

class CsrfErrorHandler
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
            return $next($request);
        } catch (TokenMismatchException $e) {
            // Log detalhado do erro 419
            Log::error('=== ERRO 419 - CSRF TOKEN MISMATCH ===', [
                'url' => $request->url(),
                'method' => $request->method(),
                'ip' => $request->ip(),
                'user_agent' => $request->userAgent(),
                'session_id' => session()->getId(),
                'session_token' => session()->token(),
                'request_token' => $request->input('_token'),
                'request_header_token' => $request->header('X-CSRF-TOKEN'),
                'request_header_xsrf' => $request->header('X-XSRF-TOKEN'),
                'cookies' => $request->cookies->all(),
                'session_data' => session()->all(),
                'session_driver' => config('session.driver'),
                'session_lifetime' => config('session.lifetime'),
                'session_files_path' => config('session.files'),
                'session_files_exists' => is_dir(config('session.files')),
                'session_files_writable' => is_writable(config('session.files')),
                'session_files_count' => is_dir(config('session.files')) ? count(glob(config('session.files') . '/*')) : 0,
                'error_message' => $e->getMessage(),
                'error_trace' => $e->getTraceAsString()
            ]);

            // Log específico para arquivo de debug
            $debugLog = storage_path('logs/csrf-debug.log');
            $logEntry = "\n\n=== ERRO 419 DETECTADO ===\n";
            $logEntry .= "Data/Hora: " . date('Y-m-d H:i:s') . "\n";
            $logEntry .= "URL: " . $request->url() . "\n";
            $logEntry .= "Método: " . $request->method() . "\n";
            $logEntry .= "IP: " . $request->ip() . "\n";
            $logEntry .= "Session ID: " . session()->getId() . "\n";
            $logEntry .= "Session Token: " . session()->token() . "\n";
            $logEntry .= "Request Token: " . $request->input('_token') . "\n";
            $logEntry .= "Tokens Match: " . (hash_equals(session()->token(), $request->input('_token') ?: '') ? 'Sim' : 'Não') . "\n";
            $logEntry .= "Session Driver: " . config('session.driver') . "\n";
            $logEntry .= "Session Lifetime: " . config('session.lifetime') . "\n";
            $logEntry .= "Session Files Path: " . config('session.files') . "\n";
            $logEntry .= "Session Files Exists: " . (is_dir(config('session.files')) ? 'Sim' : 'Não') . "\n";
            $logEntry .= "Session Files Writable: " . (is_writable(config('session.files')) ? 'Sim' : 'Não') . "\n";
            $logEntry .= "Session Files Count: " . (is_dir(config('session.files')) ? count(glob(config('session.files') . '/*')) : 0) . "\n";
            $logEntry .= "Error: " . $e->getMessage() . "\n";
            $logEntry .= "================================\n";

            file_put_contents($debugLog, $logEntry, FILE_APPEND | LOCK_EX);

            // Re-throw a exceção para manter o comportamento padrão
            throw $e;
        }
    }
} 