<?php

declare(strict_types=1);

namespace App\Controller;

use App\Core\View;
use App\Model\UtilisateurManager;

class InscriptionController
{
    public function index(): void
    {
        $pseudo = '';
        $email = '';
        $erreur = null;

        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            $pseudo = trim($_POST['pseudo'] ?? '');
            $email = trim($_POST['email'] ?? '');
            $motDePasse = $_POST['mot-de-passe'] ?? '';
            $manager = new UtilisateurManager();

            if ($pseudo === '' || $email === '' || $motDePasse === '') {
                $erreur = 'Tous les champs sont obligatoires.';
            } elseif (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
                $erreur = 'L\'adresse email n\'est pas valide.';
            } elseif (strlen($motDePasse) < 8) {
                $erreur = 'Le mot de passe doit contenir au moins 8 caractères.';
            } elseif ($manager->trouverParEmail($email) !== null) {
                $erreur = 'Cette adresse email est déjà utilisée.';
            } elseif ($manager->pseudoExiste($pseudo)) {
                $erreur = 'Ce pseudo est déjà utilisé.';
            } else {
                $manager->creer($pseudo, $email, $motDePasse);
                header('Location: ?route=connexion');
                exit;
            }
        }

        View::render('inscription', [
            'titre' => 'Inscription',
            'pseudo' => $pseudo,
            'email' => $email,
            'erreur' => $erreur,
        ]);
    }
}
