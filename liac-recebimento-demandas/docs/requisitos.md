# Requisitos do Sistema de Recebimento de Demandas — LIAC

## 1. Usuários

### Solicitante
Pessoa ou organização que deseja apresentar uma demanda ao LIAC.

Pode representar:
- Escola
- Empresa
- Associação
- Comunidade
- Instituição pública
- Pequeno empreendedor
- Pessoa física

### Equipe do LIAC
Responsável por receber e posteriormente analisar as demandas enviadas.

## 2. Informações necessárias

- Nome do solicitante
- E-mail
- Telefone
- Instituição ou comunidade representada
- Tipo de solicitante
- Título da demanda
- Descrição do problema
- Público afetado
- Como a situação é tratada atualmente
- Resultado esperado
- Informações complementares

## 3. Campos do formulário

| Campo | Tipo | Obrigatório |
|---|---|---|
| Nome | Texto | Sim |
| E-mail | E-mail | Sim |
| Telefone | Telefone | Não |
| Tipo de solicitante | Seleção | Sim |
| Instituição/comunidade | Texto | Não |
| Título da demanda | Texto | Sim |
| Descrição do problema | Texto longo | Sim |
| Público afetado | Texto longo | Sim |
| Tratamento atual | Texto longo | Sim |
| Resultado esperado | Texto longo | Sim |
| Informações complementares | Texto longo | Não |

## 4. Regras

- Campos obrigatórios não podem ficar vazios.
- O e-mail deve possuir formato válido.
- O sistema deve validar os dados antes do envio.
- O usuário deve receber uma mensagem após o envio.
- O sistema deve apresentar mensagens de erro quando houver problemas.
- O sistema deve funcionar em computadores e dispositivos móveis.

## 5. Fluxo de submissão

Usuário acessa o sistema
→ conhece o LIAC
→ preenche o formulário
→ sistema valida os dados
→ dados são enviados
→ demanda é registrada/encaminhada
→ usuário recebe confirmação
→ LIAC recebe a demanda para posterior análise.

## 6. Critérios de aceitação

- O usuário consegue acessar e compreender o objetivo do formulário.
- O usuário consegue preencher os campos necessários.
- O sistema impede o envio de campos obrigatórios vazios.
- O sistema identifica dados inválidos.
- Uma demanda válida pode ser enviada.
- O usuário recebe confirmação após o envio.
- O formulário funciona em diferentes tamanhos de tela.