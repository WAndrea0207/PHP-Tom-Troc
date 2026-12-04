<?php

declare(strict_types=1);

namespace App\Controller;

use App\Core\View;

class SingleLivreController
{
    public function index(): void
    {
        View::render('single-livre', [
            'titre' => 'The Kinkfolk Table',
        ]);
    }
}
