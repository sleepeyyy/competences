<?php
require '../db.php';

$baps = $pdo->query("SELECT id, libelle FROM bap")->fetchAll();
$corps = $pdo->query("SELECT id, libelle FROM corps")->fetchAll();
$categories = $pdo->query("SELECT id, libelle FROM categorie")->fetchAll();

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $stmt = $pdo->prepare("
        INSERT INTO membre (nom, prenom, dateNai, bap_id, corps_id, categorie_id)
        VALUES (?, ?, ?, ?, ?, ?)
    ");
    $stmt->execute([
        $_POST['nom'],
        $_POST['prenom'],
        $_POST['dateNai'],
        $_POST['bap_id'],
        $_POST['corps_id'],
        $_POST['categorie_id']
    ]);
    header('Location: liste.php');
    exit;
}
?>
<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <title>Ajouter un membre</title>
    <link rel="stylesheet" href="../css/style.css">
</head>
<body>
<h1>Ajouter un membre</h1>

<form method="post" class="form-admin">

    <label>
        Nom
        <input type="text" name="nom" required>
    </label>

    <label>
        Prénom
        <input type="text" name="prenom" required>
    </label>

    <label>
        Date de naissance
        <input type="date" name="dateNai" required>
    </label>

    <label>
        BAP
        <select name="bap_id" required>
            <?php foreach ($baps as $b): ?>
                <option value="<?= $b['id'] ?>">
                    <?= htmlspecialchars($b['libelle']) ?>
                </option>
            <?php endforeach; ?>
        </select>
    </label>

    <label>
        Corps
        <select name="corps_id" required>
            <?php foreach ($corps as $c): ?>
                <option value="<?= $c['id'] ?>">
                    <?= htmlspecialchars($c['libelle']) ?>
                </option>
            <?php endforeach; ?>
        </select>
    </label>

    <label>
        Catégorie
        <select name="categorie_id" required>
            <?php foreach ($categories as $cat): ?>
                <option value="<?= $cat['id'] ?>">
                    <?= htmlspecialchars($cat['libelle']) ?>
                </option>
            <?php endforeach; ?>
        </select>
    </label>

    <button type="submit" class="btn">Ajouter</button>

</form>

<a href="liste.php">Retour à la liste</a>
</body>
</html>
