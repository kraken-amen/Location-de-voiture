<?php
class Categorie{
    private $id;
    private $nom;
    private $description;
    public function getId() {
        return $this->id;
    }

    public function getNom() {
        return $this->nom;
    }

    public function getDescription() {
        return $this->description;
    }
    public static function add($nom,$description)
    {
        $c1=new PDO("mysql:host=localhost;dbname=gestion_location_voitures", "root", "");
        $stmt = $c1->prepare("INSERT INTO categories_voitures (nom, description) VALUES (:nom, :description)");
        $par=['nom' => $nom,'description' => $description];
        return $stmt->execute($par);
    }
    public static function update($id,$nom,$description)
    {
        $c1=new PDO("mysql:host=localhost;dbname=gestion_location_voitures", "root", "");
        $stmt = $c1->prepare("UPDATE categories_voitures SET nom = :nom, description = :description WHERE id = :id");
        $par=[':nom' => $nom,':description' => $description, ':id' => $id];
        return $stmt->execute($par);
    }
    public static function delete($id)
    {
        $c1=new PDO("mysql:host=localhost;dbname=gestion_location_voitures", "root", "");
        $stmt = $c1->prepare("DELETE FROM categories_voitures WHERE id = :id");
        $par=['id' => $id];
        return $stmt->execute($par);
    }
    public static function all()
    {
        $c1=new PDO("mysql:host=localhost;dbname=gestion_location_voitures", "root", "");
        $stmt = $c1->prepare("SELECT * FROM categories_voitures");
        $stmt->execute();
        return $stmt->fetchAll(PDO::FETCH_CLASS, 'Categorie');
    }
    public static function find($id)
    {
        $c1=new PDO("mysql:host=localhost;dbname=gestion_location_voitures", "root", "");
        $stmt = $c1->prepare("SELECT * FROM categories_voitures WHERE id = :id");
        $stmt->bindParam(':id', $id);
        $stmt->execute();
        return $stmt->fetchObject('Categorie');
    }
}
?>