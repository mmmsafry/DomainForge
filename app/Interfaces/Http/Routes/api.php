<?php

use Slim\App;
use App\Interfaces\Http\Controllers\UserController;

return function (App $app) {
    $app->get('/users/{id}', [UserController::class, 'getUser']);
};
