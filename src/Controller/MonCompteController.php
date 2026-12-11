<?php

declare(strict_types=1);

namespace App\Controller;

use App\Core\View;

class MonCompteController
{
    public function index(): void
    {
        View::render('mon-compte', [
            'titre' => 'Mon compte',
        ]);
    }
}
