-- Execute como root: sudo mysql < banco.sql
CREATE DATABASE IF NOT EXISTS meusistema CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci;
USE meusistema;

CREATE TABLE IF NOT EXISTS tarefas (
  id         INT AUTO_INCREMENT PRIMARY KEY,
  titulo     VARCHAR(120) NOT NULL,
  descricao  TEXT NULL,
  prioridade ENUM('baixa','media','alta') NOT NULL DEFAULT 'media',
  status     ENUM('pendente','andamento','concluida') NOT NULL DEFAULT 'pendente',
  prazo      DATE NULL,
  criado_em  TIMESTAMP DEFAULT CURRENT_TIMESTAMP
) ENGINE=InnoDB;

CREATE USER IF NOT EXISTS 'meusistema_user'@'localhost' IDENTIFIED BY 'Senha@123';
GRANT SELECT, INSERT, UPDATE, DELETE ON meusistema.* TO 'meusistema_user'@'localhost';
FLUSH PRIVILEGES;

INSERT INTO tarefas (titulo, descricao, prioridade, status, prazo) VALUES
('Configurar servidor', 'Instalar Apache, PHP e MySQL na VM', 'alta', 'concluida', CURDATE()),
('Criar CRUD', 'Implementar INSERT, SELECT, UPDATE e DELETE', 'alta', 'andamento', DATE_ADD(CURDATE(), INTERVAL 3 DAY));
