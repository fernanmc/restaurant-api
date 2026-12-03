<?php

declare(strict_types=1);

use Slim\App;
use Psr\Http\Message\ServerRequestInterface as Request;
use Psr\Http\Message\ResponseInterface as Response;

return function (App $app): void {

    $app->get('/health', function (
        Request $request,
        Response $response
    ): Response {

        $response->getBody()->write(
            json_encode(['status' => 'ok'], JSON_THROW_ON_ERROR)
        );

        return $response->withHeader(
            'Content-Type',
            'application/json'
        );
    });
};