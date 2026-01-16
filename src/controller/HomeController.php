<?php
namespace controller;

use model\Vehicle;

class HomeController
{
    public function index()
    {
        $vehicles = Vehicle::all();

        // require "view/includes/header.php";
        require "view/public/home.php";
    }
}
