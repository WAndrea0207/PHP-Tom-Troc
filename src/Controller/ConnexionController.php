<?php

declare(strict_types=1);

namespace App\Controller;

use App\Core\View;
use App\Model\UtilisateurManager;

class ConnexionController
{
    public function index(): void
    {
        $email = '';
        $erreur = null;

        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            $email = trim($_POST['email'] ?? '');
            $motDePasse = $_POST['mot-de-passe'] ?? '';

            if ($email === '' || $motDePasse === '') {
                $erreur = 'Tous les champs sont obligatoires.';
            } else {
                $utilisateur = (new UtilisateurManager())->trouverParEmail($email);

                if ($utilisateur !== null && password_verify($motDePasse, $utilisateur['mot_de_passe'])) {
                    session_regenerate_id(true);
                    $_SESSION['utilisateur_id'] = (int) $utilisateur['id'];
                    header('Location: ?route=accueil');
                    exit;
                }

                $erreur = 'Email ou mot de passe incorrect.';
            }
        }

        View::render('connexion', [
            'titre' => 'Connexion',
            'email' => $email,
            'erreur' => $erreur,
        ]);
    }
}
