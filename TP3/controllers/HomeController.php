<?php
require_once __DIR__ . "/../config.php";
require_once __DIR__ . "/../classes/models/DAO/ContactDAO.php";
require_once __DIR__ . "/../classes/models/ContactModel.php";

$dao = new ContactDAO($pdo);

$contacts = $dao->getAll();

include __DIR__."/../views/home.php";