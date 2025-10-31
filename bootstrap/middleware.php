<?php

declare(strict_types=1);

use Slim\App;
use App\Middleware\CorsMiddleware;

return function (App $app) {
    // Parse JSON & form data
    $app->addBodyParsingMiddleware();

    // CORS
    $app->add(CorsMiddleware::class);

    // Routing
    $app->addRoutingMiddleware();
};
