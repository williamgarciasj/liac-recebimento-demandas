<?php

declare(strict_types=1);

namespace App\Services;

use App\Models\Demanda;

final class DemandaService
{
    /**
     * Ponto único para regras de negócio e persistência futura.
     * Quando houver banco, este método receberá um repositório e chamará salvar().
     */
    public function registrar(array $dados): Demanda
    {
        return new Demanda(
            trim((string) $dados['nome']),
            trim((string) $dados['email']),
            trim((string) $dados['tipo_solicitante']),
            trim((string) ($dados['telefone'] ?? '')),
            trim((string) ($dados['instituicao'] ?? '')),
            trim((string) $dados['titulo']),
            trim((string) $dados['descricao']),
            trim((string) $dados['publico_afetado']),
            trim((string) $dados['tratamento_atual']),
            trim((string) $dados['resultado_esperado']),
            trim((string) ($dados['informacoes_complementares'] ?? '')),
        );
    }
}
