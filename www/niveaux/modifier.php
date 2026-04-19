<?php
require '../db.php';

$id = $_GET['id'];
$niveau = $pdo->query("SELECT * FROM niveau WHERE id=$id")->fetch();

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $stmt = $pdo->prepare("UPDATE niveau SET libelle=? WHERE id=?");
    $stmt->execute([$_POST['libelle'], $id]);
    header('Location: liste.php');
    exit;
}
?>
<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <title>Modifier niveau</title>
    <link rel="stylesheet" href="../css/style.css">
</head>
<body>
<h1>Modifier niveau</h1>

<form method="post" class="form-admin">
    <label>
        Libellé
        <input type="text" name="libelle"
               value="<?= htmlspecialchars($niveau['libelle'] ?? '') ?>" required>
    </label>

    <button type="submit" class="btn btn-edit">Modifier</button>
</form>

<a href="liste.php">Retour à la liste</a>
</body>
</html>
