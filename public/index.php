<?php

use DI\ContainerBuilder;
use Slim\Factory\AppFactory;

require __DIR__ . '/../vendor/autoload.php';

$containerBuilder = new ContainerBuilder();
$containerBuilder->addDefinitions(__DIR__ . '/../bootstrap/container.php');
$container = $containerBuilder->build();

AppFactory::setContainer($container);
$app = AppFactory::create();

// Load middleware
(require __DIR__ . '/../bootstrap/middleware.php')($app);

// Load routes
(require __DIR__ . '/../app/Interfaces/Http/Routes/api.php')($app);

$app->run();
