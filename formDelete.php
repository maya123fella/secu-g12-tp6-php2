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
    <title>Supprimer une personne</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>
    <main class="form-container">
        <form action="deletePerson.php" method="post">
            <label for="id">ID:</label>
            <input type="number" id="id" name="id" min="1" required>

            <div class="form-actions">
                <button type="submit" class="button delete">Supprimer</button>
                <a href="index.php" class="button cancel">Annuler</a>
            </div>
        </form>
    </main>
</body>
</html>
