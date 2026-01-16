<?php
require_once __DIR__ . '/../modele/modele.php';

class utilisateursController {
    public static function index() {
        $utilisateurs = utilisateurs::all();
        require_once __DIR__ . '/../vue/utilisateur/list.php';
    }
    public static function create() {
        require_once __DIR__ . '/../vue/utilisateur/create.php';
    }
    public static function store() {
        if (!empty($_POST['nom'])) {
            utilisateurs::add($_POST['nom'],$_POST['prenom'],$_POST['email'],$_POST['mot_de_passe'],$_POST['role'],$_POST['date_creation']);
    }
        self::index();
    }
    public static function edit($id) {
        $utilisateurs = utilisateurs::find($id);
        require_once __DIR__ . '/../vue/utilisateur/edit.php';
    }
    public static function update($id) {
        if (!empty($_POST['nom'])) {
            utilisateurs::update($id,$_POST['nom'],$_POST['prenom'],$_POST['email'],$_POST['mot_de_passe'],$_POST['role'],$_POST['date_creation']);
        }
        self::index();
    }
    public static function destroy($id) {
        utilisateurs::delete($id);
        self::index();
    }
}
?>
