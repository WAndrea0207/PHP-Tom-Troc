<?php

declare(strict_types=1);

namespace App\Core;

use App\Controller\AccueilController;
use App\Controller\ConnexionController;
use App\Controller\DeconnexionController;
use App\Controller\InscriptionController;
use App\Controller\LivresController;
use App\Controller\SingleLivreController;
use App\Controller\MonCompteController;
use App\Controller\ComptePublicController;
use App\Controller\EditionLivreController;
use App\Controller\MessagerieController;
use App\Controller\ConversationController;

/**
 * Routeur simple : associe le paramètre "route" de l'URL à un contrôleur.
 */
class Router
{
    /** @var array<string, array{0: class-string, 1: string}> */
    private array $routes = [
        'accueil' => [AccueilController::class, 'index'],
        'inscription' => [InscriptionController::class, 'index'],
        'connexion' => [ConnexionController::class, 'index'],
        'deconnexion' => [DeconnexionController::class, 'index'],
        'livres' => [LivresController::class, 'index'],
        'single-livre' => [SingleLivreController::class, 'index'],
        'mon-compte' => [MonCompteController::class, 'index'],
        'compte-public' => [ComptePublicController::class, 'index'],
        'edition-livre' => [EditionLivreController::class, 'index'],
        'messagerie' => [MessagerieController::class, 'index'],
        'conversation' => [ConversationController::class, 'index'],
    ];

    /** Pages réservées aux utilisateurs connectés. */
    private array $pagesProtegees = [
        'mon-compte',
        'edition-livre',
        'messagerie',
        'conversation',
    ];

    public function dispatch(string $route): void
    {
        if (!array_key_exists($route, $this->routes)) {
            $this->notFound();
            return;
        }

        if (in_array($route, $this->pagesProtegees, true) && !isset($_SESSION['utilisateur_id'])) {
            header('Location: ?route=connexion');
            exit;
        }

        [$controllerClass, $method] = $this->routes[$route];
        $controller = new $controllerClass();
        $controller->$method();
    }

    private function notFound(): void
    {
        http_response_code(404);
        View::render('errors/404', ['titre' => 'Page introuvable']);
    }
}
