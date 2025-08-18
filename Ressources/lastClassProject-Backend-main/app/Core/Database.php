<?php
namespace App\Core;

use PDO;
use PDOException;

class Database
{
    private static ?PDO $instance = null;

    private function __construct() {} // Empêche l'instanciation externe

    public static function getConnection(): PDO
    {
        if (self::$instance === null) {
            $config = require __DIR__ . "/../../config/database.php";

            $dsn = "mysql:host={$config["host"]};port={$config["port"]};dbname={$config["dbname"]};charset=utf8mb4";

            $options = [
                PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION,
                PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC,
            ];

            // Ajoute les options SSL pour la production
            if (Env::get('APP_ENV') === 'production') {
                $options[PDO::MYSQL_ATTR_SSL_CA] = __DIR__ . '/../../isrgrootx1.pem';
                $options[PDO::MYSQL_ATTR_SSL_VERIFY_SERVER_CERT] = false; // Peut être nécessaire selon la configuration
            }

            try {
                self::$instance = new PDO(
                    $dsn,
                    $config["user"],
                    $config["password"],
                    $options
                );
            } catch (PDOException $e) {

                throw new PDOException("Connexion à la base de données échouée : " . $e->getMessage(), (int)$e->getCode());
            }
        }

        return self::$instance;
    }
}
