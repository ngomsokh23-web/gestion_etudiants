<?php
require '../connexion.php';

$stmt = $pdo->query("SELECT * FROM niveaux ORDER BY nom_niveau ASC");
$niveaux = $stmt->fetchAll();
?>
<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <title>Liste des Niveaux</title>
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
        <h2>Liste des niveaux</h2>
        <p><a href="ajouter.php" class="btn">+ Ajouter un niveau</a></p>

        <?php if (isset($_GET['erreur']) && $_GET['erreur'] === 'lie'): ?>
            <p style="color: red;">Impossible de supprimer ce niveau car il est attribu&eacute; &agrave; un ou plusieurs &eacute;tudiants.</p>
        <?php endif; ?>

        <?php if (empty($niveaux)): ?>
            <p>Aucun niveau enregistr&eacute; pour le moment.</p>
        <?php else: ?>
            <table border="1" cellpadding="8" cellspacing="0">
                <thead>
                    <tr>
                        <th>ID</th>
                        <th>Nom du niveau</th>
                        <th>Actions</th>
                    </tr>
                </thead>
                <tbody>
                    <?php foreach ($niveaux as $n): ?>
                        <tr>
                            <td><?= $n['id_niveau'] ?></td>
                            <td><?= h($n['nom_niveau']) ?></td>
                            <td>
                                <a href="modifier.php?id=<?= $n['id_niveau'] ?>">Modifier</a> |
                                <a href="supprimer.php?id=<?= $n['id_niveau'] ?>" onclick="return confirm('Supprimer ce niveau ?');">Supprimer</a>
                            </td>
                        </tr>
                    <?php endforeach; ?>
                </tbody>
            </table>
        <?php endif; ?>
    </main>
</body>
</html>