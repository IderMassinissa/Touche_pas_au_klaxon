<?php

require_once __DIR__ . '/../vendor/autoload.php';

use App\Controllers\HomeController;
use Buki\Router\Router;
use Dotenv\Dotenv;
use Symfony\Component\HttpFoundation\Request;
use Symfony\Component\HttpFoundation\Response;

$dotenv = Dotenv::createImmutable(__DIR__ . '/..');
$dotenv->load();

use App\Core\Session;
Session::start();

$router = new Router();

$router->get('/', function (Request $request, Response $response) {
    $controller = new HomeController();
    $response->setContent($controller->index());
    return $response;
});

use App\Controllers\AuthController;

$router->get('/login', function (Request $request, Response $response) {
    $controller = new AuthController();
    $response->setContent($controller->showLoginForm());
    return $response;
});

$router->post('/login', function (Request $request, Response $response) {
    $controller = new AuthController();
    $controller->login();
});

$router->get('/logout', function (Request $request, Response $response) {
    $controller = new AuthController();
    $controller->logout();
});

$router->run();