-- Executado automaticamente pelo MySQL na PRIMEIRA vez que o container sobe.
-- Para rodar de novo: docker compose down -v && docker compose up -d

SET NAMES utf8mb4;

-- Usuários do sistema
CREATE TABLE IF NOT EXISTS usuario (
    id         INT AUTO_INCREMENT PRIMARY KEY,
    nome       VARCHAR(100) NOT NULL,
    email      VARCHAR(150) NOT NULL UNIQUE,
    senha      VARCHAR(255) NOT NULL,
    criado_em  TIMESTAMP DEFAULT CURRENT_TIMESTAMP
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- Tentativas de login (proteção contra força bruta)
CREATE TABLE IF NOT EXISTS login_tentativa (
    id         INT AUTO_INCREMENT PRIMARY KEY,
    ip         VARCHAR(45)  NOT NULL,
    email      VARCHAR(150) NOT NULL,
    criado_em  TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    INDEX idx_ip_data (ip, criado_em),
    INDEX idx_email_data (email, criado_em)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- Marcas (exemplo de cadastro completo)
CREATE TABLE IF NOT EXISTS marca (
    id         INT AUTO_INCREMENT PRIMARY KEY,
    nome       VARCHAR(100) NOT NULL UNIQUE,
    criado_em  TIMESTAMP DEFAULT CURRENT_TIMESTAMP
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

INSERT INTO marca (nome) VALUES ('Acme'), ('Atlas'), ('Zênite');

-- ------------------------------------------------------------
-- APENAS PARA DESENVOLVIMENTO
-- Usuário de teste: admin@admin.com / admin123
-- A senha é guardada com password_hash() e conferida com password_verify().
-- Em produção, REMOVA este usuário ou troque a senha (ver README).
-- ------------------------------------------------------------
INSERT INTO usuario (nome, email, senha) VALUES
('Administrador', 'admin@admin.com', '$2y$12$F/NyfNW0QJdKkQUnGUf0K.gQioLlIHeNhcyFau6VQxjA.HnkUaxZ6');
