<?php
require_once __DIR__.'../controlleur/PaiementsControlleur.php';

if (isset($_GET['action'])) {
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
} else {
    PaiementsControlleur::index();
}
?>