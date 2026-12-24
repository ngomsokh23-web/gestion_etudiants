<?php
require '../connexion.php';

$matricule_id = trim($_GET['matricule'] ?? '');
if ($matricule_id === '') {
    header('Location: afficher.php');
    exit;
}

$stmt = $pdo->prepare("SELECT * FROM etudiants WHERE matricule = :matricule");
$stmt->execute([':matricule' => $matricule_id]);
$etudiant = $stmt->fetch();

if (!$etudiant) {
    header('Location: afficher.php');
    exit;
}

$filieres = $pdo->query("SELECT * FROM filieres ORDER BY nom_filiere ASC")->fetchAll();
$niveaux  = $pdo->query("SELECT * FROM niveaux ORDER BY nom_niveau ASC")->fetchAll();

$erreur = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $matricule  = trim($_POST['matricule'] ?? '');
    $nom        = trim($_POST['nom'] ?? '');
    $prenom     = trim($_POST['prenom'] ?? '');
    $id_filiere = (int) ($_POST['id_filiere'] ?? 0);
    $id_niveau  = (int) ($_POST['id_niveau'] ?? 0);

    if ($matricule === '' || $nom === '' || $prenom === '' || $id_filiere <= 0 || $id_niveau <= 0) {
        $erreur = "Veuillez remplir tous les champs obligatoires.";
    } else {
        try {
            $sql = "UPDATE etudiants 
                    SET matricule = :matricule, 
                        nom = :nom, 
                        prenom = :prenom, 
                        id_filiere = :id_filiere, 
                        id_niveau = :id_niveau 
                    WHERE matricule = :ancien_matricule";
            $stmt = $pdo->prepare($sql);
            $stmt->execute([
                ':matricule'        => $matricule,
                ':nom'              => $nom,
                ':prenom'           => $prenom,
                ':id_filiere'       => $id_filiere,
                ':id_niveau'        => $id_niveau,
                ':ancien_matricule' => $matricule_id
            ]);
            header('Location: afficher.php');
            exit;
        } catch (PDOException $e) {
            $erreur = "Erreur lors de la modification.";
        }
    }
}
?>
<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <title>Modifier un &Eacute;tudiant</title>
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
        <h2>Modifier un &eacute;tudiant</h2>

        <?php if ($erreur): ?>
            <p style="color: red;"><?= $erreur ?></p>
        <?php endif; ?>

        <form method="post" action="">
            <p>
                <label>Matricule :</label><br>
                <input type="text" name="matricule" value="<?= h($etudiant['matricule']) ?>" required>
            </p>
            <p>
                <label>Nom :</label><br>
                <input type="text" name="nom" value="<?= h($etudiant['nom']) ?>" required>
            </p>
            <p>
                <label>Pr&eacute;nom :</label><br>
                <input type="text" name="prenom" value="<?= h($etudiant['prenom']) ?>" required>
            </p>
            <p>
                <label>Fili&egrave;re :</label><br>
                <select name="id_filiere" required>
                    <option value="">-- Choisir une fili&egrave;re --</option>
                    <?php foreach ($filieres as $f): ?>
                        <option value="<?= $f['id_filiere'] ?>" <?= ($f['id_filiere'] == $etudiant['id_filiere']) ? 'selected' : '' ?>>
                            <?= h($f['nom_filiere']) ?>
                        </option>
                    <?php endforeach; ?>
                </select>
            </p>
            <p>
                <label>Niveau :</label><br>
                <select name="id_niveau" required>
                    <option value="">-- Choisir un niveau --</option>
                    <?php foreach ($niveaux as $n): ?>
                        <option value="<?= $n['id_niveau'] ?>" <?= ($n['id_niveau'] == $etudiant['id_niveau']) ? 'selected' : '' ?>>
                            <?= h($n['nom_niveau']) ?>
                        </option>
                    <?php endforeach; ?>
                </select>
            </p>
            <p>
                <button type="submit" class="btn">Enregistrer les modifications</button>
                <a href="afficher.php">Annuler</a>
            </p>
        </form>
    </main>
</body>
</html>