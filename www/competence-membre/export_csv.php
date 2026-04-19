<?php
require '../db.php';

// 1. On regarde si un membre est sélectionné
$membre_id = isset($_GET['membre_id']) && $_GET['membre_id'] !== ''
    ? (int) $_GET['membre_id']
    : null;

// 2. Requête de base
$sql = "
    SELECT
        m.prenom,
        m.nom,
        c.libelle AS competence,
        n.libelle AS niveau,
        d.libelle AS departement
    FROM membre_competence mc
    JOIN membre m ON mc.membre_id = m.id
    JOIN competence c ON mc.competence_id = c.id
    JOIN niveau n ON mc.niveau_id = n.id
    JOIN departement d ON mc.departement_id = d.id
";

// 3. Filtre si un membre est choisi
if ($membre_id) {
    $sql .= " WHERE mc.membre_id = ?";
}

$sql .= " ORDER BY m.nom, c.libelle";

// 4. Exécution
$stmt = $pdo->prepare($sql);

if ($membre_id) {
    $stmt->execute([$membre_id]);
} else {
    $stmt->execute();
}

$rows = $stmt->fetchAll(PDO::FETCH_ASSOC);

// 5. Headers CSV
header('Content-Type: text/csv; charset=utf-8');
header('Content-Disposition: attachment; filename=competences_membres.csv');
echo "\xEF\xBB\xBF"; // BOM UTF-8 pour Excel

// 6. Écriture du CSV
$output = fopen('php://output', 'w');

// En-têtes CSV
fputcsv($output, ['Prénom', 'Nom', 'Compétence', 'Niveau', 'Département'], ';');

// Données
foreach ($rows as $row) {
    fputcsv($output, $row, ';');
}

fclose($output);
exit;
