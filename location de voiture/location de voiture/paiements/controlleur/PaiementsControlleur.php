<?php
require_once __DIR__ . '/../modele/modele.php';

class PaiementsControlleur {
    public static function index() {
        $paiements = paiements::all();
        require_once __DIR__ . '/../vue/paiements/list.php';
    }
    public static function create() {
        require_once __DIR__ . '/../vue/paiements/create.php';
    }
    public static function store() {
        if (!empty($_POST['location_id'])) {
            paiements::add($_POST['location_id'],$_POST['montant'],$_POST['methode'],$_POST['date_paiement']);
        }
        self::index();
    }
    public static function edit($id) {
        $paiements = paiements::find($id);
        require_once __DIR__ . '/../vue/paiements/edit.php';
    }
    public static function update($id) {
        if (!empty($_POST['nom'])) {
            paiements::update($_POST['location_id'],$_POST['montant'],$_POST['methode'],$_POST['date_paiement']);
        }
        self::index();
    }
    public static function destroy($id) {
        paiements::delete($id);
        self::index();
    }
}
?>
