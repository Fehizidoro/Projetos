-- ============================================
-- INTERCLASSE SESI 2026 - Schema do Banco
-- ============================================

CREATE DATABASE IF NOT EXISTS interclasse_sesi_2026
CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci;

USE interclasse_sesi_2026;

-- Tabela de Professores
CREATE TABLE IF NOT EXISTS professores (
    id INT AUTO_INCREMENT PRIMARY KEY,
    nome VARCHAR(100) NOT NULL,
    email VARCHAR(100) NOT NULL UNIQUE,
    senha VARCHAR(255) NOT NULL,
    ativo TINYINT(1) DEFAULT 1,
    criado_em DATETIME DEFAULT CURRENT_TIMESTAMP,
    atualizado_em DATETIME DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP
) ENGINE=InnoDB;

-- Tabela de Inscrições
CREATE TABLE IF NOT EXISTS inscricoes (
    id INT AUTO_INCREMENT PRIMARY KEY,
    numero_inscricao VARCHAR(20) NOT NULL UNIQUE,
    nome_completo VARCHAR(150) NOT NULL,
    serie_turma VARCHAR(20) NOT NULL,
    email VARCHAR(100) NOT NULL,
    modalidade_1 VARCHAR(50) DEFAULT NULL,
    modalidade_2 VARCHAR(50) DEFAULT NULL,
    posicao_preferida_1 VARCHAR(50) DEFAULT NULL,
    posicao_preferida_2 VARCHAR(50) DEFAULT NULL,
    possui_problema_saude TINYINT(1) DEFAULT 0,
    problema_saude TEXT DEFAULT NULL,
    usa_medicamentos TINYINT(1) DEFAULT 0,
    medicamentos TEXT DEFAULT NULL,
    contato_emergencia VARCHAR(100) DEFAULT NULL,
    telefone_emergencia VARCHAR(20) DEFAULT NULL,
    observacoes_saude TEXT DEFAULT NULL,
    aceite_responsabilidade TINYINT(1) DEFAULT 0,
    status ENUM('ativa', 'cancelada', 'pendente') DEFAULT 'ativa',
    criado_em DATETIME DEFAULT CURRENT_TIMESTAMP,
    atualizado_em DATETIME DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
    INDEX idx_serie (serie_turma),
    INDEX idx_email (email),
    INDEX idx_numero (numero_inscricao),
    INDEX idx_modalidade1 (modalidade_1),
    INDEX idx_modalidade2 (modalidade_2)
) ENGINE=InnoDB;

-- Tabela de Mensagens do Chat
CREATE TABLE IF NOT EXISTS mensagens_chat (
    id INT AUTO_INCREMENT PRIMARY KEY,
    inscricao_id INT NOT NULL,
    professor_id INT DEFAULT NULL,
    remetente ENUM('aluno', 'professor') NOT NULL,
    mensagem TEXT NOT NULL,
    lida TINYINT(1) DEFAULT 0,
    criado_em DATETIME DEFAULT CURRENT_TIMESTAMP,
    FOREIGN KEY (inscricao_id) REFERENCES inscricoes(id) ON DELETE CASCADE,
    FOREIGN KEY (professor_id) REFERENCES professores(id) ON DELETE SET NULL,
    INDEX idx_inscricao (inscricao_id),
    INDEX idx_lida (lida)
) ENGINE=InnoDB;

-- Tabela de Campeões
CREATE TABLE IF NOT EXISTS campeoes (
    id INT AUTO_INCREMENT PRIMARY KEY,
    modalidade VARCHAR(50) NOT NULL,
    equipe_campea VARCHAR(100) NOT NULL,
    serie VARCHAR(20) NOT NULL,
    foto_equipe VARCHAR(255) DEFAULT NULL,
    ano INT DEFAULT 2026,
    criado_em DATETIME DEFAULT CURRENT_TIMESTAMP,
    atualizado_em DATETIME DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP
) ENGINE=InnoDB;

