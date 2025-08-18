<?php
declare(strict_types=1);

namespace App\Core;

class ValidationSchema
{
    public static function validateProject(array $data, bool $isUpdate = false): array
    {
        $errors = [];
        $schema = self::getProjectSchema();

        foreach ($schema as $field => $rules) {
            $value = $data[$field] ?? null;
            
            // Skip validation for updates if field is not provided
            if ($isUpdate && !array_key_exists($field, $data)) {
                continue;
            }

            // Required field validation
            if ($rules['required'] && ($value === null || $value === '')) {
                $errors[$field] = "Le champ $field est requis";
                continue;
            }

            // Skip further validation if field is optional and empty
            if (!$rules['required'] && ($value === null || $value === '')) {
                continue;
            }

            // Type validation
            if (isset($rules['type'])) {
                if (!self::validateType($value, $rules['type'])) {
                    $errors[$field] = "Le champ $field doit être de type {$rules['type']}";
                    continue;
                }
            }

            // String length validation
            if ($rules['type'] === 'string') {
                if (isset($rules['minLength']) && strlen($value) < $rules['minLength']) {
                    $errors[$field] = "Le champ $field doit contenir au moins {$rules['minLength']} caractères";
                }
                if (isset($rules['maxLength']) && strlen($value) > $rules['maxLength']) {
                    $errors[$field] = "Le champ $field ne peut pas dépasser {$rules['maxLength']} caractères";
                }
            }

            // Number validation
            if ($rules['type'] === 'number') {
                if (isset($rules['minimum']) && $value < $rules['minimum']) {
                    $errors[$field] = "Le champ $field doit être d'au moins {$rules['minimum']}";
                }
                if (isset($rules['maximum']) && $value > $rules['maximum']) {
                    $errors[$field] = "Le champ $field ne peut pas dépasser {$rules['maximum']}";
                }
            }

            // Enum validation
            if (isset($rules['enum']) && !in_array($value, $rules['enum'])) {
                $allowedValues = implode(', ', $rules['enum']);
                $errors[$field] = "Le champ $field doit être une des valeurs: $allowedValues";
            }
        }

        return $errors;
    }

    public static function validateComment(array $data): array
    {
        $errors = [];
        $schema = self::getCommentSchema();

        foreach ($schema as $field => $rules) {
            $value = $data[$field] ?? null;
            
            if ($rules['required'] && ($value === null || $value === '')) {
                $errors[$field] = "Le champ $field est requis";
                continue;
            }

            if ($rules['type'] === 'string' && $value !== null) {
                if (isset($rules['minLength']) && strlen($value) < $rules['minLength']) {
                    $errors[$field] = "Le champ $field doit contenir au moins {$rules['minLength']} caractères";
                }
                if (isset($rules['maxLength']) && strlen($value) > $rules['maxLength']) {
                    $errors[$field] = "Le champ $field ne peut pas dépasser {$rules['maxLength']} caractères";
                }
            }
        }

        return $errors;
    }

    private static function getProjectSchema(): array
    {
        return [
            'title' => [
                'type' => 'string',
                'required' => true,
                'minLength' => 10,
                'maxLength' => 100
            ],
            'description' => [
                'type' => 'string',
                'required' => true,
                'minLength' => 50,
                'maxLength' => 2000
            ],
            'estimatedCost' => [
                'type' => 'number',
                'required' => true,
                'minimum' => 1000,
                'maximum' => 50000000
            ],
            'district' => [
                'type' => 'string',
                'required' => false,
                'enum' => ['nord', 'sud', 'est', 'ouest', 'centre']
            ],
            'category' => [
                'type' => 'string',
                'required' => false,
                'enum' => ['infrastructure', 'environnement', 'social', 'culture', 'sport']
            ]
        ];
    }

    private static function getCommentSchema(): array
    {
        return [
            'content' => [
                'type' => 'string',
                'required' => true,
                'minLength' => 10,
                'maxLength' => 1000
            ]
        ];
    }

    private static function validateType($value, string $type): bool
    {
        return match ($type) {
            'string' => is_string($value),
            'number' => is_numeric($value),
            'integer' => is_int($value) || (is_string($value) && ctype_digit($value)),
            'boolean' => is_bool($value),
            'array' => is_array($value),
            default => true
        };
    }
}
