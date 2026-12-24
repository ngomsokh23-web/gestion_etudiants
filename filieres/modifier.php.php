<?php
require '../connexion.php';

$id = (int) ($_GET['id'] ?? 0);
if ($id <= 0) {
    header('Location: afficher.php');
    exit;
}

$stmt = $pdo->prepare("SELECT * FROM filieres WHERE id_filiere = :id");
$stmt->execute([':id' => $id]);
$filiere = $stmt->fetch();

if (!$filiere) {
    header('Location: afficher.php');
    exit;
}

$erreur = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $nom_filiere = trim($_POST['nom_filiere'] ?? '');

    if ($nom_filiere === '') {
        $erreur = "Veuillez saisir le nom de la fili&egrave;re.";
    } else {
        try {
            $stmt = $pdo->prepare("UPDATE filieres SET nom_filiere = :nom_filiere WHERE id_filiere = :id");
            $stmt->execute([
                ':nom_filiere' => $nom_filiere,
                ':id'          => $id
            ]);
            header('Location: afficher.php');
            exit;
        } catch (PDOException $e) {
            $erreur = "Erreur lors de la modification de la fili&egrave;re.";
        }
    }
}
?>
<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <title>Modifier une Fili&egrave;re</title>
    <link rel="stylesheet" href="../style.css">
</head>
<body>
    <header>
        <h1>Gestion des &Eacute;tudiants</h1>
        <nav>
            <a href="../index.php">Accueil</a>
            <a href="../etudiants/afficher.php">&Eacute;tudiants</a>
            <a href="afficher.php">Fili&egrave;res</a>
            <a href="../niveaux/afficher.php">Niveaux</a>
        </nav>
    </header>

    <main>
        <h2>Modifier une fili&egrave;re</h2>

        <?php if ($erreur): ?>
            <p style="color: red;"><?= $erreur ?></p>
        <?php endif; ?>

        <form method="post" action="">
            <p>
                <label>Nom de la fili&egrave;re :</label><br>
                <input type="text" name="nom_filiere" value="<?= h($filiere['nom_filiere']) ?>" required>
            </p>
            <p>
                <button type="submit" class="btn">Enregistrer les modifications</button>
                <a href="afficher.php">Annuler</a>
            </p>
        </form>
    </main>
</body>
</html>