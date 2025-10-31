<?php

namespace App\Infrastructure\Repository;

use App\Domain\User\Repository\UserRepository;
use App\Domain\User\Entity\User;

final class UserRepositoryImpl implements UserRepository
{
    /**
     * Find by id
     *
     * @param int $id
     * @return User|null
     */
    public function findById(int $id): ?User
    {
        // In real code, fetch from DB or external source
        if ($id === 1) {
            return new User(1, 'Safry Mohamed');
        }

        return null;
    }
}
