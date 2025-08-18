<?php

require_once __DIR__ . '/vendor/autoload.php';

use App\Core\Env;

// Charger les variables d'environnement
Env::load();

// Charger la configuration de la base de donn
$dbConfig = require __DIR__ . '/config/database.php';

return
[
    'paths' => [
        'migrations' => '%%PHINX_CONFIG_DIR%%/db/migrations',
        'seeds' => '%%PHINX_CONFIG_DIR%%/db/seeds'
    ],
    'environments' => [
        'default_migration_table' => 'phinxlog',
        'default_environment' => 'production',
        'production' => [
            'adapter' => 'mysql',
            'host' => $dbConfig['host'],
            'name' => $dbConfig['dbname'],
            'user' => $dbConfig['user'],
            'pass' => $dbConfig['password'],
            'port' => $dbConfig['port'],
            'charset' => 'utf8',
            'mysql_attr_ssl_ca' => '%%PHINX_CONFIG_DIR%%/isrgrootx1.pem',
            'mysql_attr_ssl_verify_server_cert' => false
        ]
    ],
    'version_order' => 'creation'
];