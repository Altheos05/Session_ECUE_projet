<?php
namespace App\Core;

use JetBrains\PhpStorm\NoReturn;

class Response
{
    public static function json(array $data, int $code = 200): void
    {
        http_response_code($code);
        header('Content-Type: application/json');
        echo json_encode($data, JSON_UNESCAPED_UNICODE | JSON_PRETTY_PRINT);
        exit();
    }

    public static function success(string $message = 'Succès', array $data = [], int $code = 200): void
    {
        self::json([
            'status' => 'success',
            'message' => $message,
            'data' => $data
        ], $code);
    }

    public static function error(string $message = 'Erreur', array $errors = [], int $code = 400): void
    {
        self::json([
            'status' => 'error',
            'message' => $message,
            'errors' => $errors
        ], $code);
    }
}
