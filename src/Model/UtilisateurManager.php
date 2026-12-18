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

    /**
     * Indique si un pseudo est déjà utilisé.
     */
    public function pseudoExiste(string $pseudo): bool
    {
        $requete = Database::getConnection()->prepare(
            'SELECT id FROM utilisateur WHERE pseudo = :pseudo'
        );
        $requete->execute(['pseudo' => $pseudo]);

        return $requete->fetch() !== false;
    }

    /**
     * Enregistre un nouvel utilisateur. Le mot de passe est haché avant l'insertion.
     */
    public function creer(string $pseudo, string $email, string $motDePasse): void
    {
        $hash = password_hash($motDePasse, PASSWORD_DEFAULT);

        $requete = Database::getConnection()->prepare(
            'INSERT INTO utilisateur (pseudo, email, mot_de_passe) VALUES (:pseudo, :email, :mot_de_passe)'
        );
        $requete->execute([
            'pseudo' => $pseudo,
            'email' => $email,
            'mot_de_passe' => $hash,
        ]);
    }
}
