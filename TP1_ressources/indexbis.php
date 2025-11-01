<?php
require_once 'classes/Compte.php';

if(!empty($_GET['login']) && !empty($_GET['password'])) {
    $login = $_GET['login'];
    $password = $_GET['password'];

    $compte = new Compte($login, $password);


    if(Compte::isValidLogin($login) && Compte::isStrongPassword($password)){
        echo "Compte créé avec login : " . $compte->masquerLogin();
    }else{
        echo "Veuillez saisir un login valide ou un mot de passe respectant les caractéristiques.";
    }
}else{
    echo "Veuillez saisir un login et un mot de passe.";
}
?>
