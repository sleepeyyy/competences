<?php
require '../db.php';
$id = $_GET['id'];
$pdo->exec("DELETE FROM membre WHERE id=$id");
header('Location: liste.php');
exit;
