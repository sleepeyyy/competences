<?php
require '../db.php';

$competences = $pdo->query("SELECT * FROM competence ORDER BY libelle")->fetchAll();
?>

<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <title>Liste des compétences</title>
    <link rel="stylesheet" href="../css/style.css">
</head>
<body>

<h1>Liste des compétences</h1>
<a href="ajouter.php">Ajouter une compétence</a><br><br>
<?php if (isset($_GET['erreur']) && $_GET['erreur'] === 'utilise'): ?>
    <p class="error">
        Impossible de supprimer cette compétence : il est utilisé par un ou plusieurs membres.
    </p>
<?php endif; ?>
<table>
    <tr>
        <th>ID</th>
        <th>Compétence</th>
        <th>Actions</th>
    </tr>

    <?php foreach($competences as $c): ?>
    <tr>
        <td><?= $c['id'] ?></td>
        <td><?= htmlspecialchars($c['libelle']) ?></td>
        <td class="actions">
            <a class="btn btn-edit" href="modifier.php?id=<?= $c['id'] ?>">Modifier</a>
            <a class="btn btn-delete" href="supprimer.php?id=<?= $c['id'] ?>"
            onclick="return confirm('Supprimer ce BAP ?')">Supprimer</a>
        </td>
    </tr>
    <?php endforeach; ?>
</table>

<a href="../index.php">Retour accueil</a>
</body>
</html>
