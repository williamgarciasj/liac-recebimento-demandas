<?php

declare(strict_types=1);

namespace App\Validation;

final class DemandaValidator
{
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

        foreach (['nome', 'titulo'] as $campo) {
            if (mb_strlen(trim((string) ($dados[$campo] ?? ''))) > 150) {
                $erros[$campo] = 'Use no máximo 150 caracteres.';
            }
        }

        return $erros;
    }
}
