<?php

namespace App\Utils;

class Validator
{
    private array $errors = [];
    private array $data;

    public function __construct(array $data)
    {
        $this->data = $data;
    }

    /**
     * Valider un champ requis
     */
    public function required(string $field, string $message = null): self
    {
        if (empty($this->data[$field])) {
            $this->errors[$field] = $message ?? "Le champ '$field' est requis";
        }
        return $this;
    }

    /**
     * Valider un email
     */
    public function email(string $field, string $message = null): self
    {
        if (!empty($this->data[$field]) && !filter_var($this->data[$field], FILTER_VALIDATE_EMAIL)) {
            $this->errors[$field] = $message ?? "Le format de l'email est invalide";
        }
        return $this;
    }

    /**
     * Valider la longueur minimale
     */
    public function minLength(string $field, int $min, string $message = null): self
    {
        if (!empty($this->data[$field]) && strlen($this->data[$field]) < $min) {
            $this->errors[$field] = $message ?? "Le champ '$field' doit contenir au moins $min caractères";
        }
        return $this;
    }

    /**
     * Valider la longueur maximale
     */
    public function maxLength(string $field, int $max, string $message = null): self
    {
        if (!empty($this->data[$field]) && strlen($this->data[$field]) > $max) {
            $this->errors[$field] = $message ?? "Le champ '$field' ne peut pas dépasser $max caractères";
        }
        return $this;
    }

    /**
     * Valider un numéro de téléphone ivoirien
     */
    public function ivoirianPhone(string $field, string $message = null): self
    {
        if (!empty($this->data[$field]) && !preg_match('/^\+225[0-9]{8,10}$/', $this->data[$field])) {
            $this->errors[$field] = $message ?? "Le numéro doit commencer par +225 suivi de 8 à 10 chiffres";
        }
        return $this;
    }

    /**
     * Valider un nombre
     */
    public function numeric(string $field, string $message = null): self
    {
        if (!empty($this->data[$field]) && !is_numeric($this->data[$field])) {
            $this->errors[$field] = $message ?? "Le champ '$field' doit être un nombre";
        }
        return $this;
    }

    /**
     * Valider une valeur minimale
     */
    public function min(string $field, float $min, string $message = null): self
    {
        if (!empty($this->data[$field]) && $this->data[$field] < $min) {
            $this->errors[$field] = $message ?? "Le champ '$field' doit être au moins $min";
        }
        return $this;
    }

    /**
     * Valider une valeur maximale
     */
    public function max(string $field, float $max, string $message = null): self
    {
        if (!empty($this->data[$field]) && $this->data[$field] > $max) {
            $this->errors[$field] = $message ?? "Le champ '$field' ne peut pas dépasser $max";
        }
        return $this;
    }

    /**
     * Valider une regex
     */
    public function regex(string $field, string $pattern, string $message = null): self
    {
        if (!empty($this->data[$field]) && !preg_match($pattern, $this->data[$field])) {
            $this->errors[$field] = $message ?? "Le format du champ '$field' est invalide";
        }
        return $this;
    }

    /**
     * Valider une valeur dans une liste
     */
    public function in(string $field, array $values, string $message = null): self
    {
        if (!empty($this->data[$field]) && !in_array($this->data[$field], $values)) {
            $this->errors[$field] = $message ?? "La valeur du champ '$field' n'est pas autorisée";
        }
        return $this;
    }

    /**
     * Valider une date
     */
    public function date(string $field, string $format = 'Y-m-d', string $message = null): self
    {
        if (!empty($this->data[$field])) {
            $date = \DateTime::createFromFormat($format, $this->data[$field]);
            if (!$date || $date->format($format) !== $this->data[$field]) {
                $this->errors[$field] = $message ?? "Le format de date du champ '$field' est invalide";
            }
        }
        return $this;
    }

    /**
     * Valider une URL
     */
    public function url(string $field, string $message = null): self
    {
        if (!empty($this->data[$field]) && !filter_var($this->data[$field], FILTER_VALIDATE_URL)) {
            $this->errors[$field] = $message ?? "Le format de l'URL du champ '$field' est invalide";
        }
        return $this;
    }

    /**
     * Valider une confirmation de mot de passe
     */
    public function confirmed(string $field, string $message = null): self
    {
        $confirmationField = $field . '_confirm';
        if (!empty($this->data[$field]) && $this->data[$field] !== ($this->data[$confirmationField] ?? '')) {
            $this->errors[$confirmationField] = $message ?? "La confirmation ne correspond pas";
        }
        return $this;
    }

    /**
     * Valider un fichier uploadé
     */
    public function file(string $field, array $allowedTypes = [], int $maxSize = 5242880, string $message = null): self
    {
        if (!empty($_FILES[$field])) {
            $file = $_FILES[$field];
            
            if ($file['error'] !== UPLOAD_ERR_OK) {
                $this->errors[$field] = $message ?? "Erreur lors de l'upload du fichier";
                return $this;
            }
            
            if ($file['size'] > $maxSize) {
                $this->errors[$field] = $message ?? "Le fichier est trop volumineux (max " . ($maxSize / 1024 / 1024) . "MB)";
                return $this;
            }
            
            if (!empty($allowedTypes)) {
                $extension = strtolower(pathinfo($file['name'], PATHINFO_EXTENSION));
                if (!in_array($extension, $allowedTypes)) {
                    $this->errors[$field] = $message ?? "Type de fichier non autorisé";
                }
            }
        }
        return $this;
    }

    /**
     * Vérifier si la validation a échoué
     */
    public function fails(): bool
    {
        return !empty($this->errors);
    }

    /**
     * Récupérer les erreurs
     */
    public function getErrors(): array
    {
        return $this->errors;
    }

    /**
     * Récupérer les données validées
     */
    public function getData(): array
    {
        return $this->data;
    }

    /**
     * Valider les données d'inscription
     */
    public static function validateRegistration(array $data): array
    {
        $validator = new self($data);
        
        $validator
            ->required('email')
            ->email('email')
            ->required('password')
            ->minLength('password', 6)
            ->required('prenom')
            ->required('nom_famille')
            ->required('telephone')
            ->ivoirianPhone('telephone');

        return [
            'valid' => !$validator->fails(),
            'errors' => $validator->getErrors(),
            'data' => $validator->getData()
        ];
    }

    /**
     * Valider les données de connexion
     */
    public static function validateLogin(array $data): array
    {
        $validator = new self($data);
        
        $validator
            ->required('email')
            ->email('email')
            ->required('password');

        return [
            'valid' => !$validator->fails(),
            'errors' => $validator->getErrors(),
            'data' => $validator->getData()
        ];
    }
} 