<?php

declare(strict_types=1);

namespace App\Controllers;

use App\Services\DemandaService;
use App\Validation\DemandaValidator;

final class DemandaController
{
    public function __construct(
        private readonly DemandaValidator $validator,
        private readonly DemandaService $service,
    ) {
    }

    public function enviar(array $dados): void
    {
        if (!hash_equals($_SESSION['csrf_token'] ?? '', (string) ($dados['csrf_token'] ?? ''))) {
            $_SESSION['form_errors'] = ['geral' => 'Sua sessão expirou. Atualize a página e tente novamente.'];
            $_SESSION['old_input'] = $this->dadosDoFormulario($dados);
            $this->redirecionar();
        }

        $dados = $this->dadosDoFormulario($dados);
        $erros = $this->validator->validate($dados);

        if ($erros !== []) {
            $_SESSION['form_errors'] = $erros;
            $_SESSION['old_input'] = $dados;
            $this->redirecionar();
        }

        try {
            $this->service->registrar($dados);
        } catch (\Throwable $e) {
            error_log('[LIAC] Falha ao registrar demanda: ' . $e::class . ' - ' . strtok($e->getMessage(), "\n"));
            $_SESSION['form_errors'] = ['geral' => 'Não conseguimos registrar sua demanda agora. Seus dados foram mantidos no formulário; tente novamente em alguns minutos.'];
            $_SESSION['old_input'] = $dados;
            $this->redirecionar();
        }

        $_SESSION['success_message'] = 'Demanda enviada com sucesso! O LIAC fará a triagem e poderá entrar em contato pelo e-mail informado.';
        $this->redirecionar();
    }

    /** @return array<string, string> */
    private function dadosDoFormulario(array $dados): array
    {
        $campos = ['nome', 'email', 'tipo_solicitante', 'telefone', 'instituicao', 'titulo', 'descricao', 'publico_afetado', 'tratamento_atual', 'resultado_esperado', 'informacoes_complementares'];
        $resultado = [];
        foreach ($campos as $campo) {
            $resultado[$campo] = trim((string) ($dados[$campo] ?? ''));
        }
        return $resultado;
    }

    private function redirecionar(): never
    {
        header('Location: index.php#enviar-demanda', true, 303);
        exit;
    }
}
