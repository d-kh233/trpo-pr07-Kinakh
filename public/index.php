<?php

declare(strict_types=1);

require_once __DIR__ . '/../src/Core/View.php';
require_once __DIR__ . '/../src/Core/Router.php';
require_once __DIR__ . '/../src/Controller/HomeController.php';
require_once __DIR__ . '/../src/Controller/CatalogController.php';
require_once __DIR__ . '/../src/Controller/ErrorController.php';

$homeController = new HomeController(__DIR__ . '/../data/dataset/pages.json');

$routes = [
    'GET' => [
        '/' => [$homeController, 'index'],
        '/catalog' => [CatalogController::class, 'index'],
        '/about' => [$homeController, 'about'],
        '/missing' => [ErrorController::class, 'notFound'],
    ],
];

$router = new Router($routes, [ErrorController::class, 'notFound']);
$router->dispatch($_SERVER['REQUEST_METHOD'] ?? 'GET', $_SERVER['REQUEST_URI'] ?? '/');