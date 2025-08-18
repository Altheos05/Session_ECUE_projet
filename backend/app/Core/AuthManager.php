<?php
declare(strict_types=1);

namespace App\Core;

use Firebase\JWT\JWT;
use Firebase\JWT\Key;
use Firebase\JWT\ExpiredException;
use Firebase\JWT\SignatureInvalidException;
use UnexpectedValueException;

class AuthManager
{
    private static ?string $jwtSecret = null;

    private static function getJwtSecret(): string
    {
        if (self::$jwtSecret === null) {
            self::$jwtSecret = Env::get("JWT_SECRET");
            if (self::$jwtSecret === null) {
                throw new \RuntimeException("JWT_SECRET not defined in .env");
            }
        }
        return self::$jwtSecret;
    }

    /**
     * Génère un JWT pour l'utilisateur donné.
     * @param array $user Les données de l'utilisateur (id, email, role, etc.).
     * @return string Le token JWT généré.
     */
    public static function generateToken(array $user): string
    {
        $secretKey = self::getJwtSecret();
        $issuedAt = time();
        $expirationTime = $issuedAt + (3600 * 24); // Token valide 24 heures

        $payload = [
            'iat' => $issuedAt, // Issued at: quand le token a été émis
            'exp' => $expirationTime, // Expiration time: quand le token expire
            'data' => [
                'id' => $user['id'] ?? null,
                'name' => $user['name'] ?? null,
                'email' => $user['email'] ?? null,
                'role' => $user['role'] ?? null,
            ]
        ];

        return JWT::encode($payload, $secretKey, 'HS256');
    }

    /**
     * Valide un JWT et retourne les données de l'utilisateur.
     * @param string $jwt Le token JWT à valider.
     * @return array Les données de l'utilisateur si le token est valide.
     * @throws AuthException Si le token est invalide, expiré ou malformé.
     */
    public static function validateToken(string $jwt): array
    {
        $secretKey = self::getJwtSecret();

        try {
            $decoded = JWT::decode($jwt, new Key($secretKey, 'HS256'));
            return (array) $decoded->data;
        } catch (ExpiredException $e) {
            throw new AuthException("Token JWT expiré.");
        } catch (SignatureInvalidException $e) {
            throw new AuthException("Signature du token JWT invalide.");
        } catch (UnexpectedValueException $e) {
            throw new AuthException("Token JWT malformé ou invalide.");
        } catch (\Throwable $e) {
            throw new AuthException("Erreur de validation du token JWT: " . $e->getMessage());
        }
    }

    /**
     * Récupère l'utilisateur authentifié à partir du token dans la requête.
     * @return array Les données de l'utilisateur si authentifié.
     * @throws AuthException Si le token est absent, malformé ou invalide.
     */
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
        return self::validateToken($jwt);
    }

    /**
     * Vérifie si un utilisateur est connecté (via JWT).
     * @return bool
     */
    public static function check(): bool
    {
        try {
            self::getAuthenticatedUser();
            return true;
        } catch (AuthException $e) {
            return false;
        }
    }

    /**
     * Récupère l'utilisateur connecté (via JWT).
     * @return array|null
     */
    public static function user(): ?array
    {
        try {
            return self::getAuthenticatedUser();
        } catch (AuthException $e) {
            return null;
        }
    }

    /**
     * Récupère l'ID de l'utilisateur connecté (via JWT).
     * @return int|null
     */
    public static function id(): ?int
    {
        $user = self::user();
        return $user['id'] ?? null;
    }

    /**
     * Vérifie si l'utilisateur a un rôle spécifique (via JWT).
     * @param string $role
     * @return bool
     */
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
            return in_array(($user['role'] ?? null), $roles, true);
        }

        return false;
    }

    /**
     * Vérifie si l'utilisateur est admin (via JWT).
     * @return bool
     */
    public static function isAdmin(): bool
    {
        return self::is('admin');
    }
}