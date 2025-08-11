-- =============================================
-- FICHIER : `database_commands.sql`
-- DESCRIPTION : Commandes MySQL essentielles avec exemples
-- UTILISATION : Exécuter dans un client MySQL (ex: phpMyAdmin, MySQL Workbench)
-- =============================================

-- ******************************
-- 1. GESTION DES BASES DE DONNÉES
-- ******************************

-- Créer une nouvelle base de données
CREATE DATABASE IF NOT EXISTS ma_boutique;

-- Lister toutes les bases de données disponibles
SHOW DATABASES;

-- Sélectionner une base de données pour y travailler
USE ma_boutique;

-- Supprimer une base de données (attention ! action irréversible)
-- DROP DATABASE ma_boutique;


-- **************************
-- 2. GESTION DES TABLES
-- **************************

-- Créer une table 'clients' avec différentes colonnes
CREATE TABLE IF NOT EXISTS clients (
    id INT AUTO_INCREMENT PRIMARY KEY,
    nom VARCHAR(50) NOT NULL,
    prenom VARCHAR(50),
    email VARCHAR(100) UNIQUE,
    date_inscription DATE DEFAULT CURRENT_DATE,
    solde DECIMAL(10,2) DEFAULT 0.00
) ENGINE=InnoDB;

-- Voir la structure d'une table
DESCRIBE clients;

-- Modifier une table (ajouter une colonne)
ALTER TABLE clients ADD COLUMN telephone VARCHAR(15) AFTER email;

-- Supprimer une table (attention ! action irréversible)
-- DROP TABLE clients;


-- ******************************
-- 3. OPERATIONS CRUD DE BASE
-- ******************************

-- INSERTION (Create)
-- Insérer un seul enregistrement
INSERT INTO clients (nom, prenom, email, telephone)
VALUES ('Dupont', 'Jean', 'jean.dupont@email.com', '0612345678');

-- Insérer plusieurs enregistrements en une commande
INSERT INTO clients (nom, prenom, email) VALUES
('Martin', 'Sophie', 'sophie.martin@email.com'),
('Durand', 'Pierre', 'pierre.durand@email.com');

-- LECTURE (Read)
-- Sélectionner tous les champs de tous les clients
SELECT * FROM clients;

-- Sélectionner des champs spécifiques avec condition
SELECT nom, prenom FROM clients WHERE solde > 0;

-- Sélection avec tri et limite
SELECT * FROM clients ORDER BY date_inscription DESC LIMIT 5;

-- MISE À JOUR (Update)
-- Modifier l'email d'un client spécifique
UPDATE clients 
SET email = 'nouvel.email@jean-dupont.com', telephone = '0623456789'
WHERE id = 1;

-- Suppression (Delete)
-- Supprimer un client spécifique
DELETE FROM clients WHERE id = 3;


-- ******************************
-- 4. REQUÊTES AVANCÉES
-- ******************************

-- Jointure entre tables (exemple avec une table 'commandes')
CREATE TABLE IF NOT EXISTS commandes (
    id INT AUTO_INCREMENT PRIMARY KEY,
    client_id INT,
    montant DECIMAL(10,2),
    date_commande DATETIME DEFAULT CURRENT_TIMESTAMP,
    FOREIGN KEY (client_id) REFERENCES clients(id)
);

-- Requête avec jointure
SELECT c.nom, c.prenom, co.montant, co.date_commande
FROM clients c
JOIN commandes co ON c.id = co.client_id;

-- Agrégations
SELECT 
    COUNT(*) AS nombre_clients,
    AVG(solde) AS solde_moyen,
    MAX(date_inscription) AS dernier_inscrit
FROM clients;

-- Requête avec groupement
SELECT YEAR(date_inscription) AS annee, COUNT(*) AS inscriptions
FROM clients
GROUP BY annee
ORDER BY annee;

-- ******************************
-- FIN DU FICHIER
-- ******************************