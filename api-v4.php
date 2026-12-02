<?php

declare(strict_types=1);

use Psr\Http\Message\ResponseInterface;
use Psr\Http\Message\ServerRequestInterface;
use Slim\Factory\AppFactory;

require __DIR__ . '/vendor/autoload.php';

$app = AppFactory::create();
$app->setBasePath('/restaurante/api-v4.php');

$db = new mysqli(
    getenv('DB_HOST'),
    getenv('DB_USER'),
    getenv('DB_PASSWORD'),
    getenv('DB_NAME')
);
$db->set_charset('utf8mb4');

$app->get('/restaurantes', function ($request, $response) use ($db) {
    $query = $db->query('SELECT * FROM restaurantes ORDER BY id DESC');

    $result = [
        'status' => 'success',
        'data' => $query->fetch_all(MYSQLI_ASSOC),
    ];

    $response->getBody()->write(json_encode($result, JSON_THROW_ON_ERROR));

    return $response;
});

$app->addRoutingMiddleware();
$app->addErrorMiddleware(false, true, true);
$app->add(function (
    \Psr\Http\Message\ServerRequestInterface $request,
    \Psr\Http\Server\RequestHandlerInterface $handler
): \Psr\Http\Message\ResponseInterface {
    return $handler->handle($request)
        ->withHeader('Content-Type', 'application/json')
        ->withHeader('Access-Control-Allow-Origin', 'http://localhost:8086');
});


$app->run();


?>