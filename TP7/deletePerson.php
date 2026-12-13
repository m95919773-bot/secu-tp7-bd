<?php
// deletePerson.php : supprime la personne qui a l'id saisi 

// id reçu en POST 
$id = $_POST["valId"];

// Connexion à MySQL avec PDO : host, port 3306, user root, mot de passe vide 
$pdo = new PDO("mysql:host=localhost;dbname=db_persons;port=3306;charset=utf8mb4", "root", "");

// Supprimer la ligne 
$stmt = $pdo->prepare("DELETE FROM person WHERE id = :id");
$stmt->execute(["id" => $id]);

// Redirection vers index.php 
header("Location: index.php");
exit;
