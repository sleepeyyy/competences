<?php
require_once 'db.php';
?>
<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <title>Accueil du site</title>
    <link rel="stylesheet" href="css/style.css">
</head>
<body class="home">

    <h1>Bienvenue sur la gestion des membres du CRI</h1>

    <div class="menu">
        <a href="competence-membre/liste.php">Gérer les compétences des membres</a>
        <a href="competences/liste.php">Gérer les compétences</a>
        <a href="membres/liste.php">Gérer les membres</a>
        <a href="niveaux/liste.php">Gérer les niveaux</a>
        <a href="departements/liste.php">Gérer les départements</a>
        <a href="baps/liste.php">Gérer les BAP</a>
        <a href="categories/liste.php">Gérer les catégories</a>
        <a href="corps/liste.php">Gérer les corps</a>
    </div>
</body>
</html>
