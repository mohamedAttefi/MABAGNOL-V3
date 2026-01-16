<?php

namespace controller;

use model\Review;

class ReviewController
{
    public function create()
    {
        self::initPDO();

        try {
            $sql = "
                INSERT INTO avis
                (client_id, vehicule_id, reservation_id, note, commentaire, date_creation)
                VALUES (?, ?, ?, ?, ?, NOW())
            ";

            $stmt = self::$pdo->prepare($sql);
            $result = $stmt->execute([
                $this->client_id,
                $this->vehicule_id,
                $this->reservation_id,
                $this->note,
                $this->commentaire,
            ]);

            if ($result) {
                return self::$pdo->lastInsertId();
            }
            return false;
        } catch (PDOException $e) {
            error_log("Error in Review::create(): " . $e->getMessage());
            return false;
        }
    }





    public static function find($id)
    {
        self::initPDO();

        try {
            $sql = "SELECT * FROM avis WHERE id = ?";
            $stmt = self::$pdo->prepare($sql);
            $stmt->execute([$id]);
            return $stmt->fetch(PDO::FETCH_ASSOC);
        } catch (PDOException $e) {
            error_log("Error in Review::find(): " . $e->getMessage());
            return null;
        }
    }

    public static function findByReservation($reservation_id)
    {
        self::initPDO();

        try {
            $sql = "SELECT * FROM avis WHERE reservation_id = ?";
            $stmt = self::$pdo->prepare($sql);
            $stmt->execute([$reservation_id]);
            return $stmt->fetch(PDO::FETCH_ASSOC);
        } catch (PDOException $e) {
            error_log("Error in Review::findByReservation(): " . $e->getMessage());
            return null;
        }
    }

    public static function findByAllUser($user_id = null, $reservation_id = null, $limit = null)
    {
        self::initPDO();

        try {
            $sql = "
            SELECT a.*,u.*, v.marque, v.modele, v.image_url, v.prix_journalier, v.immatriculation, v.categorie, v.note_moyenne, v.carburant
            FROM avis a
            JOIN utilisateurs u ON a.client_id = u.id
            JOIN listevehicules v ON a.vehicule_id = v.id
            WHERE 1=1
        ";

            $params = [];

            if ($user_id !== null) {
                $sql .= " AND a.client_id = ?";
                $params[] = $user_id;
            }
            if ($reservation_id !== null) {
                $sql .= " AND a.reservation_id = ?";
                $params[] = $reservation_id;
            }

            if ($limit !== null) {
                $sql .= " LIMIT " . (int)$limit;
            }

            $stmt = self::$pdo->prepare($sql);
            $stmt->execute($params);

            return $stmt->fetchAll(PDO::FETCH_ASSOC);
        } catch (PDOException $e) {
            error_log($e->getMessage());
            return null;
        }
    }

    public static function showReviewByUser($user_id, $reservation_id = null, $limit = null)
    {
        $reviews = \model\Reservation::findByUser($user_id, $reservation_id, $limit);
        return $reviews;
    }

    public static function myReviews()
    {
        $id = $_SESSION["user_id"];
        $reviews = Review::findByAllUser($id);
        $reviews_count = count($reviews);
        include "view/client/reviews.php";
    }

    public static function getVehicleReviews($vehicle_id, $limit = null)
    {
        self::initPDO();

        try {
            $sql = "
                SELECT a.*, c.nom, c.prenom
                FROM avis a
                JOIN clients c ON a.client_id = c.id
                WHERE a.vehicule_id = ? AND a.statut = 'actif'
                ORDER BY a.date_avis DESC
            ";

            if ($limit !== null) {
                $sql .= " LIMIT " . (int)$limit;
            }

            $stmt = self::$pdo->prepare($sql);
            $stmt->execute([$vehicle_id]);
            return $stmt->fetchAll(PDO::FETCH_ASSOC);
        } catch (PDOException $e) {
            error_log("Error in Review::getVehicleReviews(): " . $e->getMessage());
            return [];
        }
    }

    public static function deleteReview($id)
    {
        $sql = "delete from avis where id = ?";
        $stmt = self::$pdo->prepare($sql);
        $stmt->execute([$id]);
    }
}
