<?php
class locations {
    private $id;
    private $client_id;
    private $voiture_id;
    private $date_debut;
    private $date_fin;
    private $statut;

    
    public function getId() {
        return $this->id;
    }
    public function getClient_id() {
        return $this->client_id;
    }
    public function getVoiture_id() {
        return $this->voiture_id;
    }
    public function getDate_debut() {
        return $this->date_debut;
    }
    public function getDate_fin() {
        return $this->date_fin;
    }
    public function getStatut() {
        return $this->statut;
    }
    public static function add($client_id, $voiture_id, $date_debut, $date_fin, $statut)
    {
        $c1=new PDO("mysql:host=localhost;dbname=gestion_location_voitures", "root", "");
        $stmt = $c1->prepare("INSERT INTO locations (client_id, voiture_id, date_debut, date_fin, statut) VALUES 
        (:client_id, :voiture_id, :date_debut, :date_fin, :statut)");
        $par=['client_id' =>$client_id,'voiture_id' => $voiture_id,
         'date_debut' => $date_debut, 'date_fin' =>$date_fin, 'statut' => $statut];
        return $stmt->execute($par);
    }
    public static function update($id, $client_id, $voiture_id, $date_debut, $date_fin, $statut)
    {
        $c1=new PDO("mysql:host=localhost;dbname=gestion_location_voitures", "root", "");
        $stmt = $c1->prepare("UPDATE locations SET client_id = :client_id, voiture_id = :voiture_id, date_debut = :date_debut, date_fin = :date_fin, statut = :statut WHERE id = :id");
        $par=[':client_id' => $this->client_id,':voiture_id' => $this->voiture_id, ':date_debut' => $this->date_debut, ':date_fin' => $this->date_fin, ':statut' => $this->statut, ':id' => $this->id];
        return $stmt->execute($par);
    }
    public static function delete($id)
    {
        $c1=new PDO("mysql:host=localhost;dbname=gestion_location_voitures", "root", "");
        $stmt = $c1->prepare("DELETE FROM locations WHERE id = :id");
        $par=[':id' => $id];
        return $stmt->execute($par);
    }
    public static function all() {
        $c1=new PDO("mysql:host=localhost;dbname=gestion_location_voitures", "root", "");
        $stmt = $c1->prepare("SELECT * FROM locations");
        $stmt->execute();
        return $stmt->fetchAll(PDO::FETCH_CLASS, 'locations');
    }
    public static function find($id)
    {
        $c1=new PDO("mysql:host=localhost;dbname=gestion_location_voitures", "root", "");
        $stmt = $c1->prepare("SELECT * FROM locations WHERE id = :id");
        $stmt->bindParam(':id', $id);
        $stmt->execute();
        return $stmt->fetchObject('locations');
    }
}
?>