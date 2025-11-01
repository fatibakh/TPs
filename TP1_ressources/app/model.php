<?php
require_once '../db.php';

function existe(PDO $pdo, string $login, string $password) : bool 
{
$sql = "SELECT * FROM users WHERE login =:login";
$stmt = $pdo->prepare($sql);
$stmt->execute(['login' => $login]);
$user = $stmt->fetch();

if(!$user){
    return false;
}
return $password== $user['password'];
}
?>
