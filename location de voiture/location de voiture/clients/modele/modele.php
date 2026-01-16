<?php
class Clients {
    private $id;
    private $nom;
    private $prenom;
    private $email;
    private $telephone;
    private $adresse;
    private $permis_conduire;
    private $date_inscription;
    public function getId() {
        return $this->id;
    }
    public function getNom() {
        return $this->nom;
    }
    public function getPrenom() {
        return $this->prenom;
    }
    public function getEmail() {
        return $this->email;
    }
    public function getTelephone() {
        return $this->telephone;
    }
    public function getAdresse() {
        return $this->adresse;
    }
    public function getPermis_conduire() {
        return $this->permis_conduire;
    }
    public function getDate_inscription() {
        return $this->email;
    }
    public static function add($nom, $prenom, $email, $telephone, $adresse, $permis_conduire, $date_inscription)
    {
        $c1=new PDO("mysql:host=localhost;dbname=gestion_location_voitures", "root", "");
        $stmt = $c1->prepare("INSERT INTO clients (nom, prenom, email, telephone, adresse,
         permis_conduire, date_inscription) VALUES (:nom, :prenom, :email, :telephone, :adresse,
         :permis_conduire, :date_inscription)");
        $par=[':nom' => $nom,':prenom' => $prenom, ':email' => $email, ':telephone' => $telephone,
         ':adresse' =>$adresse,':permis_conduire' =>$permis_conduire,
          ':date_inscription' =>$date_inscription];
        return $stmt->execute($par);
    }
    public static function update($id,$nom, $prenom, $email, $telephone, $adresse, $permis_conduire, $date_inscription)
    {
        $c1=new PDO("mysql:host=localhost;dbname=gestion_location_voitures", "root", "");
        $stmt = $c1->prepare("UPDATE clients SET nom = :nom, prenom = :prenom, email = :email,
        telephone= :telephone,adresse= :adresse,permis_conduire= :permis_conduire,
        date_inscription= :date_inscription WHERE id = :id");
        $par=[':nom' => $nom,':prenom' => $prenom, ':email' => $email, ':id' => $id,
        ':telephone' =>$telephone, ':adresse' =>$adresse, ':permis_conduire' =>$permis_conduire, ':date_inscription' =>$date_inscription];
        return $stmt->execute($par);
    }
    public static function delete($id)
    {
        $c1=new PDO("mysql:host=localhost;dbname=gestion_location_voitures", "root", "");
        $stmt = $c1->prepare("DELETE FROM clients WHERE id = :id");
        $par=[':id' => $id];
        return $stmt->execute($par);
    }
    public static function all()
    {
        $c1=new PDO("mysql:host=localhost;dbname=gestion_location_voitures", "root", "");
        $stmt = $c1->prepare("SELECT * FROM clients");
        $stmt->execute();
        return $stmt->fetchAll(PDO::FETCH_CLASS, 'clients');
    }
    public static function find($id)
    {
        $c1=new PDO("mysql:host=localhost;dbname=gestion_location_voitures", "root", "");
        $stmt = $c1->prepare("SELECT * FROM clients WHERE id = :id");
        $stmt->bindParam(':id', $id);
        $stmt->execute();
        return $stmt->fetchObject('clients');
    }
}
?>