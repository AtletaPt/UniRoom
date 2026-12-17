DROP TABLE IF EXISTS fotos;
DROP TABLE IF EXISTS alojamentos;
DROP TABLE IF EXISTS utilizadores;

CREATE TABLE utilizadores (
  id            INTEGER PRIMARY KEY AUTOINCREMENT,
  is_admin      INTEGER NOT NULL DEFAULT 0,
  nome          TEXT    NOT NULL,
  email         TEXT    NOT NULL UNIQUE,
  palavra_passe TEXT    NOT NULL,
  tipo_conta    TEXT    NOT NULL CHECK (tipo_conta IN ('estudante', 'senhorio')),
  criado_em     TEXT    NOT NULL DEFAULT (datetime('now'))
);


CREATE TABLE alojamentos (
  id                   INTEGER PRIMARY KEY AUTOINCREMENT,
  utilizador_id        INTEGER NOT NULL,
  titulo               TEXT    NOT NULL,
  tipo                 TEXT    NOT NULL CHECK (tipo IN ('quarto', 'apartamento', 'estudio', 'casa')),
  tipologia            TEXT,
  descricao            TEXT    NOT NULL,
  cidade               TEXT    NOT NULL,
  distrito             TEXT,
  morada               TEXT    NOT NULL,
  universidade         TEXT,
  preco                REAL    NOT NULL CHECK (preco >= 0),
  agua                 INTEGER NOT NULL DEFAULT 0,
  eletricidade         INTEGER NOT NULL DEFAULT 0,
  gas                  INTEGER NOT NULL DEFAULT 0,
  internet             INTEGER NOT NULL DEFAULT 0,
  limpeza              INTEGER NOT NULL DEFAULT 0,
  despesas_extra       TEXT,
  area                 REAL,
  quartos              INTEGER,
  banhos               INTEGER,
  disponiveis          INTEGER,
  mobilado             INTEGER NOT NULL DEFAULT 0,
  wifi                 INTEGER NOT NULL DEFAULT 0,
  elevador             INTEGER NOT NULL DEFAULT 0,
  exterior             INTEGER NOT NULL DEFAULT 0,
  cozinha              INTEGER NOT NULL DEFAULT 0,
  transportes          INTEGER NOT NULL DEFAULT 0,
  data_disponibilidade TEXT    NOT NULL,
  duracao              TEXT,
  nome_anunciante      TEXT    NOT NULL,
  email_anunciante     TEXT    NOT NULL,
  telefone_anunciante  TEXT,
  criado_em            TEXT    NOT NULL DEFAULT (datetime('now')),

  FOREIGN KEY (utilizador_id) REFERENCES utilizadores(id) ON DELETE CASCADE
);


CREATE TABLE fotos (
  id            INTEGER PRIMARY KEY AUTOINCREMENT,
  alojamento_id INTEGER NOT NULL,
  ordem         INTEGER NOT NULL,
  capa          INTEGER NOT NULL DEFAULT 0 CHECK (capa IN (0, 1)),
  criado_em     TEXT    NOT NULL DEFAULT (datetime('now')),

  FOREIGN KEY (alojamento_id) REFERENCES alojamentos(id) ON DELETE CASCADE
);