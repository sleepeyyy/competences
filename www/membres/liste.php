<?php
require '../db.php';

$sql = "
SELECT m.id, m.nom, m.prenom, m.dateNai, b.libelle AS bap, c.libelle AS corps, cat.libelle AS categorie
FROM membre m
JOIN bap b ON m.bap_id = b.id
JOIN corps c ON m.corps_id = c.id
JOIN categorie cat ON m.categorie_id = cat.id
ORDER BY m.nom
";
$membres = $pdo->query($sql)->fetchAll();
?>
<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <title>Liste des membres</title>
    <link rel="stylesheet" href="../css/style.css">
</head>
<body>
<h1>Liste des membres</h1>
<a href="ajouter.php">Ajouter un membre</a><br><br>

<table>
<tr>
    <th>ID</th>
    <th>Nom</th>
    <th>Prénom</th>
    <th>Date de naissance</th>
    <th>BAP</th>
    <th>Corps</th>
    <th>Catégorie</th>
    <th>Actions</th>
</tr>
<?php foreach($membres as $m): ?>
<tr>
    <td><?= $m['id'] ?></td>
    <td><?= htmlspecialchars(mb_convert_case($m['nom'], MB_CASE_TITLE, 'UTF-8')) ?></td>
    <td><?= htmlspecialchars(mb_convert_case($m['prenom'], MB_CASE_TITLE, 'UTF-8')) ?></td>
    <td><?= $m['dateNai'] ?></td>
    <td><?= htmlspecialchars($m['bap']) ?></td>
    <td><?= htmlspecialchars($m['corps']) ?></td>
    <td><?= htmlspecialchars($m['categorie']) ?></td>
    <td class="actions">
        <a class="btn btn-edit" href="modifier.php?id=<?= $m['id'] ?>">Modifier</a>
        <a class="btn btn-delete" href="supprimer.php?id=<?= $m['id'] ?>"
        onclick="return confirm('Supprimer ce BAP ?')">Supprimer</a>
    </td>
</tr>
<?php endforeach; ?>
</table>

<a href="../index.php">Retour accueil</a>

</body>
</html>
