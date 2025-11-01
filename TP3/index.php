<?php


$action = $_GET['action'] ?? 'home'; // action par défaut : home

switch ($action) {
    case 'home':
        require_once __DIR__ . '/controllers/HomeController.php';
        break;

    case 'view':
        require_once __DIR__ . '/controllers/ViewContactController.php';
        break;

    case 'add':
        require_once __DIR__ . '/controllers/AddContactController.php';
        break;

    case 'edit':
        require_once __DIR__ . '/controllers/EditContactController.php';
        break;

    case 'delete':
        require_once __DIR__ . '/controllers/DeleteContactController.php';
        break;

    default:
        echo "<h1>Erreur 404 : page non trouvée.</h1>";
        break;
}