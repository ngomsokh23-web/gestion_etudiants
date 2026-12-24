<?php
require '../connexion.php';

$erreur = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $nom_niveau = trim($_POST['nom_niveau'] ?? '');

    if ($nom_niveau === '') {
        $erreur = "Veuillez saisir le nom du niveau.";
    } else {
        try {
            $stmt = $pdo->prepare("INSERT INTO niveaux (nom_niveau) VALUES (:nom_niveau)");
            $stmt->execute([':nom_niveau' => $nom_niveau]);
            header('Location: afficher.php');
            exit;
        } catch (PDOException $e) {
            $erreur = "Erreur lors de l'ajout du niveau.";
        }
    }
}
?>
<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <title>Ajouter un Niveau</title>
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
        <h2>Ajouter un niveau</h2>

        <?php if ($erreur): ?>
            <p style="color: red;"><?= $erreur ?></p>
        <?php endif; ?>

        <form method="post" action="">
            <p>
                <label>Nom du niveau :</label><br>
                <input type="text" name="nom_niveau" required>
            </p>
            <p>
                <button type="submit" class="btn">Enregistrer</button>
                <a href="afficher.php">Annuler</a>
            </p>
        </form>
    </main>
</body>
</html>