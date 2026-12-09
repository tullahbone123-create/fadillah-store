<?php
require_once __DIR__ . '/config/config.php';
require_once __DIR__ . '/core/Router.php';

$router = new Router();

$router->get('/', 'AuthController', 'home');
$router->get('/login', 'AuthController', 'showLogin');
$router->post('/login', 'AuthController', 'login');

$reflection = new ReflectionClass($router);
$property = $reflection->getProperty('routes');
$routes = $property->getValue($router);

echo "GET /login: ";
var_export(isset($routes['GET']['/login']));
echo PHP_EOL;

echo "POST /login: ";
var_export(isset($routes['POST']['/login']));
echo PHP_EOL;
