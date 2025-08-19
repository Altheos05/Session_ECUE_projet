<?php
declare(strict_types=1);

namespace App\Core;

use Firebase\JWT\JWT;
use Firebase\JWT\Key;

class AuthManager
{
    private const string JWT_ALGORITHM = 'HS256';
    private const int TOKEN_EXPIRY = 3600; // 1 heure
    private const int REFRESH_TOKEN_EXPIRY = 604800; // 7 jours

    private static function getJwtSecret(): string
    {
        $secret = Env::get("JWT_SECRET");
        if ($secret === null) {
            throw new \RuntimeException("JWT_SECRET not defined in .env");
        }
        return $secret;
    }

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
            'access_token' => JWT::encode($payload, self::getJwtSecret(), self::JWT_ALGORITHM),
            'refresh_token' => JWT::encode($refreshPayload, self::getJwtSecret(), self::JWT_ALGORITHM),
            'token_type' => 'Bearer',
            'expires_in' => self::TOKEN_EXPIRY,
            'scope' => implode(' ', $scopes)
        ];
    }

    public static function validateToken(string $token): ?array
    {
        try {
            $decoded = JWT::decode($token, new Key(self::getJwtSecret(), self::JWT_ALGORITHM));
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
            $decoded = JWT::decode($refreshToken, new Key(self::getJwtSecret(), self::JWT_ALGORITHM));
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

    public static function getAuthenticatedUser(): array
    {
        $headers = getallheaders();
        $authHeader = $headers['Authorization'] ?? '';

        if (empty($authHeader)) {
            throw new AuthException("Token absent dans l'en-tête Authorization.");
        }

        if (!preg_match('/Bearer\s((.*)\\.(.*)\\.(.*))/', $authHeader, $matches)) {
            throw new AuthException("Format de token invalide. Utilisez 'Bearer <token>'.");
        }

        $jwt = $matches[1];
        $payload = self::validateToken($jwt);
        if ($payload === null) {
            throw new AuthException("Token invalide.");
        }
        return (array)$payload['user'];
    }

    public static function check(): bool
    {
        try {
            self::getAuthenticatedUser();
            return true;
        } catch (AuthException $e) {
            return false;
        }
    }

    public static function user(): ?array
    {
        try {
            return self::getAuthenticatedUser();
        }
        catch (AuthException $e) {
            return null;
        }
    }

    public static function id(): ?int
    {
        $user = self::user();
        return $user['id'] ?? null;
    }

    public static function is(string|array $roles): bool
    {
        $user = self::user();
        if ($user === null) {
            return false;
        }

        if (is_string($roles)) {
            return ($user['role'] ?? null) === $roles;
        }

        if (is_array($roles)) {
            return in_array($user['role'] ?? null, $roles, true);
        }

        return false;
    }

    public static function isAdmin(): bool
    {
        return self::is('administrateur');
    }
}
