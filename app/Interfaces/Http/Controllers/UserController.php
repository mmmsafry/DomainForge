<?php

namespace App\Interfaces\Http\Controllers;

use App\Application\Query\GetUserQuery;
use App\Application\Handler\UserQueryHandler;
use Psr\Http\Message\ResponseInterface;
use Psr\Http\Message\ServerRequestInterface;

final class UserController
{
    private UserQueryHandler $handler;

    public function __construct(UserQueryHandler $handler)
    {
        $this->handler = $handler;
    }

    public function getUser(ServerRequestInterface $request, ResponseInterface $response, array $args): ResponseInterface
    {
        $userId = (int) $args['id'];
        $query  = new GetUserQuery($userId);

        $result = $this->handler->handle($query);

        if (!$result) {
            $response->getBody()->write(json_encode(['error' => 'User not found']));
            return $response->withStatus(404)->withHeader('Content-Type', 'application/json');
        }

        $response->getBody()->write(json_encode($result));
        return $response->withHeader('Content-Type', 'application/json');
    }
}
