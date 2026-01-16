<?php
require_once __DIR__.'../controlleur/CategorieController.php';

if (isset($_GET['action'])) {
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
} else {
    CategorieController::index();
}
?>