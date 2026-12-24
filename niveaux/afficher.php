<?php
require '../connexion.php';

$id = (int) ($_GET['id'] ?? 0);
if ($id <= 0) {
    header('Location: afficher.php');
    exit;
}

$stmt = $pdo->prepare("SELECT * FROM niveaux WHERE id_niveau = :id");
$stmt->execute([':id' => $id]);
$niveau = $stmt->fetch();

if (!$niveau) {
    header('Location: afficher.php');
    exit;
}

$erreur = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $nom_niveau = trim($_POST['nom_niveau'] ?? '');

    if ($nom_niveau === '') {
        $erreur = "Veuillez saisir le nom du niveau.";
    } else {
        try {
            $stmt = $pdo->prepare("UPDATE niveaux SET nom_niveau = :nom_niveau WHERE id_niveau = :id");
            $stmt->execute([
                ':nom_niveau' => $nom_niveau,
                ':id'         => $id
            ]);
            header('Location: afficher.php');
            exit;
        } catch (PDOException $e) {
            $erreur = "Erreur lors de la modification du niveau.";
        }
    }
}
?>
<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <title>Modifier un Niveau</title>
    <link rel="stylesheet" href="../style.css">
</head>
<body>
    <header>
        <h1>Gestion des &Eacute;tudiants</h1>
        <nav>
            <a href="../index.php">Accueil</a>
            <a href="../etudiants/afficher.php">&Eacute;tudiants</a>
            <a href="../filieres/afficher.php">Fili&egrave;res</a>
            <a href="afficher.php">Niveaux</a>
        </nav>
    </header>

    <main>
        <h2>Modifier un niveau</h2>

        <?php if ($erreur): ?>
            <p style="color: red;"><?= $erreur ?></p>
        <?php endif; ?>

        <form method="post" action="">
            <p>
                <label>Nom du niveau :</label><br>
                <input type="text" name="nom_niveau" value="<?= h($niveau['nom_niveau']) ?>" required>
            </p>
            <p>
                <button type="submit" class="btn">Enregistrer les modifications</button>
                <a href="afficher.php">Annuler</a>
            </p>
        </form>
    </main>
</body>
</html>