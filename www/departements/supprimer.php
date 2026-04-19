<?php
require '../db.php';

$id = (int) $_GET['id'];

// Vérifier si le BAP est utilisé
$check = $pdo->prepare("SELECT COUNT(*) FROM membre_competence WHERE departement_id = ?");
$check->execute([$id]);

if ($check->fetchColumn() > 0) {
    header('Location: liste.php?erreur=utilise');
    exit;
}

// Sinon suppression
$pdo->prepare("DELETE FROM membre_competence WHERE id = ?")->execute([$id]);

header('Location: liste.php');
exit;
