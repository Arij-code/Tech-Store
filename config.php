<?php
define('DB_HOST', 'localhost');
define('DB_NAME', 'panier_shop');
define('DB_USER', 'postgres');       // ← hange selon ton config
define('DB_PASS', 'arijsql123'); // ← change selon ton config

function getConnexion() {
    try {
        $dsn = "pgsql:host=" . DB_HOST . ";dbname=" . DB_NAME;
        $pdo = new PDO($dsn, DB_USER, DB_PASS);
        $pdo->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
        return $pdo;
    } catch (PDOException $e) {
        die("Erreur de connexion : " . $e->getMessage());
    }
}
?>