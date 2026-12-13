<?php
// dataJson.php : affiche le JSON de $persons, $lignes et $points (comme au TP6)

// Connexion à MySQL avec PDO : host, port 3306, user root, mot de passe vide 
$pdo = new PDO("mysql:host=localhost;dbname=db_persons;port=3306;charset=utf8mb4", "root", "");

// Lire les personnes 
$persons = $pdo->query("SELECT id, nom, prenom, points FROM person ORDER BY id")->fetchAll(PDO::FETCH_ASSOC);

$lignes = count($persons);                        // 
$points = 0;
foreach ($persons as $person) {                   // boucle 
    $points = $points + $person["points"];
}

// Encoder les 3 variables en JSON 
$json = json_encode(["data" => $persons, "lignes" => $lignes, "points" => $points]);
?>
<!DOCTYPE html>
<html lang="fr">
<head>
  <meta charset="UTF-8">
  <title>dataJson</title>
  <link rel="stylesheet" href="style.css">
</head>
<body>
  <div class="container">
    <p class="json"><?= htmlspecialchars($json) ?></p>
    <div class="actions"><a class="btn btn-blue" href="index.php">Retour</a></div>
  </div>
</body>
</html>
