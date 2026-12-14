<?php
// Démarrage de la session pour accéder aux données partagées.
// Concept : sessions PHP (numéro de slide non indiqué dans l'énoncé fourni).
session_start();
?>
<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Ajouter une personne</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>
    <main class="form-container">
        <form action="addPerson.php" method="post">
            <label for="nom">Nom:</label>
            <input type="text" id="nom" name="nom" required>

            <label for="prenom">Prénom:</label>
            <input type="text" id="prenom" name="prenom" required>

            <label for="points">Points:</label>
            <input type="number" id="points" name="points" required>

            <div class="form-actions">
                <button type="submit" class="button add">Ajouter</button>
                <a href="index.php" class="button cancel">Annuler</a>
            </div>
        </form>
    </main>
</body>
</html>
