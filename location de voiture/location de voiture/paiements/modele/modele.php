<?php
class paiements{
    private $id;
    private $location_id;
    private $montant;
    private $methode;
    private $date_paiement;

    public function getId() {
        return $this->id;
    }
    public function getlocation_id() {
        return $this->location_id;
    }

    public function getmontant() {
        return $this->montant;
    }
    public function getmethode() {
        return $this->methode;
    }
    public function getdate_paiement() {
        return $this->date_paiement;
    }
    public static function add($location_id,$montant,$methode,$date_paiement)
    {
        $c1=new PDO("mysql:host=localhost;dbname=gestion_location_voitures", "root", "");
        $stmt = $c1->prepare("INSERT INTO paiements (location_id, montant, methode, date_paiement)
         VALUES (:location_id, :montant,:methode, :date_paiement)");
        $par=['location_id' => $location_id,'montant' => $montant,
        'methode' => $methode,'date_paiement' => $date_paiement ];
        return $stmt->execute($par);
    }
    public static function update($id,$location_id,$montant,$methode,$date_paiement)
    {
        $c1=new PDO("mysql:host=localhost;dbname=gestion_location_voitures", "root", "");
        $stmt = $c1->prepare("UPDATE paiements SET location_id = :location_id, monthant = :montant, methode = :methode, date_paiement = :date_paiement  WHERE id = :id");
        $par=[':location_id' => $location_id,':montant' => $montant,
        ':methode' => $methode,':date_paiement' => $date_paiement];
        return $stmt->execute($par);
    }
    public static function delete($id)
    {
        $c1=new PDO("mysql:host=localhost;dbname=gestion_location_voitures", "root", "");
        $stmt = $c1->prepare("DELETE FROM paiements WHERE id = :id");
        $par=['id' => $id];
        return $stmt->execute($par);
    }
    public static function all()
    {
        $c1=new PDO("mysql:host=localhost;dbname=gestion_location_voitures", "root", "");
        $stmt = $c1->prepare("SELECT * FROM paiements");
        $stmt->execute();
        return $stmt->fetchAll(PDO::FETCH_CLASS, 'paiements');
    }
    public static function find($id)
    {
        $c1=new PDO("mysql:host=localhost;dbname=gestion_location_voitures", "root", "");
        $stmt = $c1->prepare("SELECT * FROM paiements WHERE id = :id");
        $stmt->bindParam(':id', $id);
        $stmt->execute();
        return $stmt->fetchObject('paiements');
    }
}
?>