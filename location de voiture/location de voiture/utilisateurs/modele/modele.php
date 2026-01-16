<?php
class utilisateurs{
    private $id;
    private $nom;
    private $prenom;
    private $email;
    private $mot_de_passe;
    private $role;
    private $date_creation;
    public function getId() {
        return $this->id;
    }

    public function getNom() {
        return $this->nom;
    }

    public function getprenom() {
        return $this->prenom;
    }
    public function getemail() {
        return $this->email;
    }
    public function getmot_de_passe() {
        return $this->mot_de_passe;
    }
    public function getrole() {
        return $this->role;
    }
    public function getdate_creation() {
        return $this->date_creation;
    }
    public static function add($nom,$prenom,$email,$mot_de_passe,$role,$date_creation)
    {
        $c1=new PDO("mysql:host=localhost;dbname=gestion_location_voitures", "root", "");
        $stmt = $c1->prepare("INSERT INTO utilisateurs (nom, prenom, email, mot_de_passe, role,date_creation) VALUES (:nom, :prenom, :email, :mot_de_passe, :role, :date_creation)");
        $par=['nom' => $nom,'prenom' => $prenom,'email' => $email,'mot_de_passe' => $mot_de_passe,'role' => $role,'date_creation' => $date_creation];
        return $stmt->execute($par);
    }
    public static function update($id,$nom,$prenom,$email,$mot_de_passe,$role,$date_creation)
    {
        $c1=new PDO("mysql:host=localhost;dbname=gestion_location_voitures", "root", "");
        $stmt = $c1->prepare("UPDATE utilisateurs SET nom = :nom, prenom = :prenom, email = :email, mot_de_passe = :mot_de_passe, role = :role, date_creation = :date_creation WHERE id = :id");
        $par=[':nom' => $nom,':description' => $description, ':id' => $id];
        return $stmt->execute($par);
    }
    public static function delete($id)
    {
        $c1=new PDO("mysql:host=localhost;dbname=gestion_location_voitures", "root", "");
        $stmt = $c1->prepare("DELETE FROM utilisateurs WHERE id = :id");
        $par=['id' => $id];
        return $stmt->execute($par);
    }
    public static function all()
    {
        $c1=new PDO("mysql:host=localhost;dbname=gestion_location_voitures", "root", "");
        $stmt = $c1->prepare("SELECT * FROM utilisateurs");
        $stmt->execute();
        return $stmt->fetchAll(PDO::FETCH_CLASS, 'utilisateurs');
    }
    public static function find($id)
    {
        $c1=new PDO("mysql:host=localhost;dbname=gestion_location_voitures", "root", "");
        $stmt = $c1->prepare("SELECT * FROM utilisateurs WHERE id = :id");
        $stmt->bindParam(':id', $id);
        $stmt->execute();
        return $stmt->fetchObject('utilisateurs');
    }
}
?>