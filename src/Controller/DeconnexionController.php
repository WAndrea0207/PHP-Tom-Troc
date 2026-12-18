<?php

declare(strict_types=1);

namespace App\Controller;

class DeconnexionController
{
    public function index(): void
    {
        $_SESSION = [];
        session_destroy();
        header('Location: ?route=accueil');
        exit;
    }
}
