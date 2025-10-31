<?php

use Slim\App;
use Psr\Http\Message\ResponseInterface;

return function (App $app) {
    $app->get('/', function ($request, $response) {
        $response->getBody()->write(json_encode([
            'message' => 'DomainForge is running ✅'
        ]));

        return $response->withHeader('Content-Type', 'application/json');
    });
};