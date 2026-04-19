<?php
require '../db.php';

$id = $_GET['id'];
$competence = $pdo->query("SELECT * FROM competence WHERE id=$id")->fetch();

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $stmt = $pdo->prepare("UPDATE competence SET libelle=? WHERE id=?");
    $stmt->execute([$_POST['libelle'], $id]);
    header('Location: liste.php');
    exit;
}
?>

<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <title>Modifier compétence</title>
    <link rel="stylesheet" href="../css/style.css">
</head>
<body>
<h1>Modifier compétence</h1>

<form method="post" class="form-admin">
    <label>
        Libellé
        <input type="text" name="libelle"
               value="<?= htmlspecialchars($competence['libelle'] ?? '') ?>" required>
    </label>

    <button type="submit" class="btn btn-edit">Modifier</button>
</form>

<a href="liste.php">Retour à la liste</a>
</body>
</html>
