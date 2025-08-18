<?php
require __DIR__ . "/vendor/autoload.php";

// Initialisez votre application/container ici
$container = new App\Core\Container();
$router = new App\Core\Router($container);

// Simule une requête GET pour /api/users
$_SERVER["REQUEST_METHOD"] = "GET";
$_SERVER["REQUEST_URI"] = "/api/users";

// Dispatch la requête
$router->dispatch();
