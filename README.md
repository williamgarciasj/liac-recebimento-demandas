HEAD
# liac-recebimento-demandas
Sistema web para recebimento de demandas da sociedade pelo Projeto LIAC.

# Canal de Demandas do LIAC

## Objetivo

Primeira versão de um canal público para a sociedade encaminhar problemas, necessidades e oportunidades de colaboração ao Laboratório de Inovação e Aplicações Computacionais (LIAC).

## Requisitos e execução local

Requer PHP 8.1 ou superior. No diretório do projeto, execute:

```bash
php -S localhost:8000 -t public
```

Depois, acesse `http://localhost:8000`. No XAMPP, configure `public/` como raiz do site para que arquivos internos não fiquem expostos.

## Tecnologias

HTML5, CSS3, JavaScript sem dependências e PHP 8.1+.

## Estrutura

```text
public/                 Arquivos acessíveis pelo navegador e ponto de entrada
  index.php             Inicializa a aplicação e recebe o POST
  css/style.css          Estilos responsivos
  js/script.js           Melhoria de validação no navegador
app/
  Controllers/          Coordena envio e respostas HTTP
  Models/               Representação da Demanda
  Repositories/         Contrato para persistência futura
  Services/             Regras de registro da demanda
  Validation/           Regras de validação no servidor
config/config.php       Configurações não sensíveis
views/home.php          Página e formulário
```

## Como o formulário funciona

O navegador sinaliza campos obrigatórios antes do envio. No servidor, o controlador verifica o token CSRF, normaliza os textos e solicita nova validação ao `DemandaValidator`. Se existir erro, os valores e mensagens retornam ao formulário. Se estiver válido, `DemandaService` cria uma `Demanda` e o usuário é redirecionado com uma confirmação. O redirecionamento evita reenviar o formulário ao atualizar a página.

Os valores exibidos voltam escapados com `htmlspecialchars`, evitando que conteúdo enviado seja interpretado como HTML.

## Implementado

- Página explicativa e responsiva;
- Formulário com todos os campos solicitados;
- Validação no navegador e no servidor;
- Erros acessíveis e confirmação de envio;
- Proteção básica contra CSRF e escape de saída;
- Separação inicial entre interface, processamento, validação e domínio.

## Próximas etapas

Ainda não há banco de dados, painel administrativo, autenticação, notificações, upload ou e-mail. A confirmação atual representa o recebimento válido pela aplicação; nenhuma demanda é persistida nesta versão.

## Adicionar banco de dados futuramente

Definido o banco pelo LIAC, crie uma classe que implemente `App\\Repositories\\DemandaRepositoryInterface` usando PDO e consultas parametrizadas. Crie a conexão em `config/database.php`, com host, nome do banco e credenciais vindos de variáveis de ambiente. Injete esse repositório em `DemandaService` e chame `salvar($demanda)`. Assim, a página, o controlador e a validação não precisam ser reescritos.

## Produção

- Aponte o servidor web somente para `public/`;
- Use HTTPS;
- Defina `display_errors=Off` e registre erros em local protegido;
- Guarde credenciais em variáveis de ambiente ou gerenciador de segredos;
- Configure cookies de sessão como `Secure`, `HttpOnly` e `SameSite`;
- Revise limites de texto, política de privacidade e retenção dos dados antes de persistir informações pessoais.
 a2d20b0 (Inicia projeto LIAC)
