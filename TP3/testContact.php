<?php
require_once "config.php";
require_once "classes/models/DAO/ContactDAO.php";
require_once "classes/models/ContactModel.php";

$dao = new ContactDAO($pdo);

$contact = new ContactModel(null, "Dupont", "Jack", "jackdupont@gmail.com", "0762453809");
$contact1 = new ContactModel(null, "Dubois", "Clara", "claradubois@gmail.com", "0768953809");
$contact2 = new ContactModel(null, "Bakh", "fat", "bakfat@gmail.com", "0762453810");
$contact3 = new ContactModel(null, "lee", "bum", "leebum@gmail.com", "0662453809");
$dao->create($contact);
$dao->create($contact1);
$dao->create($contact2);
$dao->create($contact3);

