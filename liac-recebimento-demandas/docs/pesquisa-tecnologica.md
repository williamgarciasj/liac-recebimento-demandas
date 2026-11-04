# Pesquisa e Definição Tecnológica

## 1. Objetivo

Essa etapa tem o objetivo de investigar alternativas tecnológicas para o desenvolvimento do Sistema Web para o Recebimento de Demandas da Sociedade do Projeto LIAC.

A pesquisa considera as necessidades levantadas nas etapas anteriores, a infraestrutura disponível para desenvolvimento, a possibilidade de manutenção futuramente do sistema e da integração com o ecossistema web do LIAC.

A definição das tecnologias será realizada considerando a simplicidade de desenvolvimento, compatibilidade com o projeto, possibilidade de evolução e facilidade de manutenção.
---

## 2. Requisitos tecnológicos identificados

Com base no levantamento de requisitos realizado anteriormente, o sistema tem que:
- disponibilizar uma página web acessível pelo navegador;
- apresentar informações sobre o Projeto LIAC;
- disponibilizar um formulário para envio de demandas;
- realizar validação dos dados preenchidos;
- apresentar mensagens de erro quando necessário;
- permitir o envio de uma demanda válida;
- armazenar ou encaminhar as informações recebidas;
- apresentar uma confirmação após o envio;
- funcionar adequadamente em diferentes tamanhos de tela;
- permitir futuras evoluções do sistema.
---

## 3. Alternativas para desenvolvimento

### 3.1 HTML

O HTML vai ser utilizado para estruturar as páginas e os elementos do sistema.

Entre os elementos previstos estão:
- títulos e textos;
- campos de formulário;
- botões;
- mensagens;
- seções de conteúdo;
- elementos de navegação.

O HTML é adequado para a estruturação da interface web do projeto.
---

### 3.2 CSS

O CSS vai ser utilizado para definir a apresentação visual do sistema.

Será utilizado para:
- organização dos elementos;
- espaçamentos;
- tipografia;
- cores;
- formulários;
- botões;
- adaptação da interface para diferentes tamanhos de tela.

A utilização de CSS permite desenvolver uma interface responsiva sem depender obrigatoriamente de um framework visual.
---

### 3.3 JavaScript

O JavaScript poderá ser utilizado para comportamentos e interações executados no navegador.

Entre suas possíveis utilizações estão:
- validações complementares do formulário;
- mensagens de interação;
- alteração dinâmica de elementos;
- melhoria da experiência de preenchimento;
- tratamento de determinados comportamentos da interface.

A utilização tem que permanecer compatível com a simplicidade e o escopo da primeira versão do sistema.
---

### 3.4 PHP

O PHP será considerado para o desenvolvimento da parte responsável pelo processamento das informações enviadas pelo formulário.

Entre as possíveis responsabilidades estão:
- receber os dados enviados;
- realizar validações no servidor;
- processar as informações;
- realizar comunicação com o banco de dados;
- registrar ou encaminhar as demandas;
- retornar mensagens de sucesso ou erro.

O PHP também é compatível com o XAMPP utilizado durante o desenvolvimento local.
---

### 3.5 MySQL

O MySQL é considerado como alternativa para armazenamento das demandas recebidas.

Uma estrutura inicial poderá armazenar informações como:
- identificação do solicitante;
- contato;
- tipo de solicitante;
- instituição ou comunidade;
- título da demanda;
- descrição do problema;
- público afetado;
- tratamento atual;
- resultado esperado;
- informações complementares;
- data de envio.

A estrutura definitiva do banco de dados tem que ser definida durante a implementação funcional.
---

## 4. Ambiente de desenvolvimento

Para o desenvolvimento local vai ser utilizado o XAMPP, permitindo executar o projeto em um ambiente local com suporte ao PHP e ao MySQL.

A estrutura prevista é:

    Navegador
        ↓
    Apache
        ↓
      PHP
        ↓
     MySQL

O navegador será utilizado para acessar e testar a aplicação, enquanto o Apache será responsável por disponibilizar o sistema localmente.

O MySQL poderá ser utilizado para armazenar as demandas recebidas.
---

## 5. Armazenamento dos dados

Foram consideradas duas possibilidades principais para o tratamento das demandas.

### Alternativa 1 — Armazenamento em banco de dados

Fluxo:

    Formulário
        ↓
    Validação
        ↓
       PHP
        ↓
      MySQL
        ↓
    Demanda registrada

Essa alternativa permite manter os dados organizados e possibilita futuras funcionalidades, como:
- consulta das demandas;
- painel administrativo;
- filtros;
- acompanhamento;
- geração de indicadores;
- integração com outros sistemas.

### Alternativa 2 — Encaminhamento das informações

Outra possibilidade seria receber os dados do formulário e encaminhá-los diretamente para algum canal utilizado pelo LIAC.

Fluxo:

    Formulário
        ↓
    Validação
        ↓
       PHP
        ↓
    Encaminhamento
        ↓
      LIAC

Essa alternativa pode simplificar inicialmente o armazenamento, mas pode dificultar futuras funcionalidades que dependam de consultas estruturadas às demandas.

### Decisão inicial

