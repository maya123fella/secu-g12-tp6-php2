<?php
// Démarrage de la session pour récupérer les données du tableau.
// Concept : sessions PHP (numéro de slide non indiqué dans l'énoncé fourni).
session_start();

$persons = $_SESSION['persons'] ?? [];
$lignes = count($persons);
$points = 0;

// Calcul du total des points.
foreach ($persons as $person) {
    $points += (int) $person['points'];
}

// Encodage des trois variables demandées au format JSON.
$data = [
    "persons" => $persons,
    "lignes" => $lignes,
    "points" => $points
];
?>
<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Console Tableau</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>
    <main class="json-container">
        <pre><?= htmlspecialchars(json_encode($data, JSON_PRETTY_PRINT | JSON_UNESCAPED_UNICODE)) ?></pre>
        <a href="index.php" class="button return">Retour</a>
    </main>
</body>
</html>
