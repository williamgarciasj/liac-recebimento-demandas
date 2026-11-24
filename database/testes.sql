SELECT 'Teste 1: demanda válida (deve gravar)' AS teste;
INSERT INTO demandas (nome, email, tipo_solicitante, titulo, descricao, publico_afetado, tratamento_atual, resultado_esperado)
VALUES ('TESTE', 'teste@exemplo.com', 'Escola', 'Teste', 'd', 'p', 'a', 'r');

SELECT 'Teste 2: tipo_solicitante inexistente (deve falhar)' AS teste;
INSERT INTO demandas (nome, email, tipo_solicitante, titulo, descricao, publico_afetado, tratamento_atual, resultado_esperado)
VALUES ('TESTE', 'teste@exemplo.com', 'Hacker', 'Teste', 'd', 'p', 'a', 'r');

SELECT 'Teste 3: nome só com espaços (deve falhar)' AS teste;
INSERT INTO demandas (nome, email, tipo_solicitante, titulo, descricao, publico_afetado, tratamento_atual, resultado_esperado)
VALUES ('   ', 'teste@exemplo.com', 'Escola', 'Teste', 'd', 'p', 'a', 'r');

SELECT 'Teste 4: e-mail inválido (deve falhar)' AS teste;
INSERT INTO demandas (nome, email, tipo_solicitante, titulo, descricao, publico_afetado, tratamento_atual, resultado_esperado)
VALUES ('TESTE', 'sem-arroba', 'Escola', 'Teste', 'd', 'p', 'a', 'r');

SELECT 'Teste 5: status inválido (deve falhar)' AS teste;
INSERT INTO demandas (nome, email, tipo_solicitante, titulo, descricao, publico_afetado, tratamento_atual, resultado_esperado, status)
VALUES ('TESTE', 'teste@exemplo.com', 'Escola', 'Teste', 'd', 'p', 'a', 'r', 'Hackeada');

SELECT 'Teste 6: campo obrigatório ausente (deve falhar)' AS teste;
INSERT INTO demandas (nome, email, tipo_solicitante, descricao, publico_afetado, tratamento_atual, resultado_esperado)
VALUES ('TESTE', 'teste@exemplo.com', 'Escola', 'd', 'p', 'a', 'r');

SELECT 'Teste 7: título com mais de 150 caracteres (deve falhar)' AS teste;
INSERT INTO demandas (nome, email, tipo_solicitante, titulo, descricao, publico_afetado, tratamento_atual, resultado_esperado)
VALUES ('TESTE', 'teste@exemplo.com', 'Escola', REPEAT('x', 151), 'd', 'p', 'a', 'r');

SELECT 'Teste 8: descrição com mais de 5000 caracteres (deve falhar)' AS teste;
INSERT INTO demandas (nome, email, tipo_solicitante, titulo, descricao, publico_afetado, tratamento_atual, resultado_esperado)
VALUES ('TESTE', 'teste@exemplo.com', 'Escola', 'Teste', REPEAT('x', 5001), 'p', 'a', 'r');

SELECT 'Teste 9: apagar tipo em uso (deve falhar)' AS teste;
DELETE FROM tipos_solicitante WHERE nome = 'Escola';

SELECT 'Resultado: deve existir apenas a demanda do teste 1' AS teste;
SELECT id, nome, tipo_solicitante, status, data_criacao FROM demandas WHERE nome = 'TESTE';
DELETE FROM demandas WHERE nome = 'TESTE';
