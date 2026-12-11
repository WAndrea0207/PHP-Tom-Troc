<?php

declare(strict_types=1);

namespace App\Controller;

use App\Core\View;

class ComptePublicController
{
    public function index(): void
    {
        View::render('compte-public', [
            'titre' => 'Compte public',
        ]);
    }
}
