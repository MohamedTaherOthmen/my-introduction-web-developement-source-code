CREATE DATABASE IF NOT EXISTS mahmoud;
USE mahmoud;

CREATE TABLE clients(
	id INT AUTO_INCREMENT PRIMARY KEY,
    nom VARCHAR(100) NOT NULL,
    prenom VARCHAR(150) NOT NULL,
    email VARCHAR(255) NOT NULL UNIQUE,
    solde DECIMAL(10, 2) NOT NULL DEFAULT 0.00,
    date_created TIMESTAMP DEFAULT current_timestamp
);

DESCRIBE clients;

INSERT INTO clients (nom, prenom, email, solde)
VALUES ('rejeb', 'salma', 'rejebsalma08@gmail.com', 200);
INSERT INTO clients (nom, prenom, email, solde)
VALUES ('othmen', 'mohamed taher', 'mohamedtaher.othman@gmail.com', 500);


SELECT * FROM clients;

