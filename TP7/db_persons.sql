
-- Exo 4 : création de la base de données
CREATE DATABASE IF NOT EXISTS db_persons;

-- Exo 6 : sélection de la base puis création de la table
USE db_persons;
DROP TABLE IF EXISTS person;
CREATE TABLE person (
    id     INT PRIMARY KEY AUTO_INCREMENT,   -- AUTO_INCREMENT : l'id se génère tout seul
    nom    VARCHAR(20),
    prenom VARCHAR(20),
    points FLOAT
);

-- Données de départ 
INSERT INTO person (id, nom, prenom, points) VALUES
(1, 'nom1',   'prenom1', 5),
(2, 'nom2',   'prenom2', 10),
(3, 'nom3',   'prenom3', 15),
(4, 'JOHN',   'DOE',     18),
(5, 'BOB',    'CARLTON', 9),
(6, 'RAYANE', 'SMITH',   13),
(7, 'ROSIE',  'WOOD',    14);

-- Vérification
SELECT * FROM person;
