<?php
// Inclusion des bons fichiers contrôleurs selon l'arborescence du projet
require_once 'utilisateurs/controlleur/utilisateursController.php';
require_once 'paiements/controlleur/PaiementsControlleur.php';
require_once 'locations/controlleur/LocationControlleur.php';
require_once 'clients/controlleur/clientsController.php';
require_once 'categories_voitures/controlleur/CategorieController.php';
require_once 'voitures/controlleur/VoitureControlleur.php';

// Contrôleur par défaut
$controller = $_GET['controller'] ?? 'categories_voitures';
$action = $_GET['action'] ?? 'index';

// Routage
switch ($controlleur) {
    case 'Categorie':
            if ($_GET['action'] == 'create') {
                CategorieController::create();
            } elseif ($_GET['action'] == 'store') {
                CategorieController::store();
            } elseif ($_GET['action'] == 'edit' && isset($_GET['id'])) {
                CategorieController::edit($_GET['id']);
            } elseif ($_GET['action'] == 'update' && isset($_GET['id'])) {
                CategorieController::update($_GET['id']);
            } elseif ($_GET['action'] == 'delete' && isset($_GET['id'])) {
                CategorieController::destroy($_GET['id']);
            } else {
                CategorieController::index();
            }
        
        break;

    case 'Clients':
        if ($_GET['action'] == 'create') {
            ClientsController::create();
        } elseif ($_GET['action'] == 'store') {
            ClientsController::store();
        } elseif ($_GET['action'] == 'edit' && isset($_GET['id'])) {
            ClientsController::edit($_GET['id']);
        } elseif ($_GET['action'] == 'update' && isset($_GET['id'])) {
            ClientsController::update($_GET['id']);
        } elseif ($_GET['action'] == 'delete' && isset($_GET['id'])) {
            ClientsController::destroy($_GET['id']);
        } else {
            ClientsController::index();
        }
        break;

    case 'location':
        if ($_GET['action'] == 'create') {
            LocationsController::create();
        } elseif ($_GET['action'] == 'store') {
            LocationsController::store();
        } elseif ($_GET['action'] == 'edit' && isset($_GET['id'])) {
            LocationsController::edit($_GET['id']);
        } elseif ($_GET['action'] == 'update' && isset($_GET['id'])) {
            LocationsController::update($_GET['id']);
        } elseif ($_GET['action'] == 'delete' && isset($_GET['id'])) {
            LocationsController::destroy($_GET['id']);
        } else {
            LocationsController::index();
        }
        break;

    case 'paiements':
        if ($_GET['action'] == 'create') {
            PaiementsControlleur::create();
        } elseif ($_GET['action'] == 'store') {
            PaiementsControlleur::store();
        } elseif ($_GET['action'] == 'edit' && isset($_GET['id'])) {
            PaiementsControlleur::edit($_GET['id']);
        } elseif ($_GET['action'] == 'update' && isset($_GET['id'])) {
            PaiementsControlleur::update($_GET['id']);
        } elseif ($_GET['action'] == 'delete' && isset($_GET['id'])) {
            PaiementsControlleur::destroy($_GET['id']);
        } else {
            PaiementsControlleur::index();
        }
        break;

    case 'utilisateur':
        if ($_GET['action'] == 'create') {
            utilisateursController::create();
        } elseif ($_GET['action'] == 'store') {
            utilisateursController::store();
        } elseif ($_GET['action'] == 'edit' && isset($_GET['id'])) {
            utilisateursController::edit($_GET['id']);
        } elseif ($_GET['action'] == 'update' && isset($_GET['id'])) {
            utilisateursController::update($_GET['id']);
        } elseif ($_GET['action'] == 'delete' && isset($_GET['id'])) {
            utilisateursController::destroy($_GET['id']);
        } else {
            utilisateursController::index();
        }
        break;
        case 'voitures':
            if ($_GET['action'] == 'create') {
                VoituresController::create();
            } elseif ($_GET['action'] == 'store') {
                VoituresController::store();
            } elseif ($_GET['action'] == 'edit' && isset($_GET['id'])) {
                VoituresController::edit($_GET['id']);
            } elseif ($_GET['action'] == 'update' && isset($_GET['id'])) {
                VoituresController::update($_GET['id']);
            } elseif ($_GET['action'] == 'delete' && isset($_GET['id'])) {
                VoituresController::destroy($_GET['id']);
            } else {
                VoituresController::index();
            }
            break;

    default:
    VoituresController::index();
        break;
}
?>
