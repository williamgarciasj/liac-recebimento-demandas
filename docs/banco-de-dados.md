# Banco de dados do Canal de Demandas

Este documento reúne o que foi definido para o banco e o que ainda precisa ser combinado entre front-end/back-end e banco de dados.

## 1. Arquivos

| Arquivo | Função |
|---|---|
| `database/database.sql` | Cria o banco `liac_demandas` e as tabelas (**PostgreSQL**) |
| `database/database_mysql.sql` | Mesmo banco para **MySQL/MariaDB** (XAMPP) |
| `database/testes.sql` | Testes manuais das restrições (serve para os dois) |
| `config/database.php` | Lê a configuração de conexão (variáveis de ambiente ou `.env`) |
| `.env.example` | Modelo do `.env` (o `.env` real não vai para o Git) |
| `app/Database/Conexao.php` | Cria a conexão PDO |
| `app/Repositories/PdoDemandaRepository.php` | Grava a demanda (implementa `DemandaRepositoryInterface`) |

Alterados: `DemandaService` (agora recebe o repositório e chama `salvar()`), `DemandaController` (trata falha do banco), `DemandaValidator` (lista de tipos e limites iguais aos do banco), `config/config.php` e `public/index.php`.

**Use apenas um** dos dois scripts SQL.

## 2. Estrutura dos campos

Os nomes das colunas são **iguais** aos atributos `name` do formulário (`views/home.php`) e às chaves de `DemandaController::dadosDoFormulario()`. Nenhum nome do formulário foi alterado.

Tabela `demandas`:

| Coluna | Tipo | Obrigatório | Observação |
|---|---|---|---|
| `id` | inteiro 64 bits, gerado pelo banco | sim | Chave primária. O PHP não envia |
| `nome` | VARCHAR(150) | sim | Não aceita só espaços |
| `email` | VARCHAR(254) | sim | Formato básico verificado no banco; validação completa no PHP |
| `telefone` | VARCHAR(30) | não | Vazio vira `NULL` |
| `tipo_solicitante` | VARCHAR(40) | sim | Deve existir em `tipos_solicitante` (chave estrangeira) |
| `instituicao` | VARCHAR(200) | não | Vazio vira `NULL` |
| `titulo` | VARCHAR(150) | sim | Mesmo limite do formulário |
| `descricao` | TEXT (máx. 5.000 caracteres) | sim | |
| `publico_afetado` | TEXT (máx. 5.000) | sim | |
| `tratamento_atual` | TEXT (máx. 5.000) | sim | |
| `resultado_esperado` | TEXT (máx. 5.000) | sim | |
| `informacoes_complementares` | TEXT (máx. 5.000) | não | Vazio vira `NULL` |
| `data_criacao` | data/hora, padrão = agora | sim | Preenchida pelo banco |
| `status` | VARCHAR(20), padrão `'Pendente'` | sim | `Pendente`, `Em análise`, `Em andamento`, `Concluída`, `Recusada` |

Tabela `tipos_solicitante` (uma coluna, `nome`): guarda as opções do `<select name="tipo_solicitante">`. O valor gravado em `demandas.tipo_solicitante` é o mesmo texto enviado pelo formulário (ex.: `Órgão público`), então o HTML não precisa mudar. Para criar uma nova opção, insira uma linha nessa tabela **e** acrescente o texto em `DemandaValidator::TIPOS_SOLICITANTE` e no `<select>`.

## 3. Configuração da conexão

1. Copie `.env.example` para `.env` na raiz do projeto.
2. Preencha os valores:

```
DB_DRIVER=mysql        # ou pgsql
DB_HOST=127.0.0.1
DB_PORT=3306           # PostgreSQL: 5432
DB_NAME=liac_demandas
DB_USER=liac_app
DB_PASSWORD=sua_senha
```

Variáveis de ambiente do sistema têm prioridade sobre o `.env`. O usuário `liac_app` só tem permissão de **inserir** demandas: se o site for invadido, ele não consegue ler, alterar nem apagar as demandas já gravadas. Nunca use `root`/`postgres` no `.env`.

## 4. Integração com o PHP

Fluxo: `DemandaController` valida os dados → `DemandaService::registrar()` cria a `Demanda` → `PdoDemandaRepository::salvar()` faz o `INSERT` com parâmetros nomeados.

