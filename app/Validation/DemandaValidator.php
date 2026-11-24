<?php

declare(strict_types=1);

namespace App\Validation;

final class DemandaValidator
{
    public const TIPOS_SOLICITANTE = [
        'Cidadão(ã)', 'Comunidade', 'Escola', 'Empresa',
        'Associação ou organização', 'Órgão público', 'Outro',
    ];

    private const LIMITES = [
        'nome' => 150, 'email' => 254, 'telefone' => 30, 'instituicao' => 200, 'titulo' => 150,
        'descricao' => 5000, 'publico_afetado' => 5000, 'tratamento_atual' => 5000,
        'resultado_esperado' => 5000, 'informacoes_complementares' => 5000,
    ];

    /** @return array<string, string> */
    public function validate(array $dados): array
    {
        $erros = [];
        $obrigatorios = [
            'nome' => 'Informe seu nome.',
            'email' => 'Informe seu e-mail.',
            'tipo_solicitante' => 'Selecione o tipo de solicitante.',
            'titulo' => 'Informe o título da demanda.',
            'descricao' => 'Descreva o problema ou a necessidade.',
            'publico_afetado' => 'Informe o público afetado.',
            'tratamento_atual' => 'Explique como a situação é tratada atualmente.',
            'resultado_esperado' => 'Informe o resultado esperado.',
        ];

        foreach ($obrigatorios as $campo => $mensagem) {
            if (trim((string) ($dados[$campo] ?? '')) === '') {
                $erros[$campo] = $mensagem;
            }
        }

        $email = trim((string) ($dados['email'] ?? ''));
        if ($email !== '' && filter_var($email, FILTER_VALIDATE_EMAIL) === false) {
            $erros['email'] = 'Informe um e-mail válido.';
        }

        $tipo = trim((string) ($dados['tipo_solicitante'] ?? ''));
        if ($tipo !== '' && !in_array($tipo, self::TIPOS_SOLICITANTE, true)) {
            $erros['tipo_solicitante'] = 'Selecione um tipo de solicitante válido.';
        }

        foreach (self::LIMITES as $campo => $maximo) {
            if (mb_strlen(trim((string) ($dados[$campo] ?? ''))) > $maximo) {
                $erros[$campo] = "Use no máximo {$maximo} caracteres.";
            }
        }

        return $erros;
    }
}
