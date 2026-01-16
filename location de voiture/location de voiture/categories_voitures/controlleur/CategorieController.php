<?php
require_once __DIR__ . '/../modele/modele.php';

class CategorieController {
    public static function index() {
        $categorie = Categorie::all();
        require_once __DIR__ . '/../vue/vCategorie/list.php';
    }
    public static function create() {
        require_once __DIR__ . '/../vue/vCategorie/create.php';
    }
    public static function store() {
        if (!empty($_POST['nom'])) {
        Categorie::add($_POST['nom'],$_POST['description']);
    }
        self::index();
    }
    public static function edit($id) {
        $categorie = Categorie::find($id);
        require_once __DIR__ . '/../vue/vCategorie/edit.php';
    }
    public static function update($id) {
        if (!empty($_POST['nom'])) {
            Categorie::update($id,$_POST['nom'], $_POST['description']);
        }
        self::index();
    }
    public static function destroy($id) {
        Categorie::delete($id);
        self::index();
    }
}
?>
