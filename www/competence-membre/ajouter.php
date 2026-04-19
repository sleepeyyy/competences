<?php
require '../db.php';

$membres = $pdo->query("SELECT id, nom, prenom FROM membre ORDER BY nom")->fetchAll();
$competences = $pdo->query("SELECT id, libelle FROM competence ORDER BY libelle")->fetchAll();
$niveaux = $pdo->query("SELECT id, libelle FROM niveau ORDER BY libelle")->fetchAll();
$departements = $pdo->query("SELECT id, libelle FROM departement ORDER BY libelle")->fetchAll();


if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $stmt = $pdo->prepare("
        INSERT INTO membre_competence (membre_id, competence_id, niveau_id, departement_id)
        VALUES (?, ?, ?, ?)
    ");
    $stmt->execute([
        $_POST['membre_id'],
        $_POST['competence_id'],
        $_POST['niveau_id'],
        $_POST['departement_id']
    ]);
    header('Location: liste.php');
    exit;
}
?>

<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <title>Ajouter compétence à un membre</title>
    <link rel="stylesheet" href="../css/style.css">
</head>
<body>

<h1>Ajouter une compétence à un membre</h1>

<form method="post" class="form-admin">

    <label>
        Membre
        <select name="membre_id" required>
            <?php foreach ($membres as $m): ?>
                <option value="<?= $m['id'] ?>">
                    <?= htmlspecialchars($m['prenom'].' '.$m['nom']) ?>
                </option>
            <?php endforeach; ?>
        </select>
    </label>

    <label>
        Compétence
        <select name="competence_id" required>
            <?php foreach ($competences as $c): ?>
                <option value="<?= $c['id'] ?>">
                    <?= htmlspecialchars($c['libelle']) ?>
                </option>
            <?php endforeach; ?>
        </select>
    </label>

        <label>
        Niveau
        <select name="niveau_id" required>
            <?php foreach ($niveaux as $n): ?>
                <option value="<?= $n['id'] ?>">
                    <?= htmlspecialchars($n['libelle']) ?>
                </option>
            <?php endforeach; ?>
        </select>
    </label>

        <label>
        Département
        <select name="departement_id" required>
            <?php foreach ($departements as $d): ?>
                <option value="<?= $d['id'] ?>">
                    <?= htmlspecialchars($d['libelle']) ?>
                </option>
            <?php endforeach; ?>
        </select>
    </label>

    <button class="btn btn-edit" type="submit">Ajouter</button>
</form>

<a href="liste.php">Retour</a>

</body>
</html>
