CREATE DATABASE IF NOT EXISTS prompt_repository;
USE prompt_repository;


CREATE TABLE users (
    id INT AUTO_INCREMENT PRIMARY KEY,
    username VARCHAR(50) NOT NULL,
    email VARCHAR(100) NOT NULL UNIQUE,
    password VARCHAR(255) NOT NULL,
    role ENUM('user','admin') DEFAULT 'user'
);


CREATE TABLE categories (
    id INT AUTO_INCREMENT PRIMARY KEY,
    name VARCHAR(50) NOT NULL UNIQUE
);

CREATE TABLE prompts (
    id INT AUTO_INCREMENT PRIMARY KEY,
    title VARCHAR(100) NOT NULL,
    content TEXT NOT NULL,
    user_id INT NOT NULL,
    category_id INT NOT NULL,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    FOREIGN KEY (user_id) REFERENCES users(id) ON DELETE CASCADE,
    FOREIGN KEY (category_id) REFERENCES categories(id) ON DELETE CASCADE
);



INSERT INTO users (username, email, password, role) VALUES 
('Admin', 'admin@example.com', '$2y$10$eBKn6r0U2iTLQWgOhrYg3e3WxR.1l7m4Kx4X5aPQvZ4iB7oF5t4Fm', 'admin'),
('younes', 'younes1@example.com', '$2y$10$T2b5Bfv6kz6.jq1nY9zp8uH.pciI/Y1s71GJfxCUYp6V7I5vO/6WO', 'user'), 
('barrag', 'barrag@example.com', '$2y$10$T2b5Bfv6kz6.jq1nY9zp8uH.pciI/Y1s71GJfxCUYp6V7I5vO/6WO', 'user'); 

INSERT INTO categories (name) VALUES ('Code'), ('Marketing'), ('DevOps'), ('SQL');


INSERT INTO prompts (title, content, user_id, category_id) VALUES
('Script PHP PDO', 'Écrire un script PHP pour se connecter à MySQL en utilisant PDO.', 1, 1),
('Plan Marketing IA', 'Créer un plan de marketing pour une startup utilisant l’IA.', 2, 2),
('Automation DevOps', 'Créer un script d’automatisation pour déployer une application sur Linux.', 3, 3),
('Requête SQL JOIN', 'Écrire une requête SQL avec INNER JOIN pour lier deux tables.', 2, 4);