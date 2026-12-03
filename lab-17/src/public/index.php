<?php
session_start();
header('Content-Type: text/html; charset=UTF-8');
require_once dirname(__DIR__) . '/app/core/Model.php';
require_once dirname(__DIR__) . '/app/core/Controller.php';
require_once dirname(__DIR__) . '/app/core/Router.php';
require_once dirname(__DIR__) . '/app/models/Group.php';
require_once dirname(__DIR__) . '/app/models/Student.php';
require_once dirname(__DIR__) . '/app/models/User.php';
require_once dirname(__DIR__) . '/app/controllers/GroupController.php';
require_once dirname(__DIR__) . '/app/controllers/StudentController.php';
require_once dirname(__DIR__) . '/app/controllers/UserController.php';
$pdo = require dirname(__DIR__) . '/app/config/database.php';
function e(mixed $value): string
{
    return htmlspecialchars(
        (string) ($value ?? ''),
        ENT_QUOTES | ENT_SUBSTITUTE,
        'UTF-8'
    );
}
function url(string $path): string
{
    return 'index.php?route=' . rawurlencode($path);
}
$groups = new GroupController($pdo);
$students = new StudentController($pdo);
$users = new UserController($pdo);
$router = new Router();
$router->addRoute('GET', '/', [$groups, 'index']);
$router->addRoute('GET', '/groups', [$groups, 'index']);
$router->addRoute('GET', '/groups/create', [$groups, 'create']);
$router->addRoute('GET', '/groups/{id}', [$groups, 'show']);
$router->addRoute('GET', '/groups/{id}/edit', [$groups, 'edit']);
$router->addRoute('POST', '/groups', [$groups, 'store']);
$router->addRoute('POST', '/groups/{id}/update', [$groups, 'update']);
$router->addRoute('POST', '/groups/{id}/delete', [$groups, 'delete']);
$router->addRoute('GET', '/students', [$students, 'index']);
$router->addRoute('GET', '/students/{id}', [$students, 'show']);
$router->addRoute('GET', '/users', [$users, 'index']);
$router->addRoute('GET', '/users/{id}', [$users, 'show']);
$route = $_GET['route'] ?? '/';
if (!is_string($route)) {
    http_response_code(404);
    exit('404 Not Found');
}
$router->handleRequest(
    $_SERVER['REQUEST_METHOD'],
    $route
);