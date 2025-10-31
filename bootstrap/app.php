<?php

declare(strict_types=1);

use DI\ContainerBuilder;
use Slim\App;
use Slim\Factory\AppFactory;
use Slim\Factory\ServerRequestCreatorFactory;

require __DIR__ . '/../vendor/autoload.php';

// -------------------------------------------------------------
// Load environment variables
// -------------------------------------------------------------
$dotenv = Dotenv\Dotenv::createImmutable(dirname(__DIR__));
$dotenv->safeLoad();

// -------------------------------------------------------------
// Build Container
// -------------------------------------------------------------
$containerBuilder = new ContainerBuilder();

if ($_ENV['APP_ENV'] === 'prod') {
    $containerBuilder->enableCompilation(__DIR__ . '/../storage/cache/container');
}

$containerBuilder->addDefinitions(__DIR__ . '/container.php');
$container = $containerBuilder->build();

AppFactory::setContainer($container);
$app = AppFactory::create();

// -------------------------------------------------------------
// Middleware
// -------------------------------------------------------------
(require __DIR__ . '/middleware.php')($app);

// -------------------------------------------------------------
// Routes
// -------------------------------------------------------------
(require __DIR__ . '/../Interfaces/Http/Routes/api.php')($app);

// -------------------------------------------------------------
// Error Middleware
// -------------------------------------------------------------
$app->addErrorMiddleware(
    ($_ENV['APP_DEBUG'] ?? 'false') === 'true',
    true,
    true
);

// -------------------------------------------------------------
// Prepare request & return app instance
// -------------------------------------------------------------
$serverRequestCreator = ServerRequestCreatorFactory::create();
$request = $serverRequestCreator->createServerRequestFromGlobals();

return [$app, $request];
