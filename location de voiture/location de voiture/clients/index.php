<?php
require_once __DIR__.'../controlleur/ClientsController.php';

if (isset($_GET['action'])) {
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
} else {
    ClientsController::index();
}
?>