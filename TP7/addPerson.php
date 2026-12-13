<?php
// addPerson.php : insère une personne dans la table person 

// Récupérer les valeurs du formulaire envoyées en POST 
$nom    = $_POST["valNom"];
$prenom = $_POST["valPrenom"];
$points = $_POST["valPoints"];

// Connexion à MySQL avec PDO : host, port 3306, user root, mot de passe vide [Cours BD, slides 81-82]
$pdo = new PDO("mysql:host=localhost;dbname=db_persons;port=3306;charset=utf8mb4", "root", "");

// Requête paramétrée : l'id est généré tout seul (AUTO_INCREMENT) [Cours BD, slide 92]
$sql  = "INSERT INTO person (nom, prenom, points) VALUES (:nom, :prenom, :points)";
$stmt = $pdo->prepare($sql);
$stmt->execute(["nom" => $nom, "prenom" => $prenom, "points" => $points]);

// Redirection vers index.php [Cours BD, slide 93]
header("Location: index.php");
exit;
