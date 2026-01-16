<?php
require_once __DIR__ . '/../modele/modele.php';

class ClientsController {
    public static function index() {
        $clients =Clients::all();
        require_once __DIR__ . '/../vue/list.php';
    }
    public static function create() {
        require_once __DIR__ . '/../vue/create.php';
    }
    public static function store() {
        if (!empty($_POST['nom'])) {
            Clients::add($_POST['nom'],$_POST['prenom'],$_POST['email'],$_POST['telephone'],
            $_POST['permis_conduire'],$_POST['adresse'],$_POST['date_inscription']);
        }
        self::index();
    }
    public static function edit($id) {
        $client =Clients::find($id);
        require_once __DIR__ . '/../vue/edit.php';
    }
    public static function update($id) {
        if (!empty($_POST['nom'])) {
           Clients::update($id,$_POST['nom'],$_POST['prenom'],$_POST['email'],$_POST['telephone'],$_POST['permis_conduire'],$_POST['adresse'],$_POST['date_inscription']);
        }
        self::index();
    }
    public static function destroy($id) {
       Clients::delete($id);
        self::index();
    }
}
?>