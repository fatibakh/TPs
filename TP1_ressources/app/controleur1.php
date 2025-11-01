<?php
require_once "../classes/Compte.php";
require_once "model.php";
//require_once "../public/db.php";

$login = $_POST['login'];
$password = $_POST['password'];

//$compte = new Compte($login, $password);

if(existe($pdo,$login,$password)) {

    header("Location: home.php");
    echo "Connexion réussie, bienvenue $login";

}else{
    header("Location: login.php?err=Identifiants invalides");
    exit();
}

?>
