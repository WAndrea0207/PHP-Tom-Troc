<?php

declare(strict_types=1);

namespace App\Controller;

use App\Core\View;

class InscriptionController
{
    public function index(): void
    {
        View::render('inscription', [
            'titre' => 'Inscription',
        ]);
    }
}
