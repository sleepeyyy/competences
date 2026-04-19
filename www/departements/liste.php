<?php
require '../db.php';
$departements = $pdo->query("SELECT * FROM departement ORDER BY libelle")->fetchAll();
?>
<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <title>Liste des départements</title>
    <link rel="stylesheet" href="../css/style.css">
</head>
<body>
<h1>Liste des départements</h1>
<a href="ajouter.php">Ajouter un département</a><br><br>
<?php if (isset($_GET['erreur']) && $_GET['erreur'] === 'utilise'): ?>
    <p class="error">
        Impossible de supprimer ce département : il est utilisé par un ou plusieurs membres.
    </p>
<?php endif; ?>
<table>
<tr>
    <th>ID</th>
    <th>Libellé</th>
    <th>Actions</th>
</tr>
<?php foreach($departements as $d): ?>
<tr>
    <td><?= $d['id'] ?></td>
    <td><?= htmlspecialchars($d['libelle']) ?></td>
    <td class="actions">
        <a class="btn btn-edit" href="modifier.php?id=<?= $d['id'] ?>">Modifier</a>
        <a class="btn btn-delete" href="supprimer.php?id=<?= $d['id'] ?>"
        onclick="return confirm('Supprimer ce BAP ?')">Supprimer</a>
    </td>
</tr>
<?php endforeach; ?>
</table>

<a href="../index.php">Retour accueil</a>
</body>
</html>
