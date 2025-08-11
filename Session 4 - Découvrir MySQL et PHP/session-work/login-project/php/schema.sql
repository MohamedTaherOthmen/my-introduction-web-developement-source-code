CREATE DATABASE IF NOT EXISTS system_authentification_users;
USE system_authentification_users;

CREATE TABLE IF NOT EXISTS users(
    id INT AUTO_INCREMENT PRIMARY KEY,
    fullname VARCHAR(255) NOT NULL,
    email VARCHAR(255) NOT NULL UNIQUE,
    password VARCHAR(20) NOT NULL UNIQUE,
    created_at TIMESTAMP DEFAULT current_date
);

