<?php

namespace App\Auth;

use Firebase\JWT\JWT;
use Firebase\JWT\Key;
use Exception;
use DateTimeImmutable;

class JWTManager
{
    private string $secretKey;
    private string $issuer = 'ecue_projet_api';
    private int $access_token_lifetime = 3600; // 1 heure
    private int $refresh_token_lifetime = 604800; // 7 jours

    public function __construct()
    {
        $this->secretKey = $_ENV['JWT_SECRET'] ?? 'votre-secret-par-defaut-a-changer';
        if ($this->secretKey === 'votre-secret-par-defaut-a-changer') {
            // En production, il est crucial d'avoir une vraie clé secrète
            error_log('Attention : La clé JWT_SECRET n\'est pas configurée dans le .env. Utilisation d\'une clé par défaut non sécurisée.');
        }
    }

    /**
     * Génère une paire de tokens (accès et rafraîchissement).
     */
    public function generateTokenPair(array $user): array
    {
        return [
            'access_token' => $this->createAccessToken($user),
            'refresh_token' => $this->createRefreshToken($user['id'])
        ];
    }

    /**
     * Génère un token d'accès (méthode publique pour refresh).
     */
    public function generateAccessToken(array $user): string
    {
        return $this->createAccessToken($user);
    }

    /**
     * Crée un token d'accès.
     */
    private function createAccessToken(array $user): string
    {
        $issuedAt = new DateTimeImmutable();
        $expire = $issuedAt->modify('+' . $this->access_token_lifetime . ' seconds')->getTimestamp();

        $data = [
            'iat'  => $issuedAt->getTimestamp(),         // Issued at: time when the token was generated
            'iss'  => $this->issuer,                       // Issuer
            'nbf'  => $issuedAt->getTimestamp(),         // Not before
            'exp'  => $expire,                           // Expire
            'user' => [
                'id' => $user['id'],
                'email' => $user['email'],
                'role' => $user['role'],
                'prenom' => $user['prenom'],
                'nom_famille' => $user['nom_famille']
            ]
        ];

        return JWT::encode($data, $this->secretKey, 'HS256');
    }

    /**
     * Crée un token de rafraîchissement.
     */
    private function createRefreshToken(int $userId): string
    {
        $issuedAt = new DateTimeImmutable();
        $expire = $issuedAt->modify('+' . $this->refresh_token_lifetime . ' seconds')->getTimestamp();

        $data = [
            'iat'  => $issuedAt->getTimestamp(),
            'iss'  => $this->issuer,
            'nbf'  => $issuedAt->getTimestamp(),
            'exp'  => $expire,
            'sub'  => $userId, // Subject (user id)
            'type' => 'refresh'
        ];

        return JWT::encode($data, $this->secretKey, 'HS256');
    }

    /**
     * Valide un token.
     */
    public function validateToken(string $token): array
    {
        try {
            $decoded = JWT::decode($token, new Key($this->secretKey, 'HS256'));
            // Convertir l'objet en array récursivement
            return json_decode(json_encode($decoded), true);
        } catch (Exception $e) {
            throw new Exception('Token invalide : ' . $e->getMessage());
        }
    }

    /**
     * Rafraîchit une paire de tokens.
     */
    public function refreshToken(string $refreshToken): array
    {
        $decoded = $this->validateToken($refreshToken);

        if (!isset($decoded['sub']) || !isset($decoded['type']) || $decoded['type'] !== 'refresh') {
            throw new Exception('Ce n\'est pas un token de rafraîchissement valide.');
        }

        // Ici, vous devriez récupérer les données utilisateur à jour depuis la base de données
        // Pour cet exemple, nous supposons que les données ne changent pas et les générons à nouveau.
        // En production, faites une requête à la DB avec $decoded['sub'] (user id)
        $user = ['id' => $decoded['sub'], 'email' => 'user@example.com', 'role' => 'demandeur', 'prenom' => 'Utilisateur', 'nom_famille' => 'Test']; // Données factices, à remplacer

        return $this->generateTokenPair($user);
    }
}
