
CREATE DATABASE IF NOT EXISTS mediatheque;

USE mediatheque;  

CREATE TABLE IF NOT EXISTS adherents ( 
    id INT AUTO_INCREMENT PRIMARY KEY, 
    nom VARCHAR(100) NOT NULL,   
    prenom VARCHAR(100) NOT NULL, 
    email VARCHAR(150) NOT NULL UNIQUE, 
    telephone VARCHAR(20),
    date_inscription DATE NOT NULL, 
    statut ENUM('actif', 'suspendu') DEFAULT 'actif'
);

CREATE TABLE IF NOT EXISTS ouvrages (   
    id INT AUTO_INCREMENT PRIMARY KEY,
    auteur VARCHAR(100) NOT NULL,
    isbn VARCHAR(150)  UNIQUE NOT NULL,
    annee_publication SMALLINT,
    titre VARCHAR(250) NOT NULL,
    nombre_exemplaires INT NOT NULL DEFAULT 1,

    CHECK (nombre_exemplaires >= 0),
    CHECK (annee_publication BETWEEN 1000 AND 2026)
);

CREATE TABLE IF NOT EXISTS categories (  
    id INT AUTO_INCREMENT PRIMARY KEY,
    libelle VARCHAR(100) NOT NULL UNIQUE,
    description TEXT    
);

CREATE TABLE IF NOT EXISTS prets (     
    id INT AUTO_INCREMENT PRIMARY KEY,
    date_sortie DATE NOT NULL, 
    date_retour_prevue DATE NOT NULL,
    date_retour_reelle DATE NULL,
    adherent_id INT NOT NULL,  
    ouvrage_id INT NOT NULL,

    FOREIGN KEY (adherent_id) REFERENCES adherents(id) ON DELETE RESTRICT,
    FOREIGN KEY (ouvrage_id) REFERENCES ouvrages(id) ON DELETE RESTRICT
);


CREATE TABLE IF NOT EXISTS ouvrage_categories (
    ouvrage_id INT NOT NULL, 
    categorie_id INT NOT NULL,

    PRIMARY KEY (ouvrage_id, categorie_id), 

    FOREIGN KEY (ouvrage_id) REFERENCES ouvrages(id) ON DELETE CASCADE,
    FOREIGN KEY (categorie_id) REFERENCES categories(id) ON DELETE CASCADE
);

