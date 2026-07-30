<?php

require_once __DIR__ . '/../vendor/autoload.php';

use Buki\Router\Router;
use Symfony\Component\HttpFoundation\Request;
use Symfony\Component\HttpFoundation\Response;

$router = new Router();

$router->get('/', function (Request $request, Response $response) {
    $response->setContent('OK - Touche pas au klaxon');
    return $response;
});

$router->run();