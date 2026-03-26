<?php
function getBD(): PDO {
    $host    = '127.0.0.1';
    $port    = 8889;   // MAMP Pro : 8889 | MAMP standard : 3306
    $db      = 'matcha_blossom';
    $user    = 'root';
    $pass    = 'VOTRE_MOT_DE_PASSE_ICI';
    $charset = 'utf8mb4';

    $dsn = "mysql:host=$host;port=$port;dbname=$db;charset=$charset";

    $options = [
        PDO::ATTR_ERRMODE            => PDO::ERRMODE_EXCEPTION,
        PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC,
        PDO::ATTR_EMULATE_PREPARES   => false,
    ];

    try {
        $pdo = new PDO($dsn, $user, $pass, $options);
        return $pdo;
    } catch (PDOException $e) {
        throw new Exception("Erreur de connexion : " . $e->getMessage());
    }
}
?>
