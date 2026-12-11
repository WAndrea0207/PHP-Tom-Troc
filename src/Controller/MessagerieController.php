<?php

declare(strict_types=1);

namespace App\Controller;

use App\Core\View;

class MessagerieController
{
    public function index(): void
    {
        View::render('messagerie', [
            'titre' => 'Messagerie',
        ]);
    }
}
