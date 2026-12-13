<?php /* formDelete.php : formulaire de suppression   */ ?>
<!DOCTYPE html>
<html lang="fr">
<head>
  <meta charset="UTF-8">
  <title>Supprimer une personne</title>
  <link rel="stylesheet" href="style.css">
</head>
<body>
  <div class="container">
    <!-- Les données partent en POST vers deletePerson.php  -->
    <form action="deletePerson.php" method="POST">
      <label for="form_id">id:</label>
      <input type="number" name="valId" id="form_id" required><br>

      <button type="submit" class="btn btn-blue">Supprimer</button>
      <a class="btn btn-blue" href="index.php">Annuler</a>
    </form>
  </div>
</body>
</html>
