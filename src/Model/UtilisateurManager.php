<?php

declare(strict_types=1);

namespace App\Model;

use App\Core\Database;

class UtilisateurManager
{
    /**
     * Cherche un utilisateur par son email.
     * Renvoie null si aucun utilisateur ne correspond.
     *
     * @return array{id: int, pseudo: string, email: string, mot_de_passe: string}|null
     */
    public function trouverParEmail(string $email): ?array
    {
        $requete = Database::getConnection()->prepare(
            'SELECT id, pseudo, email, mot_de_passe FROM utilisateur WHERE email = :email'
        );
        $requete->execute(['email' => $email]);
        $utilisateur = $requete->fetch();

        return $utilisateur ?: null;
    }
}
