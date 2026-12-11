<?php

declare(strict_types=1);

namespace App\Controller;

use App\Core\View;

class EditionLivreController
{
    public function index(): void
    {
        View::render('edition-livre', [
            'titre' => 'Modifier les informations',
        ]);
    }
}
