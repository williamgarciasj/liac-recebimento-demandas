<?php

declare(strict_types=1);

namespace App\Services;

use App\Models\Demanda;
use App\Repositories\DemandaRepositoryInterface;

final class DemandaService
{
    public function __construct(private readonly DemandaRepositoryInterface $repositorio)
    {
    }

    public function registrar(array $dados): Demanda
    {
        $demanda = new Demanda(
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

        $this->repositorio->salvar($demanda);

        return $demanda;
    }
}
