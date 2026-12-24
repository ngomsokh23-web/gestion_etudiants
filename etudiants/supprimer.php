<?php
require '../connexion.php';

$matricule = trim($_GET['matricule'] ?? '');

if ($matricule !== '') {
    $stmt = $pdo->prepare("DELETE FROM etudiants WHERE matricule = :matricule");
    $stmt->execute([':matricule' => $matricule]);
}

header('Location: afficher.php');
exit;