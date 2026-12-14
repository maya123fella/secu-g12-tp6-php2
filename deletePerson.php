<?php
// Démarrage de la session pour modifier le tableau $persons.
// Concept : sessions PHP (numéro de slide non indiqué dans l'énoncé fourni).
session_start();

// Vérification de l'envoi du formulaire avec la méthode POST.
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['id'])) {
    $id = filter_var($_POST['id'], FILTER_VALIDATE_INT);

    // L'identifiant affiché commence à 1, tandis que les indices du tableau commencent à 0.
    if ($id !== false && $id >= 1 && isset($_SESSION['persons'][$id - 1])) {
        // Suppression de la personne correspondant à l'identifiant.
        array_splice($_SESSION['persons'], $id - 1, 1);
    }
}

// Retour à la page principale après le traitement.
header('Location: index.php');
exit;
?>
