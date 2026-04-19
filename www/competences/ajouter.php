<?php
require '../db.php';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $stmt = $pdo->prepare("INSERT INTO competence (libelle) VALUES (?)");
    $stmt->execute([$_POST['libelle']]);
    header('Location: liste.php');
    exit;
}
?>

<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <title>Ajouter compétence</title>
    <link rel="stylesheet" href="../css/style.css">
</head>
<body>
<h1>Ajouter une compétence</h1>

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