-- Tabela de Escalações
CREATE TABLE IF NOT EXISTS escalacoes (
    id INT AUTO_INCREMENT PRIMARY KEY,
    inscricao_id INT NOT NULL,
    modalidade VARCHAR(50) NOT NULL,
    posicao_oficial VARCHAR(50) DEFAULT NULL,
    tipo ENUM('titular', 'reserva') DEFAULT 'reserva',
    professor_id INT DEFAULT NULL,
    criado_em DATETIME DEFAULT CURRENT_TIMESTAMP,
    atualizado_em DATETIME DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
    FOREIGN KEY (inscricao_id) REFERENCES inscricoes(id) ON DELETE CASCADE,
    FOREIGN KEY (professor_id) REFERENCES professores(id) ON DELETE SET NULL,
    INDEX idx_modalidade (modalidade),
    INDEX idx_tipo (tipo)
) ENGINE=InnoDB;

-- Tabela de Horários dos Jogos
CREATE TABLE IF NOT EXISTS horarios_jogos (
    id INT AUTO_INCREMENT PRIMARY KEY,
    data_jogo DATE NOT NULL,
    horario TIME NOT NULL,
    quadra VARCHAR(50) NOT NULL,
    modalidade VARCHAR(50) NOT NULL,
    turma_1 VARCHAR(20) NOT NULL,
    turma_2 VARCHAR(20) NOT NULL,
    resultado VARCHAR(50) DEFAULT NULL,
    observacao TEXT DEFAULT NULL,
    criado_em DATETIME DEFAULT CURRENT_TIMESTAMP,
    atualizado_em DATETIME DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
    INDEX idx_data (data_jogo),
    INDEX idx_modalidade_h (modalidade)
) ENGINE=InnoDB;

-- Tabela de Regras/Conteúdos
CREATE TABLE IF NOT EXISTS conteudos (
    id INT AUTO_INCREMENT PRIMARY KEY,
    tipo ENUM('regras', 'regulamento', 'condutas', 'protagonismo', 'avisos') NOT NULL,
    titulo VARCHAR(200) NOT NULL,
    conteudo LONGTEXT NOT NULL,
    arquivo VARCHAR(255) DEFAULT NULL,
    ativo TINYINT(1) DEFAULT 1,
    criado_em DATETIME DEFAULT CURRENT_TIMESTAMP,
    atualizado_em DATETIME DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
    INDEX idx_tipo (tipo)
) ENGINE=InnoDB;

-- Tabela de Configurações
CREATE TABLE IF NOT EXISTS configuracoes (
    id INT AUTO_INCREMENT PRIMARY KEY,
    chave VARCHAR(100) NOT NULL UNIQUE,
    valor TEXT NOT NULL,
    atualizado_em DATETIME DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP
) ENGINE=InnoDB;

-- ============================================
-- DADOS INICIAIS
-- ============================================

-- Professor padrão (senha: sesi2026)
INSERT INTO professores (nome, email, senha) VALUES
('Professor SESI', 'professor@sesi.com', '$2y$10$YWJhZGVmZ2hpamtsbW5vcA$');

-- Configurações iniciais
INSERT INTO configuracoes (chave, valor) VALUES
('data_limite_inscricao', '2026-05-16 23:59:59'),
('inscricoes_abertas', '1'),
('data_jogos_8_9', '2026-05-19'),
('data_jogos_6_7', '2026-05-20');

-- Horários exemplo
INSERT INTO horarios_jogos (data_jogo, horario, quadra, modalidade, turma_1, turma_2) VALUES
('2026-05-19', '08:00:00', 'Quadra 1', 'Handebol Masculino', '8º A', '8º B'),
('2026-05-19', '09:00:00', 'Quadra 1', 'Handebol Feminino', '8º A', '9º A'),
('2026-05-19', '10:00:00', 'Quadra 2', 'Vôlei Misto', '9º A', '9º B'),
('2026-05-19', '11:00:00', 'Quadra 1', 'Handebol Masculino', '9º A', '9º B'),
('2026-05-20', '08:00:00', 'Quadra 1', 'Handebol Feminino', '6º A', '7º A'),
('2026-05-20', '09:00:00', 'Quadra 2', 'Vôlei Misto', '6º B', '7º B'),
('2026-05-20', '10:00:00', 'Quadra 1', 'Handebol Masculino', '7º A', '7º B'),
('2026-05-20', '11:00:00', 'Quadra 2', 'Vôlei Misto', '6º A', '6º B');
