<?php
// index.php (TP7) : même page que le TP6, mais les données viennent de MySQL
// [Cours PHP, slide N] = cours PHP (ch6) ; [Cours BD, slide N] = cours Bases de données (ch5)

// Connexion à MySQL avec PDO : host, port 3306, user root, mot de passe vide [Cours BD, slides 81-82]
$pdo = new PDO("mysql:host=localhost;dbname=db_persons;port=3306;charset=utf8mb4", "root", "");

// Lire toutes les personnes [Cours BD, slides 83-84]
$stmt = $pdo->query("SELECT id, nom, prenom, points FROM person ORDER BY id");
$persons = $stmt->fetchAll(PDO::FETCH_ASSOC);   // tableau associatif [Cours PHP, slide 64]

// Nombre de lignes avec count [Cours PHP, slide 65]
$lignes = count($persons);

// Total des points avec une boucle foreach [Cours PHP, slide 69]
$points = 0;
foreach ($persons as $person) {
    $points = $points + $person["points"];
}
?>
<!DOCTYPE html>
<html lang="fr">
<head>
  <meta charset="UTF-8">
  <title>Gestion Persons</title>
  <link rel="stylesheet" href="style.css">
</head>
<body>
  <div class="container">
    <table>
      <thead>
        <tr><th>N°</th><th>Nom</th><th>Prénom</th><th>Points</th><th>Select</th></tr>
      </thead>
      <tbody>
        <?php
        // PHP mélangé avec HTML : une ligne <tr> par personne [Cours PHP, slides 18-21 et 27]
        foreach ($persons as $person) { ?>
          <tr class="row">
            <td class="col_number"><?= $person["id"] ?></td>
            <td class="col_text"><?= htmlspecialchars($person["nom"]) ?></td>
            <td class="col_text"><?= htmlspecialchars($person["prenom"]) ?></td>
            <td class="col_number"><?= $person["points"] ?></td>
            <td class="col_chkbox"><input type="checkbox"></td>
          </tr>
        <?php } ?>
      </tbody>
    </table>

    <!-- p1 = nombre de lignes, p3 = total des points (ids imposés par l'énoncé) -->
    <div class="summary">
      <span id="p1"><?= $lignes ?> ligne(s)</span>
      <span id="p3">Total point(s)= <?= $points ?></span>
    </div>

    <!-- Boutons du schéma de l'exercice 16 (Modifier = nouveau bouton du TP7) -->
    <div class="actions">
      <a class="btn btn-console" href="dataJson.php">Console Tableau</a>
      <a class="btn btn-delete"  href="formDelete.php">Supprimer</a>
      <a class="btn btn-update"  href="formUpdate.php">Modifier</a>
      <a class="btn btn-add"     href="formAdd.php">Ajouter</a>
    </div>
  </div>
</body>
</html>
