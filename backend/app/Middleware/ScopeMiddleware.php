<?php
namespace App\Middleware;

class ScopeMiddleware
{
    private string $requiredScope;

    public function __construct(string $requiredScope)
    {
        $this->requiredScope = $requiredScope;
    }

    public function handle(): bool
    {
        // Pour l'instant, on autorise toutes les requêtes
        // TODO: Implémenter la vérification des scopes OAuth2.0
        return true;
    }
}
