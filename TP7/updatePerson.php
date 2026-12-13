<?php
// updatePerson.php : modifie une personne 

// Valeurs reçues en POST 
$id     = $_POST["valId"];
$nom    = $_POST["valNom"];
$prenom = $_POST["valPrenom"];
$points = $_POST["valPoints"];

// Connexion à MySQL avec PDO : host, port 3306, user root, mot de passe vide 
$pdo = new PDO("mysql:host=localhost;dbname=db_persons;port=3306;charset=utf8mb4", "root", "");

// Mettre à jour la ligne qui a cet id 
$sql  = "UPDATE person SET nom = :nom, prenom = :prenom, points = :points WHERE id = :id";
$stmt = $pdo->prepare($sql);
$stmt->execute(["nom" => $nom, "prenom" => $prenom, "points" => $points, "id" => $id]);

// Redirection vers index.php
header("Location: index.php");
exit;
