<?php
require '../connexion.php';

$sql = "SELECT e.*, f.nom_filiere, n.nom_niveau 
        FROM etudiants e
        LEFT JOIN filieres f ON e.id_filiere = f.id_filiere
        LEFT JOIN niveaux n ON e.id_niveau = n.id_niveau
        ORDER BY e.nom ASC, e.prenom ASC";
$stmt = $pdo->query($sql);
$etudiants = $stmt->fetchAll();
?>
<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <title>Liste des &Eacute;tudiants</title>
    <link rel="stylesheet" href="../style.css">
</head>
<body>
    <header>
        <h1>Gestion des &Eacute;tudiants</h1>
        <nav>
            <a href="../index.php">Accueil</a>
            <a href="afficher.php">&Eacute;tudiants</a>
            <a href="../filieres/afficher.php">Fili&egrave;res</a>
            <a href="../niveaux/afficher.php">Niveaux</a>
        </nav>
    </header>

    <main>
        <h2>Liste des &eacute;tudiants</h2>
        <p><a href="ajouter.php" class="btn">+ Ajouter un &eacute;tudiant</a></p>

        <?php if (empty($etudiants)): ?>
            <p>Aucun &eacute;tudiant enregistr&eacute; pour le moment.</p>
        <?php else: ?>
            <table border="1" cellpadding="8" cellspacing="0">
                <thead>
                    <tr>
                        <th>Matricule</th>
                        <th>Nom</th>
                        <th>Pr&eacute;nom</th>
                        <th>Fili&egrave;re</th>
                        <th>Niveau</th>
                        <th>Actions</th>
                    </tr>
                </thead>
                <tbody>
                    <?php foreach ($etudiants as $e): ?>
                        <tr>
                            <td><?= h($e['matricule']) ?></td>
                            <td><?= h($e['nom']) ?></td>
                            <td><?= h($e['prenom']) ?></td>
                            <td><?= h($e['nom_filiere'] ?? 'Non d&eacute;finie') ?></td>
                            <td><?= h($e['nom_niveau'] ?? 'Non d&eacute;fini') ?></td>
                            <td>
                                <a href="modifier.php?matricule=<?= urlencode($e['matricule']) ?>">Modifier</a> |
                                <a href="supprimer.php?matricule=<?= urlencode($e['matricule']) ?>" onclick="return confirm('Supprimer cet &eacute;tudiant ?');">Supprimer</a>
                            </td>
                        </tr>
                    <?php endforeach; ?>
                </tbody>
            </table>
        <?php endif; ?>
    </main>
</body>
</html>