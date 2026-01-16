<?php
require_once __DIR__.'../controlleur/utilisateursController.php';

if (isset($_GET['action'])) {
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
} else {
    utilisateursController::index();
}
?>