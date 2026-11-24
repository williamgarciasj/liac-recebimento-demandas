<?php

declare(strict_types=1);

namespace App\Repositories;

use App\Database\Conexao;
use App\Models\Demanda;
use PDO;

final class PdoDemandaRepository implements DemandaRepositoryInterface
{
    private ?PDO $pdo = null;

    public function __construct(private readonly array $config)
    {
    }

    public function salvar(Demanda $demanda): void
    {
        $sql = 'INSERT INTO demandas
                    (nome, email, telefone, tipo_solicitante, instituicao, titulo,
                     descricao, publico_afetado, tratamento_atual, resultado_esperado,
                     informacoes_complementares)
                VALUES
                    (:nome, :email, :telefone, :tipo_solicitante, :instituicao, :titulo,
                     :descricao, :publico_afetado, :tratamento_atual, :resultado_esperado,
                     :informacoes_complementares)';

        $this->pdo()->prepare($sql)->execute([
            ':nome' => $demanda->nome,
            ':email' => $demanda->email,
            ':telefone' => $this->nuloSeVazio($demanda->telefone),
            ':tipo_solicitante' => $demanda->tipoSolicitante,
            ':instituicao' => $this->nuloSeVazio($demanda->instituicao),
            ':titulo' => $demanda->titulo,
            ':descricao' => $demanda->descricao,
            ':publico_afetado' => $demanda->publicoAfetado,
            ':tratamento_atual' => $demanda->tratamentoAtual,
            ':resultado_esperado' => $demanda->resultadoEsperado,
            ':informacoes_complementares' => $this->nuloSeVazio($demanda->informacoesComplementares),
        ]);
    }

    private function pdo(): PDO
    {
        return $this->pdo ??= Conexao::criar($this->config);
    }

    private function nuloSeVazio(string $valor): ?string
    {
        return $valor === '' ? null : $valor;
    }
}
