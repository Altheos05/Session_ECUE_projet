<?php

namespace App\Http;

class Response
{
    /**
     * Envoie une réponse JSON avec les en-têtes CORS appropriés.
     *
     * @param mixed $data Les données à encoder en JSON.
     * @param int $statusCode Le code de statut HTTP (par défaut 200).
     */
    public static function json($data, int $statusCode = 200): void
    {
        // Assurer que les en-têtes CORS sont définis avant toute sortie.
        // Le require_once garantit qu'ils ne sont inclus qu'une seule fois.
        require_once __DIR__ . '/../../cors_headers.php';

        http_response_code($statusCode);
        // L'en-tête Content-Type est déjà défini dans cors_headers.php
        echo json_encode($data);
        exit();
    }
}