Para a primeira versão, será considerada a utilização de banco de dados para armazenamento das demandas.

Essa escolha permite manter as informações organizadas e cria uma base para futuras evoluções do sistema.
---

## 6. Integração

A primeira versão do sistema terá como principal objetivo receber e registrar as demandas da sociedade.

Não será implementado inicialmente um sistema completo de gerenciamento interno, autenticação ou painel administrativo.

A arquitetura deverá, entretanto, permitir futuras integrações, como:
- painel para a equipe do LIAC;
- autenticação de usuários;
- envio de notificações;
- integração com APIs;
- consulta e acompanhamento das demandas;
- geração de indicadores.

Dessa forma, a primeira versão permanecerá delimitada ao objetivo do estágio, sem impedir a evolução futura do sistema.
---

## 7. Hospedagem

Para a hospedagem da interface web do projeto será utilizado o GitHub Pages.

O GitHub Pages permite publicar arquivos estáticos diretamente a partir do repositório do projeto, sendo adequado para a disponibilização de páginas desenvolvidas com HTML, CSS e JavaScript.

Entretanto, o GitHub Pages não oferece execução de linguagens no lado do servidor, como PHP. Dessa forma, caso o sistema utilize PHP para processamento das demandas, será necessário utilizar um serviço de hospedagem ou servidor separado para executar o backend.

Durante o desenvolvimento, o backend será executado localmente utilizando o XAMPP.

A hospedagem definitiva do backend e do banco de dados deverá ser definida posteriormente, considerando a infraestrutura disponível para o Projeto LIAC e os requisitos de segurança e funcionamento do sistema.

A arquitetura prevista é:

    USUÁRIO
       ↓
    GITHUB PAGES
       ↓
    HTML + CSS + JavaScript
       ↓
    BACKEND / API
       ↓
    PHP
       ↓
    MySQL
---

## 8. Controle de versão

O Git será utilizado para controle de versão do código-fonte.

O projeto será mantido em um repositório GitHub, permitindo:

- registrar alterações;
- recuperar versões anteriores;
- acompanhar a evolução do projeto;
- organizar o desenvolvimento;
- facilitar a continuidade do projeto por outros estudantes.

O uso de controle de versão também contribui para a documentação das alterações realizadas durante o estágio.

---

## 9. Arquitetura inicial proposta

A partir da pesquisa realizada, a arquitetura inicial considerada para o projeto é:

    USUÁRIO
       ↓
    NAVEGADOR
       ↓
    HTML + CSS + JavaScript
       ↓
    PHP
       ↓
    MySQL

O usuário acessará a interface pelo navegador e preencherá o formulário de demanda.

O JavaScript poderá auxiliar nas interações e validações realizadas no navegador.

O PHP será responsável pelo processamento dos dados no servidor e pela comunicação com o banco de dados.

O MySQL será utilizado para o armazenamento estruturado das demandas.

---

## 10. Justificativa da escolha tecnológica

A combinação de HTML, CSS, JavaScript, PHP e MySQL foi definida como arquitetura inicial por atender às necessidades identificadas para a primeira versão do sistema e permitir uma implementação progressiva.

A arquitetura também é compatível com o ambiente de desenvolvimento disponível atualmente, utilizando XAMPP para execução local.
A solução foi mantida relativamente simples para que o sistema possa ser desenvolvido dentro do escopo e da carga horária do estágio, sem impedir futuras evoluções.
A escolha poderá ser revisada caso a investigação da infraestrutura do LIAC identifique alguma necessidade de integração ou hospedagem que exija outra abordagem.

A utilização do GitHub Pages para a interface permite disponibilizar o site por meio de uma infraestrutura integrada ao repositório GitHub utilizado no desenvolvimento.
Como o GitHub Pages possui caráter de hospedagem estática, o processamento das demandas não será realizado diretamente por ele. Caso seja mantido o uso de PHP e MySQL, será necessária uma infraestrutura separada para o backend e o banco de dados.
Essa separação permite manter a interface e o processamento do sistema independentes, possibilitando futuras alterações na hospedagem sem necessidade de modificar toda a estrutura da aplicação.
---

## 11. Tecnologias definidas inicialmente

| Tecnologia | Utilização |
|---|---|
| HTML | Estrutura das páginas |
| CSS | Estilização e responsividade |
| JavaScript | Interações e validações no navegador |
| PHP | Processamento no servidor |
| MySQL | Armazenamento das demandas |
| XAMPP | Ambiente de desenvolvimento local |
| Git | Controle de versão |
| GitHub | Hospedagem do repositório do código |

---

## 12. Conclusão

A pesquisa tecnológica permitiu definir uma arquitetura inicial compatível com o escopo da primeira versão do sistema.

A solução será desenvolvida utilizando tecnologias web e contará inicialmente com HTML, CSS, JavaScript, PHP e MySQL, utilizando XAMPP para o ambiente local e Git/GitHub para controle de versão.

A arquitetura foi planejada de forma que o sistema possa receber novas funcionalidades futuramente, sem ampliar desnecessariamente o escopo da primeira versão.

A definição da hospedagem e de possíveis integrações externas deverá considerar a infraestrutura efetivamente disponível no LIAC antes da implantação definitiva.