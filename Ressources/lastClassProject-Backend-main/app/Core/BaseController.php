<?php
namespace App\Core;

use JetBrains\PhpStorm\NoReturn;

class BaseController
{
    protected function json(array $data, int $code = 200): void
    {
        Response::json($data, $code);
    }

    protected function jsonSuccess(string $message = 'Succès', array $data = [], int $code = 200): void
    {
        Response::success($message, $data, $code);
    }

    protected function jsonError(string $message = 'Erreur', array $errors = [], int $code = 400): void
    {
        Response::error($message, $errors, $code);
    }
}

