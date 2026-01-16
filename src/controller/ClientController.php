<?php

namespace controller;

use modele\Utilisateur;

class ClientController extends UtilisateurController
{

    public function index()
    {
        if (!isset($_SESSION["user_id"])) header("location: /MABAGNOL-V3/");
        $client = \model\Utilisateur::getUserDetails($_SESSION["user_id"]);
        echo ($client->id);
        $en_attente = ReservationController::showAll($client->id, null, "en_attente");
        $confirmee = ReservationController::showAll($client->id, null, "confirmee");
        $all = ReservationController::showAll($client->id);
        $dernier = ReservationController::showAll($client->id, 3);
        include "view/client/dashboard.php";
    }

    public function profile()
    {
        if (!isset($_SESSION["user_id"])) header("location: /MABAGNOL-V3/");
        include "view/includes/header.php";
        $client = \model\Utilisateur::getUserDetails($_SESSION["user_id"]);
        $reservations = ReservationController::showReservationByUser($_SESSION["user_id"]);
        $reviews = ReviewController::showReviewByUser($_SESSION["user_id"]);
        // echo count($reviews);
        $article = ArticleController::showArticlesByUser($_SESSION["user_id"]);
        include "view/client/profile.php";
    }
}
