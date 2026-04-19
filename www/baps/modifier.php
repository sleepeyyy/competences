<?php
require '../db.php';

$id = $_GET['id'];
$bap = $pdo->query("SELECT * FROM bap WHERE id=$id")->fetch();

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $stmt = $pdo->prepare("UPDATE bap SET libelle=? WHERE id=?");
    $stmt->execute([$_POST['libelle'], $id]);
    header('Location: liste.php');
    exit;
}
?>
<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <title>Modifier BAP</title>
    <link rel="stylesheet" href="../css/style.css">
</head>
<body>
<h1>Modifier BAP</h1>

<form method="post">
    Libellé: <input type="text" name="libelle" value="<?= htmlspecialchars($bap['libelle']) ?>" required><br>
    <button type="submit">Modifier</button>
</form>

<a href="liste.php">Retour à la liste</a>
</body>
</html>
