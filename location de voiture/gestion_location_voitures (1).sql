-- Création de la base de données
CREATE DATABASE IF NOT EXISTS gestion_location_voitures;
USE gestion_location_voitures;

-- Table `utilisateurs` (Admins & Agents)
CREATE TABLE utilisateurs (
    id INT AUTO_INCREMENT PRIMARY KEY,
    nom VARCHAR(100) NOT NULL,
    prenom VARCHAR(100) NOT NULL,
    email VARCHAR(150) UNIQUE NOT NULL,
    mot_de_passe VARCHAR(255) NOT NULL,
    role ENUM('admin', 'agent') DEFAULT 'agent',
    date_creation TIMESTAMP DEFAULT CURRENT_TIMESTAMP
);

-- Table `clients`
CREATE TABLE clients (
    id INT AUTO_INCREMENT PRIMARY KEY,
    nom VARCHAR(100) NOT NULL,
    prenom VARCHAR(100) NOT NULL,
    email VARCHAR(150) UNIQUE NOT NULL,
    telephone VARCHAR(20),
    adresse TEXT,
    permis_conduire VARCHAR(50) UNIQUE NOT NULL,
    date_inscription TIMESTAMP DEFAULT CURRENT_TIMESTAMP
);

-- Table `categories_voitures` (Ex: Économique, SUV, Luxe...)
CREATE TABLE categories_voitures (
    id INT AUTO_INCREMENT PRIMARY KEY,
    nom VARCHAR(100) NOT NULL UNIQUE,
    description TEXT
);

-- Table `voitures`
CREATE TABLE voitures (
    id INT AUTO_INCREMENT PRIMARY KEY,
    marque VARCHAR(100) NOT NULL,
    modele VARCHAR(100) NOT NULL,
    annee INT NOT NULL CHECK (annee >= 1900),
    immatriculation VARCHAR(20) UNIQUE NOT NULL,
    categorie_id INT NOT NULL,
    prix_par_jour DECIMAL(10,2) NOT NULL CHECK (prix_par_jour >= 0),
    statut ENUM('disponible', 'louée', 'en maintenance') DEFAULT 'disponible',
    FOREIGN KEY (categorie_id) REFERENCES categories_voitures(id) ON DELETE CASCADE
);

-- Table `locations`
CREATE TABLE locations (
    id INT AUTO_INCREMENT PRIMARY KEY,
    client_id INT,
    voiture_id INT,
    date_debut DATE NOT NULL,
    date_fin DATE NOT NULL,
    statut ENUM('en cours', 'terminée', 'annulée') DEFAULT 'en cours',
    FOREIGN KEY (client_id) REFERENCES clients(id) ON DELETE CASCADE,
    FOREIGN KEY (voiture_id) REFERENCES voitures(id) ON DELETE CASCADE
);

-- Table `paiements`
CREATE TABLE paiements (
    id INT AUTO_INCREMENT PRIMARY KEY,
    location_id INT,
    montant DECIMAL(10,2) NOT NULL CHECK (montant >= 0),
    methode ENUM('carte bancaire', 'espèces', 'virement') NOT NULL,
    date_paiement TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    FOREIGN KEY (location_id) REFERENCES locations(id) ON DELETE CASCADE
);

-- Insertion des utilisateurs (Admin & Agents)
INSERT INTO utilisateurs (nom, prenom, email, mot_de_passe, role) VALUES
('Admin', 'Location', 'admin@location.com', SHA2('admin123', 256), 'admin'),
('Durand', 'Sophie', 'sophie.durand@location.com', SHA2('agent123', 256), 'agent');

-- Insertion de quelques clients
INSERT INTO clients (nom, prenom, email, telephone, adresse, permis_conduire) VALUES
('Martin', 'Paul', 'paul.martin@example.com', '0612345678', '12 Rue de Paris', 'AB123456'),
('Lemoine', 'Julie', 'julie.lemoine@example.com', '0698765432', '34 Avenue des Champs', 'CD789012');

-- Insertion des catégories de voitures
INSERT INTO categories_voitures (nom, description) VALUES
('Économique', 'Petites voitures à faible consommation de carburant'),
('SUV', 'Véhicules tout-terrain avec plus d’espace'),
('Luxe', 'Voitures haut de gamme avec confort supérieur');

-- Insertion de quelques voitures
INSERT INTO voitures (marque, modele, annee, immatriculation, categorie_id, prix_par_jour, statut) VALUES
('Toyota', 'Yaris', 2020, 'AB-123-CD', 1, 40.00, 'disponible'),
('Renault', 'Kadjar', 2022, 'EF-456-GH', 2, 70.00, 'louée'),
('Mercedes', 'Classe S', 2021, 'IJ-789-KL', 3, 150.00, 'disponible');

-- Insertion de locations
INSERT INTO locations (client_id, voiture_id, date_debut, date_fin, statut) VALUES
(1, 1, '2025-04-10', '2025-04-15', 'en cours'),
(2, 2, '2025-04-05', '2025-04-08', 'terminée');

-- Insertion des paiements
INSERT INTO paiements (location_id, montant, methode) VALUES
(1, 200.00, 'carte bancaire'),
(2, 280.00, 'espèces');
