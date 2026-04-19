<?php
require '../db.php'; // connexion à la base de données

// Liste des membres pour le filtre
$membres = $pdo->query("
    SELECT id, nom, prenom
    FROM membre
    ORDER BY nom
")->fetchAll();

// Membre sélectionné (ou null)
$membre_id = $_GET['membre_id'] ?? null;

// Colonnes autorisées pour le tri
$tris_autorises = [
    'membre'      => 'm.nom',
    'competence'  => 'c.libelle',
    'departement' => 'd.libelle'
];

// Colonne demandée
$sort = $_GET['sort'] ?? 'membre';

// Sens du tri
$dir = strtolower($_GET['dir'] ?? 'asc');
$dir = ($dir === 'desc') ? 'DESC' : 'ASC';

// Sécurité : si le tri n'est pas autorisé, on remet le tri par défaut
$orderBy = $tris_autorises[$sort] ?? $tris_autorises['membre'];


// On récupère toutes les compétences des membres avec les infos utiles
$sql = "
    SELECT mc.id,
           m.nom,
           m.prenom,
           c.libelle AS competence,
           n.libelle AS niveau,
           d.libelle AS departement,
           (
               SELECT GROUP_CONCAT(CONCAT(m2.prenom,' ',m2.nom) SEPARATOR ', ')
               FROM membre_competence mc2
               JOIN membre m2 ON mc2.membre_id = m2.id
               WHERE mc2.competence_id = mc.competence_id
                 AND mc2.membre_id <> mc.membre_id
           ) AS remplacants
    FROM membre_competence mc
    JOIN membre m ON mc.membre_id = m.id
    JOIN competence c ON mc.competence_id = c.id
    JOIN niveau n ON mc.niveau_id = n.id
    JOIN departement d ON mc.departement_id = d.id
";

// 👉 Si un membre est sélectionné, on filtre
if ($membre_id) {
    $sql .= " WHERE mc.membre_id = ?";
}

$sql .= " ORDER BY $orderBy $dir";

$stmt = $pdo->prepare($sql);

if ($membre_id) {
    $stmt->execute([$membre_id]);
} else {
    $stmt->execute();
}

$liaisons = $stmt->fetchAll();

function lienTri($colonne) {
    $params = $_GET;

    if (($params['sort'] ?? '') === $colonne && ($params['dir'] ?? 'asc') === 'asc') {
        $params['dir'] = 'desc';
    } else {
        $params['dir'] = 'asc';
    }

    $params['sort'] = $colonne;

    return '?' . http_build_query($params);
}

function fleche($col) {
    if (($_GET['sort'] ?? '') !== $col) return '';
    return ($_GET['dir'] ?? 'asc') === 'asc' ? ' ▲' : ' ▼';
}

function formatRemplacants(?string $remplacants): string
{
    if (!$remplacants) {
        return '';
    }

    $noms = explode(', ', $remplacants);

    $nomsFormats = array_map(function ($nomComplet) {
        [$prenom, $nom] = explode(' ', $nomComplet, 2);

        return mb_convert_case($prenom, MB_CASE_TITLE, 'UTF-8')
             . ' ' .
             mb_strtoupper($nom, 'UTF-8');
    }, $noms);

    return implode(', ', $nomsFormats);
}
?>

<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <title>Compétences des membres</title>
    <link rel="stylesheet" href="../css/style.css">
</head>
<body>

<h1>Compétences des membres</h1>

<form method="get" action="liste.php" style="margin-bottom:15px;">
    <label>
        Choisir un membre :
        <select name="membre_id" onchange="this.form.submit()">
            <option value="">-- Tous les membres --</option>
            <?php foreach ($membres as $m): ?>
                <option value="<?= $m['id'] ?>"
                    <?= ($membre_id == $m['id']) ? 'selected' : '' ?>>
                    <?= htmlspecialchars($m['prenom'].' '.$m['nom']) ?>
                </option>
            <?php endforeach; ?>
        </select>
    </label>

    <!-- Bouton export qui garde le même filtre -->
    <button formaction="export_csv.php" class="btn btn-edit">
        Exporter CSV
    </button>
</form>

<a href="ajouter.php">Ajouter une compétence à un membre</a>

<table>
    <tr>
        <th>ID</th>
        <th><a href="<?= lienTri('membre') ?>">Membre<?= fleche('membre') ?></a></th>
        <th><a href="<?= lienTri('competence') ?>">Compétence<?= fleche('competence') ?></a></th>
        <th>Niveau</th>
        <th><a href="<?= lienTri('departement') ?>">Département<?= fleche('departement') ?></a></th>
        <th>Remplaçants</th>
        <th>Actions</th>
    </tr>
    <?php foreach($liaisons as $l): ?>
    <tr>
        <td><?= $l['id'] ?></td>
        <td><?= htmlspecialchars(mb_convert_case($l['prenom'], MB_CASE_TITLE, 'UTF-8').' '.mb_strtoupper($l['nom'], 'UTF-8')) ?></td>
        <td><?= htmlspecialchars($l['competence']) ?></td>
        <td><?= htmlspecialchars($l['niveau']) ?></td>
        <td><?= htmlspecialchars($l['departement']) ?></td>
        <td><?= $l['remplacants'] ? htmlspecialchars(formatRemplacants($l['remplacants'])) : '<em>Aucun</em>' ?></td>
        <td class="actions">
            <a class="btn btn-edit" href="modifier.php?id=<?= $l['id'] ?>">Modifier</a>
            <a class="btn btn-delete" href="supprimer.php?id=<?= $l['id'] ?>"
               onclick="return confirm('Supprimer cette association ?')">Supprimer</a>
        </td>
    </tr>
    <?php endforeach; ?>
</table>

<a href="../index.php">Retour accueil</a>

</body>
</html>
