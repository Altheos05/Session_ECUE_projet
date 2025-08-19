<?php

use App\Core\Env;

return [
    'host' => Env::get('DB_HOST', '127.0.0.1'),
    'port' => Env::get('DB_PORT', 3306),
    'dbname' => Env::get('DB_NAME', 'budget_participatif_municipal'),
    'user' => Env::get('DB_USER', 'budget_municipal_user'),
    'password' => Env::get('DB_PASSWORD', 'budget_2024_secure!')
];
