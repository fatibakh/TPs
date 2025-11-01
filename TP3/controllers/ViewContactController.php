<?php
require_once __DIR__. "/../config.php";
require_once __DIR__."/../classes/models/DAO/ContactDAO.php";
require_once __DIR__."/../classes/models/ContactModel.php";

$dao = new ContactDAO($pdo);
$id = $_GET['id'] ?? null;

if($id == null){
    header("Location: /TP3/index.php");
    exit;
}
$contact = $dao->getByID($id);

if($contact==null){
    header('Location:/TP3/index.php');
    exit;
}



include __DIR__."/../views/view_contact.php";
