<?php

namespace controller;

use \model\Reseravtion, DateTime, \model\Vehicle;

class ReservationController
{
    public static function reserver()
    {
        $idVehicle = $_GET["id"];
        $Vehicle = \model\Vehicle::find($idVehicle);
        $id = $_SESSION["user_id"];
        $dateDebut = $_POST["dateDebut"];
        $dateFin = $_POST["dateFin"];
        $retour = $_POST["retour"];
        $prise = $_POST["prise"];
        $debut = new DateTime($dateDebut);
        $fin = new DateTime($dateFin);

        if ($fin < $debut) {
            $erreur = "La date de fin doit être après la date de début";
        } else {
            $interval = $debut->diff($fin);
            $nombreJours = $interval->days;
            echo "<br><br><br>" . $nombreJours;

            $nombreJours = $nombreJours + 1;

            $prix_total = $nombreJours * $Vehicle->prix_journalier;

            $data = [
                'user_id' => $id,
                'vehicule_id' => $Vehicle->id,
                'date_debut' => $debut->format('Y-m-d'),
                'date_fin' => $fin->format('Y-m-d'),
                'lieu_prise' => $prise,
                'lieu_retour' => $retour,
                'prix_total' => $prix_total
            ];
            $result = \model\Reservation::create($data);
            if ($result) {
                header("location: Confirm");
                exit;
            }
        }
    }

    public function Confirm()
    {
        if (!isset($_SESSION['user_id'])) {
            header('Location: login.php');
            exit();
        }

        $userId = $_SESSION['user_id'];
        $pendingReservations = ReservationController::showAll($userId, null, "en_attente");
        include "view/client/reservation/reservation-confirm.php";
    }


    public static function findPendingByUser($userId)
    {
        self::initPDO();

        $sql = "SELECT * FROM reservations
                WHERE client_id = ? AND statut = 'en_attente'
                ORDER BY date_creation DESC";
        $stmt = self::$pdo->prepare($sql);
        $stmt->execute([$userId]);
        return $stmt->fetchAll(PDO::FETCH_ASSOC);
    }


    public static function countByStatusAndUser($userId, $status)
    {
        self::initPDO();
        $sql = "SELECT COUNT(*) FROM reservations
                WHERE client_id = ? AND statut = ?";
        $stmt = self::$pdo->prepare($sql);
        $stmt->execute([$userId, $status]);
        return $stmt->fetchall();
    }

    public static function showReservationByUser($user_id)
    {

        $reservations = \model\Reservation::findByUser($user_id);
        return $reservations;
    }

    public static function showAll($user_id = null, $limit = null, $status = null)
    {
        $reservations = \model\Reservation::getAll($user_id, $limit, $status);
        return $reservations;
    }
    public static function myReservation()
    {
        $userId = $_SESSION['user_id'];

        $filter = $_GET['filter'] ?? 'all';
        $statusMap = [
            'all' => null,
            'pending' => 'pending',
            'active' => 'confirmed',
            'completed' => 'completed',
            'cancelled' => 'cancelled'
        ];

        $reservations = \model\Reservation::findByUser($userId);

        $stats = [
            'all' => count($reservations),
            'pending' => \model\Reservation::countByStatusAndUser($userId, 'en_attente'),
            'active' => \model\Reservation::countByStatusAndUser($userId, 'confirmee'),
            'completed' => \model\Reservation::countByStatusAndUser($userId, 'annulee')
        ];
        include "view/client/reservation/my-reservation.php";
        exit;
    }
}
