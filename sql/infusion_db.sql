-- INFUSION - Base de données
CREATE DATABASE IF NOT EXISTS infusion_db;
USE infusion_db;

CREATE TABLE categories (
    id_categorie INT AUTO_INCREMENT PRIMARY KEY,
    nom VARCHAR(100) NOT NULL,
    description TEXT
);

CREATE TABLE produits (
    id_produit INT AUTO_INCREMENT PRIMARY KEY,
    nom VARCHAR(150) NOT NULL,
    description TEXT,
    prix DECIMAL(6,2) NOT NULL,
    origine VARCHAR(100),
    stock INT DEFAULT 0,
    id_categorie INT NOT NULL,
    FOREIGN KEY (id_categorie) REFERENCES categories(id_categorie)
);

CREATE TABLE clients (
    id_client INT AUTO_INCREMENT PRIMARY KEY,
    nom VARCHAR(100) NOT NULL,
    prenom VARCHAR(100) NOT NULL,
    email VARCHAR(150) NOT NULL UNIQUE,
    mot_de_passe VARCHAR(255) NOT NULL,
    adresse VARCHAR(255),
    code_postal VARCHAR(10),
    ville VARCHAR(100),
    role VARCHAR(20) DEFAULT 'client',
    date_inscription DATETIME DEFAULT CURRENT_TIMESTAMP
);

CREATE TABLE commandes (
    id_commande INT AUTO_INCREMENT PRIMARY KEY,
    numero_commande VARCHAR(50) NOT NULL UNIQUE,
    id_client INT NOT NULL,
    date_commande DATETIME DEFAULT CURRENT_TIMESTAMP,
    mode_livraison VARCHAR(50),
    frais_livraison DECIMAL(6,2) DEFAULT 0,
    total DECIMAL(8,2) NOT NULL,
    statut VARCHAR(50) DEFAULT 'En attente',
    FOREIGN KEY (id_client) REFERENCES clients(id_client)
);

CREATE TABLE lignes_commande (
    id_ligne INT AUTO_INCREMENT PRIMARY KEY,
    id_commande INT NOT NULL,
    id_produit INT NOT NULL,
    quantite INT NOT NULL DEFAULT 1,
    prix_unitaire DECIMAL(6,2) NOT NULL,
    FOREIGN KEY (id_commande) REFERENCES commandes(id_commande),
    FOREIGN KEY (id_produit) REFERENCES produits(id_produit)
);

CREATE TABLE messages_contact (
    id_message INT AUTO_INCREMENT PRIMARY KEY,
    nom VARCHAR(100) NOT NULL,
    prenom VARCHAR(100) NOT NULL,
    email VARCHAR(150) NOT NULL,
    sujet VARCHAR(100),
    message TEXT NOT NULL,
    date_envoi DATETIME DEFAULT CURRENT_TIMESTAMP,
    lu TINYINT(1) DEFAULT 0
);

-- DONNÉES
INSERT INTO categories (nom, description) VALUES
('Thé vert','Thés verts non oxydés'),('Thé noir','Thés noirs oxydés'),
('Thé blanc','Thés blancs délicats'),('Infusion','Infusions sans théine');

INSERT INTO produits (nom, description, prix, origine, stock, id_categorie) VALUES
('Thé Vert Sencha','Thé vert japonais délicat',8.90,'Japon',50,1),
('Earl Grey Classique','Thé noir parfumé à la bergamote',7.50,'Inde',75,2),
('Rooibos Vanille','Infusion douce sans théine',6.90,'Afrique du Sud',60,4),
('Thé Blanc Pai Mu Tan','Thé blanc aux notes florales',12.50,'Chine',30,3),
('Matcha Premium','Poudre de thé vert haute qualité',15.90,'Japon',25,1),
('Darjeeling First Flush','Le champagne des thés noirs',11.00,'Inde',40,2),
('Camomille Miel','Infusion apaisante',5.90,'France',90,4),
('Gunpowder Menthe','Thé à la menthe marocain',7.90,'Maroc',55,1),
('Aiguilles d''Argent','Thé blanc prestigieux',18.50,'Chine',15,3),
('Verveine Citronnée','Infusion digestive',5.50,'France',80,4);

INSERT INTO clients (nom, prenom, email, mot_de_passe, role) VALUES
('Admin','Infusion','admin@infusion.fr','admin123','admin');
