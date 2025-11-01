<?php

$host = '127.0.0.1';
$db = 'tp1';
$user = 'root';
$pass = '';
$charset = 'utf8mb4';


$dsn = "mysql:host=$host;dbname=$db;charset=$charset";

$options = [
    PDO::ATTR_ERRMODE            => PDO::ERRMODE_EXCEPTION, // exceptions en cas d'erreur SQL
    PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC,       // fetch renvoie tableau associatif
    PDO::ATTR_EMULATE_PREPARES   => false,                  // vrai mode préparé (plus sécurisé)
];

try {
    $pdo = new PDO($dsn,$user,$pass,$options);
    echo "Connexion réussie.";

} catch (PDOException $e) {
    echo "Erreur de connexion : " . $e->getMessage();
    exit;
}

?>
