<?php
declare(strict_types=1);

namespace App\Core;

interface MiddlewareInterface
{
    /**
     * Gère la requête et passe le contrôle au middleware suivant ou au contrôleur.
     * @return bool True si l'exécution doit continuer, false sinon (ex: redirection, erreur).
     */
    public function handle(): bool;
}
