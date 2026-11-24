CREATE DATABASE IF NOT EXISTS liac_demandas
    CHARACTER SET utf8mb4
    COLLATE utf8mb4_unicode_ci;

USE liac_demandas;

CREATE TABLE IF NOT EXISTS tipos_solicitante (
    nome VARCHAR(40) NOT NULL,
    PRIMARY KEY (nome)
) ENGINE = InnoDB DEFAULT CHARSET = utf8mb4 COLLATE = utf8mb4_unicode_ci;

INSERT IGNORE INTO tipos_solicitante (nome) VALUES
    ('Cidadão(ã)'),
    ('Comunidade'),
    ('Escola'),
    ('Empresa'),
    ('Associação ou organização'),
    ('Órgão público'),
    ('Outro');

CREATE TABLE IF NOT EXISTS demandas (
    id                         BIGINT UNSIGNED NOT NULL AUTO_INCREMENT,

    nome                       VARCHAR(150)  NOT NULL,
    email                      VARCHAR(254)  NOT NULL,
    telefone                   VARCHAR(30)   NULL,
    tipo_solicitante           VARCHAR(40)   NOT NULL,
    instituicao                VARCHAR(200)  NULL,
    titulo                     VARCHAR(150)  NOT NULL,
    descricao                  TEXT          NOT NULL,
    publico_afetado            TEXT          NOT NULL,
    tratamento_atual           TEXT          NOT NULL,
    resultado_esperado         TEXT          NOT NULL,
    informacoes_complementares TEXT          NULL,

    data_criacao               DATETIME      NOT NULL DEFAULT CURRENT_TIMESTAMP,
    status                     VARCHAR(20)   NOT NULL DEFAULT 'Pendente',

    PRIMARY KEY (id),
    KEY idx_demandas_status       (status),
    KEY idx_demandas_data_criacao (data_criacao),
    KEY idx_demandas_email        (email),

    CONSTRAINT fk_demandas_tipo_solicitante
        FOREIGN KEY (tipo_solicitante) REFERENCES tipos_solicitante (nome)
        ON UPDATE CASCADE ON DELETE RESTRICT,

    CONSTRAINT ck_demandas_nome_preenchido      CHECK (TRIM(nome) <> ''),
    CONSTRAINT ck_demandas_titulo_preenchido    CHECK (TRIM(titulo) <> ''),
    CONSTRAINT ck_demandas_descricao_preenchida CHECK (TRIM(descricao) <> ''),
    CONSTRAINT ck_demandas_publico_preenchido   CHECK (TRIM(publico_afetado) <> ''),
    CONSTRAINT ck_demandas_tratamento_preench   CHECK (TRIM(tratamento_atual) <> ''),
    CONSTRAINT ck_demandas_resultado_preench    CHECK (TRIM(resultado_esperado) <> ''),
    CONSTRAINT ck_demandas_email_formato        CHECK (email LIKE '_%@_%.__%' AND email NOT LIKE '% %'),
    CONSTRAINT ck_demandas_status               CHECK (status IN (
        'Pendente', 'Em análise', 'Em andamento', 'Concluída', 'Recusada')),
    CONSTRAINT ck_demandas_tamanho_textos       CHECK (
        CHAR_LENGTH(descricao)          <= 5000 AND
        CHAR_LENGTH(publico_afetado)    <= 5000 AND
        CHAR_LENGTH(tratamento_atual)   <= 5000 AND
        CHAR_LENGTH(resultado_esperado) <= 5000 AND
        CHAR_LENGTH(IFNULL(informacoes_complementares, '')) <= 5000)
) ENGINE = InnoDB DEFAULT CHARSET = utf8mb4 COLLATE = utf8mb4_unicode_ci;
