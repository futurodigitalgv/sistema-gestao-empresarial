<?php

namespace App\Console\Commands;

use Illuminate\Console\Command;
use App\Models\Credencial;
use Carbon\Carbon;
use Illuminate\Support\Facades\Log;

class VerificarCredenciaisExpiradas extends Command
{
    /**
     * The name and signature of the console command.
     *
     * @var string
     */
    protected $signature = 'credenciais:verificar-expiracao';

    /**
     * The console command description.
     *
     * @var string
     */
    protected $description = 'Verifica credenciais próximas da expiração e envia notificações';

    /**
     * Execute the console command.
     */
    public function handle()
    {
        $this->info('🔍 Verificando credenciais próximas da expiração...');
        
        $hoje = Carbon::now();
        $credenciais = Credencial::where('ativo', true)
            ->whereNotNull('data_expiracao')
            ->where('data_expiracao', '>', $hoje)
            ->where('data_expiracao', '<=', $hoje->copy()->addDays(5))
            ->get();
        
        $this->info("📊 Encontradas {$credenciais->count()} credenciais próximas da expiração");
        
        foreach ($credenciais as $credencial) {
                               $diasRestantes = round($hoje->diffInDays($credencial->data_expiracao, false));
            $tipoPlano = $credencial->plano === 'gratis' ? 'período gratuito' : 'assinatura';
            
            $this->info("📧 Credencial: {$credencial->nome} - {$diasRestantes} dias restantes");
            
            // Log da verificação
            Log::info('Verificação de expiração', [
                'credencial_id' => $credencial->id,
                'credencial_nome' => $credencial->nome,
                'dias_restantes' => $diasRestantes,
                'tipo_plano' => $tipoPlano,
                'data_expiracao' => $credencial->data_expiracao
            ]);
            
            // Aqui você pode adicionar envio de email se necessário
            // Mail::to($credencial->email)->send(new AvisoExpiracao($credencial, $diasRestantes));
        }
        
        // Verificar credenciais já expiradas
        $credenciaisExpiradas = Credencial::where('ativo', true)
            ->whereNotNull('data_expiracao')
            ->where('data_expiracao', '<=', $hoje)
            ->get();
        
        if ($credenciaisExpiradas->count() > 0) {
            $this->warn("⚠️  Encontradas {$credenciaisExpiradas->count()} credenciais expiradas");
            
            foreach ($credenciaisExpiradas as $credencial) {
                $this->warn("❌ Desativando credencial expirada: {$credencial->nome}");
                
                $credencial->update(['ativo' => false]);
                
                Log::info('Credencial desativada por expiração', [
                    'credencial_id' => $credencial->id,
                    'credencial_nome' => $credencial->nome,
                    'data_expiracao' => $credencial->data_expiracao
                ]);
            }
        }
        
        $this->info('✅ Verificação concluída!');
        
        return 0;
    }
}
