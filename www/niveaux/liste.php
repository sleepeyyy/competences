<?php
require '../db.php';

$niveaux = $pdo->query("SELECT * FROM niveau ORDER BY libelle")->fetchAll();
?>

<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <title>Liste des niveaux</title>
    <link rel="stylesheet" href="../css/style.css">
</head>
<body>
<h1>Liste des niveaux</h1>
<a href="ajouter.php">Ajouter un niveau</a><br><br>
<?php if (isset($_GET['erreur']) && $_GET['erreur'] === 'utilise'): ?>
    <p class="error">
        Impossible de supprimer ce niveau : il est utilisé par un ou plusieurs membres.
    </p>
<?php endif; ?>
<table>
<tr>
    <th>ID</th>
    <th>Libellé</th>
    <th>Actions</th>
</tr>
<?php foreach($niveaux as $n): ?>
<tr>
    <td><?= $n['id'] ?></td>
    <td><?= htmlspecialchars($n['libelle']) ?></td>
    <td class="actions">
        <a class="btn btn-edit" href="modifier.php?id=<?= $n['id'] ?>">Modifier</a>
        <a class="btn btn-delete" href="supprimer.php?id=<?= $n['id'] ?>"
        onclick="return confirm('Supprimer ce BAP ?')">Supprimer</a>
    </td>
</tr>
<?php endforeach; ?>
</table>

<a href="../index.php">Retour accueil</a>
</body>
</html>
