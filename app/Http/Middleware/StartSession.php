<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Illuminate\Session\Middleware\StartSession as BaseStartSession;

class StartSession extends BaseStartSession
{
    /**
     * Handle an incoming request.
     *
     * @param  \Illuminate\Http\Request  $request
     * @param  \Closure  $next
     * @return mixed
     */
    public function handle($request, Closure $next)
    {
        // Log simples antes de iniciar a sessão
        $debugLog = storage_path('logs/session-debug.log');
        $logEntry = "\n=== SESSION MIDDLEWARE - " . date('Y-m-d H:i:s') . " ===\n";
        $logEntry .= "URL: " . $request->url() . "\n";
        $logEntry .= "Método: " . $request->method() . "\n";
        $logEntry .= "Session ID: " . session()->getId() . "\n";
        $logEntry .= "Session Started: " . (session()->isStarted() ? 'Sim' : 'Não') . "\n";
        $logEntry .= "================================\n";
        file_put_contents($debugLog, $logEntry, FILE_APPEND | LOCK_EX);

        $response = parent::handle($request, $next);

        // Log após iniciar a sessão
        $logEntry = "\n=== SESSION APÓS INICIAR - " . date('Y-m-d H:i:s') . " ===\n";
        $logEntry .= "URL: " . $request->url() . "\n";
        $logEntry .= "Session ID: " . session()->getId() . "\n";
        $logEntry .= "Session Started: " . (session()->isStarted() ? 'Sim' : 'Não') . "\n";
        $logEntry .= "Session Token: " . session()->token() . "\n";
        $logEntry .= "================================\n";
        file_put_contents($debugLog, $logEntry, FILE_APPEND | LOCK_EX);

        return $response;
    }
} 