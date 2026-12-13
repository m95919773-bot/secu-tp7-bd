<?php
// persons.php (Exo 12) : affiche le contenu de la table person 
// Connexion à MySQL avec PDO : host, port 3306, user root, mot de passe vide 
$pdo = new PDO("mysql:host=localhost;dbname=db_persons;port=3306;charset=utf8mb4", "root", "");
$stmt = $pdo->query("SELECT * FROM person");       
?>
<!DOCTYPE html>
<html lang="fr">
<head><meta charset="UTF-8"><title>Persons</title></head>
<body>
  <h1>Result:</h1>
  <table border="1">
    <?php
    // Parcourir les résultats ligne par ligne 
    while ($row = $stmt->fetch(PDO::FETCH_ASSOC)) { ?>
      <tr>
        <td><?= $row["id"] ?></td>
        <td><?= htmlspecialchars($row["nom"]) ?></td>
        <td><?= htmlspecialchars($row["prenom"]) ?></td>
        <td><?= $row["points"] ?></td>
      </tr>
    <?php } ?>
  </table>
</body>
</html>
