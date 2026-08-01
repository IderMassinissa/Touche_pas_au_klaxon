<?php

require_once __DIR__ . '/../vendor/autoload.php';

use App\Controllers\AdminAgenceController;
use App\Controllers\AdminController;
use App\Controllers\AdminTrajetController;
use App\Controllers\AdminUserController;
use App\Controllers\AuthController;
use App\Controllers\HomeController;
use App\Controllers\TrajetController;
use App\Core\Session;
use App\Middleware\AdminMiddleware;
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

$router->get('/admin', function (Request $request, Response $response) {
    AuthMiddleware::handle();
    AdminMiddleware::handle();
    $controller = new AdminController();
    $response->setContent($controller->dashboard());
    return $response;
});

$router->get('/admin/utilisateurs', function (Request $request, Response $response) {
    AuthMiddleware::handle();
    AdminMiddleware::handle();
    $controller = new AdminUserController();
    $response->setContent($controller->index());
    return $response;
});

$router->get('/admin/agences', function (Request $request, Response $response) {
    AuthMiddleware::handle();
    AdminMiddleware::handle();
    $controller = new AdminAgenceController();
    $response->setContent($controller->index());
    return $response;
});

$router->post('/admin/agences/create', function () {
    AuthMiddleware::handle();
    AdminMiddleware::handle();
    $controller = new AdminAgenceController();
    $controller->create();
});

$router->post('/admin/agences/:id/edit', function ($id) {
    AuthMiddleware::handle();
    AdminMiddleware::handle();
    $controller = new AdminAgenceController();
    $controller->update((int) $id);
});

$router->post('/admin/agences/:id/delete', function ($id) {
    AuthMiddleware::handle();
    AdminMiddleware::handle();
    $controller = new AdminAgenceController();
    $controller->delete((int) $id);
});

$router->get('/admin/trajets', function (Request $request, Response $response) {
    AuthMiddleware::handle();
    AdminMiddleware::handle();
    $controller = new AdminTrajetController();
    $response->setContent($controller->index());
    return $response;
});

$router->post('/admin/trajets/:id/delete', function ($id) {
    AuthMiddleware::handle();
    AdminMiddleware::handle();
    $controller = new AdminTrajetController();
    $controller->delete((int) $id);
});

$router->run();