<?php
require '../db.php';
$baps = $pdo->query("SELECT * FROM bap ORDER BY libelle")->fetchAll();
?>
<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <title>Liste des BAP</title>
    <link rel="stylesheet" href="../css/style.css">
</head>
<body>
<h1>Liste des BAP</h1>
<a href="ajouter.php">Ajouter un BAP</a><br><br>
<?php if (isset($_GET['erreur']) && $_GET['erreur'] === 'utilise'): ?>
    <p class="error">
        Impossible de supprimer ce BAP : il est utilisé par un ou plusieurs membres.
    </p>
<?php endif; ?>
<table>
<tr>
    <th>ID</th>
    <th>Libellé</th>
    <th>Actions</th>
</tr>
<?php foreach($baps as $b): ?>
<tr>
    <td><?= $b['id'] ?></td>
    <td><?= htmlspecialchars($b['libelle']) ?></td>
    <td class="actions">
        <a class="btn btn-edit" href="modifier.php?id=<?= $b['id'] ?>">Modifier</a>
        <a class="btn btn-delete" href="supprimer.php?id=<?= $b['id'] ?>"
        onclick="return confirm('Supprimer ce BAP ?')">Supprimer</a>
    </td>
</tr>
<?php endforeach; ?>
</table>

<a href="../index.php">Retour accueil</a>
</body>
</html>
