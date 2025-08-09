<?php

namespace App\Console\Commands;

use Illuminate\Console\Command;
use App\Models\OrdemServico;
use App\Models\Parcela;
use Illuminate\Support\Facades\Log;

class TestarParcelasOS extends Command
{
    /**
     * The name and signature of the console command.
     *
     * @var string
     */
    protected $signature = 'testar:parcelas-os {ordem_id} {--criar : Criar parcelas automaticamente para teste}';

    /**
     * The console command description.
     *
     * @var string
     */
    protected $description = 'Testa a criação de parcelas para uma ordem de serviço';

    /**
     * Execute the console command.
     */
    public function handle()
    {
        $ordemId = $this->argument('ordem_id');
        
        $this->info("Testando parcelas para ordem de serviço ID: {$ordemId}");
        
        try {
            // Buscar a ordem de serviço
            $ordemServico = OrdemServico::find($ordemId);
            
            if (!$ordemServico) {
                $this->error("Ordem de serviço não encontrada!");
                return 1;
            }
            
            $this->info("Ordem encontrada:");
            $this->info("- Cliente: " . $ordemServico->cliente->nome);
            $this->info("- Valor: R$ " . number_format($ordemServico->orcamento, 2, ',', '.'));
            $this->info("- Tipo de pagamento: " . ($ordemServico->tipo_pagamento ?? 'Não configurado'));
            $this->info("- Parcelas (coluna): " . ($ordemServico->parcelas ?? 'Não configurado')); // This is the column value
            
            // Verificar se tem parcelas (usando a relação)
            $parcelas = $ordemServico->parcelas()->get();
            $this->info("- Parcelas existentes (relacionamento): " . $parcelas->count());
            
            if ($parcelas->count() > 0) {
                            $this->info("\nParcelas encontradas:");
                            foreach ($parcelas as $parcela) {
                                $this->info("- Parcela {$parcela->numero_parcela}: R$ " . number_format($parcela->valor_parcela, 2, ',', '.') . " - Vencimento: " . $parcela->data_vencimento . " - Status: " . $parcela->status);
                            }
            } else {
                $this->warn("Nenhuma parcela encontrada na relação!");
                
                // Verificar se há parcelas diretamente na tabela
                $parcelasDiretas = \App\Models\Parcela::where('ordem_servico_id', $ordemId)->get();
                $this->info("Parcelas encontradas diretamente na tabela: " . $parcelasDiretas->count());
                
                if ($parcelasDiretas->count() > 0) {
                    $this->info("Parcelas na tabela:");
                    foreach ($parcelasDiretas as $parcela) {
                        $this->info("- ID: {$parcela->id}, Parcela {$parcela->numero_parcela}: R$ " . number_format($parcela->valor_parcela, 2, ',', '.') . " - Vencimento: " . $parcela->data_vencimento . " - Status: " . $parcela->status);
                    }
                }
            }
            
            // Verificar se a ordem tem tipo_pagamento = 'boleto'
            if ($ordemServico->tipo_pagamento === 'boleto') {
                $this->info("\n✅ Ordem configurada para pagamento em boleto");
                
                // Verificar se as parcelas estão no relatório
                $parcelasNoRelatorio = Parcela::with(['cliente', 'ordemServico'])
                    ->whereHas('ordemServico', function($q) {
                        $q->where('tipo_pagamento', 'boleto');
                    })
                    ->whereIn('status', ['pendente', 'atrasado'])
                    ->whereNotNull('ordem_servico_id')
                    ->where('ordem_servico_id', $ordemId)
                    ->get();
                
                $this->info("Parcelas no relatório de contas a receber: " . $parcelasNoRelatorio->count());
                
                if ($parcelasNoRelatorio->count() > 0) {
                    $this->info("✅ Parcelas aparecem no relatório de contas a receber");
                } else {
                    $this->error("❌ Parcelas NÃO aparecem no relatório de contas a receber");
                }
                
            } else {
                $this->warn("⚠️ Ordem não está configurada para pagamento em boleto");
            }
            
            // Verificar todas as parcelas da ordem
            $todasParcelas = Parcela::where('ordem_servico_id', $ordemId)->get();
            $this->info("\nTodas as parcelas da ordem (independente do status): " . $todasParcelas->count());
            
            foreach ($todasParcelas as $parcela) {
                $this->info("- ID: {$parcela->id} - Parcela {$parcela->numero_parcela} - R$ " . number_format($parcela->valor_parcela, 2, ',', '.') . " - Status: {$parcela->status}");
            }

            // Verificar se a coluna ordem_servico_id existe na tabela parcelas
            $this->info("\n=== Verificando estrutura da tabela parcelas ===");
            try {
                $colunas = \Illuminate\Support\Facades\Schema::getColumnListing('parcelas');
                $this->info("Colunas na tabela parcelas: " . implode(', ', $colunas));
                
                if (in_array('ordem_servico_id', $colunas)) {
                    $this->info("✓ Coluna 'ordem_servico_id' existe na tabela parcelas");
                } else {
                    $this->error("✗ Coluna 'ordem_servico_id' NÃO existe na tabela parcelas");
                }
            } catch (\Exception $e) {
                $this->error("Erro ao verificar estrutura da tabela: " . $e->getMessage());
            }

            // Se a opção --criar foi passada, criar parcelas automaticamente
            if ($this->option('criar')) {
                $this->info("\n=== CRIANDO PARCELAS AUTOMATICAMENTE ===");
                
                try {
                    // Simular dados de pagamento
                    $parcelas = 7;
                    $jurosPercentual = 2.5;
                    $melhorDia = 15;
                    
                    $this->info("Configurando pagamento:");
                    $this->info("- Parcelas: {$parcelas}");
                    $this->info("- Juros: {$jurosPercentual}%");
                    $this->info("- Melhor dia: {$melhorDia}");
                    
                    // Atualizar a ordem de serviço
                    $ordemServico->update([
                        'tipo_pagamento' => 'boleto',
                        'parcelas' => $parcelas,
                        'juros_percentual' => $jurosPercentual,
                        'melhor_dia_vencimento' => $melhorDia,
                    ]);
                    
                    // Calcular valor com juros
                    $valorComJuros = $ordemServico->orcamento * (1 + ($jurosPercentual / 100));
                    $valorParcela = round($valorComJuros / $parcelas, 2);
                    
                    $this->info("Valores calculados:");
                    $this->info("- Valor original: R$ " . number_format($ordemServico->orcamento, 2, ',', '.'));
                    $this->info("- Valor com juros: R$ " . number_format($valorComJuros, 2, ',', '.'));
                    $this->info("- Valor por parcela: R$ " . number_format($valorParcela, 2, ',', '.'));
                    
                    $dataBase = now();
                    for ($i = 1; $i <= $parcelas; $i++) {
                        // Começa a contar a partir do mês seguinte
                        $dataVencimento = $dataBase->copy()->addMonths($i);
                        
                        // Definir o dia do vencimento
                        try {
                            $dataVencimento->setDay($melhorDia);
                        } catch (\Exception $e) {
                            // Se o dia não existe no mês, usar o último dia do mês
                            $dataVencimento = $dataVencimento->endOfMonth();
                        }
                        
                        $parcela = $ordemServico->parcelas()->create([
                            'cliente_id' => $ordemServico->cliente_id,
                            'numero_parcela' => $i,
                            'valor_parcela' => $valorParcela,
                            'data_vencimento' => $dataVencimento->toDateString(),
                            'status' => 'pendente',
                        ]);
                        
                        $this->info("✓ Parcela {$i} criada: R$ " . number_format($valorParcela, 2, ',', '.') . " - Vencimento: " . $dataVencimento->format('d/m/Y'));
                    }
                    
                    $this->info("✅ Todas as {$parcelas} parcelas foram criadas com sucesso!");
                    
                } catch (\Exception $e) {
                    $this->error("❌ Erro ao criar parcelas: " . $e->getMessage());
                    Log::error('Erro ao criar parcelas automaticamente', [
                        'ordem_id' => $ordemId,
                        'error' => $e->getMessage()
                    ]);
                }
            }
            
        } catch (\Exception $e) {
            $this->error("Erro: " . $e->getMessage());
            Log::error('Erro no comando testar:parcelas-os', [
                'ordem_id' => $ordemId,
                'error' => $e->getMessage()
            ]);
            return 1;
        }
        
        return 0;
    }
}
