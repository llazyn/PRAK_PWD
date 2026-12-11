CREATE DATABASE IF NOT EXISTS db_perpustakaan_mvc;
USE db_perpustakaan_mvc;

CREATE TABLE books (
    id INT PRIMARY KEY AUTO_INCREMENT,
    title VARCHAR(255) NOT NULL,
    author VARCHAR(150) NOT NULL,
    category VARCHAR(100) NOT NULL,
    edition VARCHAR(50) NOT NULL,
    stock INT NOT NULL DEFAULT 0,
    cover VARCHAR(255) NOT NULL
);

INSERT INTO books (title, author, category, edition, stock, cover) VALUES
('Laskar Pelangi', 'Andrea Hirata', 'Fiksi', 'Edisi ke-1', 12, 'default_book.png'),
('Clean Code', 'Robert C. Martin', 'Teknologi', 'Edisi ke-1', 4, 'default_book.png'),
('Filosofi Teras', 'Henry Manampiring', 'Filsafat', 'Edisi Revisi', 2, 'default_book.png');
