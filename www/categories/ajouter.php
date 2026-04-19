<?php
require '../db.php';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $stmt = $pdo->prepare("INSERT INTO categorie (libelle) VALUES (?)");
    $stmt->execute([$_POST['libelle']]);
    header('Location: liste.php');
    exit;
}
?>
<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <title>Ajouter une catégorie</title>
    <link rel="stylesheet" href="../css/style.css">
</head>
<body>
<h1>Ajouter une catégorie</h1>

<form method="post" class="form-admin">
    <label>
        Libellé
        <input type="text" name="libelle" required>
    </label>

    <button type="submit" class="btn btn-edit">Ajouter</button>
</form>

<a href="liste.php">Retour à la liste</a>
</body>
</html>
