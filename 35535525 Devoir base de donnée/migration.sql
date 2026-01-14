CREATE DATABASE gestion_produits;

USE gestion_produits;

CREATE TABLE produits (
    id INT PRIMARY KEY AUTO_INCREMENT,
    nom VARCHAR(100),
    prix DECIMAL(10, 2),
    quantite INT
);

INSERT INTO produits (nom, prix, quantite) VALUES
('Boisson', 50000, 10),
('Riz', 150000, 5),
('Amuse_gueule', 5000, 20);

exit;