<?php
require 'connexion.php';
$nbEtudiants = (int) $pdo->query('SELECT COUNT(*) FROM etudiants')->fetchColumn();
$nbFilieres = (int) $pdo->query('SELECT COUNT(*) FROM filieres')->fetchColumn();
$nbNiveaux = (int) $pdo->query('SELECT COUNT(*) FROM niveaux')->fetchColumn();
?>
<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <title>Gestion des &eacute;tudiants</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>
<header>
    <h1>Application de Gestion des &Eacute;tudiants</h1>
    <nav>
        <a href="index.php">Accueil</a>
        <a href="etudiants/afficher.php">&Eacute;tudiants</a>
        <a href="filieres/afficher.php">Fili&egrave;res</a>
        <a href="niveaux/afficher.php">Niveaux</a>
    </nav>
</header>
<main>
    <div class="cards">
        <div class="card">
            <div>&Eacute;tudiants</div>
            <div class="num"><?= $nbEtudiants ?></div>
            <a class="btn" href="etudiants/afficher.php">G&eacute;rer les &eacute;tudiants</a>
        </div>
        <div class="card">
            <div>Fili&egrave;res</div>
            <div class="num"><?= $nbFilieres ?></div>
            <a class="btn" href="filieres/afficher.php">G&eacute;rer les fili&egrave;res</a>
        </div>
        <div class="card">
            <div>Niveaux</div>
            <div class="num"><?= $nbNiveaux ?></div>
            <a class="btn" href="niveaux/afficher.php">G&eacute;rer les niveaux</a>
        </div>
    </div>
</main>
</body>
</html>

