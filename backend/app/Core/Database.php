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

            $dsn = "mysql:host={$config["host"]};port={$config["port"]};dbname={$config["dbname"]};charset=utf8mb4;sslmode=REQUIRED";

            $options = [
                PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION,
                PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC,
            ];

            // Configuration SSL obligatoire pour TiDB Cloud
            $options[PDO::MYSQL_ATTR_SSL_CA] = __DIR__ . '/../../isrgrootx1.pem';
            $options[PDO::MYSQL_ATTR_SSL_VERIFY_SERVER_CERT] = false;
            $options[PDO::MYSQL_ATTR_SSL_CIPHER] = 'ECDHE-RSA-AES128-GCM-SHA256';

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
