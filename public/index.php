<?php

declare(strict_types=1);

use Slim\Factory\AppFactory;

require __DIR__ . '/../vendor/autoload.php';

$app = AppFactory::create();

// Load routes
$routes = require __DIR__ . '/../config/routes.php';
$routes($app);

// Load middleware
$middleware = require __DIR__ . '/../config/middleware.php';
$middleware($app);

// Run the application
$app->run();

?>