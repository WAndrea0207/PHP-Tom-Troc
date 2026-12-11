<?php

declare(strict_types=1);

namespace App\Controller;

use App\Core\View;

class ConversationController
{
    public function index(): void
    {
        View::render('conversation', [
            'titre' => 'Conversation avec Alexlecture',
        ]);
    }
}
