SELECT id, titulo, nome, tipo_solicitante, data_criacao
FROM demandas
WHERE status = 'Pendente'
ORDER BY data_criacao ASC;

SELECT status, COUNT(*) AS total
FROM demandas
GROUP BY status
ORDER BY total DESC;

SELECT t.nome AS tipo_solicitante, COUNT(d.id) AS total
FROM tipos_solicitante t
LEFT JOIN demandas d ON d.tipo_solicitante = t.nome
GROUP BY t.nome
ORDER BY total DESC, t.nome;

SELECT date_trunc('month', data_criacao) AS mes, COUNT(*) AS total
FROM demandas
GROUP BY mes
ORDER BY mes DESC;

SELECT id, titulo, status, data_criacao
FROM demandas
WHERE lower(email) = lower(:'email')
ORDER BY data_criacao DESC;

SELECT id, titulo, nome, email, telefone, instituicao, status, data_criacao
FROM demandas
WHERE titulo ILIKE '%' || :'termo' || '%'
   OR descricao ILIKE '%' || :'termo' || '%'
ORDER BY data_criacao DESC;

UPDATE demandas
SET status = :'novo_status'
WHERE id = :id
RETURNING id, titulo, status;
