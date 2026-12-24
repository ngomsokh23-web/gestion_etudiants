<?php
require '../connexion.php';

$id = (int) ($_GET['id'] ?? 0);

if ($id > 0) {
    try {
        $stmt = $pdo->prepare("DELETE FROM niveaux WHERE id_niveau = :id");
        $stmt->execute([':id' => $id]);
    } catch (PDOException $e) {
        header('Location: afficher.php?erreur=lie');
        exit;
    }
}

header('Location: afficher.php');
exit;