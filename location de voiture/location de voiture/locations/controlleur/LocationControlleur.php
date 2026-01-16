<?php
require_once __DIR__ . '/../modele/modele.php';

class LocationsController {
    public static function index() {
        $locations =locations::all();
        require_once __DIR__ . '/../vue/location/list.php';
    }
    public static function create() {
        require_once __DIR__ . '/../vue/location/create.php';
    }
    public static function store() {
        if (!empty($_POST['client_id'])) {
            locations::add($_POST['client_id'],$_POST['voiture_id'],
            $_POST['date_debut'],$_POST['date_fin'],$_POST['statut']);
        }
        self::index();
    }
    public static function edit($id) {
        $locations =locations::find($id);
        require_once __DIR__ . '/../vue/location/edit.php';
    }
    public static function update($id) {
        if (!empty($_POST['client_id'])) {
           locations::update($_POST['client_id'],$_POST['voiture_id'],
           $_POST['date_debut'],$_POST['date_fin'],$_POST['statut']);
        }
        self::index();
    }
    public static function destroy($id) {
       locations::delete($id);
        self::index();
    }
}
?>