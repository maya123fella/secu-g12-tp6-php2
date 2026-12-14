<?php
// Démarrage de la session pour conserver les données entre les différentes pages.
// Concept : sessions PHP (numéro de slide non indiqué dans l'énoncé fourni).
session_start();

// Initialisation du tableau associatif $persons lors de la première visite.
// Concept : tableau associatif PHP (numéro de slide non indiqué dans l'énoncé fourni).
if (!isset($_SESSION['persons'])) {
    $_SESSION['persons'] = [
        ["nom" => "nom1", "prenom" => "prenom1", "points" => 5],
        ["nom" => "nom2", "prenom" => "prenom2", "points" => 10],
        ["nom" => "nom3", "prenom" => "prenom3", "points" => 15]
    ];
}

$persons = $_SESSION['persons'];
$lignes = count($persons);
$points = 0;

// Calcul du total des points.
// Concept : boucle foreach (numéro de slide non indiqué dans l'énoncé fourni).
foreach ($persons as $person) {
    $points += (int) $person['points'];
}
?>
<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Gestion des personnes</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>
    <main class="container">
        <table>
            <thead>
                <tr>
                    <th class="col_number">N°</th>
                    <th class="col_text">Nom</th>
                    <th class="col_text">Prénom</th>
                    <th class="col_number">Points</th>
                    <th class="col_chkbox">Select</th>
                </tr>
            </thead>
            <tbody>
                <?php foreach ($persons as $index => $person): ?>
                    <tr class="row">
                        <td class="col_number"><?= $index + 1 ?></td>
                        <td class="col_text"><?= htmlspecialchars($person['nom']) ?></td>
                        <td class="col_text"><?= htmlspecialchars($person['prenom']) ?></td>
                        <td class="col_number"><?= (int) $person['points'] ?></td>
                        <td class="col_chkbox">
                            <input type="checkbox">
                        </td>
                    </tr>
                <?php endforeach; ?>
            </tbody>
            <tfoot>
                <tr>
                    <td id="p1" colspan="2"><?= $lignes ?> ligne(s)</td>
                    <td colspan="2" id="p3">Total point(s) = <?= $points ?></td>
                    <td></td>
                </tr>
            </tfoot>
        </table>

        <div class="actions">
            <a class="button console" href="dataJson.php">Console Tableau</a>
            <a class="button delete" href="formDelete.php">Supprimer</a>
            <a class="button add" href="formAdd.php">Ajouter</a>
        </div>
    </main>
</body>
</html>
