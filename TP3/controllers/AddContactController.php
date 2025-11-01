<?php
require_once __DIR__. "/../config.php";
require_once __DIR__."/../classes/models/DAO/ContactDAO.php";
require_once __DIR__."/../classes/models/ContactModel.php";
$dao = new ContactDAO($pdo);

if($_SERVER['REQUEST_METHOD']==='POST'){
    $nom = $_POST['nom'];
    $prenom = $_POST['prenom'];
    $email = $_POST['email'];
    $telephone = $_POST['telephone'];

    $c = new ContactModel(null, $nom, $prenom, $email, $telephone);
    $dao->create($c);
    header("Location: /TP3/index.php");
    exit;
}

include __DIR__."/../views/add_contact.php";

