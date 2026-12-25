# gestion_# Gestion des Étudiants — Application Web (PHP / MySQL)

Application web de gestion académique développée en **PHP**, **HTML/CSS** et **MySQL**, permettant d'effectuer les opérations **CRUD** (Créer, Lire, Modifier, Supprimer) sur les étudiants, les filières et les niveaux d'étude.

Projet réalisé dans le cadre du cours de Développement Web (Filière SRT — Semestre 4, UFR SATIC, Université Alioune Diop de Bambey).

---

## Fonctionnalités principales
* **Tableau de bord (`index.php`) :** Affichage dynamique du nombre total d'étudiants, de filières et de niveaux enregistrés, avec accès rapide aux différents modules.
* **Gestion des étudiants (`etudiants/`) :** Ajout, consultation avec jointures relationnelles, modification et suppression d'étudiants identifiés par leur `matricule`.
* **Gestion des filières (`filieres/`) :** Création, affichage, mise à jour et suppression des filières de formation.
* **Gestion des niveaux (`niveaux/`) :** Administration des niveaux académiques (L1, L2, L3, etc.).

---

## Architecture du projet
```text
gestion_etudiants/
├── connexion.php          # Configuration et connexion à la base de données MySQL
├── index.php              # Page d'accueil et statistiques en direct
├── style.css              # Feuille de style globale de l'interface
├── gestion_etudiants.sql  # Script d'exportation de la base de données
├── README.md              # Documentation du projet
├── etudiants/
│   ├── afficher.php
│   ├── ajouter.php
│   ├── modifier.php
│   └── supprimer.php
├── filieres/
│   ├── afficher.php
│   ├── ajouter.php
│   ├── modifier.php
│   └── supprimer.php
└── niveaux/
    ├── afficher.php
    ├── ajouter.php
    ├── modifier.php
    └── supprimer.php
```

---

## Technologies utilisées
* **Langages :** PHP, HTML5, CSS3, SQL
* **Base de données :** MySQL
* **Environnement local :** WampServer & phpMyAdmin

---

## Installation et exécution en local
1. **Cloner le dépôt** dans le répertoire web de WampServer :
```bash
cd C:\wamp64\www
git clone https://github.com
```
2. **Démarrer WampServer** et vérifier que les services Apache et MySQL sont actifs (icône verte).
3. **Importer la base de données :**
   * Ouvrir **phpMyAdmin** (`http://localhost/phpmyadmin`).
   * Créer une base de données nommée `gestion_etudiants`.
   * Importer le fichier `gestion_etudiants.sql` situé à la racine du projet.
4. **Lancer l'application :**
   * Ouvrir un navigateur et accéder à : `http://localhost/gestion_etudiants/`

---

## Auteur
* **Sokhna Mai NGOM** — Étudiante en L2 SRT, UFR SATIC (Université Alioune Diop de Bambey)