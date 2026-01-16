<?php

namespace controller;

session_start();

use \model\Utilisateur;

class AuthController
{
    public function login()
    {
        $errors = null;
        $general_error = null;
        $success_message = null;
        if (isset($_POST["login"])) {
            $email = $_POST['email'];
            $password = $_POST['password'];
            if (empty($email)) {
                $errors['email'] = 'L\'email est requis';
            } elseif (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
                $errors['email'] = 'Email invalide';
            }
            if (empty($password)) {
                $errors['password'] = 'Le mot de passe est requis';
            }
            if (empty($errors)) {
                $user = Utilisateur::findByEmail($email);
                if ($user && password_verify($password, $user->motPasse)) {
                    $success_message = 'Connexion réussie !';
                    $_SESSION["user_id"] = $user->id;
                    $_SESSION["user_nom"] = $user->nom;
                    $_SESSION["user_email"] = $user->email;
                    $_SESSION["user_permis_numero"] = $user->permisNumero;
                    $_SESSION["user_role"] = $user->role;
                    $_SESSION["user_adresse"] = $user->adress;
                    $_SESSION["user_telephone"] = $user->telephone;
                    $_SESSION["user_creation_date"] = $user->dateInscription;
                    if ($user->__get("role") == "client") {
                        header("location: /MABAGNOL-V3/Client");
                        exit;
                    } else {
                        header("location: Admin");
                        exit;
                    }
                } else {
                    $general_error = 'Email ou mot de passe incorrect';
                    header("location: login");
                    exit;
                }
            }
        }
        include "view/public/login.php";
    }
    public function register()
    {
        $field_errors = [];
        $success_message = null;
        $general_error = null;
        $validation_errors = null;
        if (isset($_POST["register"])) {
            $nom = $_POST["nom"];
            $email = $_POST["email"];
            $telephone = $_POST["telephone"];
            $adresse = $_POST["adresse"];
            $permis_numero = $_POST["permis_numero"];
            $mot_de_passe = $_POST["mot_de_passe"];
            $password_confirmation = $_POST["password_confirmation"];

            $validation_patterns = [
                'nom' => "/^[a-zA-ZÀ-ÿ\s\-\']{2,50}$/u",
                'email' => "/^[a-zA-Z0-9._%+-]+@[a-zA-Z0-9.-]+\.[a-zA-Z]{2,}$/",
                'telephone' => "/^(?:(?:\+|212|0)\s*[1-9](?:[\s.-]*\d{2}){4})$/",
                'mot_de_passe' => "/^(?=.*[A-Za-z])(?=.*\d)[A-Za-z\d]{8,}$/",
                'adresse' => "/^[a-zA-Z0-9À-ÿ\s\-\',.°]{5,100}$/u",
                'permis_numero' => "/^[A-Z0-9]{12,15}$/"
            ];


            foreach ($validation_patterns as $field => $pattern) {
                if ($field === 'mot_de_passe') {
                    if (!preg_match($pattern, $_POST[$field])) {
                        $validation_errors[$field] = true;
                        $field_errors[$field] = "Le mot de passe doit contenir au moins 8 caractères, une majuscule, une minuscule, un chiffre";
                    }
                } elseif (isset($_POST[$field]) && !empty($_POST[$field])) {
                    if (!preg_match($pattern, $_POST[$field])) {
                        $validation_errors[$field] = true;

                        switch ($field) {
                            case 'nom':
                                $field_errors[$field] = "Le nom doit contenir uniquement des lettres (2-50 caractères)";
                                break;
                            case 'email':
                                $field_errors[$field] = "Format d'email invalide";
                                break;
                            case 'telephone':
                                $field_errors[$field] = "Format de téléphone invalide (ex: +33 6 12 34 56 78 ou 06 12 34 56 78)";
                                break;
                            case 'adresse':
                                $field_errors[$field] = "L'adresse doit contenir entre 5 et 100 caractères";
                                break;
                            case 'permis_numero':
                                $field_errors[$field] = "Le numéro de permis doit contenir 12 à 15 caractères (lettres majuscules et chiffres)";
                                break;
                        }
                    }
                }
            }
            if ($mot_de_passe !== $password_confirmation) {
                $validation_errors['password_confirmation'] = true;
                $field_errors['password_confirmation'] = "Les mots de passe ne correspondent pas";
            }

            if ($validation_errors == null) {
                $user = new \model\Utilisateur(null, $nom, $email, $mot_de_passe, "client", $telephone, $adresse, $permis_numero);
                $resultat = $user->create();

                if (!$resultat) {
                    $general_error = "Email already exists!";
                } else {
                    header("location: login");
                    exit;
                }
            }
        }
        include "view/public/register.php";
    }

    public function logout()
    {
        session_start();

        $_SESSION = array();

        session_destroy();

        header("Location: /MABAGNOL-V3");
        exit;
    }
}
