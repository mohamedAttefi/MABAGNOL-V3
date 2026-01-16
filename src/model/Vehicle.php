<?php
namespace model;
use core\DataBase;
use PDO;

class Vehicle
{
    private $id;
    private $marque;
    private $modele;
    private $annee;
    private $immatriculation;
    private $categorie_id;
    private $prix_journalier;
    private $carburant;
    private $nb_places;
    private  $description;
    private  $image_url;
    private $disponible;
    private $categorie;
    private $note_moyenne;
    private $total_avis;

    private static ?PDO $pdo = null;

    public function __construct($marque, $modele, $annee, $immatriculation, $categorie_id, $prix_journalier, $carburant, $nb_places, $description, $image_url, $disponible = null, $id = null, $categorie = null, $note_moyenne = null, $total_avis = null)
    {
        $this->id = $id;
        $this->marque = $marque;
        $this->modele = $modele;
        $this->annee = $annee;
        $this->immatriculation = $immatriculation;
        $this->categorie_id = $categorie_id;
        $this->prix_journalier = $prix_journalier;
        $this->carburant = $carburant;
        $this->nb_places = $nb_places;
        $this->description = $description;
        $this->image_url = $image_url;
        $this->disponible = $disponible;
        $this->categorie = $categorie;
        $this->note_moyenne = $note_moyenne;
        $this->total_avis = $total_avis;
        self::initPDO();
    }


    private static function initPDO()
    {
        if (self::$pdo === null) {
            self::$pdo = Database::getInstance()->getConnection();
        }
    }

    public static function all()
    {
        self::initPDO();
        $sql = "SELECT * from listevehicules where 1=1 and disponible = 1";
        $stmt = self::$pdo->prepare($sql);
        $stmt->execute();
        $rows = $stmt->fetchall(PDO::FETCH_OBJ);
        $all = [];
        foreach($rows as $row){
            $all[] = new Vehicle($row->marque, $row->modele, $row->annee, $row->immatriculation, $row->categorie_id, $row->prix_journalier, $row->carburant, $row->nb_places, $row->description, $row->image_url, $row->disponible , $row->id, $row->categorie, $row->note_moyenne, $row->total_avis);
        }
        return $all;
    }
    public static function find(int $id)
    {
        self::initPDO();
        $stmt = self::$pdo->prepare("SELECT * FROM listevehicules WHERE id = ? and disponible = 1");
        $stmt->execute([$id]);
        $row = $stmt->fetch(PDO::FETCH_OBJ);
        return new Vehicle($row->marque, $row->modele, $row->annee, $row->immatriculation, $row->categorie_id, $row->prix_journalier, $row->carburant, $row->nb_places, $row->description, $row->image_url, $row->disponible , $row->id, $row->categorie, $row->note_moyenne, $row->total_avis);
    }

    public static function ajouterVehicule($data)
    {
        self::initPDO();
        $stmt = self::$pdo->prepare("insert into vehicules (marque, modele, annee, immatriculation, categorie_id, prix_journalier, nb_places, description, image_url, carburant) values (?, ?, ?, ?, ?, ?, ?, ?, ?, ?)");
        $stmt->execute([$data["marque"], $data["modele"], $data["annee"], $data["immatriculation"], (int)$data["categorie_id"], $data["prix_journalier"], $data["nb_places"], $data["description"], $data["image_url"], $data["carburant"]]);
        return self::$pdo->lastInsertId();
    }

    public static function updateVehicule($id,$data)
    {
        self::initPDO();
        $stmt = self::$pdo->prepare("update vehicules set marque = ? , modele = ?, annee = ?, immatriculation = ?, categorie_id = ?, prix_journalier = ?, nb_places = ?, description = ?, image_url = ?, carburant = ? where id = ?");
        return $stmt->execute([$data["marque"], $data["modele"], $data["annee"], $data["immatriculation"], (int)$data["categorie_id"], $data["prix_journalier"], $data["nb_places"], $data["description"], $data["image_url"], $data["carburant"], $id]);
    }


    public function __get($att)
    {
        return $this->$att;
    }

    public function __set($att, $value)
    {
        $this->$att = $value;
    }

    public static function deleteVehicle($id)
    {
        self::initPDO();
        $stmt = self::$pdo->prepare("update vehicules set disponible = false where id = ?");
        return $stmt->execute([$id]);
    }
}
