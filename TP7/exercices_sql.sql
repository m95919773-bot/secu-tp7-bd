-- =====================================================================
-- Exo 5 : liste des bases de données
SHOW DATABASES;

-- Exo 7 : liste des tables
USE db_persons;
SHOW TABLES;
SHOW TABLES FROM mysql;

-- Exo 8 : lire le contenu d'une table (le cours écrit PARITIONS, c'est PARTITIONS)
SELECT * FROM information_schema.PARTITIONS LIMIT 5;
SELECT table_catalog, table_name, avg_row_length FROM information_schema.PARTITIONS LIMIT 5;
SELECT table_name FROM information_schema.PARTITIONS LIMIT 5;

-- Exo 9 : structure d'une table
USE db_persons;

DESCRIBE person;

DESCRIBE information_schema.PARTITIONS;

-- Exo 10 : 

USE db_persons;

/* Insertion de 2 lignes (l'id se génère tout seul) */
INSERT INTO person (nom, prenom, points) VALUES ("JOHN", "DOE", 15);
INSERT INTO person (nom, prenom, points) VALUES ("BOB", "CARLTON", 9);

/* Sélection de toutes les colonnes */
SELECT * FROM person;

/* Sélection de 2 colonnes */
SELECT nom, prenom FROM person;

/* Suppression d'une ligne (remplace 2 par un id qui existe dans ta table) */
DELETE FROM person WHERE id = 2;
SELECT * FROM person;

/* Modification de la colonne points pour la ligne qui a id=1 */
UPDATE person SET points = 18 WHERE id = 1;
SELECT * FROM person;