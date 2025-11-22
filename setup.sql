-- Buat database
CREATE DATABASE IF NOT EXISTS todo_db;

-- Gunakan database
USE todo_db;

-- Buat tabel todos
CREATE TABLE IF NOT EXISTS todos (
    id INT AUTO_INCREMENT PRIMARY KEY,
    task VARCHAR(255) NOT NULL,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
);

-- Insert contoh data (optional)
INSERT INTO todos (task) VALUES 
('Belajar PHP untuk Azure'),
('Deploy aplikasi ke Azure App Services'),
('Buat dokumentasi project');