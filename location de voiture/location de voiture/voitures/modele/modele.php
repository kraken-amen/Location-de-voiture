<?php
class voitures {
    private $id;
    private $marque;
    private $modele;
    private $annee;
    private $immatriculation;
    private $categorie_id;
    private $prix_par_jour;
    private $statut;
   

    public function getId() {
        return $this->id;
    }

    public function getMarque() {
        return $this->marque;
    }

    public function getModele() {
        return $this->modele;
    }

    public function getAnnee() {
        return $this->annee;
    }

    public function getImmatriculation() {
        return $this->immatriculation;
    }

    public function getCategorie_id() {
        return $this->categorie_id;
    }

    public function getPrix_par_Jour() {
        return $this->prix_par_jour;
    }

    public function getStatut() {
        return $this->statut;
    }

    public static function add($marque,$modele,$annee,$immatriculation,
    $categorie_id,$prix_par_jour,$statut) {
        $c1=new PDO("mysql:host=localhost;dbname=gestion_location_voitures", "root", "");
        $stmt = $c1->prepare("INSERT INTO voitures (marque, modele, annee, immatriculation, categorie_id, prix_par_jour, statut) VALUES (:marque, :modele, :annee, :immatriculation, :categorie_id, :prix_par_jour, :statut)");
        $par = [
            ':marque' => $marque,
            ':modele' => $modele,
            ':annee' => $annee,
            ':immatriculation' => $immatriculation,
            ':categorie_id' => $categorie_id,
            ':prix_par_jour' => $prix_par_jour,
            ':statut' => $statut
        ];
        return $stmt->execute($par);
    }

    public static function update($id,$marque,$modele,$annee,$immatriculation,$categorie_id,$prix_par_jour,$statut) {
        $c1=new PDO("mysql:host=localhost;dbname=gestion_location_voitures", "root", "");
        $stmt = $c1->prepare("UPDATE voitures SET marque = :marque, modele = :modele,
         annee = :annee, immatriculation = :immatriculation, categorie_id = :categorie_id,
          prix_par_jour = :prix_par_jour, statut = :statut WHERE id = :id");
        $par = [
            ':id' => $id,
            ':marque' => $marque,
            ':modele' => $modele,
            ':annee' => $annee,
            ':immatriculation' => $immatriculation,
            ':categorie_id' => $categorie_id,
            ':prix_par_jour' => $prix_par_jour,
            ':statut' => $statut
            
        ];
        return $stmt->execute($par);
    }

    public static function delete($id) {
        $c1=new PDO("mysql:host=localhost;dbname=gestion_location_voitures", "root", "");
        $stmt = $c1->prepare("DELETE FROM voitures WHERE id = :id");
        $par = ['id' => $id];
        return $stmt->execute($par);
    }

    public static function All() {
        $c1=new PDO("mysql:host=localhost;dbname=gestion_location_voitures", "root", "");
        $stmt = $c1->prepare("SELECT * FROM voitures");
        $stmt->execute();
        return $stmt->fetchAll(PDO::FETCH_CLASS, 'voitures');
    }

}
?>