<?php
require_once __DIR__.'../controlleur/VoitureControlleur.php';

if (isset($_GET['action'])) {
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
} else {
    VoituresController::index();
}
?>