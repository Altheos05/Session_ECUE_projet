<?php
declare(strict_types=1);

namespace App\Core;

use Firebase\JWT\JWT;
use Firebase\JWT\Key;

class OAuth2Manager
{
    private const JWT_SECRET = 'your-secret-key'; // À déplacer dans .env
    private const JWT_ALGORITHM = 'HS256';
    private const TOKEN_EXPIRY = 3600; // 1 heure
    private const REFRESH_TOKEN_EXPIRY = 604800; // 7 jours

    public static function generateTokenWithScopes(array $user, array $scopes): array
    {
        $issuedAt = time();
        $expirationTime = $issuedAt + self::TOKEN_EXPIRY;
        $refreshExpirationTime = $issuedAt + self::REFRESH_TOKEN_EXPIRY;

        $payload = [
            'iss' => 'budget-participatif-api',
            'aud' => 'budget-participatif-client',
            'iat' => $issuedAt,
            'exp' => $expirationTime,
            'sub' => $user['id'],
            'user' => [
                'id' => $user['id'],
                'email' => $user['email'],
                'role' => $user['role'],
                'nom' => $user['nom'],
                'prenom' => $user['prenom']
            ],
            'scopes' => $scopes
        ];

        $refreshPayload = [
            'iss' => 'budget-participatif-api',
            'aud' => 'budget-participatif-client',
            'iat' => $issuedAt,
            'exp' => $refreshExpirationTime,
            'sub' => $user['id'],
            'type' => 'refresh'
        ];

        return [
            'access_token' => JWT::encode($payload, self::JWT_SECRET, self::JWT_ALGORITHM),
            'refresh_token' => JWT::encode($refreshPayload, self::JWT_SECRET, self::JWT_ALGORITHM),
            'token_type' => 'Bearer',
            'expires_in' => self::TOKEN_EXPIRY,
            'scope' => implode(' ', $scopes)
        ];
    }

    public static function validateToken(string $token): ?array
    {
        try {
            $decoded = JWT::decode($token, new Key(self::JWT_SECRET, self::JWT_ALGORITHM));
            return (array)$decoded;
        } catch (\Exception $e) {
            return null;
        }
    }

    public static function hasScope(array $tokenData, string $requiredScope): bool
    {
        $scopes = $tokenData['scopes'] ?? [];
        return in_array($requiredScope, $scopes) || in_array('*', $scopes);
    }

    public static function getScopesForRole(string $role): array
    {
        return match ($role) {
            'administrateur' => ['*'], // Tous les scopes
            'municipalite' => [
                'projects:read',
                'projects:validate',
                'users:read',
                'comments:moderate',
                'notifications:send'
            ],
            'citoyen' => [
                'projects:read',
                'projects:write',
                'votes:write',
                'comments:write',
                'profile:read',
                'profile:write'
            ],
            default => ['projects:read']
        };
    }

    public static function refreshToken(string $refreshToken): ?array
    {
        try {
            $decoded = JWT::decode($refreshToken, new Key(self::JWT_SECRET, self::JWT_ALGORITHM));
            $decodedArray = (array)$decoded;

            if ($decodedArray['type'] !== 'refresh') {
                return null;
            }

            // Récupérer l'utilisateur depuis la base
            $pdo = Database::getConnection();
            $stmt = $pdo->prepare("SELECT * FROM utilisateurs WHERE id = :id AND statut = 'actif'");
            $stmt->execute(['id' => $decodedArray['sub']]);
            $user = $stmt->fetch(\PDO::FETCH_ASSOC);

            if (!$user) {
                return null;
            }

            $scopes = self::getScopesForRole($user['role']);
            return self::generateTokenWithScopes($user, $scopes);

        } catch (\Exception $e) {
            return null;
        }
    }
}
