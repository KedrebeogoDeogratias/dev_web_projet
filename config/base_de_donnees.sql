-- Script de creation de la base de donnees pour le site de recettes
-- A executer dans phpMyAdmin ou en ligne de commande MySQL

-- Creation de la base de donnees
CREATE DATABASE IF NOT EXISTS site_recettes CHARACTER SET utf8 COLLATE utf8_general_ci;

-- Selection de la base de donnees
USE site_recettes;

-- Table des utilisateurs
CREATE TABLE IF NOT EXISTS utilisateurs (
    id INT AUTO_INCREMENT PRIMARY KEY,
    pseudo VARCHAR(50) NOT NULL UNIQUE,
    email VARCHAR(100) NOT NULL UNIQUE,
    mot_de_passe VARCHAR(255) NOT NULL,
    date_inscription DATETIME DEFAULT CURRENT_TIMESTAMP
) ENGINE=InnoDB;

-- Table des recettes
CREATE TABLE IF NOT EXISTS recettes (
    id INT AUTO_INCREMENT PRIMARY KEY,
    id_utilisateur INT NOT NULL,
    titre VARCHAR(150) NOT NULL,
    description TEXT,
    ingredients TEXT NOT NULL,
    etapes TEXT NOT NULL,
    image VARCHAR(255),
    date_creation DATETIME DEFAULT CURRENT_TIMESTAMP,
    FOREIGN KEY (id_utilisateur) REFERENCES utilisateurs(id) ON DELETE CASCADE
) ENGINE=InnoDB;

-- Table des notes (notation de 1 a 5)
CREATE TABLE IF NOT EXISTS notes (
    id INT AUTO_INCREMENT PRIMARY KEY,
    id_recette INT NOT NULL,
    id_utilisateur INT NOT NULL,
    note INT NOT NULL CHECK (note >= 1 AND note <= 5),
    date_notation DATETIME DEFAULT CURRENT_TIMESTAMP,
    FOREIGN KEY (id_recette) REFERENCES recettes(id) ON DELETE CASCADE,
    FOREIGN KEY (id_utilisateur) REFERENCES utilisateurs(id) ON DELETE CASCADE,
    UNIQUE KEY unique_note (id_recette, id_utilisateur)
) ENGINE=InnoDB;

-- Table des favoris
CREATE TABLE IF NOT EXISTS favoris (
    id INT AUTO_INCREMENT PRIMARY KEY,
    id_utilisateur INT NOT NULL,
    id_recette INT NOT NULL,
    date_ajout DATETIME DEFAULT CURRENT_TIMESTAMP,
    FOREIGN KEY (id_utilisateur) REFERENCES utilisateurs(id) ON DELETE CASCADE,
    FOREIGN KEY (id_recette) REFERENCES recettes(id) ON DELETE CASCADE,
    UNIQUE KEY unique_favori (id_utilisateur, id_recette)
) ENGINE=InnoDB;

-- Insertion de quelques donnees de test (optionnel)
-- Utilisateur de test (mot de passe: test123)
INSERT INTO utilisateurs (pseudo, email, mot_de_passe) VALUES 
('chef_martin', 'martin@exemple.fr', '$2y$10$92IXUNpkjO0rOQ5byMi.Ye4oKoEa3Ro9llC/.og/at2.uheWG/igi');

-- Recettes de test
INSERT INTO recettes (id_utilisateur, titre, description, ingredients, etapes, image) VALUES 
(1, 'Tarte aux pommes maison', 'Une delicieuse tarte aux pommes traditionnelle', 
'- 1 pate brisee\n- 4 pommes\n- 50g de sucre\n- 1 sachet de sucre vanille\n- 20g de beurre', 
'1. Prechauffer le four a 180°C\n2. Etaler la pate dans un moule\n3. Eplucher et couper les pommes en lamelles\n4. Disposer les pommes sur la pate\n5. Saupoudrer de sucre et ajouter des noisettes de beurre\n6. Cuire 35 minutes', 
NULL),
(1, 'Quiche lorraine', 'La vraie recette de la quiche lorraine', 
'- 1 pate brisee\n- 200g de lardons\n- 3 oeufs\n- 20cl de creme fraiche\n- Sel et poivre', 
'1. Prechauffer le four a 200°C\n2. Etaler la pate dans un moule\n3. Faire revenir les lardons\n4. Battre les oeufs avec la creme\n5. Ajouter les lardons\n6. Verser sur la pate\n7. Cuire 30 minutes', 
NULL);
