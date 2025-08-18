<?php

use App\Core\Env;

return [
    'host' => Env::get('DB_HOST', 'gateway01.us-west-2.prod.aws.tidbcloud.com'),
    'port' => Env::get('DB_PORT', 4000),
    'dbname' => Env::get('DB_NAME', 'budget_participatif_municipal'),
    'user' => Env::get('DB_USER', '3ZKkNgonErXuBHh.root'),
    'password' => Env::get('DB_PASSWORD', 'k7IIBkXJknIokzJQ')
];
