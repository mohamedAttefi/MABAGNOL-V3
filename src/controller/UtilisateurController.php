<?php

namespace controller;

use model\Utilisateur;

class UtilisateurController
{
    private ?Utilisateur $user;
    public function __construct(?Utilisateur $user = null)
    {
        $this->user = $user;
    }


    

    

    public static function showUser($id): ?Utilisateur
    {
        $user = Utilisateur::getUserDetails($id);
        if ($user) {
            return $user;
        }
        return null;
    }

    public function __get($att)
    {
        return $this->$att;
    }

    public function __set($att, $value)
    {
        $this->$att = $value;
    }
}
