<?php

namespace controller;

use model\Vehicle;

class VehicleController
{
    public function index()
    {
        include "view/includes/header.php";
        $vehicles = \model\Vehicle::All();
        $categories = \model\Categorie::all();
        include "view/public/vehiculeListing.php";
    }
    public static function showAll()
    {
        return Vehicle::all();
    }

    public static function show()
    {
        $idVehicle = $_GET["id"];
        $Vehicle = Vehicle::find($id);
        if (!$Vehicle) {
            return null;
        }
        include "view/public/detaill-vehicules.php";
    }

    public function store()
    {
        $res = Vehicle::ajouterVehicule($_POST);
        if ($res) {
            return true;
        } else {
            return false;
        }
    }

    public function update(int $id)
    {
        $res = Vehicle::updateVehicule($id, $_POST);
        if ($res) {
            return true;
        }
        return false;
    }

    public function delete(int $id)
    {
        Vehicle::deleteVehicle($id);
        header("Location: /vehicles");
        exit;
    }
}
