<?php
namespace App\Core;

class Request
{
    public static function get(string $key, $default = null)
    {
        return $_GET[$key] ?? $default;
    }

    public static function post(string $key, $default = null)
    {
        return $_POST[$key] ?? $default;
    }

    public static function all(): array
    {
        // Si c'est une requête JSON, on utilise php://input
        if (self::isJson()) {
            return self::json();
        }

        return $_POST;
    }

    public static function query(): array
    {
        return $_GET;
    }

    public static function file(string $key): ?array
    {
        return $_FILES[$key] ?? null;
    }

    public static function method(): string
    {
        return strtoupper($_SERVER["REQUEST_METHOD"]);
    }

    public static function is(string $method): bool
    {
        return strtoupper($method) === self::method();
    }

    public static function json(): array
    {
        $input = file_get_contents("php://input");
        $decoded = json_decode($input, true);
        
        // Debug logging
        error_log("Raw input: " . $input);
        error_log("Decoded JSON: " . json_encode($decoded));
        
        return $decoded ?? [];
    }

    private static function isJson(): bool
    {
        $contentType = $_SERVER["CONTENT_TYPE"] ?? "";
        return strpos($contentType, "application/json") !== false;
    }
}
