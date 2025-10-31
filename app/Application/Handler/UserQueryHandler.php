<?php

namespace App\Application\Handler;

use App\Application\Query\GetUserQuery;
use App\Domain\User\Repository\UserRepository;

final class UserQueryHandler
{
    private UserRepository $repository;

    /**
     * construct
     *
     * @param UserRepository $repository
     */
    public function __construct(UserRepository $repository)
    {
        $this->repository = $repository;
    }

    /**
     * Handle
     *
     * @param GetUserQuery $query
     * @return array|null
     */
    public function handle(GetUserQuery $query): ?array
    {
        $user = $this->repository->findById($query->userId);

        if (!$user) {
            return null;
        }

        return [
            'id' => $user->getId(),
            'name' => $user->getName(),
        ];
    }
}
