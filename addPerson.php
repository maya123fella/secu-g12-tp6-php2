<?php
// Démarrage de la session pour modifier le tableau $persons.
// Concept : sessions PHP (numéro de slide non indiqué dans l'énoncé fourni).
session_start();

// Vérification de l'envoi du formulaire avec la méthode POST.
// Concept : formulaire et superglobale $_POST (numéro de slide non indiqué dans l'énoncé fourni).
if ($_SERVER['REQUEST_METHOD'] === 'POST'
    && isset($_POST['nom'], $_POST['prenom'], $_POST['points'])) {

    if (!isset($_SESSION['persons'])) {
        $_SESSION['persons'] = [];
    }

    // Ajout d'une personne au tableau associatif.
    $_SESSION['persons'][] = [
        "nom" => trim($_POST['nom']),
        "prenom" => trim($_POST['prenom']),
        "points" => (int) $_POST['points']
    ];
}

// Retour à la page principale après le traitement.
header('Location: index.php');
exit;
?>
