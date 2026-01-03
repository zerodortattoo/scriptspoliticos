CREATE DATABASE IF NOT EXISTS script_politico CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci;
USE script_politico;

-- Configurações Gerais
CREATE TABLE config (
  id INT AUTO_INCREMENT PRIMARY KEY,
  titulo_site VARCHAR(255) NOT NULL,
  cor_tema VARCHAR(7) NOT NULL,
  pix_key VARCHAR(255),
  whatsapp VARCHAR(20),
  scripts_head TEXT
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

-- Usuários Administrativos
CREATE TABLE usuarios_admin (
  id INT AUTO_INCREMENT PRIMARY KEY,
  email VARCHAR(255) NOT NULL UNIQUE,
  senha_hash VARCHAR(255) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

-- Notícias
CREATE TABLE noticias (
  id INT AUTO_INCREMENT PRIMARY KEY,
  titulo VARCHAR(255) NOT NULL,
  slug VARCHAR(255) NOT NULL UNIQUE,
  texto TEXT NOT NULL,
  imagem VARCHAR(255)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

-- Candidato
CREATE TABLE candidato (
  id INT AUTO_INCREMENT PRIMARY KEY,
  nome VARCHAR(255) NOT NULL,
  numero INT NOT NULL,
  partido VARCHAR(100),
  biografia TEXT,
  foto VARCHAR(255)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

-- Dados Iniciais (Seed)
-- Admin Padrão: admin@admin.com / password
INSERT INTO usuarios_admin (email, senha_hash) VALUES 
('admin@admin.com', '$2y$10$92IXUNpkjO0rOQ5byMi.Ye4oKoEa3Ro9llC/.og/at2.uheWG/igi');

-- Configuração Padrão
INSERT INTO config (titulo_site, cor_tema, pix_key, whatsapp) VALUES 
('Candidato 2026', '#0d6efd', 'CHAVE_PIX_AQUI', '5511999999999');
