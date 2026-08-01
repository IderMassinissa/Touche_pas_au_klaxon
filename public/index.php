<?php

require_once __DIR__ . '/../vendor/autoload.php';

use App\Controllers\AuthController;
use App\Controllers\HomeController;
use App\Controllers\TrajetController;
use App\Core\Session;
use App\Middleware\AuthMiddleware;
use Buki\Router\Router;
use Dotenv\Dotenv;
use Symfony\Component\HttpFoundation\Request;
use Symfony\Component\HttpFoundation\Response;

$dotenv = Dotenv::createImmutable(__DIR__ . '/..');
$dotenv->load();

Session::start();

$router = new Router();

$router->get('/', function (Request $request, Response $response) {
    $controller = new HomeController();
    $response->setContent($controller->index());
    return $response;
});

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

$router->get('/trajet/:id/details', function ($id) {
    AuthMiddleware::handle();
    $controller = new TrajetController();
    $controller->details((int) $id);
});

$router->get('/trajet/create', function (Request $request, Response $response) {
    AuthMiddleware::handle();
    $controller = new TrajetController();
    $response->setContent($controller->showCreateForm());
    return $response;
});

$router->post('/trajet/create', function (Request $request, Response $response) {
    AuthMiddleware::handle();
    $controller = new TrajetController();
    $controller->create();
});

$router->get('/trajet/:id/edit', function ($id) {
    AuthMiddleware::handle();
    $controller = new TrajetController();
    echo $controller->showEditForm((int) $id);
});

$router->post('/trajet/:id/edit', function ($id) {
    AuthMiddleware::handle();
    $controller = new TrajetController();
    $controller->update((int) $id);
});

$router->post('/trajet/:id/delete', function ($id) {
    AuthMiddleware::handle();
    $controller = new TrajetController();
    $controller->delete((int) $id);
});

$router->run();