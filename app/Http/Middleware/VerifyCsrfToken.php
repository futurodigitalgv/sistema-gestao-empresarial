<?php

namespace App\Http\Middleware;

use Illuminate\Foundation\Http\Middleware\VerifyCsrfToken as Middleware;
use Illuminate\Support\Facades\Log;

class VerifyCsrfToken extends Middleware
{
    /**
     * The URIs that should be excluded from CSRF verification.
     *
     * @var array<int, string>
     */
    protected $except = [
        'webhook/*',
        'api/webhook/*',
        'stripe/webhook',
        'devolucoes/search-vendas',
    ];

    /**
     * Sobrescreve o método handle para adicionar logs e verificar exclusões
     */
    public function handle($request, \Closure $next)
    {
        // Verificar se a URL está na lista de exceções
        $path = $request->path();
        $isExcluded = false;
        
        foreach ($this->except as $excludedPath) {
            if (str_starts_with($excludedPath, '*')) {
                // Padrão wildcard no final
                $pattern = str_replace('*', '', $excludedPath);
                if (str_ends_with($path, $pattern)) {
                    $isExcluded = true;
                    break;
                }
            } elseif (str_ends_with($excludedPath, '*')) {
                // Padrão wildcard no início
                $pattern = str_replace('*', '', $excludedPath);
                if (str_starts_with($path, $pattern)) {
                    $isExcluded = true;
                    break;
                }
            } elseif (str_contains($excludedPath, '*')) {
                // Padrão wildcard no meio
                $pattern = str_replace('*', '.*', $excludedPath);
                if (preg_match('/^' . $pattern . '$/', $path)) {
                    $isExcluded = true;
                    break;
                }
            } else {
                // Comparação exata
                if ($path === $excludedPath) {
                    $isExcluded = true;
                    break;
                }
            }
        }

        // Log para debug
        $debugLog = storage_path('logs/csrf-debug.log');
        $logEntry = "\n=== CSRF MIDDLEWARE EXECUTADO - " . date('Y-m-d H:i:s') . " ===\n";
        $logEntry .= "URL: " . $request->url() . "\n";
        $logEntry .= "Path: " . $path . "\n";
        $logEntry .= "Método: " . $request->method() . "\n";
        $logEntry .= "Is Excluded: " . ($isExcluded ? 'SIM' : 'NÃO') . "\n";
        $logEntry .= "Excluded Paths: " . implode(', ', $this->except) . "\n";
        $logEntry .= "================================\n";
        file_put_contents($debugLog, $logEntry, FILE_APPEND | LOCK_EX);

        // Se está excluído, não aplicar CSRF
        if ($isExcluded) {
            Log::info('CSRF bypassed for excluded path', [
                'path' => $path,
                'url' => $request->url()
            ]);
            return $next($request);
        }

        // Aplicar CSRF normalmente
        try {
            return parent::handle($request, $next);
        } catch (\Exception $e) {
            // Log específico para erro 419
            $errorLog = storage_path('logs/csrf-error.log');
            $logEntry = "\n=== ERRO 419 DETECTADO - " . date('Y-m-d H:i:s') . " ===\n";
            $logEntry .= "URL: " . $request->url() . "\n";
            $logEntry .= "Path: " . $path . "\n";
            $logEntry .= "Método: " . $request->method() . "\n";
            $logEntry .= "Is Excluded: " . ($isExcluded ? 'SIM' : 'NÃO') . "\n";
            $logEntry .= "Error: " . $e->getMessage() . "\n";
            $logEntry .= "================================\n";
            file_put_contents($errorLog, $logEntry, FILE_APPEND | LOCK_EX);
            
            throw $e;
        }
    }
} 