<?php
require '../db.php';

$id = $_GET['id'];

$liaison = $pdo->prepare("SELECT * FROM membre_competence WHERE id=?");
$liaison->execute([$id]);
$liaison = $liaison->fetch();

$membres = $pdo->query("SELECT id, nom, prenom FROM membre")->fetchAll();
$competences = $pdo->query("SELECT id, libelle FROM competence")->fetchAll();
$niveaux = $pdo->query("SELECT id, libelle FROM niveau")->fetchAll();
$departement = $pdo->query("SELECT id, libelle FROM departement")->fetchAll();

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $stmt = $pdo->prepare("
        UPDATE membre_competence
        SET membre_id=?, competence_id=?, niveau_id=?, departement_id=?
        WHERE id=?
    ");
    $stmt->execute([
        $_POST['membre_id'],
        $_POST['competence_id'],
        $_POST['niveau_id'],
        $_POST['departement_id'],
        $id
    ]);
    header('Location: liste.php');
    exit;
}
?>

<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <title>Modifier compétence membre</title>
    <link rel="stylesheet" href="../css/style.css">
</head>
<body>

<h1>Modifier compétence du membre</h1>

<form method="post" class="form-admin">

    <label>
        Membre
        <select name="membre_id">
            <?php foreach ($membres as $m): ?>
                <option value="<?= $m['id'] ?>"
                    <?= $m['id']==$liaison['membre_id']?'selected':'' ?>>
                    <?= htmlspecialchars($m['prenom'].' '.$m['nom']) ?>
                </option>
            <?php endforeach; ?>
        </select>
    </label>

    <label>
        Compétence
        <select name="competence_id">
            <?php foreach ($competences as $c): ?>
                <option value="<?= $c['id'] ?>"
                    <?= $c['id']==$liaison['competence_id']?'selected':'' ?>>
                    <?= htmlspecialchars($c['libelle']) ?>
                </option>
            <?php endforeach; ?>
        </select>
    </label>

    <label>
        Niveau
        <select name="niveau_id">
            <?php foreach ($niveaux as $n): ?>
                <option value="<?= $n['id'] ?>"
                    <?= $n['id']==$liaison['niveau_id']?'selected':'' ?>>
                    <?= htmlspecialchars($n['libelle']) ?>
                </option>
            <?php endforeach; ?>
        </select>
    </label>

    <label>
        Département
        <select name="departement_id">
            <?php foreach ($departement as $d): ?>
                <option value="<?= $d['id'] ?>"
                    <?= $d['id']==$liaison['departement_id']?'selected':'' ?>>
                    <?= htmlspecialchars($d['libelle']) ?>
                </option>
            <?php endforeach; ?>
        </select>
    </label>

    <button class="btn btn-edit" type="submit">Modifier</button>
</form>

<a href="liste.php">⬅ Retour</a>

</body>
</html>