- O valor de nenhum campo é concatenado no SQL (consulta parametrizada, sem emulação de prepare).
- `status` e `data_criacao` não são enviados; o banco usa os padrões.
- A conexão só é aberta quando se grava: a página inicial continua abrindo mesmo com o banco fora do ar.
- Se a gravação falhar, o usuário vê uma mensagem genérica, os dados continuam no formulário e o erro vai para o log do servidor (sem dados pessoais e sem detalhes técnicos na tela).
- O validador agora rejeita `tipo_solicitante` fora da lista e textos acima dos limites, para o usuário receber a mensagem no campo em vez de uma falha do banco.

## 5. Como executar e testar

**Requisitos:** PHP 8.1+ com a extensão `pdo_mysql` (MySQL/MariaDB) ou `pdo_pgsql` (PostgreSQL). No XAMPP, a `pdo_mysql` já vem ativa.

1. **Criar o banco** (a partir da raiz do projeto):
   - MySQL/MariaDB: `mysql -u root -p < database/database_mysql.sql` (ou phpMyAdmin > Importar)
   - PostgreSQL: `psql -U postgres -f database/database.sql`
2. **Criar o usuário da aplicação** (senha fora do Git):
   - PostgreSQL: o script já cria o `liac_app`; defina a senha com `psql -U postgres -c "\password liac_app"`
   - MySQL/MariaDB: execute os comandos abaixo no cliente `mysql` ou na aba SQL do phpMyAdmin, trocando a senha:

     ```sql
     CREATE USER 'liac_app'@'localhost' IDENTIFIED BY 'sua_senha';
     GRANT INSERT ON liac_demandas.demandas TO 'liac_app'@'localhost';
     ```
3. **Configurar** o `.env` (seção 3).
4. **Subir o site:** `php -S localhost:8000 -t public`
5. **Testar:** abra http://localhost:8000, envie uma demanda e confira no banco: `SELECT id, nome, status, data_criacao FROM demandas;`
6. **Testar as restrições do banco:** rode `database/testes.sql` (o teste 1 deve gravar e os testes 2 a 9 devem dar erro):
   - PostgreSQL: `psql -U postgres -d liac_demandas -f database/testes.sql`
   - MySQL/MariaDB: `mysql -u root -p --force liac_demandas < database/testes.sql`
7. **Testar falha:** pare o banco, envie o formulário e confira a mensagem amigável. Para ver o erro técnico, olhe o log do PHP, nunca a tela.

> Teste feito: fluxo completo (formulário → PHP → banco), restrições e privilégios no **PostgreSQL 16**. O script **MySQL/MariaDB não foi executado** (sem servidor disponível no ambiente do teste). Rode o passo 6 no XAMPP e avise se algum comando der erro.

## 6. Pontos a combinar

1. **SGBD oficial: MySQL/MariaDB ou PostgreSQL?** `docs/pesquisa-tecnologica.md` indica MySQL com XAMPP, mas o edital do estágio de Banco de Dados pede PostgreSQL. O código funciona com os dois (`DB_DRIVER`); falta decidir qual será o oficial e apagar o outro script.
2. **Opções de `tipo_solicitante`:** o formulário (Cidadão(ã), Comunidade, Escola, Empresa, Associação ou organização, Órgão público, Outro) difere da lista de `docs/requisitos.md` (inclui Pequeno empreendedor, Pessoa física e Instituição pública). O banco foi alinhado ao formulário. Se a lista oficial for a do requisito, a mudança é no `<select>`, em `DemandaValidator::TIPOS_SOLICITANTE` e em `tipos_solicitante`, e precisa ser combinada antes.
3. **Limites de tamanho** adotados (5.000 caracteres nos textos, 200 em instituição, 30 em telefone): confirmar se servem.
4. **Status:** a lista `Pendente → Em análise → Em andamento → Concluída / Recusada` é uma proposta.
5. **LGPD:** a tabela guarda nome, e-mail e telefone. Definir quem acessa, por quanto tempo os dados ficam e como são apagados (item já citado em `docs/requisitos.md`).
6. **Hospedagem:** o projeto é PHP renderizado no servidor, então não funciona no GitHub Pages (só arquivos estáticos). É preciso uma hospedagem com PHP e banco.
7. **Mudança em nomes de campos do formulário:** exige alterar juntos `views/home.php`, `DemandaController`, `DemandaService`, `Demanda`, `PdoDemandaRepository` e o SQL. Combinar antes.
