<?php
require_once __DIR__.'../controlleur/LocationControlleur.php';

if (isset($_GET['action'])) {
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
} else {
    LocationsController::index();
}
?>