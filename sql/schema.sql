-- ============================================================
-- Universidade Nekoshinobi - Script de criação do banco
-- Execute este arquivo inteiro no MySQL/MariaDB.
-- ============================================================
DROP DATABASE IF EXISTS nekoshinobi;
CREATE DATABASE nekoshinobi
  CHARACTER SET utf8mb4
  COLLATE utf8mb4_unicode_ci;
USE nekoshinobi;

-- Tabela 1: cursos (lado "1" do relacionamento)
CREATE TABLE cursos (
  id            INT UNSIGNED NOT NULL AUTO_INCREMENT,
  nome          VARCHAR(80)  NOT NULL,
  descricao     VARCHAR(255) NOT NULL,
  mestre        VARCHAR(80)  NOT NULL,
  nivel_perigo  TINYINT UNSIGNED NOT NULL DEFAULT 1,
  vagas         SMALLINT UNSIGNED NOT NULL DEFAULT 10,
  criado_em     TIMESTAMP NOT NULL DEFAULT CURRENT_TIMESTAMP,
  PRIMARY KEY (id),
  UNIQUE KEY uq_cursos_nome (nome),
  CONSTRAINT ck_cursos_perigo CHECK (nivel_perigo BETWEEN 1 AND 5),
  CONSTRAINT ck_cursos_vagas  CHECK (vagas BETWEEN 1 AND 50)
) ENGINE=InnoDB;

-- Tabela 2: gatos (lado "N" do relacionamento)
CREATE TABLE gatos (
  id               INT UNSIGNED NOT NULL AUTO_INCREMENT,
  nome             VARCHAR(80)  NOT NULL,
  email            VARCHAR(120) NOT NULL,
  vidas_restantes  TINYINT UNSIGNED NOT NULL DEFAULT 9,
  faixa            ENUM('branca','amarela','verde','roxa','preta') NOT NULL DEFAULT 'branca',
  status           ENUM('ativo','em_missao','aposentado') NOT NULL DEFAULT 'ativo',
  curso_id         INT UNSIGNED NOT NULL,
  data_matricula   DATE NOT NULL,
  criado_em        TIMESTAMP NOT NULL DEFAULT CURRENT_TIMESTAMP,
  PRIMARY KEY (id),
  UNIQUE KEY uq_gatos_email (email),
  KEY idx_gatos_curso (curso_id),
  CONSTRAINT ck_gatos_vidas CHECK (vidas_restantes BETWEEN 1 AND 9),
  CONSTRAINT fk_gatos_curso FOREIGN KEY (curso_id)
    REFERENCES cursos (id)
    ON DELETE RESTRICT
    ON UPDATE CASCADE
) ENGINE=InnoDB;
