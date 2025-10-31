<?php

use Psr\Container\ContainerInterface;
use App\Infrastructure\Repository\UserRepositoryImpl;
use App\Domain\Repository\UserRepository;
use App\Application\Handler\UserQueryHandler;

return [
    UserRepository::class => function (ContainerInterface $c) {
        return new UserRepositoryImpl();
    },

    UserQueryHandler::class => function (ContainerInterface $c) {
        return new UserQueryHandler($c->get(UserRepository::class));
    },
];
