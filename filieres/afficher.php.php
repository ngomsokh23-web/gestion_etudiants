<?php
require '../connexion.php';

$stmt = $pdo->query("SELECT * FROM filieres ORDER BY nom_filiere ASC");
$filieres = $stmt->fetchAll();
?>
<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <title>Liste des Fili&egrave;res</title>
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
        <h2>Liste des fili&egrave;res</h2>
        <p><a href="ajouter.php" class="btn">+ Ajouter une fili&egrave;re</a></p>

        <?php if (empty($filieres)): ?>
            <p>Aucune fili&egrave;re enregistr&eacute;e pour le moment.</p>
        <?php else: ?>
            <table border="1" cellpadding="8" cellspacing="0">
                <thead>
                    <tr>
                        <th>ID</th>
                        <th>Nom de la fili&egrave;re</th>
                        <th>Actions</th>
                    </tr>
                </thead>
                <tbody>
                    <?php foreach ($filieres as $f): ?>
                        <tr>
                            <td><?= $f['id_filiere'] ?></td>
                            <td><?= h($f['nom_filiere']) ?></td>
                            <td>
                                <a href="modifier.php?id=<?= $f['id_filiere'] ?>">Modifier</a> |
                                <a href="supprimer.php?id=<?= $f['id_filiere'] ?>" onclick="return confirm('Supprimer cette fili&egrave;re ?');">Supprimer</a>
                            </td>
                        </tr>
                    <?php endforeach; ?>
                </tbody>
            </table>
        <?php endif; ?>
    </main>
</body>
</html>