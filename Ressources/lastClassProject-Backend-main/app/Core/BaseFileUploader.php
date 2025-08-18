<?php
declare(strict_types=1);

namespace App\Core;

use Exception;

abstract class BaseFileUploader
{
    protected static $ALLOWED_TYPES = [];
    protected static $MAX_SIZE = 5 * 1024 * 1024; // default: 5MB
    protected static $UPLOAD_DIR = 'uploads';

    /**
     * @throws Exception
     */
    public static function upload(array $file, string $subdir = ''): string
    {
        if ($file['error'] !== UPLOAD_ERR_OK) {
            throw new Exception('Erreur d\'upload : ' . self::getUploadErrorMessage($file['error']));
        }

        if (!in_array($file['type'], static::$ALLOWED_TYPES)) {
            throw new Exception('Type de fichier non autorisé. Autorisés : ' . implode(', ', static::$ALLOWED_TYPES));
        }

        if ($file['size'] > static::$MAX_SIZE) {
            throw new Exception('Fichier trop volumineux. Max : ' . (static::$MAX_SIZE / 1024 / 1024) . 'MB');
        }

        $uploadDir = static::$UPLOAD_DIR . ($subdir ? '/' . trim($subdir, '/') : '');
        if (!is_dir($uploadDir) && !mkdir($uploadDir, 0755, true)) {
            throw new Exception('Impossible de créer le dossier d\'upload.');
        }

        $extension = pathinfo($file['name'], PATHINFO_EXTENSION);
        $filename = uniqid('', true) . '.' . $extension;
        $filepath = $uploadDir . '/' . $filename;

        if (!move_uploaded_file($file['tmp_name'], $filepath)) {
            throw new Exception('Échec du transfert du fichier.');
        }

        return $filepath;
    }

    public static function delete(string $filepath): bool
    {
        return file_exists($filepath) && unlink($filepath);
    }

    public static function exists(string $filepath): bool
    {
        return file_exists($filepath);
    }

    public static function getUrl(string $filepath): string
    {
        return '/' . ltrim($filepath, '/');
    }

    private static function getUploadErrorMessage(int $errorCode): string
    {
        return match($errorCode) {
            UPLOAD_ERR_INI_SIZE => 'Le fichier dépasse la taille maximale autorisée par PHP',
            UPLOAD_ERR_FORM_SIZE => 'Le fichier dépasse la taille maximale autorisée par le formulaire',
            UPLOAD_ERR_PARTIAL => 'Le fichier n\'a été que partiellement téléversé',
            UPLOAD_ERR_NO_FILE => 'Aucun fichier n\'a été téléversé',
            UPLOAD_ERR_NO_TMP_DIR => 'Dossier temporaire manquant',
            UPLOAD_ERR_CANT_WRITE => 'Échec de l\'écriture sur le disque',
            UPLOAD_ERR_EXTENSION => 'Une extension PHP a interrompu l\'upload',
            default => 'Erreur inconnue'
        };
    }
}
