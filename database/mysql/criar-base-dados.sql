-- NovaLens Store: criar a base de dados MySQL/MariaDB.
-- Executa no phpMyAdmin (separador SQL) ou na linha de comandos:
--   mysql -u root -p < database/mysql/criar-base-dados.sql
-- Depois corre "php artisan migrate --seed" para criar as tabelas.

CREATE DATABASE IF NOT EXISTS novalens
  CHARACTER SET utf8mb4
  COLLATE utf8mb4_unicode_ci;

-- Opcional (recomendado): um utilizador só para a loja, em vez de "root".
-- Troca a palavra-passe e coloca os mesmos dados no ficheiro .env.
-- CREATE USER IF NOT EXISTS 'novalens'@'localhost' IDENTIFIED BY 'troca-esta-palavra-passe';
-- GRANT ALL PRIVILEGES ON novalens.* TO 'novalens'@'localhost';
-- FLUSH PRIVILEGES;
