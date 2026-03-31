<?php
require_once __DIR__ . '/../core/Router.php';
require_once __DIR__ . '/../app/controllers/HomeController.php';
require_once __DIR__ . '/../core/Env.php';
Env::load(__DIR__ . '/../.env');

$router = new Router();

$home = new HomeController();

$router->get('/', [$home, 'index']);

$router->resolve($_SERVER['REQUEST_METHOD'], $_SERVER['REQUEST_URI']);
