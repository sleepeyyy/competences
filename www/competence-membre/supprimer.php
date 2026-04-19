<?php
require '../db.php';

$id = $_GET['id'];
$stmt = $pdo->prepare("DELETE FROM membre_competence WHERE id=?");
$stmt->execute([$id]);

header('Location: liste.php');
exit;
