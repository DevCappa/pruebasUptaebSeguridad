<?php

declare(strict_types=1);

require dirname(__DIR__) . '/vendor/autoload.php';

$config = require dirname(__DIR__) . '/config/app.php';
session_name($config['session_name']);
session_start();

require dirname(__DIR__) . '/bootstrap/init_db.php';

$route = $_GET['route'] ?? 'home/index';
App\Core\Router::dispatch($route);
