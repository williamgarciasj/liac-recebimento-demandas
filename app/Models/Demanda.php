<?php

declare(strict_types=1);

namespace App\Models;

final class Demanda
{
    public function __construct(
        public readonly string $nome,
        public readonly string $email,
        public readonly string $tipoSolicitante,
        public readonly string $telefone,
        public readonly string $instituicao,
        public readonly string $titulo,
        public readonly string $descricao,
        public readonly string $publicoAfetado,
        public readonly string $tratamentoAtual,
        public readonly string $resultadoEsperado,
        public readonly string $informacoesComplementares,
    ) {
    }
}
