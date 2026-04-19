<?php
// db.php : connexion à la base MariaDB
$host = 'mariadb';
$db   = 'gestion_site';
$user = 'root';
$pass = 'rootpassword';
$charset = 'utf8mb4';

$dsn = "mysql:host=$host;dbname=$db;charset=$charset";

try {
    $pdo = new PDO($dsn, $user, $pass, [
        PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION,        // Gestion des erreurs
        PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC,   // Résultat en tableau associatif
        PDO::MYSQL_ATTR_INIT_COMMAND => "SET NAMES utf8mb4" // Force UTF-8 pour la connexion
    ]);
} catch (PDOException $e) {
    die("Erreur de connexion à la base de données : " . $e->getMessage());
}
