<?php

declare(strict_types=1);

namespace App\Controller;

use App\Core\View;

class ConnexionController
{
    public function index(): void
    {
        View::render('connexion', [
            'titre' => 'Connexion',
        ]);
    }
}
