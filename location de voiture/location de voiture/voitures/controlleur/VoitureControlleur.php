<?php
require_once __DIR__ . '/../modele/modele.php';

class VoituresController {
    public static function index() {
        $voitures = voitures::all();
        require_once __DIR__ . '/../vue/voiture/list.php';
    }
    public static function create() {
        require_once __DIR__ . '/../vue/voiture/create.php';
    }
    public static function store() {
        if (!empty($_POST['marque'])) {
            voitures::add($_POST['marque'],$_POST['modele'],$_POST['annee'],
        $_POST['immatriculation'],$_POST['categorie_id'],$_POST['prix_par_jour'],$_POST['statut']);
    }
        self::index();
    }
    public static function edit($id) {
        $voitures = voitures::update($id);
        require_once __DIR__ . '/../vue/voiture/edit.php';
    }
    public static function update($id) {
        if (!empty($_POST['marque'])) {
            voitures::update($id,$_POST['marque'],$_POST['modele'],$_POST['annee'],
            $_POST['immatriculation'],$_POST['categorie_id'],$_POST['prix_par_jour'],$_POST['statut']);
        }
        self::index();
    }
    public static function destroy($id) {
        voitures::delete($id);
        self::index();
    }
}
?>
