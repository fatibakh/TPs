<?php
require_once __DIR__. "/../config.php";
require_once __DIR__."/../classes/models/DAO/ContactDAO.php";
require_once __DIR__."/../classes/models/ContactModel.php";

$dao = new ContactDAO($pdo);
$id = $_GET['id'];

if(!$id){
    header("Location: /TP3/index.php");
    exit;
}

$contact = $dao->getByID($id);

if($contact==null){
    header("Location: /TP3/index.php");
    exit;
}

if($_SERVER['REQUEST_METHOD']==='POST'){
   $contact->setNom($_POST['nom']);
   $contact->setPrenom($_POST['prenom']);
   $contact->setEmail($_POST['email']);
   $contact->setTelephone($_POST['telephone']);


    $dao->update($contact);
    header("Location: /TP3/index.php");
    exit;
}

include __DIR__."/../views/edit_contact.php";
