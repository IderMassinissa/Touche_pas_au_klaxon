<?php

require_once __DIR__ . '/../vendor/autoload.php';

use Buki\Router\Router;
use Symfony\Component\HttpFoundation\Request;
use Symfony\Component\HttpFoundation\Response;

$router = new Router();

$router->get('/', function (Request $request, Response $response) {
    ob_start();
    ?>
    <!DOCTYPE html>
    <html lang="fr">
    <head>
        <meta charset="UTF-8">
        <title>Touche pas au klaxon</title>
        <link rel="stylesheet" href="/assets/css/app.css">
    </head>
    <body>
        <?php require __DIR__ . '/../src/Views/layouts/header.php'; ?>
        <div class="container mt-4">
            <p>Page de test</p>
        </div>
        <?php require __DIR__ . '/../src/Views/layouts/footer.php'; ?>
    </body>
    </html>
    <?php
    $response->setContent(ob_get_clean());
    return $response;
});

$router->run();