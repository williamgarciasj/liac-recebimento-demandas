\set ON_ERROR_STOP on

CREATE DATABASE liac_demandas
    ENCODING 'UTF8'
    TEMPLATE template0;

\connect liac_demandas

CREATE TABLE IF NOT EXISTS tipos_solicitante (
    nome VARCHAR(40) NOT NULL,
    CONSTRAINT pk_tipos_solicitante PRIMARY KEY (nome)
);

INSERT INTO tipos_solicitante (nome) VALUES
    ('Cidadão(ã)'),
    ('Comunidade'),
    ('Escola'),
    ('Empresa'),
    ('Associação ou organização'),
    ('Órgão público'),
    ('Outro')
ON CONFLICT (nome) DO NOTHING;

CREATE TABLE IF NOT EXISTS demandas (
    id                         BIGINT GENERATED ALWAYS AS IDENTITY,

    nome                       VARCHAR(150)  NOT NULL,
    email                      VARCHAR(254)  NOT NULL,
    telefone                   VARCHAR(30),
    tipo_solicitante           VARCHAR(40)   NOT NULL,
    instituicao                VARCHAR(200),
    titulo                     VARCHAR(150)  NOT NULL,
    descricao                  TEXT          NOT NULL,
    publico_afetado            TEXT          NOT NULL,
    tratamento_atual           TEXT          NOT NULL,
    resultado_esperado         TEXT          NOT NULL,
    informacoes_complementares TEXT,

    data_criacao               TIMESTAMPTZ   NOT NULL DEFAULT now(),
    status                     VARCHAR(20)   NOT NULL DEFAULT 'Pendente',

    CONSTRAINT pk_demandas PRIMARY KEY (id),

    CONSTRAINT fk_demandas_tipo_solicitante
        FOREIGN KEY (tipo_solicitante) REFERENCES tipos_solicitante (nome)
        ON UPDATE CASCADE ON DELETE RESTRICT,

    CONSTRAINT ck_demandas_nome_preenchido      CHECK (btrim(nome) <> ''),
    CONSTRAINT ck_demandas_titulo_preenchido    CHECK (btrim(titulo) <> ''),
    CONSTRAINT ck_demandas_descricao_preenchida CHECK (btrim(descricao) <> ''),
    CONSTRAINT ck_demandas_publico_preenchido   CHECK (btrim(publico_afetado) <> ''),
    CONSTRAINT ck_demandas_tratamento_preench   CHECK (btrim(tratamento_atual) <> ''),
    CONSTRAINT ck_demandas_resultado_preench    CHECK (btrim(resultado_esperado) <> ''),

    CONSTRAINT ck_demandas_email_formato
        CHECK (email ~* '^[^@[:space:]]+@[^@[:space:]]+\.[^@[:space:]]+$'),

    CONSTRAINT ck_demandas_status
        CHECK (status IN ('Pendente', 'Em análise', 'Em andamento', 'Concluída', 'Recusada')),

    CONSTRAINT ck_demandas_tamanho_textos CHECK (
        char_length(descricao)          <= 5000 AND
        char_length(publico_afetado)    <= 5000 AND
        char_length(tratamento_atual)   <= 5000 AND
        char_length(resultado_esperado) <= 5000 AND
        char_length(coalesce(informacoes_complementares, '')) <= 5000
    )
);

COMMENT ON TABLE  demandas        IS 'Demandas recebidas pelo formulário do Canal de Demandas do LIAC';
COMMENT ON COLUMN demandas.status IS 'Pendente (inicial), Em análise, Em andamento, Concluída ou Recusada';

CREATE INDEX IF NOT EXISTS idx_demandas_status       ON demandas (status);
CREATE INDEX IF NOT EXISTS idx_demandas_data_criacao ON demandas (data_criacao DESC);
CREATE INDEX IF NOT EXISTS idx_demandas_email        ON demandas (lower(email));

DO $$
BEGIN
    IF NOT EXISTS (SELECT 1 FROM pg_roles WHERE rolname = 'liac_app') THEN
        CREATE ROLE liac_app LOGIN;
    END IF;
END
$$;

REVOKE ALL ON DATABASE liac_demandas FROM PUBLIC;
GRANT CONNECT ON DATABASE liac_demandas TO liac_app;
GRANT USAGE   ON SCHEMA public TO liac_app;
GRANT INSERT  ON demandas TO liac_app;
