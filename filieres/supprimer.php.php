<?php
require '../connexion.php';

$id = (int) ($_GET['id'] ?? 0);

if ($id > 0) {
    try {
        $stmt = $pdo->prepare("DELETE FROM filieres WHERE id_filiere = :id");
        $stmt->execute([':id' => $id]);
    } catch (PDOException $e) {
        // Si la filière est liée à des étudiants, on redirige proprement
        header('Location: afficher.php?erreur=liee');
        exit;
    }
}

header('Location: afficher.php');
exit;